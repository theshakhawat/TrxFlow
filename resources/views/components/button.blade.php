@props(['variant' => 'primary'])

<button {{ $attributes->class([
    'inline-flex items-center justify-center rounded-lg px-4 py-2 text-sm font-medium disabled:opacity-50',
    'bg-brand-600 text-white hover:bg-brand-700 dark:bg-brand-500 dark:hover:bg-brand-600' => $variant === 'primary',
    'bg-white text-slate-700 ring-1 ring-slate-300 hover:bg-slate-50 dark:bg-slate-800 dark:text-slate-200 dark:ring-slate-700 dark:hover:bg-slate-700' => $variant === 'secondary',
    'bg-red-600 text-white hover:bg-red-700' => $variant === 'danger',
]) }}>{{ $slot }}</button>
