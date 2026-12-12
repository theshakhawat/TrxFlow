@props(['label', 'name', 'type' => 'text'])

<label class="block text-sm">
    <span class="font-medium text-slate-700 dark:text-slate-200">{{ $label }}</span>
    <input type="{{ $type }}" name="{{ $name }}" @if ($type !== 'password') value="{{ old($name) }}" @endif
        {{ $attributes->class(['form-field mt-1']) }}>
    @error($name)
        <span class="mt-1 block text-xs text-red-600 dark:text-red-400">{{ $message }}</span>
    @enderror
</label>
