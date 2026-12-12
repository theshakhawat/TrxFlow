<x-layouts.guest :title="__('Log in')">
    <h1 class="mb-6 text-xl font-semibold">{{ __('Merchant login') }}</h1>
    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf
        <x-input :label="__('Email')" name="email" type="email" required autofocus />
        <x-input :label="__('Password')" name="password" type="password" required />
        <label class="flex items-center gap-2 text-sm text-slate-600 dark:text-slate-300">
            <input type="checkbox" name="remember" class="rounded"> {{ __('Remember me') }}
        </label>
        <x-button class="w-full">{{ __('Log in') }}</x-button>
    </form>
    <p class="mt-6 text-center text-sm text-slate-500 dark:text-slate-400">{{ __('No account yet?') }} <a href="{{ route('register') }}" class="font-medium text-brand-600 dark:text-brand-400">{{ __('Sign up') }}</a></p>
</x-layouts.guest>
