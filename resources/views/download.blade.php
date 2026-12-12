<x-layouts.base :title="__('Download App')">
    <div class="mx-auto max-w-2xl px-6 py-16">
        <div class="flex items-center justify-between">
            <a href="{{ route('home') }}" class="text-xl font-semibold text-brand-700 dark:text-brand-300">Trx<span class="text-slate-900 dark:text-white">Flow</span></a>
            <x-preferences />
        </div>
        <h1 class="mt-8 text-3xl font-semibold">{{ __('TrxFlow Android app') }}</h1>
        <p class="mt-3 text-slate-600 dark:text-slate-300">{{ __('Because of Google Play\'s SMS policy, the app is downloaded directly from here.') }}</p>

        @if (file_exists(public_path('downloads/trxflow.apk')))
            <a href="{{ asset('downloads/trxflow.apk') }}" class="mt-6 inline-block rounded-lg bg-brand-600 px-6 py-3 font-medium text-white">{{ __('Download APK') }}</a>
        @else
            <p class="mt-6 rounded-lg bg-amber-50 p-4 text-sm text-amber-800 ring-1 ring-amber-200 dark:bg-amber-950/40 dark:text-amber-300 dark:ring-amber-900">{{ __('The APK is coming soon.') }}</p>
        @endif

        <h2 class="mt-12 text-xl font-semibold">{{ __('Install & setup') }}</h2>
        <ol class="mt-4 list-decimal space-y-3 pl-5 text-slate-700 dark:text-slate-200">
            <li>{{ __('Download and open the APK. If asked for "Install unknown apps" permission, tap Allow.') }}</li>
            <li>{{ __('Open the app and grant SMS and Notification permissions.') }}</li>
            <li>{{ __('Set TrxFlow to "Don\'t optimize / Unrestricted" in Battery optimization — otherwise the phone may stop the app.') }}</li>
            <li>{{ __('On Xiaomi/Oppo/Vivo/Realme phones enable Settings → Apps → TrxFlow → Autostart.') }}</li>
            <li>{{ __('Generate a QR code on the dashboard Devices page and scan it with the app.') }}</li>
            <li>{{ __('Keep the phone online and charged. The device will show as "Online" on the dashboard.') }}</li>
        </ol>
        <p class="mt-8 text-sm text-slate-500 dark:text-slate-400">{{ __('Privacy: the app only forwards SMS from bKash, NAGAD and 16216. Personal messages are never read or sent.') }}</p>
    </div>
</x-layouts.base>
