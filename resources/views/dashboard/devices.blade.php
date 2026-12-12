<x-layouts.app :title="__('Devices')">
    <div class="grid gap-6 lg:grid-cols-3">
        <x-card :title="__('Pair a new phone')">
            @if ($pairingQrSvg)
                <div class="flex flex-col items-center text-center">
                    <div class="rounded-xl bg-white p-2 ring-1 ring-slate-200">{!! $pairingQrSvg !!}</div>
                    <p class="mt-3 text-sm text-slate-600 dark:text-slate-300">{{ __('Open the TrxFlow app and scan this QR code. It expires in :minutes minutes.', ['minutes' => config('trxflow.pairing_token_ttl_minutes')]) }}</p>
                    <details class="mt-3 w-full text-left text-xs">
                        <summary class="cursor-pointer text-slate-500 dark:text-slate-400">{{ __('Trouble scanning? Manual code') }}</summary>
                        <code class="mt-2 block break-all rounded bg-slate-100 p-2 dark:bg-slate-800">{{ $pairingPayload }}</code>
                        <button type="button" data-copy="{{ $pairingPayload }}" data-copied="{{ __('Copied ✓') }}" class="mt-1 text-brand-600 dark:text-brand-400">{{ __('Copy') }}</button>
                    </details>
                </div>
            @else
                <ol class="mb-4 list-decimal space-y-1 pl-5 text-sm text-slate-600 dark:text-slate-300">
                    <li><a href="{{ route('download') }}" class="text-brand-600 dark:text-brand-400">{{ __('Download and install the TrxFlow APK.') }}</a></li>
                    <li>{{ __('Allow SMS, notification and battery optimization permissions.') }}</li>
                    <li>{{ __('Generate a QR code below and scan it with the app.') }}</li>
                </ol>
                <form method="POST" action="{{ route('devices.pairing') }}">
                    @csrf
                    <x-button class="w-full" :disabled="! $canPair">{{ __('Generate pairing QR') }}</x-button>
                </form>
            @endif
            <p class="mt-4 text-xs text-slate-500 dark:text-slate-400">{{ __('Plan limit: :used / :max devices', ['used' => $merchant->activeDeviceCount(), 'max' => $merchant->plan->max_devices]) }}</p>
        </x-card>

        <x-card :title="__('Connected devices')" class="lg:col-span-2">
            <div data-auto-refresh="30"></div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="text-slate-500 dark:text-slate-400"><tr><th class="py-2">{{ __('Device') }}</th><th>{{ __('Status') }}</th><th>{{ __('Last seen') }}</th><th>{{ __('Battery') }}</th><th>{{ __('App') }}</th><th></th></tr></thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                        @forelse ($devices as $device)
                            <tr>
                                <td class="py-2 font-medium">{{ $device->name }}</td>
                                <td><x-status-badge :status="$device->isRevoked() ? 'revoked' : ($device->isOnline() ? 'online' : 'offline')" /></td>
                                <td class="text-slate-500 dark:text-slate-400">{{ $device->last_seen_at?->diffForHumans() ?? '—' }}</td>
                                <td>{{ $device->battery_level !== null ? $device->battery_level.'%' : '—' }}</td>
                                <td class="text-slate-500 dark:text-slate-400">{{ $device->app_version ?? '—' }}</td>
                                <td class="py-2 text-right">
                                    @unless ($device->isRevoked())
                                        <form method="POST" action="{{ route('devices.destroy', $device) }}" onsubmit="return confirm(@js(__('Revoke this device? The app will stop syncing.')))">@csrf @method('DELETE')
                                            <x-button variant="danger">{{ __('Revoke') }}</x-button>
                                        </form>
                                    @endunless
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="py-4 text-slate-500 dark:text-slate-400">{{ __('No devices yet.') }}</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </x-card>
    </div>
</x-layouts.app>
