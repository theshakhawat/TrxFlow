<x-layouts.app :title="__('Overview')">
    @unless ($hasWallets)
        <div class="mb-6 rounded-lg bg-amber-50 px-4 py-3 text-sm text-amber-800 ring-1 ring-amber-200 dark:bg-amber-950/40 dark:text-amber-300 dark:ring-amber-900">
            {{ __('To get started,') }}
            <a href="{{ route('wallets.index') }}" class="font-semibold underline">{{ __('add a wallet number') }}</a>,
            {{ __('then') }}
            <a href="{{ route('devices.index') }}" class="font-semibold underline">{{ __('pair the Android app') }}</a>.
        </div>
    @endunless

    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <x-card>
            <p class="text-sm text-slate-500 dark:text-slate-400">{{ __('Today\'s payments') }}</p>
            <p class="mt-1 text-2xl font-semibold">৳{{ number_format($todayAmount, 2) }}</p>
            <p class="text-xs text-slate-500 dark:text-slate-400">{{ trans_choice(':count transaction|:count transactions', $todayCount) }}</p>
        </x-card>
        <x-card>
            <p class="text-sm text-slate-500 dark:text-slate-400">{{ __('This month') }}</p>
            <p class="mt-1 text-2xl font-semibold">৳{{ number_format($monthAmount, 2) }}</p>
            <p class="text-xs text-slate-500 dark:text-slate-400">{{ trans_choice(':count transaction|:count transactions', $monthCount) }}</p>
        </x-card>
        <x-card>
            <p class="text-sm text-slate-500 dark:text-slate-400">{{ __('Monthly quota (:plan)', ['plan' => $merchant->plan->name]) }}</p>
            @if ($merchant->plan->hasUnlimitedTransactions())
                <p class="mt-1 text-2xl font-semibold">{{ __('Unlimited') }}</p>
            @else
                <p class="mt-1 text-2xl font-semibold">{{ $monthCount }} / {{ number_format($merchant->plan->monthly_trx_limit) }}</p>
                <div class="mt-2 h-1.5 rounded-full bg-slate-100 dark:bg-slate-800">
                    <div class="h-1.5 rounded-full bg-brand-500" style="width: {{ min(100, $monthCount / max(1, $merchant->plan->monthly_trx_limit) * 100) }}%"></div>
                </div>
            @endif
        </x-card>
        <x-card>
            <p class="text-sm text-slate-500 dark:text-slate-400">{{ __('Pending checkouts') }}</p>
            <p class="mt-1 text-2xl font-semibold">{{ $pendingCount }}</p>
            @if ($unparsedSmsCount > 0)
                <a href="{{ route('sms.index', ['status' => 'failed']) }}" class="text-xs text-red-600 dark:text-red-400">{{ __(':count unparsed SMS (7 days)', ['count' => $unparsedSmsCount]) }}</a>
            @endif
        </x-card>
    </div>

    <div class="mt-6 grid gap-6 lg:grid-cols-3">
        <x-card :title="__('Devices')" class="lg:col-span-1">
            @forelse ($devices as $device)
                <div class="flex items-center justify-between py-2 text-sm">
                    <span>{{ $device->name }}</span>
                    <x-status-badge :status="$device->isOnline() ? 'online' : 'offline'" />
                </div>
            @empty
                <p class="text-sm text-slate-500 dark:text-slate-400">{{ __('No devices paired yet.') }} <a href="{{ route('devices.index') }}" class="text-brand-600 dark:text-brand-400">{{ __('Pair now') }}</a></p>
            @endforelse
        </x-card>

        <x-card :title="__('Recent payments')" class="lg:col-span-2">
            <table class="w-full text-left text-sm">
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                    @forelse ($recentPayments as $payment)
                        <tr>
                            <td class="py-2"><a href="{{ route('payments.show', $payment) }}" class="font-medium text-brand-700 dark:text-brand-300">{{ $payment->order_id }}</a></td>
                            <td class="py-2">৳{{ number_format($payment->amount, 2) }}</td>
                            <td class="py-2"><x-status-badge :status="$payment->isExpired() ? 'expired' : $payment->status" /></td>
                            <td class="py-2 text-right text-slate-500 dark:text-slate-400">{{ $payment->created_at->diffForHumans() }}</td>
                        </tr>
                    @empty
                        <tr><td class="py-2 text-slate-500 dark:text-slate-400">{{ __('No payments yet.') }}</td></tr>
                    @endforelse
                </tbody>
            </table>
        </x-card>
    </div>
</x-layouts.app>
