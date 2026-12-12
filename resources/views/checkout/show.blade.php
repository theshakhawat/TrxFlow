<x-layouts.base :title="__('Checkout')">
    <div class="mx-auto max-w-lg px-4 py-10">
        <x-preferences class="mb-4 justify-end" />

        <div class="rounded-2xl bg-white shadow-sm ring-1 ring-slate-200 dark:bg-slate-900 dark:ring-slate-800">
            <div class="border-b border-slate-100 p-6 text-center dark:border-slate-800">
                <p class="text-sm text-slate-500 dark:text-slate-400">{{ $payment->merchant->name }}</p>
                <p class="mt-1 text-3xl font-semibold">৳{{ number_format($payment->amount, 2) }}</p>
                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">{{ __('Order #:order', ['order' => $payment->order_id]) }}</p>
            </div>

            @if ($payment->isExpired())
                <div class="p-6 text-center">
                    <p class="font-medium text-red-600 dark:text-red-400">{{ __('This checkout has expired.') }}</p>
                    <a href="{{ $payment->redirectUrlWithStatus() }}" class="mt-4 inline-block text-sm text-brand-600 dark:text-brand-400">← {{ __('Return to merchant') }}</a>
                </div>
            @else
                <div class="space-y-5 p-6">
                    <div>
                        <p class="mb-2 text-sm font-medium">{{ __('Step 1: Send Money to any of these numbers') }}</p>
                        <div class="space-y-2">
                            @foreach ($wallets as $wallet)
                                <div class="flex items-center justify-between rounded-xl bg-slate-50 px-4 py-3 ring-1 ring-slate-200 dark:bg-slate-800 dark:ring-slate-700">
                                    <div>
                                        <p class="text-xs font-semibold text-slate-500 dark:text-slate-400">{{ $wallet->gateway->label() }} ({{ __('Personal') }})</p>
                                        <p class="font-mono text-lg font-semibold tracking-wide">{{ $wallet->number }}</p>
                                        <p class="text-xs text-slate-500 dark:text-slate-400">{{ $wallet->gateway->sendMoneyHint() }}</p>
                                    </div>
                                    <button type="button" data-copy="{{ $wallet->number }}" data-copied="{{ __('Copied ✓') }}" class="rounded-lg px-3 py-1 text-sm text-brand-600 ring-1 ring-brand-100 dark:text-brand-300 dark:ring-brand-900">{{ __('Copy') }}</button>
                                </div>
                            @endforeach
                        </div>
                        <p class="mt-2 text-xs text-slate-500 dark:text-slate-400">{{ __('Send exactly ৳:amount. Use the "Send Money" option, not "Payment".', ['amount' => number_format($payment->amount, 2)]) }}</p>
                    </div>

                    <form method="POST" action="{{ route('checkout.verify', $payment->uuid) }}" class="space-y-3">
                        @csrf
                        <p class="text-sm font-medium">{{ __('Step 2: Enter the Transaction ID (TrxID) from the confirmation SMS') }}</p>
                        <input name="trx_id" value="{{ old('trx_id', $payment->submitted_trx_id) }}" required autocomplete="off" placeholder="e.g. 9A7B6C5D4E"
                            class="form-field py-3 font-mono text-lg uppercase tracking-wider">
                        @error('trx_id')
                            <p class="text-sm {{ session('verification_result') === 'not_found' ? 'text-amber-700 dark:text-amber-400' : 'text-red-600 dark:text-red-400' }}">{{ $message }}</p>
                        @enderror
                        <x-button class="w-full py-3">{{ __('Verify payment') }}</x-button>
                    </form>

                    <p class="text-center text-xs text-slate-400 dark:text-slate-500">
                        {{ __('Expires in') }} <span data-expires-at="{{ $payment->expires_at->toIso8601String() }}">{{ $payment->expires_at->diffForHumans() }}</span>
                    </p>
                </div>
            @endif
        </div>
        <p class="mt-6 text-center text-xs text-slate-400 dark:text-slate-500">{{ __('Secured by TrxFlow') }}</p>
    </div>

    @unless ($payment->isExpired())
        <script>
            (() => {
                const statusUrl = @js(route('checkout.status', $payment->uuid));
                const poll = async () => {
                    try {
                        const response = await fetch(statusUrl, { headers: { Accept: 'application/json' } });
                        const data = await response.json();
                        if (data.redirect_url) {
                            window.location.href = data.redirect_url;
                            return;
                        }
                        if (data.status === 'expired') {
                            window.location.reload();
                            return;
                        }
                    } catch (error) {}
                    setTimeout(poll, 5000);
                };
                setTimeout(poll, 5000);

                const countdown = document.querySelector('[data-expires-at]');
                const expiresAt = new Date(countdown.dataset.expiresAt);
                setInterval(() => {
                    const seconds = Math.max(0, Math.floor((expiresAt - new Date()) / 1000));
                    countdown.textContent = `${Math.floor(seconds / 60)}:${String(seconds % 60).padStart(2, '0')}`;
                }, 1000);
            })();
        </script>
    @endunless
</x-layouts.base>
