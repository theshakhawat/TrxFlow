@props(['title' => null])

@php
    $navigation = [
        ['route' => 'dashboard', 'label' => __('Overview'), 'match' => 'dashboard'],
        ['route' => 'payments.index', 'label' => __('Payments'), 'match' => 'payments.*'],
        ['route' => 'sms.index', 'label' => __('SMS Logs'), 'match' => 'sms.*'],
        ['route' => 'devices.index', 'label' => __('Devices'), 'match' => 'devices.*'],
        ['route' => 'wallets.index', 'label' => __('Wallets'), 'match' => 'wallets.*'],
        ['route' => 'developers.keys', 'label' => __('API Keys'), 'match' => 'developers.keys'],
        ['route' => 'developers.webhooks', 'label' => __('Webhook Logs'), 'match' => 'developers.webhooks*'],
    ];
@endphp

<x-layouts.base :title="$title">
    <div class="flex min-h-screen">
        <aside class="hidden w-60 shrink-0 flex-col border-r border-slate-200 bg-white md:flex dark:border-slate-800 dark:bg-slate-900">
            <a href="{{ route('dashboard') }}" class="px-6 py-5 text-xl font-semibold text-brand-700 dark:text-brand-300">Trx<span class="text-slate-900 dark:text-white">Flow</span></a>
            <nav class="flex-1 space-y-1 px-3">
                @foreach ($navigation as $item)
                    <a href="{{ route($item['route']) }}" @class([
                        'block rounded-lg px-3 py-2 text-sm font-medium',
                        'bg-brand-50 text-brand-700 dark:bg-brand-900/40 dark:text-brand-300' => request()->routeIs($item['match']),
                        'text-slate-600 hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-slate-800' => ! request()->routeIs($item['match']),
                    ])>{{ $item['label'] }}</a>
                @endforeach
                <a href="{{ route('docs') }}" class="block rounded-lg px-3 py-2 text-sm font-medium text-slate-600 hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-slate-800">{{ __('Developer Docs') }} ↗</a>
            </nav>
            <div class="space-y-3 border-t border-slate-200 p-4 text-sm dark:border-slate-800">
                <x-preferences />
                <div>
                    <p class="font-medium">{{ auth()->user()->merchant->name }}</p>
                    <p class="text-slate-500 dark:text-slate-400">{{ __(':plan plan', ['plan' => auth()->user()->merchant->plan->name]) }}</p>
                    <form method="POST" action="{{ route('logout') }}" class="mt-2">
                        @csrf
                        <button class="text-slate-500 hover:text-slate-800 dark:text-slate-400 dark:hover:text-white">{{ __('Log out') }}</button>
                    </form>
                </div>
            </div>
        </aside>

        <div class="min-w-0 flex-1">
            <div class="border-b border-slate-200 bg-white md:hidden dark:border-slate-800 dark:bg-slate-900">
                <div class="flex items-center justify-between px-4 pt-3">
                    <a href="{{ route('dashboard') }}" class="font-semibold text-brand-700 dark:text-brand-300">TrxFlow</a>
                    <x-preferences />
                </div>
                <nav class="flex gap-3 overflow-x-auto px-4 py-3 text-sm">
                    @foreach ($navigation as $item)
                        <a href="{{ route($item['route']) }}" class="whitespace-nowrap {{ request()->routeIs($item['match']) ? 'font-semibold text-brand-700 dark:text-brand-300' : 'text-slate-600 dark:text-slate-300' }}">{{ $item['label'] }}</a>
                    @endforeach
                </nav>
            </div>

            <main class="mx-auto max-w-6xl px-4 py-8 sm:px-8">
                @if ($title)
                    <h1 class="mb-6 text-2xl font-semibold">{{ $title }}</h1>
                @endif

                @if (session('status'))
                    <div class="mb-6 rounded-lg bg-emerald-50 px-4 py-3 text-sm text-emerald-800 ring-1 ring-emerald-200 dark:bg-emerald-950/40 dark:text-emerald-300 dark:ring-emerald-900">{{ session('status') }}</div>
                @endif

                @if ($errors->any())
                    <div class="mb-6 rounded-lg bg-red-50 px-4 py-3 text-sm text-red-800 ring-1 ring-red-200 dark:bg-red-950/40 dark:text-red-300 dark:ring-red-900">
                        @foreach ($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                {{ $slot }}
            </main>
        </div>
    </div>
</x-layouts.base>
