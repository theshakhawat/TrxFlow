<x-layouts.base>
    <header class="mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-4 px-6 py-5">
        <span class="text-xl font-semibold text-brand-700 dark:text-brand-300">Trx<span class="text-slate-900 dark:text-white">Flow</span></span>
        <nav class="flex flex-wrap items-center gap-5 text-sm">
            <a href="{{ route('docs') }}" class="text-slate-600 dark:text-slate-300">{{ __('Docs') }}</a>
            <a href="{{ route('download') }}" class="text-slate-600 dark:text-slate-300">{{ __('Download App') }}</a>
            <x-preferences />
            @auth
                <a href="{{ route('dashboard') }}" class="rounded-lg bg-brand-600 px-4 py-2 font-medium text-white">{{ __('Dashboard') }}</a>
            @else
                <a href="{{ route('login') }}" class="text-slate-600 dark:text-slate-300">{{ __('Log in') }}</a>
                <a href="{{ route('register') }}" class="rounded-lg bg-brand-600 px-4 py-2 font-medium text-white">{{ __('Get started') }}</a>
            @endauth
        </nav>
    </header>

    <section class="mx-auto max-w-4xl px-6 py-20 text-center">
        <h1 class="text-4xl font-semibold leading-tight sm:text-5xl">
            {{ __('Turn your personal bKash, Nagad & Rocket into an') }}
            <span class="text-brand-600 dark:text-brand-400">{{ __('automated payment gateway') }}</span>
        </h1>
        <p class="mx-auto mt-6 max-w-2xl text-lg text-slate-600 dark:text-slate-300">{{ __('No merchant account needed. The TrxFlow Android app reads payment SMS, and our API instantly verifies the customer\'s TrxID and sends a webhook to your website.') }}</p>
        <div class="mt-8 flex justify-center gap-3">
            <a href="{{ route('register') }}" class="rounded-lg bg-brand-600 px-6 py-3 font-medium text-white">{{ __('Start free trial') }}</a>
            <a href="{{ route('docs') }}" class="rounded-lg px-6 py-3 font-medium ring-1 ring-slate-300 dark:ring-slate-700">{{ __('API Docs') }}</a>
        </div>
    </section>

    <section class="mx-auto grid max-w-6xl gap-6 px-6 pb-16 sm:grid-cols-3">
        @foreach ([
            [__('1. Add your wallet'), __('Enter your personal wallet numbers in the dashboard and pair your phone with a QR code.')],
            [__('2. Create a checkout'), __('One API call from your site — the customer gets a clean hosted checkout page.')],
            [__('3. Automatic verification'), __('When the customer submits the TrxID, it is matched against the SMS and a signed webhook goes to your server.')],
        ] as [$heading, $text])
            <x-card>
                <h3 class="font-semibold">{{ $heading }}</h3>
                <p class="mt-2 text-sm text-slate-600 dark:text-slate-300">{{ $text }}</p>
            </x-card>
        @endforeach
    </section>

    <section class="mx-auto max-w-6xl px-6 pb-24">
        <h2 class="mb-8 text-center text-2xl font-semibold">{{ __('Pricing') }}</h2>
        <div class="grid gap-6 sm:grid-cols-3">
            @foreach ($plans as $plan)
                <x-card class="text-center">
                    <h3 class="text-lg font-semibold">{{ $plan->name }}</h3>
                    <p class="mt-2 text-3xl font-semibold">৳{{ number_format($plan->price) }}<span class="text-sm font-normal text-slate-500 dark:text-slate-400">/{{ __('month') }}</span></p>
                    <ul class="mt-4 space-y-1 text-sm text-slate-600 dark:text-slate-300">
                        <li>{{ $plan->monthly_trx_limit ? __(':count transactions / month', ['count' => number_format($plan->monthly_trx_limit)]) : __('Unlimited transactions') }}</li>
                        <li>{{ trans_choice(':count connected device|:count connected devices', $plan->max_devices) }}</li>
                        <li>bKash · Nagad · Rocket</li>
                    </ul>
                    <a href="{{ route('register') }}" class="mt-6 inline-block rounded-lg bg-brand-600 px-5 py-2 text-sm font-medium text-white">{{ __('Choose :plan', ['plan' => $plan->name]) }}</a>
                </x-card>
            @endforeach
        </div>
    </section>
</x-layouts.base>
