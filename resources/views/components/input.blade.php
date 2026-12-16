@props(['label' => null, 'name', 'type' => 'text', 'value' => '', 'required' => false, 'placeholder' => ''])

<div>
    @if ($label)
        <label for="{{ $name }}" class="block text-sm font-medium text-slate-700 mb-1">
            {{ $label }} @if($required)<span class="text-red-500">*</span>@endif
        </label>
    @endif
    <input
        id="{{ $name }}"
        name="{{ $name }}"
        type="{{ $type }}"
        value="{{ old($name, $value) }}"
        placeholder="{{ $placeholder }}"
        {{ $required ? 'required' : '' }}
        {{ $attributes->merge(['class' => 'w-full px-3 py-2 text-sm border rounded-lg focus:outline-none focus:ring-2 ' . ($errors->has($name) ? 'border-red-400 focus:ring-red-500' : 'border-slate-300 focus:ring-teal-500 focus:border-teal-500')]) }}
    >
    @error($name)
        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
    @enderror
</div>