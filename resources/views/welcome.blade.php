@extends('layouts.app')

@section('title', 'BPBD Kota Banjarmasin')

@section('content')
    <section class="grid items-center gap-10 py-8 lg:grid-cols-2 lg:py-16">
        <div>
            <p class="mb-3 text-sm font-semibold tracking-wide text-blue-600">SISTEM INFORMASI BPBD</p>
            <h1 class="max-w-xl text-4xl font-bold tracking-tight text-slate-900 sm:text-5xl">Pemetaan wilayah banjir yang
                mudah dipahami.</h1>
            <p class="mt-5 max-w-xl text-lg leading-8 text-slate-500">Analisis data kejadian banjir Kota Banjarmasin dengan
                pengelompokan K-Means untuk membantu penentuan prioritas mitigasi.</p>
            <div class="mt-8 flex flex-wrap gap-3"><a href="{{ route('dashboard') }}"
                    class="inline-flex min-h-12 items-center rounded-xl bg-blue-600 px-5 font-semibold text-white shadow-lg shadow-blue-600/20 transition hover:-translate-y-0.5 hover:bg-blue-700">Buka
                    dashboard</a><a href="{{ route('wilayah.index') }}"
                    class="inline-flex min-h-12 items-center rounded-xl bg-white px-5 font-semibold text-slate-700 ring-1 ring-inset ring-slate-200 transition hover:bg-slate-50">Lihat
                    data wilayah</a></div>
        </div>
        <div class="glass-card relative overflow-hidden p-8 sm:p-10">
            <div class="absolute -right-16 -top-16 size-48 rounded-full bg-blue-100 blur-2xl"></div>
            <div class="relative grid grid-cols-3 gap-3 text-center">
                <div class="rounded-2xl bg-rose-50 p-4"><span class="mx-auto block size-3 rounded-full bg-rose-500"></span>
                    <p class="mt-3 text-sm font-semibold text-rose-700">Tinggi</p>
                </div>
                <div class="rounded-2xl bg-amber-50 p-4"><span
                        class="mx-auto block size-3 rounded-full bg-amber-500"></span>
                    <p class="mt-3 text-sm font-semibold text-amber-700">Sedang</p>
                </div>
                <div class="rounded-2xl bg-emerald-50 p-4"><span
                        class="mx-auto block size-3 rounded-full bg-emerald-500"></span>
                    <p class="mt-3 text-sm font-semibold text-emerald-700">Rendah</p>
                </div>
            </div>
            <div class="relative mt-7 rounded-2xl border border-slate-100 bg-white/70 p-5">
                <p class="text-sm font-semibold text-slate-700">Analisis berbasis data</p>
                <p class="mt-2 text-sm leading-6 text-slate-500">Memudahkan pemantauan sebaran dampak banjir dan tindak
                    lanjut yang tepat sasaran.</p>
            </div>
        </div>
    </section>
@endsection
