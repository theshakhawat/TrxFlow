<?php

namespace App\Http\Controllers\Dashboard;

use App\Enums\PaymentStatus;
use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\SmsMessage;
use App\Services\Payments\PaymentVerifier;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PaymentController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'status' => ['nullable', Rule::enum(PaymentStatus::class)],
            'search' => ['nullable', 'string', 'max:100'],
        ]);

        $payments = Payment::query()
            ->when($filters['status'] ?? null, fn ($query, $status) => $query->where('status', $status))
            ->when($filters['search'] ?? null, fn ($query, $search) => $query->where(function ($query) use ($search): void {
                $query->where('order_id', 'like', "%{$search}%")->orWhere('submitted_trx_id', 'like', "%{$search}%");
            }))
            ->latest()
            ->paginate(25)
            ->withQueryString();

        return view('dashboard.payments.index', ['payments' => $payments, 'filters' => $filters]);
    }

    public function show(Payment $payment): View
    {
        $payment->load(['smsMessage', 'approver', 'webhookDeliveries' => fn ($query) => $query->latest()]);

        return view('dashboard.payments.show', [
            'payment' => $payment,
            'candidateSms' => $payment->isPaid() ? collect() : SmsMessage::where('is_used', false)
                ->where('received_at', '>=', $payment->created_at->copy()->subDay())
                ->latest('received_at')
                ->limit(20)
                ->get(),
        ]);
    }

    public function approve(Request $request, Payment $payment, PaymentVerifier $verifier): RedirectResponse
    {
        $validated = $request->validate([
            'sms_message_id' => ['nullable', 'integer'],
            'note' => ['required_without:sms_message_id', 'nullable', 'string', 'max:255'],
        ], ['note.required_without' => __('Write a reason (note) if you do not select an SMS.')]);

        $smsMessage = isset($validated['sms_message_id'])
            ? SmsMessage::findOrFail($validated['sms_message_id'])
            : null;

        $result = $verifier->approveManually($payment, $request->user(), $smsMessage, $validated['note'] ?? null);

        if (! $result->isSuccessful()) {
            return back()->withErrors(['approve' => $result->message()]);
        }

        return back()->with('status', __('Payment approved manually; the webhook is being sent.'));
    }
}
