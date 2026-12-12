<x-layouts.app :title="__('Payment').' · '.$payment->order_id">
    @php($muted = 'text-slate-500 dark:text-slate-400')
    <div class="grid gap-6 lg:grid-cols-3">
        <x-card :title="__('Details')" class="lg:col-span-1">
            <dl class="space-y-2 text-sm">
                <div class="flex justify-between"><dt class="{{ $muted }}">{{ __('Status') }}</dt><dd><x-status-badge :status="$payment->isExpired() ? 'expired' : $payment->status" /></dd></div>
                <div class="flex justify-between"><dt class="{{ $muted }}">{{ __('Amount') }}</dt><dd class="font-semibold">৳{{ number_format($payment->amount, 2) }}</dd></div>
                <div class="flex justify-between gap-2"><dt class="{{ $muted }}">{{ __('Payment ID') }}</dt><dd class="truncate font-mono text-xs">{{ $payment->uuid }}</dd></div>
                <div class="flex justify-between"><dt class="{{ $muted }}">{{ __('Submitted TrxID') }}</dt><dd class="font-mono">{{ $payment->submitted_trx_id ?? '—' }}</dd></div>
                <div class="flex justify-between"><dt class="{{ $muted }}">{{ __('Failed attempts') }}</dt><dd>{{ $payment->failed_attempts }}</dd></div>
                <div class="flex justify-between"><dt class="{{ $muted }}">{{ __('Created') }}</dt><dd>{{ $payment->created_at->translatedFormat('d M Y, H:i') }}</dd></div>
                <div class="flex justify-between"><dt class="{{ $muted }}">{{ __('Expires') }}</dt><dd>{{ $payment->expires_at->translatedFormat('d M Y, H:i') }}</dd></div>
                <div class="flex justify-between"><dt class="{{ $muted }}">{{ __('Paid') }}</dt><dd>{{ $payment->paid_at?->translatedFormat('d M Y, H:i') ?? '—' }}</dd></div>
                @if ($payment->approver)
                    <div class="flex justify-between"><dt class="{{ $muted }}">{{ __('Approved by') }}</dt><dd>{{ $payment->approver->name }}</dd></div>
                    <div><dt class="{{ $muted }}">{{ __('Note') }}</dt><dd>{{ $payment->approval_note }}</dd></div>
                @endif
                <div class="break-all pt-2 text-xs {{ $muted }}">Webhook: {{ $payment->webhook_url }}</div>
            </dl>
        </x-card>

        <div class="space-y-6 lg:col-span-2">
            @if ($payment->smsMessage)
                <x-card :title="__('Matched SMS')">
                    <p class="text-sm">{{ $payment->smsMessage->raw_message }}</p>
                </x-card>
            @endif

            @unless ($payment->isPaid())
                <x-card :title="__('Manual approval')">
                    <p class="mb-4 text-sm {{ $muted }}">{{ __('If the SMS format changed or the customer entered a wrong TrxID, pick the correct SMS here and approve. Without an SMS you can approve by writing a reason.') }}</p>
                    <form method="POST" action="{{ route('payments.approve', $payment) }}" class="space-y-3" onsubmit="return confirm(@js(__('Approve this payment and notify the merchant webhook?')))">
                        @csrf
                        <div class="max-h-72 divide-y divide-slate-100 overflow-y-auto rounded-lg ring-1 ring-slate-200 dark:divide-slate-800 dark:ring-slate-700">
                            @forelse ($candidateSms as $sms)
                                <label class="flex cursor-pointer gap-3 p-3 text-sm hover:bg-slate-50 dark:hover:bg-slate-800">
                                    <input type="radio" name="sms_message_id" value="{{ $sms->id }}" class="mt-1">
                                    <span>
                                        <span class="font-medium">{{ $sms->amount ? '৳'.number_format($sms->amount, 2) : __('Unparsed') }}</span>
                                        <span class="font-mono text-xs {{ $muted }}">{{ $sms->trx_id }}</span>
                                        <span class="text-xs {{ $muted }}">· {{ $sms->received_at->translatedFormat('d M, H:i') }}</span>
                                        <span class="block text-xs text-slate-600 dark:text-slate-300">{{ $sms->raw_message }}</span>
                                    </span>
                                </label>
                            @empty
                                <p class="p-3 text-sm {{ $muted }}">{{ __('No unused SMS in the last 24 hours.') }}</p>
                            @endforelse
                        </div>
                        <x-input :label="__('Note')" name="note" :placeholder="__('e.g. Customer sent from another number')" />
                        <x-button>{{ __('Approve payment') }}</x-button>
                    </form>
                </x-card>
            @endunless

            <x-card :title="__('Webhook deliveries')">
                <table class="w-full text-left text-sm">
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                        @forelse ($payment->webhookDeliveries as $delivery)
                            <tr>
                                <td class="py-2">#{{ $delivery->attempt }}</td>
                                <td><x-status-badge :status="$delivery->wasSuccessful() ? 'delivered' : 'failed'" /></td>
                                <td>{{ $delivery->response_status ?? $delivery->error }}</td>
                                <td class="text-right {{ $muted }}">{{ $delivery->created_at->translatedFormat('d M, H:i:s') }}</td>
                            </tr>
                        @empty
                            <tr><td class="py-2 {{ $muted }}">{{ __('No deliveries yet.') }}</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </x-card>
        </div>
    </div>
</x-layouts.app>
