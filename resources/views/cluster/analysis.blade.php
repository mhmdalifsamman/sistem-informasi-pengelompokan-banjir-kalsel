        @extends('layouts.app')

        @section('title', 'Grafik Analisis | BPBD')

        @section('content')

            <style>
                /* ==========================================================
                                                                                                                                                                                                                                            BPBD PROVINSI KALIMANTAN SELATAN
                                                                                                                                                                                                                                            CSS-only refresh. Blade data, markup, and Chart.js preserved.
                                                                                                                                                                                                                                            ========================================================== */

                .analysis-page {
                    --bpbd-orange: #C45B20;
                    --bpbd-orange-dark: #79340F;
                    --bpbd-orange-deep: #5E280D;
                    --bpbd-orange-soft: #FFF1E6;
                    --bpbd-orange-pale: #FFFAF5;
                    --bpbd-ink: #292D32;
                    --bpbd-muted: #78818B;
                    --bpbd-border: #EADFD6;
                    --bpbd-surface: #FFFFFF;
                    --bpbd-page: #F7F8FA;
                    --bpbd-shadow: 0 8px 24px rgba(66, 42, 25, .055);
                    --bpbd-shadow-hover: 0 16px 34px rgba(66, 42, 25, .11);
                    color: var(--bpbd-ink);
                    width: 100%;
                }

                .analysis-page *,
                .analysis-page *::before,
                .analysis-page *::after {
                    box-sizing: border-box;
                }

                /* HERO */
                .analysis-hero {
                    position: relative;
                    isolation: isolate;
                    overflow: hidden;
                    padding: clamp(24px, 3vw, 38px);
                    margin-bottom: 24px;
                    border: 1px solid rgba(255, 255, 255, .12);
                    border-radius: 22px;
                    color: #fff;
                    background:
                        radial-gradient(circle at 88% 12%, rgba(255, 205, 155, .24), transparent 29%),
                        radial-gradient(circle at 5% 100%, rgba(255, 255, 255, .08), transparent 32%),
                        linear-gradient(118deg, #642A0C 0%, #913D12 48%, #D96B27 100%);
                    box-shadow: 0 14px 32px rgba(105, 48, 17, .18);
                }

                .analysis-hero::after {
                    content: "";
                    position: absolute;
                    z-index: -1;
                    width: 230px;
                    height: 230px;
                    right: -76px;
                    bottom: -145px;
                    border: 1px solid rgba(255, 255, 255, .15);
                    border-radius: 50%;
                    box-shadow: 0 0 0 24px rgba(255, 255, 255, .035), 0 0 0 50px rgba(255, 255, 255, .025);
                    pointer-events: none;
                }

                .analysis-hero h2 {
                    margin: 14px 0 8px;
                    color: #fff;
                    font-size: clamp(23px, 2.4vw, 31px);
                    font-weight: 800;
                    letter-spacing: -.7px;
                    line-height: 1.2;
                }

                .analysis-hero p {
                    max-width: 680px;
                    margin: 0;
                    color: rgba(255, 244, 235, .88);
                    font-size: 13px;
                    line-height: 1.7;
                }

                .analysis-label {
                    display: inline-flex;
                    align-items: center;
                    gap: 8px;
                    padding: 7px 13px;
                    border: 1px solid rgba(255, 255, 255, .24);
                    border-radius: 999px;
                    background: rgba(255, 255, 255, .13);
                    color: #fff8f1;
                    font-size: 10px;
                    font-weight: 800;
                    letter-spacing: 1.1px;
                    backdrop-filter: blur(8px);
                }

                .analysis-label i {
                    color: #FFD19E;
                    font-size: 13px;
                }

                /* STAT CARDS */
                .analysis-page .row.g-3.mb-4>.col-md-4>.analysis-stat {
                    position: relative;
                    isolation: isolate;
                    height: 100%;
                    min-height: 178px;
                    overflow: hidden;
                    padding: 23px;
                    border: 1px solid var(--bpbd-border);
                    border-top: 4px solid #D96B27;
                    border-radius: 17px;
                    background: linear-gradient(145deg, #fff 55%, #FFFAF5 100%);
                    box-shadow: var(--bpbd-shadow);
                    transition: transform .25s ease, box-shadow .25s ease, border-color .25s ease;
                }

                .analysis-page .row.g-3.mb-4>.col-md-4>.analysis-stat::after {
                    content: "";
                    position: absolute;
                    z-index: -1;
                    right: -32px;
                    bottom: -48px;
                    width: 125px;
                    height: 125px;
                    border-radius: 50%;
                    background: rgba(196, 91, 32, .055);
                }

                .analysis-page .row.g-3.mb-4>.col-md-4>.analysis-stat:hover {
                    transform: translateY(-5px);
                    border-color: #E5C3AA;
                    box-shadow: var(--bpbd-shadow-hover);
                }

                .analysis-stat-icon {
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    width: 47px;
                    height: 47px;
                    margin-bottom: 17px;
                    border: 1px solid #F4DCCB;
                    border-radius: 14px;
                    background: #FFF0E4;
                    color: var(--bpbd-orange);
                    font-size: 21px;
                    box-shadow: 0 5px 13px rgba(196, 91, 32, .09);
                    transition: transform .25s ease;
                }

                .analysis-stat:hover .analysis-stat-icon {
                    transform: translateY(-2px) rotate(-4deg);
                }

                .analysis-stat small {
                    display: block;
                    color: var(--bpbd-muted);
                    font-size: 11px;
                    font-weight: 650;
                    letter-spacing: .15px;
                    line-height: 1.5;
                }

                .analysis-stat h3 {
                    margin: 4px 0 5px;
                    color: var(--bpbd-ink);
                    font-size: clamp(27px, 2.4vw, 34px);
                    font-weight: 800;
                    letter-spacing: -1px;
                    line-height: 1.1;
                    font-variant-numeric: tabular-nums;
                }

                /* CONTENT PANELS */
                .analysis-panel {
                    height: 100%;
                    overflow: hidden;
                    border: 1px solid var(--bpbd-border);
                    border-radius: 18px;
                    background: var(--bpbd-surface);
                    box-shadow: var(--bpbd-shadow);
                    transition: box-shadow .25s ease, transform .25s ease;
                }

                .analysis-panel:hover {
                    box-shadow: 0 12px 30px rgba(66, 42, 25, .085);
                }

                .analysis-panel-header {
                    display: flex;
                    align-items: center;
                    gap: 13px;
                    padding: 17px 21px;
                    border-bottom: 1px solid #F0E7E0;
                    background: linear-gradient(100deg, #FFFAF6 0%, #FFFFFF 78%);
                }

                .analysis-panel-icon {
                    display: flex;
                    flex: 0 0 42px;
                    align-items: center;
                    justify-content: center;
                    width: 42px;
                    height: 42px;
                    border-radius: 13px;
                    background: linear-gradient(145deg, #E9823C, #A94713);
                    color: #fff;
                    font-size: 18px;
                    box-shadow: 0 5px 12px rgba(185, 79, 24, .18);
                }

                .analysis-panel-header h5 {
                    margin: 0;
                    color: var(--bpbd-ink);
                    font-size: 14px;
                    font-weight: 800;
                    letter-spacing: -.2px;
                }

                .analysis-panel-header p {
                    margin: 4px 0 0;
                    color: var(--bpbd-muted);
                    font-size: 11px;
                    line-height: 1.5;
                }

                .analysis-panel-body {
                    padding: 21px;
                }

                /* CHART */
                .analysis-chart {
                    position: relative;
                    width: 100%;
                    height: 390px;
                    padding: 15px;
                    border: 1px solid #EFE4DC;
                    border-radius: 14px;
                    background: linear-gradient(180deg, #FFFCF9 0%, #FFFFFF 100%);
                }

                .analysis-chart canvas {
                    max-width: 100%;
                }

                /* CLUSTER DETAILS */
                .cluster-info {
                    display: flex;
                    align-items: center;
                    gap: 13px;
                    min-height: 76px;
                    margin-bottom: 11px;
                    padding: 16px 17px;
                    border: 1px solid var(--bpbd-border);
                    border-left: 3px solid #E6D4C6;
                    border-radius: 13px;
                    background: #FFFCFA;
                    transition: transform .2s ease, background .2s ease, border-color .2s ease;
                }

                .cluster-info:last-child {
                    margin-bottom: 0;
                }

                .cluster-info:hover {
                    transform: translateX(3px);
                    border-left-color: var(--bpbd-orange);
                    background: #FFF5ED;
                }

                .cluster-dot {
                    flex: 0 0 12px;
                    width: 12px;
                    height: 12px;
                    border-radius: 50%;
                    box-shadow: 0 0 0 4px rgba(196, 91, 32, .07);
                }

                .cluster-info strong {
                    color: var(--bpbd-ink);
                    font-size: 13px;
                    font-weight: 800;
                }

                .cluster-info p {
                    margin: 4px 0 0;
                    color: var(--bpbd-muted);
                    font-size: 12px;
                    line-height: 1.6;
                }

                /* READING GUIDE */
                .analysis-note {
                    padding: 17px 18px;
                    border: 1px solid #F0DCCB;
                    border-left: 4px solid var(--bpbd-orange);
                    border-radius: 13px;
                    background: linear-gradient(110deg, #FFF7F0 0%, #FFFCF9 100%);
                    color: #72503B;
                    font-size: 13px;
                    line-height: 1.75;
                    transition: background .2s ease, border-color .2s ease;
                }

                .analysis-note:hover {
                    border-color: #E7BE9F;
                    background: #FFF1E6;
                }

                .analysis-note i {
                    margin-right: 6px;
                    color: var(--bpbd-orange);
                    font-size: 14px;
                }

                .analysis-note strong {
                    color: var(--bpbd-orange-dark);
                    font-size: 13px;
                    font-weight: 800;
                }

                .analysis-note p {
                    margin-top: 8px;
                    margin-bottom: 0;
                    color: #795B49;
                    font-size: 12px;
                    line-height: 1.75;
                }

                /* FOOTER */
                .analysis-page>.text-center.text-muted {
                    color: #9299A1 !important;
                    font-size: 10px !important;
                    letter-spacing: .1px;
                }

                /* RESPONSIVE */
                @media (max-width: 991.98px) {
                    .analysis-chart {
                        height: 340px;
                    }
                }

                @media (max-width: 767.98px) {
                    .analysis-hero {
                        padding: 23px 21px;
                        margin-bottom: 19px;
                        border-radius: 17px;
                    }

                    .analysis-hero h2 {
                        font-size: 23px;
                    }

                    .analysis-page .row.g-3.mb-4>.col-md-4>.analysis-stat {
                        min-height: 155px;
                        padding: 18px;
                    }

                    .analysis-stat-icon {
                        width: 42px;
                        height: 42px;
                        margin-bottom: 13px;
                        border-radius: 12px;
                    }

                    .analysis-stat h3 {
                        font-size: 27px;
                    }

                    .analysis-panel {
                        border-radius: 15px;
                    }

                    .analysis-panel-header {
                        padding: 15px;
                        gap: 11px;
                    }

                    .analysis-panel-body {
                        padding: 15px;
                    }

                    .analysis-chart {
                        height: 300px;
                        padding: 8px;
                    }

                    .cluster-info {
                        min-height: 0;
                        padding: 14px;
                    }

                    .analysis-note {
                        padding: 15px;
                    }
                }

                /* ==========================================================
                           FINAL LAYOUT POLISH — spacing, readability, responsive charts
                           Tidak mengubah data Blade maupun proses Chart.js.
                           ========================================================== */
                .analysis-page {
                    padding-left: clamp(14px, 1.5vw, 24px);
                    padding-right: clamp(14px, 1.5vw, 24px);
                }

                .analysis-page .analysis-panel {
                    margin-bottom: 22px;
                }

                .analysis-page .analysis-panel-body {
                    padding: clamp(16px, 1.6vw, 24px);
                }

                .analysis-page .form-label {
                    margin-bottom: 8px;
                    color: #5F5148;
                    font-size: 12px;
                    font-weight: 750;
                }

                .analysis-page .form-select {
                    min-height: 44px;
                    border-color: #E8D9CE;
                    border-radius: 10px;
                    font-size: 12px;
                    box-shadow: none;
                }

                .analysis-page .form-select:focus {
                    border-color: #C45B20;
                    box-shadow: 0 0 0 3px rgba(196, 91, 32, .12);
                }

                .analysis-page .btn-warning {
                    min-height: 44px;
                    border: 0;
                    border-radius: 10px;
                    background: linear-gradient(110deg, #E9823C, #C45B20);
                    color: #fff;
                    font-size: 12px;
                    font-weight: 800;
                    box-shadow: 0 5px 12px rgba(196, 91, 32, .16);
                }

                .analysis-page .btn-warning:hover {
                    background: linear-gradient(110deg, #D96B27, #A94713);
                    color: #fff;
                    transform: translateY(-1px);
                }

                .analysis-page .analysis-chart {
                    height: 340px;
                    padding: 16px 18px 13px;
                    border-color: #E9DED6;
                    box-shadow: inset 0 1px 0 rgba(255, 255, 255, .9);
                }

                .analysis-page .analysis-chart canvas {
                    display: block;
                    width: 100% !important;
                    height: 100% !important;
                }

                .analysis-page .analysis-panel-body>div>h5 {
                    color: #34383D;
                    font-size: 14px;
                    line-height: 1.45;
                }

                .analysis-page .analysis-panel-body>div>p {
                    margin-bottom: 12px;
                    font-size: 11px;
                    line-height: 1.6;
                }

                .analysis-page .alert {
                    border-radius: 12px;
                    background: #FFFAF5;
                    color: #6D5849;
                    line-height: 1.7;
                }

                @media (max-width: 991.98px) {
                    .analysis-page .analysis-chart {
                        height: 320px;
                    }
                }

                @media (max-width: 767.98px) {
                    .analysis-page {
                        padding-left: 10px;
                        padding-right: 10px;
                    }

                    .analysis-page .analysis-panel {
                        margin-bottom: 16px;
                    }

                    .analysis-page .analysis-panel-body {
                        padding: 14px;
                    }

                    .analysis-page .analysis-chart {
                        height: 285px;
                        padding: 9px 7px 8px;
                    }

                    .analysis-page .analysis-panel-header h5 {
                        font-size: 13px;
                    }

                    .analysis-page .analysis-panel-header p {
                        font-size: 10px;
                    }

                    .analysis-page .row.g-3.mb-4 {
                        row-gap: 12px !important;
                    }
                }

                @media (prefers-reduced-motion: reduce) {

                    .analysis-page *,
                    .analysis-page *::before,
                    .analysis-page *::after {
                        scroll-behavior: auto !important;
                        transition-duration: .01ms !important;
                        animation-duration: .01ms !important;
                        animation-iteration-count: 1 !important;
                    }
                }


                /* ==========================================================
                                                                                                                                                                                                                                            STAT CARDS — ENHANCED VISUAL HIERARCHY
                                                                                                                                                                                                                                            ========================================================== */
                .analysis-page .row.g-3.mb-4>.col-md-4>.analysis-stat {
                    display: grid;
                    grid-template-columns: 58px minmax(0, 1fr);
                    grid-template-rows: auto auto auto;
                    align-content: center;
                    align-items: center;
                    column-gap: 16px;
                    row-gap: 3px;
                    min-height: 174px;
                    padding: 25px 26px;
                    border-top-width: 4px;
                    background:
                        radial-gradient(circle at 100% 100%, rgba(232, 130, 60, .075), transparent 34%),
                        linear-gradient(145deg, #FFFFFF 0%, #FFFAF6 100%);
                }

                .analysis-page .row.g-3.mb-4>.col-md-4>.analysis-stat .analysis-stat-icon {
                    grid-column: 1;
                    grid-row: 1 / span 3;
                    width: 58px;
                    height: 58px;
                    margin: 0;
                    border: 0;
                    border-radius: 17px;
                    background: linear-gradient(145deg, #FFF0E3 0%, #F9DCC6 100%);
                    color: #A94713;
                    font-size: 24px;
                    box-shadow:
                        inset 0 1px 0 rgba(255, 255, 255, .9),
                        0 7px 16px rgba(185, 79, 24, .12);
                }

                .analysis-page .row.g-3.mb-4>.col-md-4>.analysis-stat>small:first-of-type {
                    grid-column: 2;
                    grid-row: 1;
                    align-self: end;
                    color: #8A7465;
                    font-size: 11px;
                    font-weight: 750;
                    letter-spacing: .55px;
                    text-transform: uppercase;
                }

                .analysis-page .row.g-3.mb-4>.col-md-4>.analysis-stat h3 {
                    grid-column: 2;
                    grid-row: 2;
                    align-self: center;
                    margin: 1px 0 2px;
                    color: #292D32;
                    font-size: clamp(32px, 3vw, 39px);
                    font-weight: 850;
                    letter-spacing: -1.4px;
                    line-height: 1.08;
                }

                .analysis-page .row.g-3.mb-4>.col-md-4>.analysis-stat>small:last-of-type {
                    grid-column: 2;
                    grid-row: 3;
                    align-self: start;
                    color: #78818B;
                    font-size: 11px;
                    font-weight: 550;
                    line-height: 1.5;
                }

                .analysis-page .row.g-3.mb-4>.col-md-4>.analysis-stat:hover .analysis-stat-icon {
                    transform: translateY(-2px) rotate(-4deg) scale(1.04);
                    box-shadow: 0 9px 19px rgba(185, 79, 24, .17);
                }

                @media (max-width: 767.98px) {
                    .analysis-page .row.g-3.mb-4>.col-md-4>.analysis-stat {
                        grid-template-columns: 48px minmax(0, 1fr);
                        min-height: 142px;
                        column-gap: 12px;
                        padding: 18px;
                    }

                    .analysis-page .row.g-3.mb-4>.col-md-4>.analysis-stat .analysis-stat-icon {
                        width: 48px;
                        height: 48px;
                        border-radius: 14px;
                        font-size: 21px;
                    }

                    .analysis-page .row.g-3.mb-4>.col-md-4>.analysis-stat h3 {
                        font-size: 30px;
                    }
                }



                /* ==========================================================
                                                                                                                                                                                                                                            STAT CARDS — DECORATIVE BOTTOM INDICATOR
                                                                                                                                                                                                                                            A visual accent only; it does not represent a data percentage.
                                                                                                                                                                                                                                            ========================================================== */
                .analysis-page .row.g-3.mb-4>.col-md-4>.analysis-stat {
                    padding-bottom: 34px;
                    background-image:
                        linear-gradient(90deg, #B94F18 0 75%, transparent 75%),
                        linear-gradient(90deg, #EAD2C0, #EAD2C0),
                        radial-gradient(circle at 100% 100%, rgba(232, 130, 60, .075), transparent 34%),
                        linear-gradient(145deg, #FFFFFF 0%, #FFFAF6 100%);
                    background-repeat: no-repeat;
                    background-size:
                        calc((100% - 52px) * .72) 6px,
                        calc(100% - 52px) 6px,
                        auto,
                        auto;
                    background-position:
                        26px calc(100% - 10px),
                        26px calc(100% - 10px),
                        center,
                        center;
                }

                .analysis-page .row.g-3.mb-4>.col-md-4:nth-child(2)>.analysis-stat {
                    background-size:
                        calc((100% - 52px) * .60) 6px,
                        calc(100% - 52px) 6px,
                        auto,
                        auto;
                }

                .analysis-page .row.g-3.mb-4>.col-md-4:nth-child(3)>.analysis-stat {
                    background-size:
                        calc((100% - 52px) * .60) 6px,
                        calc(100% - 52px) 6px,
                        auto,
                        auto;
                }

                @media (max-width: 767.98px) {
                    .analysis-page .row.g-3.mb-4>.col-md-4>.analysis-stat {
                        padding-bottom: 31px;
                        background-position:
                            18px calc(100% - 9px),
                            18px calc(100% - 9px),
                            center,
                            center;
                        background-size:
                            calc((100% - 36px) * .72) 5px,
                            calc(100% - 36px) 5px,
                            auto,
                            auto;
                    }

                    .analysis-page .row.g-3.mb-4>.col-md-4:nth-child(2)>.analysis-stat,
                    .analysis-page .row.g-3.mb-4>.col-md-4:nth-child(3)>.analysis-stat {
                        background-size:
                            calc((100% - 36px) * .60) 5px,
                            calc(100% - 36px) 5px,
                            auto,
                            auto;
                    }
                }

                /* FINAL POLISH: filter, process information, and chart spacing */
                .analysis-page .analysis-hero p.mt-2 {
                    display: inline-block;
                    max-width: 100%;
                    margin-top: 14px !important;
                    padding: 9px 13px;
                    border: 1px solid rgba(255, 255, 255, .22);
                    border-radius: 10px;
                    background: rgba(255, 255, 255, .10);
                    color: #FFF7F0;
                    font-size: 11px;
                    font-weight: 600;
                    line-height: 1.6;
                    overflow-wrap: anywhere;
                }

                .analysis-page .analysis-panel-body,
                .analysis-page .analysis-panel-header,
                .analysis-page .row,
                .analysis-page [class*="col-"] {
                    min-width: 0;
                }

                .analysis-page form.row {
                    --bs-gutter-y: 14px;
                }

                .analysis-page form.row>[class*="col-"] {
                    min-width: 0;
                }

                .analysis-page .form-select {
                    width: 100%;
                    max-width: 100%;
                    min-width: 0;
                    overflow: hidden;
                    text-overflow: ellipsis;
                    white-space: nowrap;
                }

                .analysis-page .analysis-stat {
                    min-width: 0;
                }

                .analysis-page .analysis-stat small:last-of-type {
                    overflow-wrap: anywhere;
                }

                .analysis-page .analysis-chart {
                    min-width: 0;
                    height: 330px;
                }

                .analysis-page .analysis-panel-body>div>h5 {
                    overflow-wrap: anywhere;
                }

                @media (max-width: 767.98px) {
                    .analysis-page .analysis-hero p.mt-2 {
                        display: block;
                        font-size: 10px;
                    }

                    .analysis-page .analysis-chart {
                        height: 285px;
                    }
                }
            </style>

            <div class="container-fluid py-3 analysis-page">

                {{-- HERO --}}
                <div class="analysis-hero">
                    <div class="analysis-label">
                        <i class="bi bi-graph-up-arrow"></i>
                        ANALISIS DATA BPBD
                    </div>

                    <h2>Visualisasi Proses K-Means</h2>

                    <p>
                        Pantau perkembangan nilai centroid dan perubahan
                        setiap cluster selama proses iterasi.
                    </p>

                    {{-- INFORMASI PROSES YANG DIPILIH --}}
                    @if ($prosesTerpilih)
                        <p class="mt-2">
                            Versi {{ $prosesTerpilih->versi }}
                            — {{ $prosesTerpilih->nama_proses }}
                            @if ($tahunTerpilih)
                                | Tahun {{ $tahunTerpilih }}
                            @endif
                        </p>
                    @endif
                </div>


                {{-- FILTER DATASET, VERSI PROSES, DAN TAHUN --}}
                <div class="analysis-panel mb-4">
                    <div class="analysis-panel-body">
                        <form method="GET" action="{{ url()->current() }}" class="row g-3 align-items-end">
                            <div class="col-md-4">
                                <label for="jenis_dataset" class="form-label fw-semibold">Jenis Dataset</label>
                                <select name="jenis_dataset" id="jenis_dataset" class="form-select"
                                    onchange="this.form.proses_id.value=''; this.form.tahun_id.value=''; this.form.submit()">
                                    <option value="DIBI" {{ ($jenisDataset ?? 'DIBI') === 'DIBI' ? 'selected' : '' }}>DIBI
                                        - Kabupaten/Kota</option>
                                    <option value="ROB" {{ ($jenisDataset ?? 'DIBI') === 'ROB' ? 'selected' : '' }}>ROB -
                                        Kelurahan Kota Banjarmasin</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label for="proses_id" class="form-label fw-semibold">Versi Proses K-Means</label>
                                <select name="proses_id" id="proses_id" class="form-select" onchange="this.form.submit()">
                                    @forelse($prosesList as $proses)
                                        <option value="{{ $proses->id }}" title="{{ $proses->nama_proses }}"
                                            {{ $prosesTerpilih && $prosesTerpilih->id == $proses->id ? 'selected' : '' }}>
                                            V{{ $proses->versi }} —
                                            {{ \Illuminate\Support\Str::limit($proses->nama_proses, 46) }}
                                        </option>
                                    @empty
                                        <option value="">Belum ada proses berhasil</option>
                                    @endforelse
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label for="tahun_id" class="form-label fw-semibold">Tahun Data</label>
                                <select name="tahun_id" id="tahun_id" class="form-select" onchange="this.form.submit()">
                                    @forelse($tahunList as $tahun)
                                        <option value="{{ $tahun }}"
                                            {{ (int) $tahunTerpilih === (int) $tahun ? 'selected' : '' }}>
                                            {{ $tahun }}</option>
                                    @empty
                                        <option value="">-</option>
                                    @endforelse
                                </select>
                            </div>
                            <div class="col-md-2">
                                <button type="submit" class="btn btn-warning w-100">Tampilkan</button>
                            </div>
                        </form>
                    </div>
                </div>

                {{-- STATISTIK --}}
                <div class="row g-3 mb-4">
                    <div class="col-md-4">
                        <div class="analysis-stat">
                            <div class="analysis-stat-icon"><i class="bi bi-arrow-repeat"></i></div>
                            <small>Total Iterasi</small>
                            <h3>{{ $iterations->count() }}</h3>
                            <small>Jumlah iterasi pada proses K-Means</small>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="analysis-stat">
                            <div class="analysis-stat-icon"><i class="bi bi-layers"></i></div>
                            <small>Jumlah Cluster</small>
                            <h3>3</h3>
                            <small>Cluster tinggi, sedang, dan rendah</small>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="analysis-stat">
                            <div class="analysis-stat-icon"><i class="bi bi-bar-chart-line"></i></div>
                            <small>Variabel Analisis</small>
                            <h3>{{ count($namaVariabel ?? []) }}</h3>
                            <small>{{ ($jenisDataset ?? 'DIBI') === 'ROB' ? 'Tinggi genangan air dan durasi genangan' : 'Penduduk terdampak/mengungsi, rumah terendam, dan rumah rusak berat' }}</small>
                        </div>
                    </div>
                </div>

                {{-- GRAFIK CENTROID DINAMIS --}}
                <div class="analysis-panel mb-4">
                    <div class="analysis-panel-header">
                        <div class="analysis-panel-icon"><i class="bi bi-graph-up"></i></div>
                        <div>
                            <h5>Grafik Perubahan Centroid Setiap Variabel</h5>
                            <p>Perkembangan nilai centroid setiap cluster pada masing-masing iterasi.</p>
                        </div>
                    </div>
                    <div class="analysis-panel-body">
                        @forelse(($namaVariabel ?? []) as $key => $nama)
                            <div class="{{ !$loop->last ? 'mb-4' : '' }}">
                                <h5 class="fw-bold mb-2">{{ $loop->iteration }}. Perubahan Centroid {{ $nama }}
                                </h5>
                                <p class="text-muted small">Perkembangan nilai centroid variabel {{ strtolower($nama) }}
                                    setelah normalisasi.</p>
                                <div class="analysis-chart">
                                    <canvas id="chart-{{ $key }}" data-chart-key="{{ $key }}"
                                        data-chart-name="{{ $nama }}"></canvas>
                                </div>
                            </div>
                        @empty
                            <p class="text-muted mb-0">Variabel analisis belum tersedia untuk pilihan ini.</p>
                        @endforelse
                    </div>
                </div>

                {{-- INTERPRETASI OTOMATIS --}}
                <div class="analysis-panel mb-4">
                    <div class="analysis-panel-header">
                        <div class="analysis-panel-icon"><i class="bi bi-lightbulb"></i></div>
                        <div>
                            <h5>Interpretasi Hasil Centroid</h5>
                            <p>Interpretasi berdasarkan nilai centroid pada iterasi terakhir.</p>
                        </div>
                    </div>
                    <div class="analysis-panel-body">
                        @if (!empty($interpretasi))
                            @if (!empty($interpretasi['keseluruhan']))
                                <div class="mb-4">
                                    <h5 class="fw-bold mb-3">Klasifikasi Tingkat Dampak Banjir Keseluruhan</h5>
                                    <p class="text-muted mb-3">
                                        Klasifikasi merupakan hasil pengelompokan K-Means dengan mempertimbangkan
                                        {{ count($namaVariabel ?? []) }} variabel pada dataset
                                        {{ $jenisDataset ?? 'DIBI' }}.
                                    </p>
                                    <div class="row g-3">
                                        @foreach ($interpretasi['keseluruhan'] as $item)
                                            <div class="col-lg-4">
                                                <div class="analysis-note h-100">
                                                    <strong>{{ $item['cluster'] }}</strong>
                                                    <h5 class="fw-bold mt-2 mb-2">{{ $item['klasifikasi'] }}</h5>
                                                    <p class="mb-0 text-muted">
                                                        @if ($item['cluster'] === 'Cluster 1')
                                                            Kelompok dengan tingkat dampak banjir tinggi berdasarkan hasil
                                                            pengelompokan K-Means.
                                                        @elseif ($item['cluster'] === 'Cluster 2')
                                                            Kelompok dengan tingkat dampak banjir sedang berdasarkan hasil
                                                            pengelompokan K-Means.
                                                        @else
                                                            Kelompok dengan tingkat dampak banjir rendah berdasarkan hasil
                                                            pengelompokan K-Means.
                                                        @endif
                                                    </p>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endif

                            @if (!empty($interpretasi['variabel']))
                                <div class="mt-4">
                                    <h5 class="fw-bold mb-3">Analisis Pendukung Setiap Variabel</h5>
                                    <p class="text-muted mb-3">Perbandingan nilai centroid pada masing-masing variabel untuk
                                        mendukung interpretasi tingkat dampak.</p>
                                    <div class="row g-3">
                                        @foreach ($interpretasi['variabel'] as $item)
                                            @if ($item)
                                                <div class="col-lg-{{ count($namaVariabel ?? []) === 2 ? '6' : '4' }}">
                                                    <div class="analysis-note h-100">
                                                        <strong>{{ $item['nama'] }}</strong>
                                                        @if ($item['ada_perbedaan'] ?? false)
                                                            <p class="mt-2 mb-2">{{ $item['keterangan'] }}</p>
                                                            @foreach ($item['peringkat'] as $peringkat)
                                                                <p class="{{ $loop->last ? 'mb-0' : 'mb-2' }}">
                                                                    <strong>
                                                                        @if ($loop->first)
                                                                            Nilai centroid tertinggi:
                                                                        @elseif ($loop->last)
                                                                            Nilai centroid terendah:
                                                                        @else
                                                                            Peringkat berikutnya:
                                                                        @endif
                                                                    </strong>
                                                                    {{ $peringkat }}
                                                                </p>
                                                            @endforeach
                                                        @else
                                                            <p class="mt-2 mb-0">
                                                                {{ $item['keterangan'] ?? 'Data centroid belum dapat dibandingkan.' }}
                                                            </p>
                                                            @if (($item['keterangan'] ?? '') === 'Tidak terdapat perbedaan nilai centroid pada variabel ini')
                                                                @foreach ($item['nilai'] ?? [] as $cluster => $nilai)
                                                                    <p class="mb-1 mt-2">Cluster {{ $cluster }}:
                                                                        <strong>{{ number_format((float) $nilai, 6, ',', '.') }}</strong>
                                                                    </p>
                                                                @endforeach
                                                            @endif
                                                        @endif
                                                    </div>
                                                </div>
                                            @endif
                                        @endforeach
                                    </div>
                                </div>
                            @endif

                            <div class="alert alert-light border mt-3 mb-0">
                                <small><i class="bi bi-info-circle me-1"></i>
                                    Nilai centroid merupakan hasil normalisasi antara 0 sampai 1. Interpretasi menunjukkan
                                    klasifikasi berdasarkan hasil pengelompokan K-Means, sedangkan peringkat setiap variabel
                                    menjadi informasi pendukung.
                                </small>
                            </div>
                        @else
                            <p class="text-muted mb-0">Data interpretasi belum tersedia untuk pilihan proses dan tahun ini.
                            </p>
                        @endif
                    </div>
                </div>

                {{-- INFORMASI ANALISIS --}}
                <div class="row g-3 mb-4">
                    <div class="col-lg-6">
                        <div class="analysis-panel">
                            <div class="analysis-panel-header">
                                <div class="analysis-panel-icon"><i class="bi bi-shield-exclamation"></i></div>
                                <div>
                                    <h5>Keterangan Cluster</h5>
                                    <p>Klasifikasi wilayah berdasarkan tingkat dampak kejadian banjir.</p>
                                </div>
                            </div>
                            <div class="analysis-panel-body">
                                <div class="cluster-info"><span class="cluster-dot" style="background:#EF4444"></span>
                                    <div><strong>Cluster 1 - Dampak Tinggi</strong>
                                        <p>Kelompok wilayah dengan karakteristik dampak banjir tertinggi berdasarkan
                                            variabel pada dataset yang dipilih.</p>
                                    </div>
                                </div>
                                <div class="cluster-info"><span class="cluster-dot" style="background:#F59E0B"></span>
                                    <div><strong>Cluster 2 - Dampak Sedang</strong>
                                        <p>Kelompok wilayah dengan karakteristik dampak banjir menengah berdasarkan variabel
                                            pada dataset yang dipilih.</p>
                                    </div>
                                </div>
                                <div class="cluster-info"><span class="cluster-dot" style="background:#16a34a"></span>
                                    <div><strong>Cluster 3 - Dampak Rendah</strong>
                                        <p>Kelompok wilayah dengan karakteristik dampak banjir terendah berdasarkan variabel
                                            pada dataset yang dipilih.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="analysis-panel">
                            <div class="analysis-panel-header">
                                <div class="analysis-panel-icon"><i class="bi bi-info-circle"></i></div>
                                <div>
                                    <h5>Panduan Membaca Grafik</h5>
                                    <p>Informasi mengenai hasil visualisasi K-Means.</p>
                                </div>
                            </div>
                            <div class="analysis-panel-body">
                                <div class="analysis-note mb-3">
                                    <i class="bi bi-lightbulb"></i><strong>Interpretasi Centroid</strong>
                                    <p class="mb-0 mt-2">Nilai centroid menunjukkan rata-rata karakteristik setiap cluster
                                        berdasarkan {{ count($namaVariabel ?? []) }} variabel yang digunakan pada dataset
                                        {{ $jenisDataset ?? 'DIBI' }}. Nilai centroid telah melalui proses normalisasi
                                        dengan rentang 0 sampai 1.</p>
                                </div>
                                <div class="analysis-note">
                                    <i class="bi bi-arrow-left-right"></i><strong>Perubahan Iterasi</strong>
                                    <p class="mb-0 mt-2">Grafik garis menunjukkan perubahan nilai centroid pada setiap
                                        cluster dari iterasi pertama hingga iterasi terakhir. Perubahan tersebut
                                        menggambarkan pembaruan centroid sampai algoritma K-Means mencapai kondisi
                                        konvergen.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="text-center text-muted small py-2">
                    <i class="bi bi-shield-check me-1" style="color:#B94F18"></i>
                    Sistem Informasi Pengelompokan Dampak Banjir
                    - Provinsi Kalimantan Selatan
                </div>

            </div>

        @endsection


        @push('scripts')
            <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    const labels = @json($iterations);
                    const grafik = @json($grafik ?? []);

                    const warnaCluster = {
                        1: '#EF4444',
                        2: '#F59E0B',
                        3: '#16A34A'
                    };

                    const namaCluster = {
                        1: 'Cluster 1 - Dampak Tinggi',
                        2: 'Cluster 2 - Dampak Sedang',
                        3: 'Cluster 3 - Dampak Rendah'
                    };

                    function buatGrafik(canvas, dataVariabel, namaVariabel) {
                        if (!canvas) return;

                        const datasets = [1, 2, 3].map(function(cluster) {
                            return {
                                label: namaCluster[cluster],
                                data: dataVariabel?.[cluster] || dataVariabel?.[String(cluster)] || [],
                                borderColor: warnaCluster[cluster],
                                backgroundColor: warnaCluster[cluster],
                                pointBackgroundColor: warnaCluster[cluster],
                                pointBorderColor: '#FFFFFF',
                                pointBorderWidth: 2,
                                pointRadius: 4,
                                pointHoverRadius: 7,
                                borderWidth: 2.5,
                                tension: 0.3,
                                fill: false,
                                spanGaps: false
                            };
                        });

                        new Chart(canvas, {
                            type: 'line',
                            data: {
                                labels: labels,
                                datasets: datasets
                            },
                            options: {
                                responsive: true,
                                maintainAspectRatio: false,
                                interaction: {
                                    intersect: false,
                                    mode: 'index'
                                },
                                plugins: {
                                    legend: {
                                        display: true,
                                        position: 'top',
                                        labels: {
                                            usePointStyle: true,
                                            pointStyle: 'circle',
                                            padding: 18,
                                            color: '#4B5563',
                                            font: {
                                                size: 11,
                                                weight: '600'
                                            }
                                        }
                                    },
                                    tooltip: {
                                        backgroundColor: '#71300F',
                                        padding: 12,
                                        cornerRadius: 9
                                    }
                                },
                                scales: {
                                    x: {
                                        title: {
                                            display: true,
                                            text: 'Iterasi',
                                            color: '#718096',
                                            font: {
                                                weight: 'bold'
                                            }
                                        },
                                        grid: {
                                            display: false
                                        },
                                        ticks: {
                                            color: '#718096'
                                        }
                                    },
                                    y: {
                                        min: 0,
                                        max: 1,
                                        title: {
                                            display: true,
                                            text: namaVariabel + ' (Normalisasi)',
                                            color: '#718096',
                                            font: {
                                                weight: 'bold'
                                            }
                                        },
                                        grid: {
                                            color: '#F0E7E0'
                                        },
                                        ticks: {
                                            color: '#718096',
                                            stepSize: 0.1
                                        }
                                    }
                                }
                            }
                        });
                    }

                    document.querySelectorAll('canvas[data-chart-key]').forEach(function(canvas) {
                        const key = canvas.dataset.chartKey;
                        buatGrafik(canvas, grafik[key] || {}, canvas.dataset.chartName || key);
                    });
                });
            </script>
        @endpush
