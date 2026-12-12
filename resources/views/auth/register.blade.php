<x-layouts.guest :title="__('Sign up')">
    <h1 class="mb-6 text-xl font-semibold">{{ __('Create your TrxFlow account') }}</h1>
    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf
        <x-input :label="__('Your name')" name="name" required autofocus />
        <x-input :label="__('Business name')" name="business_name" required />
        <x-input :label="__('Email')" name="email" type="email" required />
        <x-input :label="__('Password')" name="password" type="password" required />
        <x-input :label="__('Confirm password')" name="password_confirmation" type="password" required />

        <fieldset>
            <legend class="text-sm font-medium text-slate-700 dark:text-slate-200">{{ __('Plan') }}</legend>
            <div class="mt-2 space-y-2">
                @foreach ($plans as $plan)
                    <label class="flex cursor-pointer items-center justify-between rounded-lg px-3 py-2 ring-1 ring-slate-300 has-checked:ring-2 has-checked:ring-brand-500 dark:ring-slate-700">
                        <span class="flex items-center gap-2">
                            <input type="radio" name="plan_id" value="{{ $plan->id }}" @checked(old('plan_id', $loop->first ? $plan->id : null) == $plan->id)>
                            <span class="font-medium">{{ $plan->name }}</span>
                            <span class="text-xs text-slate-500 dark:text-slate-400">
                                {{ $plan->monthly_trx_limit ? __(':count trx', ['count' => number_format($plan->monthly_trx_limit)]) : __('Unlimited trx') }} · {{ trans_choice(':count device|:count devices', $plan->max_devices) }}
                            </span>
                        </span>
                        <span class="text-sm">{{ __('৳:price/mo', ['price' => number_format($plan->price)]) }}</span>
                    </label>
                @endforeach
            </div>
            @error('plan_id') <span class="text-xs text-red-600 dark:text-red-400">{{ $message }}</span> @enderror
        </fieldset>

        <x-button class="w-full">{{ __('Create account') }}</x-button>
    </form>
    <p class="mt-6 text-center text-sm text-slate-500 dark:text-slate-400">{{ __('Already have an account?') }} <a href="{{ route('login') }}" class="font-medium text-brand-600 dark:text-brand-400">{{ __('Log in') }}</a></p>
</x-layouts.guest>
