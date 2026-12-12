@props(['title' => null])

<x-layouts.base :title="$title">
    <div class="flex min-h-screen flex-col items-center justify-center px-4 py-10">
        <div class="mb-8 flex w-full max-w-md items-center justify-between">
            <a href="{{ route('home') }}" class="text-2xl font-semibold text-brand-700 dark:text-brand-300">Trx<span class="text-slate-900 dark:text-white">Flow</span></a>
            <x-preferences />
        </div>
        <div class="w-full max-w-md rounded-2xl bg-white p-8 shadow-sm ring-1 ring-slate-200 dark:bg-slate-900 dark:ring-slate-800">
            {{ $slot }}
        </div>
    </div>
</x-layouts.base>
