<x-layouts.app :title="__('API Keys')">
    <x-card class="max-w-3xl space-y-6">
        <div>
            <p class="text-sm font-medium text-slate-700 dark:text-slate-200">{{ __('API Key (public)') }}</p>
            <div class="mt-1 flex items-center gap-2">
                <code class="flex-1 rounded-lg bg-slate-100 px-3 py-2 font-mono text-sm dark:bg-slate-800">{{ $merchant->api_key }}</code>
                <x-button variant="secondary" type="button" data-copy="{{ $merchant->api_key }}" data-copied="{{ __('Copied ✓') }}">{{ __('Copy') }}</x-button>
            </div>
        </div>

        <div>
            <p class="text-sm font-medium text-slate-700 dark:text-slate-200">{{ __('Secret Key') }}</p>
            @if ($newSecret)
                <div class="mt-1 rounded-lg bg-amber-50 p-3 ring-1 ring-amber-200 dark:bg-amber-950/40 dark:ring-amber-900">
                    <p class="mb-2 text-sm text-amber-800 dark:text-amber-300">{{ __('The new secret key is shown only now — store it safely. The old key no longer works.') }}</p>
                    <div class="flex items-center gap-2">
                        <code class="flex-1 break-all rounded bg-white px-3 py-2 font-mono text-sm dark:bg-slate-900">{{ $newSecret }}</code>
                        <x-button variant="secondary" type="button" data-copy="{{ $newSecret }}" data-copied="{{ __('Copied ✓') }}">{{ __('Copy') }}</x-button>
                    </div>
                </div>
            @else
                <code class="mt-1 block rounded-lg bg-slate-100 px-3 py-2 font-mono text-sm dark:bg-slate-800">tf_sk_••••••••••••••••••••</code>
            @endif
            <p class="mt-2 text-xs text-slate-500 dark:text-slate-400">{{ __('Use the secret key to sign API requests and verify webhook signatures. Never put it in browser or frontend code.') }}</p>
        </div>

        @if (auth()->user()->isOwner())
            <form method="POST" action="{{ route('developers.secret') }}" onsubmit="return confirm(@js(__('Regenerate secret? Existing integrations will stop working until updated.')))">
                @csrf
                <x-button variant="danger">{{ __('Regenerate secret key') }}</x-button>
            </form>
        @endif

        <p class="text-sm"><a href="{{ route('docs') }}" class="text-brand-600 dark:text-brand-400">{{ __('Read the integration guide →') }}</a></p>
    </x-card>
</x-layouts.app>
