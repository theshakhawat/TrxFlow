<?php

namespace App\Services\Payments;

use App\Enums\ParseStatus;
use App\Enums\PaymentStatus;
use App\Jobs\SendPaymentWebhook;
use App\Models\Payment;
use App\Models\SmsMessage;
use App\Models\User;
use Illuminate\Support\Facades\DB;

/**
 * Settles checkouts against captured wallet SMS. Every path locks the payment
 * row and the SMS row inside one transaction so a TrxID can settle exactly one
 * payment, even under concurrent submissions.
 */
class PaymentVerifier
{
    /**
     * Customer submitted a TrxID on the hosted checkout page.
     */
    public function verifyCustomerSubmission(Payment $payment, string $trxId): VerificationResult
    {
        return $this->attempt($payment, $trxId, isCustomerAttempt: true);
    }

    /**
     * A new SMS arrived: settle any pending checkout whose customer already submitted its TrxID.
     */
    public function matchIncomingSms(SmsMessage $smsMessage): ?VerificationResult
    {
        if ($smsMessage->trx_id === null) {
            return null;
        }

        $pendingPayment = Payment::withoutGlobalScope('merchant')
            ->where('merchant_id', $smsMessage->merchant_id)
            ->where('submitted_trx_id', $smsMessage->trx_id)
            ->where('status', PaymentStatus::Pending)
            ->oldest()
            ->first();

        if ($pendingPayment === null) {
            return null;
        }

        return $this->attempt($pendingPayment, $smsMessage->trx_id, isCustomerAttempt: false);
    }

    /**
     * Merchant approves a payment from the dashboard (SMS format changed, customer typo, etc.).
     */
    public function approveManually(Payment $payment, User $approver, ?SmsMessage $smsMessage, ?string $note): VerificationResult
    {
        $result = DB::transaction(function () use ($payment, $approver, $smsMessage, $note): VerificationResult {
            $lockedPayment = $this->lockPayment($payment);

            if ($lockedPayment->isPaid()) {
                return VerificationResult::AlreadyPaid;
            }

            $lockedSms = null;

            if ($smsMessage !== null) {
                $lockedSms = SmsMessage::withoutGlobalScope('merchant')
                    ->whereKey($smsMessage->getKey())
                    ->where('merchant_id', $lockedPayment->merchant_id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($lockedSms->is_used) {
                    return VerificationResult::AlreadyUsed;
                }
            }

            $lockedPayment->forceFill([
                'approved_by' => $approver->getKey(),
                'approval_note' => $note,
            ]);

            $this->markPaid($lockedPayment, $lockedSms);

            return VerificationResult::Verified;
        });

        $payment->refresh();

        return $result;
    }

    private function attempt(Payment $payment, string $trxId, bool $isCustomerAttempt): VerificationResult
    {
        $trxId = strtoupper(trim($trxId));

        $result = DB::transaction(function () use ($payment, $trxId, $isCustomerAttempt): VerificationResult {
            $lockedPayment = $this->lockPayment($payment);

            if ($lockedPayment->isPaid()) {
                return VerificationResult::AlreadyPaid;
            }

            if ($lockedPayment->isExpired()) {
                $lockedPayment->update(['status' => PaymentStatus::Expired]);

                return VerificationResult::Expired;
            }

            if ($isCustomerAttempt && $lockedPayment->failed_attempts >= config('trxflow.checkout_max_failed_attempts')) {
                return VerificationResult::TooManyAttempts;
            }

            $lockedPayment->submitted_trx_id = $trxId;

            $smsMessage = SmsMessage::withoutGlobalScope('merchant')
                ->where('merchant_id', $lockedPayment->merchant_id)
                ->where('trx_id', $trxId)
                ->where('parse_status', ParseStatus::Parsed)
                ->lockForUpdate()
                ->first();

            $failure = match (true) {
                $smsMessage === null => VerificationResult::NotFound,
                $smsMessage->is_used => VerificationResult::AlreadyUsed,
                $smsMessage->received_at->lt($lockedPayment->created_at->copy()->subMinutes(config('trxflow.sms_match_window_minutes'))) => VerificationResult::AlreadyUsed,
                $this->toPaisa($smsMessage->amount) < $lockedPayment->amountInPaisa() => VerificationResult::AmountMismatch,
                default => null,
            };

            if ($failure !== null) {
                if ($isCustomerAttempt) {
                    $lockedPayment->failed_attempts++;
                }

                $lockedPayment->save();

                return $failure;
            }

            $this->markPaid($lockedPayment, $smsMessage);

            return VerificationResult::Verified;
        });

        $payment->refresh();

        return $result;
    }

    private function lockPayment(Payment $payment): Payment
    {
        return Payment::withoutGlobalScope('merchant')
            ->whereKey($payment->getKey())
            ->lockForUpdate()
            ->firstOrFail();
    }

    private function markPaid(Payment $payment, ?SmsMessage $smsMessage): void
    {
        if ($smsMessage !== null) {
            $smsMessage->update([
                'is_used' => true,
                'payment_id' => $payment->getKey(),
            ]);

            $payment->submitted_trx_id = $smsMessage->trx_id;
            $payment->sms_message_id = $smsMessage->getKey();
        }

        $payment->status = PaymentStatus::Paid;
        $payment->paid_at = now();
        $payment->save();

        SendPaymentWebhook::dispatch($payment)->afterCommit();
    }

    private function toPaisa(string|float|null $amount): int
    {
        return (int) round(((float) $amount) * 100);
    }
}
