@props(['label', 'value', 'icon', 'tone' => 'blue', 'description' => null])

@php
    $tones = [
        'blue' => 'bg-blue-50 text-blue-600 ring-blue-100',
        'rose' => 'bg-rose-50 text-rose-600 ring-rose-100',
        'amber' => 'bg-amber-50 text-amber-600 ring-amber-100',
        'emerald' => 'bg-emerald-50 text-emerald-600 ring-emerald-100',
    ];
@endphp

<article class="glass-card group p-5 transition duration-200 hover:-translate-y-1 hover:shadow-lg sm:p-6">
    <div class="flex items-start justify-between gap-4">
        <div>
            <p class="text-sm font-medium text-slate-500">{{ $label }}</p>
            <p class="mt-2 text-3xl font-bold tracking-tight text-slate-900">{{ $value }}</p>
            @if($description)<p class="mt-2 text-sm text-slate-500">{{ $description }}</p>@endif
        </div>
        <div class="grid size-12 shrink-0 place-items-center rounded-2xl ring-1 {{ $tones[$tone] }}">
            <x-dynamic-component :component="$icon" class="size-6" />
        </div>
    </div>
</article>
