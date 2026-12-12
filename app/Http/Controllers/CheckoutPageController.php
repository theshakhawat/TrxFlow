<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Services\Payments\PaymentVerifier;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CheckoutPageController extends Controller
{
    public function show(string $uuid): View|RedirectResponse
    {
        $payment = $this->findPayment($uuid);

        if ($payment->isPaid()) {
            return redirect()->away($payment->redirectUrlWithStatus());
        }

        return view('checkout.show', [
            'payment' => $payment,
            'wallets' => $payment->merchant->wallets()->withoutGlobalScope('merchant')->where('is_active', true)->get(),
        ]);
    }

    public function verify(Request $request, string $uuid, PaymentVerifier $verifier): RedirectResponse
    {
        $payment = $this->findPayment($uuid);

        $validated = $request->validate([
            'trx_id' => ['required', 'string', 'alpha_num', 'min:6', 'max:20'],
        ]);

        $result = $verifier->verifyCustomerSubmission($payment, $validated['trx_id']);

        if ($result->isSuccessful()) {
            return redirect()->away($payment->redirectUrlWithStatus());
        }

        return redirect()->route('checkout.show', $uuid)
            ->withInput()
            ->with('verification_result', $result->value)
            ->withErrors(['trx_id' => $result->message()]);
    }

    public function status(string $uuid): JsonResponse
    {
        $payment = $this->findPayment($uuid);

        return response()->json([
            'status' => $payment->isExpired() ? 'expired' : $payment->status->value,
            'redirect_url' => $payment->isPaid() ? $payment->redirectUrlWithStatus() : null,
        ]);
    }

    private function findPayment(string $uuid): Payment
    {
        return Payment::withoutGlobalScope('merchant')->with('merchant')->where('uuid', $uuid)->firstOrFail();
    }
}
