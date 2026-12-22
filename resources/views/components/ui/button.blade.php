@props([
    'variant' => 'primary',
    'size' => 'md',
    'type' => 'button',
])

@php
    $variants = [
        'primary' => 'bg-blue-600 text-white shadow-blue-600/20 hover:bg-blue-700 focus-visible:ring-blue-500',
        'secondary' => 'bg-white text-slate-700 ring-1 ring-inset ring-slate-200 hover:bg-slate-50 focus-visible:ring-slate-400',
        'danger' => 'bg-rose-600 text-white shadow-rose-600/20 hover:bg-rose-700 focus-visible:ring-rose-500',
        'success' => 'bg-emerald-600 text-white shadow-emerald-600/20 hover:bg-emerald-700 focus-visible:ring-emerald-500',
    ];
    $sizes = [
        'sm' => 'min-h-9 px-3 text-sm',
        'md' => 'min-h-11 px-4 text-sm',
        'lg' => 'min-h-12 px-5 text-base',
    ];
@endphp

<button type="{{ $type }}" {{ $attributes->merge(['class' => 'inline-flex items-center justify-center gap-2 rounded-xl font-semibold shadow-sm transition duration-200 ease-out hover:-translate-y-0.5 hover:shadow-md focus:outline-none focus-visible:ring-2 focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-60 ' . $variants[$variant] . ' ' . $sizes[$size]]) }}>
    {{ $slot }}
</button>
