<?php

namespace App\Http\Controllers\Dashboard;

use App\Enums\Gateway;
use App\Http\Controllers\Controller;
use App\Models\Wallet;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class WalletController extends Controller
{
    public function index(): View
    {
        return view('dashboard.wallets', ['wallets' => Wallet::orderBy('gateway')->get()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'gateway' => ['required', Rule::enum(Gateway::class)],
            'number' => [
                'required', 'regex:/^01[3-9]\d{8}\d?$/',
                Rule::unique('wallets')->where('merchant_id', $request->user()->merchant_id)->where('gateway', $request->input('gateway')),
            ],
            'label' => ['nullable', 'string', 'max:50'],
        ], ['number.regex' => __('Enter a valid Bangladeshi mobile number (01XXXXXXXXX).')]);

        Wallet::create($validated);

        return back()->with('status', __('Wallet added.'));
    }

    public function update(Wallet $wallet): RedirectResponse
    {
        $wallet->update(['is_active' => ! $wallet->is_active]);

        return back()->with('status', $wallet->is_active ? __('Wallet enabled.') : __('Wallet disabled.'));
    }

    public function destroy(Wallet $wallet): RedirectResponse
    {
        $wallet->delete();

        return back()->with('status', __('Wallet deleted.'));
    }
}
