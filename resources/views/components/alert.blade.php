@props(['type' => 'info'])

@php
    $styles = [
        'success' => 'bg-emerald-50 border-emerald-200 text-emerald-800',
        'error'   => 'bg-red-50 border-red-200 text-red-800',
        'info'    => 'bg-sky-50 border-sky-200 text-sky-800',
    ];
    $class = $styles[$type] ?? $styles['info'];
@endphp

<div {{ $attributes->merge(['class' => "p-4 rounded-lg border text-sm $class"]) }}>
    {{ $slot }}
</div>