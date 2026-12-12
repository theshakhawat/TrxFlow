{{-- Language switch (server-side cookie) + theme switch (localStorage, see resources/js/app.js). --}}
<div {{ $attributes->class(['flex flex-wrap items-center gap-2 text-xs']) }}>
    <div class="inline-flex overflow-hidden rounded-lg ring-1 ring-slate-300 dark:ring-slate-700" role="group" aria-label="{{ __('Language') }}">
        @foreach (['en' => 'EN', 'bn' => 'বাংলা'] as $locale => $label)
            <form method="POST" action="{{ route('locale', $locale) }}">
                @csrf
                <button @class([
                    'px-2.5 py-1.5 font-medium',
                    'bg-brand-600 text-white' => app()->getLocale() === $locale,
                    'text-slate-600 hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-slate-800' => app()->getLocale() !== $locale,
                ]) aria-pressed="{{ app()->getLocale() === $locale ? 'true' : 'false' }}">{{ $label }}</button>
            </form>
        @endforeach
    </div>

    <div class="inline-flex overflow-hidden rounded-lg ring-1 ring-slate-300 dark:ring-slate-700" role="group" aria-label="{{ __('Theme') }}">
        @foreach (['light' => ['☀', __('Light')], 'dark' => ['☾', __('Dark')], 'system' => ['◐', __('System')]] as $theme => [$icon, $label])
            <button type="button" data-theme-option="{{ $theme }}" title="{{ $label }}"
                class="px-2.5 py-1.5 text-slate-600 hover:bg-slate-100 aria-pressed:bg-brand-600 aria-pressed:text-white dark:text-slate-300 dark:hover:bg-slate-800">
                <span aria-hidden="true">{{ $icon }}</span><span class="sr-only">{{ $label }}</span>
            </button>
        @endforeach
    </div>
</div>
