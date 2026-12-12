@props(['title' => null])

<section {{ $attributes->class(['rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200 dark:bg-slate-900 dark:ring-slate-800']) }}>
    @if ($title)
        <h2 class="mb-4 text-base font-semibold">{{ $title }}</h2>
    @endif
    {{ $slot }}
</section>
