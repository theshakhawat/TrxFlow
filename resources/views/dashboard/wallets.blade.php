<x-layouts.app :title="__('Wallets')">
    <div class="grid gap-6 lg:grid-cols-3">
        <x-card :title="__('Add a wallet')">
            <form method="POST" action="{{ route('wallets.store') }}" class="space-y-4">
                @csrf
                <label class="block text-sm">
                    <span class="font-medium text-slate-700 dark:text-slate-200">{{ __('Gateway') }}</span>
                    <select name="gateway" class="form-field mt-1">
                        @foreach (\App\Enums\Gateway::cases() as $gateway)
                            <option value="{{ $gateway->value }}" @selected(old('gateway') === $gateway->value)>{{ $gateway->label() }}</option>
                        @endforeach
                    </select>
                </label>
                <x-input :label="__('Personal wallet number')" name="number" placeholder="01XXXXXXXXX" required />
                <x-input :label="__('Label (optional)')" name="label" placeholder="Main bKash" />
                <x-button class="w-full">{{ __('Add wallet') }}</x-button>
            </form>
        </x-card>

        <x-card :title="__('Your wallets')" class="lg:col-span-2">
            <p class="mb-4 text-sm text-slate-500 dark:text-slate-400">{{ __('Active wallet numbers are shown on the customer checkout page. Keep the TrxFlow app running on the phone that holds these SIMs.') }}</p>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="text-slate-500 dark:text-slate-400"><tr><th class="py-2">{{ __('Gateway') }}</th><th>{{ __('Number') }}</th><th>{{ __('Label') }}</th><th>{{ __('Status') }}</th><th></th></tr></thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                        @forelse ($wallets as $wallet)
                            <tr>
                                <td class="py-2 font-medium">{{ $wallet->gateway->label() }}</td>
                                <td class="font-mono">{{ $wallet->number }}</td>
                                <td>{{ $wallet->label }}</td>
                                <td><x-status-badge :status="$wallet->is_active ? 'active' : 'inactive'" /></td>
                                <td class="flex justify-end gap-2 py-2">
                                    <form method="POST" action="{{ route('wallets.update', $wallet) }}">@csrf @method('PATCH')
                                        <x-button variant="secondary">{{ $wallet->is_active ? __('Disable') : __('Enable') }}</x-button>
                                    </form>
                                    <form method="POST" action="{{ route('wallets.destroy', $wallet) }}" onsubmit="return confirm(@js(__('Delete this wallet?')))">@csrf @method('DELETE')
                                        <x-button variant="danger">{{ __('Delete') }}</x-button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="py-4 text-slate-500 dark:text-slate-400">{{ __('No wallets added yet.') }}</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </x-card>
    </div>
</x-layouts.app>
