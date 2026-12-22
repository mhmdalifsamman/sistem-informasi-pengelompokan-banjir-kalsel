@props(['cluster' => null])

@php
    $badges = [
        1 => ['label' => 'Tinggi', 'class' => 'bg-rose-50 text-rose-700 ring-rose-600/20', 'dot' => 'bg-rose-500'],
        2 => ['label' => 'Sedang', 'class' => 'bg-amber-50 text-amber-700 ring-amber-600/20', 'dot' => 'bg-amber-500'],
        3 => ['label' => 'Rendah', 'class' => 'bg-emerald-50 text-emerald-700 ring-emerald-600/20', 'dot' => 'bg-emerald-500'],
    ];
    $badge = $badges[$cluster] ?? ['label' => 'Belum diproses', 'class' => 'bg-slate-100 text-slate-600 ring-slate-500/20', 'dot' => 'bg-slate-400'];
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-semibold ring-1 ring-inset ' . $badge['class']]) }}>
    <span class="size-1.5 rounded-full {{ $badge['dot'] }}"></span>{{ $badge['label'] }}
</span>
