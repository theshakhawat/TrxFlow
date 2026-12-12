<x-layouts.app :title="__('Webhook Logs')">
    <x-card class="overflow-x-auto p-0!">
        <table class="w-full text-left text-sm">
            <thead class="bg-slate-50 text-slate-500 dark:bg-slate-800/60 dark:text-slate-400"><tr><th class="px-4 py-2">{{ __('Time') }}</th><th>{{ __('Order') }}</th><th>{{ __('Attempt') }}</th><th>{{ __('Result') }}</th><th>{{ __('Response') }}</th><th></th></tr></thead>
            <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                @forelse ($deliveries as $delivery)
                    <tr class="align-top">
                        <td class="px-4 py-2 whitespace-nowrap text-slate-500 dark:text-slate-400">{{ $delivery->created_at->translatedFormat('d M, H:i:s') }}</td>
                        <td class="py-2"><a href="{{ route('payments.show', $delivery->payment) }}" class="text-brand-700 dark:text-brand-300">{{ $delivery->payment->order_id }}</a></td>
                        <td class="py-2">#{{ $delivery->attempt }}</td>
                        <td class="py-2"><x-status-badge :status="$delivery->wasSuccessful() ? 'delivered' : 'failed'" /></td>
                        <td class="max-w-xs py-2 text-xs text-slate-600 dark:text-slate-300">
                            <span class="font-medium">{{ $delivery->response_status ?? __('No response') }}</span>
                            <span class="block truncate">{{ $delivery->error ?? $delivery->response_body }}</span>
                        </td>
                        <td class="py-2 pr-4 text-right">
                            <form method="POST" action="{{ route('developers.webhooks.resend', $delivery) }}">@csrf
                                <x-button variant="secondary">{{ __('Resend') }}</x-button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-4 py-6 text-slate-500 dark:text-slate-400">{{ __('No webhooks have been sent yet.') }}</td></tr>
                @endforelse
            </tbody>
        </table>
    </x-card>
    <div class="mt-4">{{ $deliveries->links() }}</div>
</x-layouts.app>
