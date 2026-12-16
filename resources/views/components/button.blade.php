@props(['variant' => 'primary', 'type' => 'button'])

@php
    $styles = [
        'primary' => 'bg-teal-600 hover:bg-teal-700 text-white focus:ring-teal-500',
        'secondary' => 'bg-white hover:bg-slate-50 text-slate-700 border border-slate-300 focus:ring-slate-400',
        'danger' => 'bg-red-600 hover:bg-red-700 text-white focus:ring-red-500',
    ];
    $class = $styles[$variant] ?? $styles['primary'];
@endphp

<button type="{{ $type }}" {{ $attributes->merge(['class' => "inline-flex items-center justify-center px-4 py-2 text-sm font-medium rounded-lg transition focus:outline-none focus:ring-2 focus:ring-offset-1 $class"]) }}>
    {{ $slot }}
</button>