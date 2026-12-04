@props(['label', 'name', 'type' => 'text', 'value' => null, 'bantuan' => null])
<label class="block">
    <span class="text-sm font-medium text-stone-700">{{ $label }}</span>
    @if ($type === 'textarea')
        <textarea name="{{ $name }}" rows="3" {{ $attributes->merge(['class' => 'mt-1 w-full rounded-xl border border-stone-200 bg-white px-4 py-3 text-base focus:border-rose-400 focus:ring-2 focus:ring-rose-200 focus:outline-none']) }}>{{ old($name, $value) }}</textarea>
    @else
        <input type="{{ $type }}" name="{{ $name }}" value="{{ old($name, $value) }}" {{ $attributes->merge(['class' => 'mt-1 w-full rounded-xl border border-stone-200 bg-white px-4 py-3 text-base focus:border-rose-400 focus:ring-2 focus:ring-rose-200 focus:outline-none']) }}>
    @endif
    @if ($bantuan)
        <span class="mt-1 block text-xs text-stone-500">{{ $bantuan }}</span>
    @endif
</label>
