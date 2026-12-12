<x-layouts.app :title="__('SMS Logs')">
    <form method="GET" class="mb-4 flex flex-wrap items-center gap-3 text-sm">
        <select name="status" class="form-field w-auto">
            <option value="">{{ __('All') }}</option>
            <option value="parsed" @selected(($filters['status'] ?? '') === 'parsed')>{{ __('Parsed') }}</option>
            <option value="failed" @selected(($filters['status'] ?? '') === 'failed')>{{ __('Parse failed') }}</option>
        </select>
        <input name="search" value="{{ $filters['search'] ?? '' }}" placeholder="{{ __('TrxID / number') }}" class="form-field w-auto">
        <x-button variant="secondary">{{ __('Filter') }}</x-button>
        <label class="ml-auto flex items-center gap-2 text-slate-500 dark:text-slate-400">
            <input type="checkbox" onchange="this.checked ? location.search += (location.search ? '&' : '?') + 'live=1' : location.href = location.href.replace(/[?&]live=1/, '')" @checked(request('live'))> {{ __('Live (15s)') }}
        </label>
        @if (request('live')) <div data-auto-refresh="15"></div> @endif
    </form>

    <x-card class="overflow-x-auto p-0!">
        <table class="w-full text-left text-sm">
            <thead class="bg-slate-50 text-slate-500 dark:bg-slate-800/60 dark:text-slate-400"><tr><th class="px-4 py-2">{{ __('Received') }}</th><th>{{ __('Gateway') }}</th><th>{{ __('Amount') }}</th><th>{{ __('From') }}</th><th>TrxID</th><th>{{ __('Status') }}</th><th>{{ __('Used') }}</th><th class="w-1/3">{{ __('Message') }}</th></tr></thead>
            <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                @forelse ($smsMessages as $sms)
                    <tr class="align-top">
                        <td class="px-4 py-2 whitespace-nowrap text-slate-500 dark:text-slate-400">{{ $sms->received_at->translatedFormat('d M, H:i') }}<br><span class="text-xs">{{ $sms->device?->name }}</span></td>
                        <td class="py-2">{{ $sms->gateway?->label() ?? $sms->sender }}</td>
                        <td class="py-2">{{ $sms->amount ? '৳'.number_format($sms->amount, 2) : '—' }}</td>
                        <td class="py-2 font-mono text-xs">{{ $sms->customer_number ?? '—' }}</td>
                        <td class="py-2 font-mono text-xs">{{ $sms->trx_id ?? '—' }}</td>
                        <td class="py-2"><x-status-badge :status="$sms->parse_status" /></td>
                        <td class="py-2">
                            @if ($sms->payment)
                                <a href="{{ route('payments.show', $sms->payment) }}" class="text-brand-600 dark:text-brand-400">{{ $sms->payment->order_id }}</a>
                            @else
                                <span class="text-slate-400 dark:text-slate-500">{{ __('No') }}</span>
                            @endif
                        </td>
                        <td class="py-2 pr-4 text-xs text-slate-600 dark:text-slate-300">{{ $sms->raw_message }}</td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="px-4 py-6 text-slate-500 dark:text-slate-400">{{ __('No SMS found.') }}</td></tr>
                @endforelse
            </tbody>
        </table>
    </x-card>
    <div class="mt-4">{{ $smsMessages->links() }}</div>
</x-layouts.app>
