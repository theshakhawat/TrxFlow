<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Jobs\SendPaymentWebhook;
use App\Models\Merchant;
use App\Models\WebhookDelivery;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DeveloperController extends Controller
{
    public function apiKeys(Request $request): View
    {
        return view('dashboard.api-keys', [
            'merchant' => $request->user()->merchant,
            'newSecret' => $request->session()->get('new_secret'),
        ]);
    }

    public function regenerateSecret(Request $request): RedirectResponse
    {
        abort_unless($request->user()->isOwner(), 403);

        $secret = Merchant::generateSecretKey();
        $request->user()->merchant->update(['secret_key' => $secret]);

        return redirect()->route('developers.keys')->with('new_secret', $secret);
    }

    public function webhooks(): View
    {
        return view('dashboard.webhooks', [
            'deliveries' => WebhookDelivery::with('payment')->latest()->paginate(30),
        ]);
    }

    public function resendWebhook(WebhookDelivery $delivery): RedirectResponse
    {
        SendPaymentWebhook::dispatch($delivery->payment);

        return back()->with('status', __('Webhook queued for redelivery.'));
    }

    public function docs(): View
    {
        return view('docs');
    }
}
