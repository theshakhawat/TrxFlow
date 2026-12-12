<x-layouts.app :title="__('Payments')">
    <form method="GET" class="mb-4 flex flex-wrap gap-3 text-sm">
        <select name="status" class="form-field w-auto">
            <option value="">{{ __('All statuses') }}</option>
            @foreach (\App\Enums\PaymentStatus::cases() as $status)
                <option value="{{ $status->value }}" @selected(($filters['status'] ?? '') === $status->value)>{{ __(ucfirst($status->value)) }}</option>
            @endforeach
        </select>
        <input name="search" value="{{ $filters['search'] ?? '' }}" placeholder="{{ __('Order ID / TrxID') }}" class="form-field w-auto">
        <x-button variant="secondary">{{ __('Filter') }}</x-button>
    </form>

    <x-card class="overflow-x-auto p-0!">
        <table class="w-full text-left text-sm">
            <thead class="bg-slate-50 text-slate-500 dark:bg-slate-800/60 dark:text-slate-400"><tr><th class="px-4 py-2">{{ __('Order') }}</th><th>{{ __('Amount') }}</th><th>{{ __('Status') }}</th><th>TrxID</th><th>{{ __('Created') }}</th><th>{{ __('Paid') }}</th></tr></thead>
            <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                @forelse ($payments as $payment)
                    <tr>
                        <td class="px-4 py-2"><a href="{{ route('payments.show', $payment) }}" class="font-medium text-brand-700 dark:text-brand-300">{{ $payment->order_id }}</a></td>
                        <td>৳{{ number_format($payment->amount, 2) }}</td>
                        <td><x-status-badge :status="$payment->isExpired() ? 'expired' : $payment->status" />@if ($payment->approved_by) <span class="text-xs text-slate-500 dark:text-slate-400">{{ __('manual') }}</span>@endif</td>
                        <td class="font-mono text-xs">{{ $payment->submitted_trx_id ?? '—' }}</td>
                        <td class="text-slate-500 dark:text-slate-400">{{ $payment->created_at->translatedFormat('d M, H:i') }}</td>
                        <td class="text-slate-500 dark:text-slate-400">{{ $payment->paid_at?->translatedFormat('d M, H:i') ?? '—' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-4 py-6 text-slate-500 dark:text-slate-400">{{ __('No payments yet.') }}</td></tr>
                @endforelse
            </tbody>
        </table>
    </x-card>
    <div class="mt-4">{{ $payments->links() }}</div>
</x-layouts.app>
