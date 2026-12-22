@extends('layouts.app')
@section('title', 'Peta Persebaran')

@push('styles')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
        integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="">
    <style>
        /* Semua style diberi prefix .pt supaya tidak bentrok dengan app.css */
        .pt {
            --pt-ink: #0f172a;
            --pt-muted: #64748b;
            --pt-line: #e2e8f0;
            --pt-soft: #f1f5f9;
            --pt-blue: #1d4ed8;
            --pt-map-h: clamp(30rem, calc(100vh - 14rem), 52rem);
        }

        .pt.pt-printing {
            --pt-map-h: 130mm;
        }

        /* ---------- Header & filter ---------- */
        .pt-head {
            display: flex;
            flex-wrap: wrap;
            align-items: flex-end;
            justify-content: space-between;
            gap: 1rem 1.5rem;
            margin-bottom: 1.25rem;
        }

        .pt-title {
            margin: 0 0 .25rem;
            font-size: 1.5rem;
            font-weight: 800;
            letter-spacing: -.015em;
            color: var(--pt-ink);
        }

        .pt-head .breadcrumb {
            margin: 0;
            font-size: .875rem;
        }

        .pt-printmeta {
            display: none;
            margin: 0;
            font-size: .875rem;
            color: var(--pt-muted);
        }

        .pt-tools {
            display: flex;
            flex-wrap: wrap;
            align-items: flex-end;
            gap: .75rem;
        }

        .pt-field label {
            display: block;
            margin-bottom: .25rem;
            font-size: .8125rem;
            font-weight: 600;
            color: var(--pt-muted);
        }

        .pt-field .input-group-text {
            color: var(--pt-blue);
            background: #fff;
            border-color: var(--pt-line);
        }

        .pt-field .form-select {
            min-width: 9.5rem;
            font-weight: 600;
            color: var(--pt-ink);
            border-color: var(--pt-line);
        }

        .pt-field .form-select:focus {
            border-color: #93c5fd;
            box-shadow: 0 0 0 .2rem rgb(29 78 216 / .15);
        }

        .pt-export {
            height: 2.375rem;
            padding-inline: 1rem;
            font-weight: 600;
        }

        .pt-menu {
            min-width: 13rem;
            padding: .375rem;
            border-color: var(--pt-line);
            border-radius: .75rem;
            box-shadow: 0 12px 28px -12px rgb(15 23 42 / .35);
        }

        .pt-menu .dropdown-item {
            display: flex;
            align-items: center;
            gap: .625rem;
            padding: .5rem .625rem;
            font-size: .875rem;
            border-radius: .5rem;
        }

        .pt-menu .dropdown-item i {
            color: var(--pt-blue);
        }

        @media (max-width: 575.98px) {

            .pt-tools,
            .pt-tools .pt-field,
            .pt-tools .dropdown {
                width: 100%;
            }

            .pt-tools .pt-field .form-select {
                min-width: 0;
            }

            .pt-export {
                width: 100%;
            }
        }

        /* ---------- Layout ---------- */
        .pt-layout {
            display: grid;
            grid-template-columns: minmax(0, 1fr);
            gap: 1rem;
            align-items: start;
        }

        @media (min-width: 1200px) {
            .pt-layout {
                grid-template-columns: minmax(0, 1fr) 20rem;
            }
        }

        .pt-side {
            display: grid;
            gap: 1rem;
        }

        @media (min-width: 768px) and (max-width: 1199.98px) {
            .pt-side {
                grid-template-columns: 1fr 1fr;
                align-items: start;
            }
        }

        .pt-card {
            background: #fff;
            border: 1px solid var(--pt-line);
            border-radius: 1rem;
            box-shadow: 0 1px 2px rgb(15 23 42 / .04);
        }

        .pt-card__head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: .75rem;
            padding: .875rem 1.125rem;
            border-bottom: 1px solid var(--pt-line);
        }

        .pt-card__title {
            display: flex;
            align-items: center;
            gap: .5rem;
            margin: 0;
            font-size: .9375rem;
            font-weight: 700;
            color: var(--pt-ink);
        }

        .pt-card__title i {
            color: var(--pt-blue);
        }

        .pt-card__body {
            padding: 1rem 1.125rem 1.125rem;
        }

        .pt-card__foot {
            display: flex;
            gap: .5rem;
            padding: .75rem 1.125rem;
            font-size: .8125rem;
            color: var(--pt-muted);
            border-top: 1px solid var(--pt-line);
        }

        .pt-card__foot i {
            margin-top: .125rem;
            color: var(--pt-blue);
        }

        /* ---------- Peta ---------- */
        .pt-mapwrap {
            position: relative;
            isolation: isolate;
            padding: .5rem;
        }

        .pt-map {
            position: relative;
            z-index: 0;
            height: var(--pt-map-h);
            border-radius: .75rem;
            background: var(--pt-line);
            font: inherit;
        }

        .pt-overlay {
            position: absolute;
            inset: .5rem;
            z-index: 1000;
            display: grid;
            place-items: center;
            border-radius: .75rem;
            opacity: 0;
            visibility: hidden;
            pointer-events: none;
            transition: opacity .2s ease, visibility .2s ease;
        }

        .pt-overlay.is-on {
            opacity: 1;
            visibility: visible;
        }

        .pt-overlay--block.is-on {
            pointer-events: auto;
        }

        .pt-overlay--block {
            background: rgb(248 250 252 / .9);
        }

        .pt-overlay--loading {
            place-items: start center;
            padding-top: 1rem;
        }

        .pt-chip {
            display: inline-flex;
            align-items: center;
            gap: .625rem;
            padding: .5rem 1rem;
            font-size: .8125rem;
            font-weight: 600;
            color: var(--pt-ink);
            background: #fff;
            border: 1px solid var(--pt-line);
            border-radius: 9999px;
            box-shadow: 0 6px 18px -8px rgb(15 23 42 / .4);
        }

        .pt-blank-box {
            max-width: 24rem;
            padding: 1.5rem;
            text-align: center;
        }

        .pt-blank-box>i {
            display: grid;
            place-items: center;
            width: 3.25rem;
            height: 3.25rem;
            margin: 0 auto .875rem;
            font-size: 1.5rem;
            color: var(--pt-blue);
            background: #dbeafe;
            border-radius: 50%;
        }

        .pt-blank-box h3 {
            margin: 0 0 .25rem;
            font-size: 1rem;
            font-weight: 700;
            color: var(--pt-ink);
        }

        .pt-blank-box p {
            margin: 0 0 .875rem;
            font-size: .875rem;
            color: var(--pt-muted);
        }

        .pt-blank-box p:last-child {
            margin-bottom: 0;
        }

        .pt-overlay--error .pt-blank-box>i {
            color: #b91c1c;
            background: #fee2e2;
        }

        .pt-hint {
            position: absolute;
            left: 50%;
            bottom: 1.75rem;
            z-index: 500;
            transform: translateX(-50%);
            max-width: calc(100% - 2rem);
            pointer-events: none;
            opacity: 1;
            transition: opacity .2s ease;
        }

        .pt-hint.d-none {
            display: block !important;
            opacity: 0;
        }

        .pt-hint .pt-chip {
            font-weight: 500;
            color: var(--pt-muted);
        }

        /* Kontrol Leaflet */
        .pt .leaflet-bar {
            border: 0;
            border-radius: .75rem;
            overflow: hidden;
            box-shadow: 0 4px 14px -4px rgb(15 23 42 / .4);
        }

        .pt .leaflet-bar a {
            width: 2.25rem;
            height: 2.25rem;
            line-height: 2.25rem;
            color: #1e293b;
            border-bottom-color: var(--pt-line);
        }

        .pt .leaflet-bar a:hover,
        .pt .leaflet-bar a:focus-visible {
            color: var(--pt-blue);
            background: #eff6ff;
        }

        .pt .leaflet-bar a.pt-ctl {
            display: grid;
            place-items: center;
            line-height: 1;
            font-size: 1.0625rem;
        }

        .pt .leaflet-control-layers {
            border: 0;
            border-radius: .75rem;
            box-shadow: 0 4px 14px -4px rgb(15 23 42 / .4);
            font: inherit;
            font-size: .8125rem;
        }

        .pt .leaflet-control-layers-expanded {
            padding: .5rem .75rem;
        }

        .pt .leaflet-control-attribution {
            font-size: .6875rem;
        }

        /* Label kelurahan: pil putih, tanpa panah */
        .pt .leaflet-tooltip.pt-label {
            padding: .125rem .5rem;
            font-size: .6875rem;
            font-weight: 700;
            line-height: 1.4;
            color: var(--pt-ink);
            white-space: nowrap;
            background: rgb(255 255 255 / .94);
            border: 0;
            border-radius: 9999px;
            box-shadow: 0 2px 6px rgb(15 23 42 / .3);
        }

        .pt .leaflet-tooltip.pt-label::before {
            display: none;
        }

        .pt-nolabels .pt-label {
            display: none;
        }


        /* Pastikan label kabupaten/kota tampil saat dicetak */
        @media print {
            .pt .leaflet-tooltip-pane {
                display: block !important;
                visibility: visible !important;
                opacity: 1 !important;
            }

            .pt .leaflet-tooltip.pt-label {
                display: block !important;
                visibility: visible !important;
                opacity: 1 !important;
                color: #0f172a !important;
                background: #ffffff !important;
                border: 1px solid #cbd5e1 !important;
                box-shadow: 0 2px 6px rgb(15 23 42 / 30%) !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
        }

        /* Marker HTML agar titik peta tetap terlihat saat dicetak */
        .pt .pt-marker-icon {
            background: transparent !important;
            border: 0 !important;
        }

        .pt .pt-marker-halo {
            position: absolute;
            inset: 0;
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background: var(--c);
            opacity: .22;
        }

        .pt .pt-marker-dot {
            position: absolute;
            top: 7px;
            left: 7px;
            width: 16px;
            height: 16px;
            border: 2.5px solid #fff;
            border-radius: 50%;
            background: var(--c);
            box-shadow: 0 1px 4px rgb(0 0 0 / .5);
        }

        @media print {

            .pt.pt-printing .leaflet-marker-pane,
            .pt.pt-printing .leaflet-tooltip-pane {
                display: block !important;
                visibility: visible !important;
                opacity: 1 !important;
            }

            .pt.pt-printing .leaflet-marker-icon,
            .pt.pt-printing .leaflet-tooltip {
                visibility: visible !important;
                opacity: 1 !important;
            }
        }

        /* Popup */
        .pt .leaflet-popup-content-wrapper {
            padding: 0;
            border-radius: .875rem;
            box-shadow: 0 14px 32px -10px rgb(15 23 42 / .5);
        }

        .pt .leaflet-popup-content {
            min-width: 12.5rem;
            margin: 0;
            font: inherit;
        }

        .pt-pop {
            padding: .875rem 1rem;
        }

        .pt-pop__tag {
            display: inline-block;
            padding: .125rem .5rem;
            font-size: .75rem;
            font-weight: 700;
            color: var(--c);
            background: var(--pt-soft);
            background: color-mix(in srgb, var(--c) 14%, #fff);
            border-radius: 9999px;
        }

        .pt-pop__title {
            margin: .5rem 0 .25rem;
            font-size: 1rem;
            font-weight: 700;
            color: var(--pt-ink);
        }

        .pt-pop__row {
            display: flex;
            align-items: center;
            gap: .375rem;
            font-size: .8125rem;
            color: var(--pt-muted);
        }

        /* Legenda di dalam peta (hanya layar penuh & cetak) */
        .pt-maplegend {
            display: none;
            padding: .625rem .75rem;
            font-size: .8125rem;
            color: var(--pt-ink);
            background: rgb(255 255 255 / .95);
            border-radius: .75rem;
            box-shadow: 0 4px 14px -4px rgb(15 23 42 / .4);
        }

        .pt-maplegend b {
            display: block;
            margin-bottom: .25rem;
        }

        .pt-maplegend div {
            display: flex;
            align-items: center;
            gap: .5rem;
            line-height: 1.7;
        }

        /* Layar penuh */
        .pt-mapcard.is-fs {
            display: flex;
            flex-direction: column;
            border: 0;
            border-radius: 0;
        }

        .pt-mapcard.is-fs .pt-mapwrap {
            flex: 1;
            min-height: 0;
            padding: 0;
        }

        .pt-mapcard.is-fs .pt-map {
            height: 100%;
            border-radius: 0;
        }

        .pt-mapcard.is-fs .pt-overlay {
            inset: 0;
            border-radius: 0;
        }

        .pt-mapcard.is-fs .pt-card__foot {
            display: none;
        }

        .pt-mapcard.is-fs .pt-maplegend {
            display: block;
        }

        /* ---------- Panel kanan ---------- */
        .pt-dot {
            flex-shrink: 0;
            width: .75rem;
            height: .75rem;
            border-radius: 50%;
            background: var(--c);
            box-shadow: 0 0 0 3px rgb(100 116 139 / .15);
            box-shadow: 0 0 0 3px color-mix(in srgb, var(--c) 22%, transparent);
        }

        .pt-total {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
        }

        .pt-total__label {
            font-size: .8125rem;
            font-weight: 600;
            color: var(--pt-muted);
        }

        .pt-total__num {
            font-size: 2rem;
            font-weight: 800;
            line-height: 1.1;
            letter-spacing: -.02em;
            color: var(--pt-blue);
            font-variant-numeric: tabular-nums;
        }

        .pt-seg {
            display: flex;
            gap: 2px;
            height: .625rem;
            margin: .875rem 0 1rem;
            overflow: hidden;
            background: var(--pt-soft);
            border-radius: 9999px;
        }

        .pt-seg i {
            display: block;
            width: 0;
            height: 100%;
            background: var(--c);
            transition: width .6s cubic-bezier(.2, .8, .2, 1);
        }

        .pt-stat {
            display: flex;
            align-items: center;
            gap: .75rem;
            width: 100%;
            margin-bottom: .5rem;
            padding: .75rem .875rem;
            text-align: left;
            font: inherit;
            background: #fff;
            border: 1px solid var(--pt-line);
            border-radius: .875rem;
            cursor: pointer;
            transition: border-color .15s ease, background-color .15s ease, box-shadow .15s ease;
        }

        .pt-stat:hover {
            border-color: #94a3b8;
        }

        .pt-stat:focus-visible {
            outline: 3px solid #bfdbfe;
            outline-offset: 1px;
        }

        .pt-stat.is-active {
            border-color: var(--c);
            background: #f8fafc;
            background: color-mix(in srgb, var(--c) 7%, #fff);
            box-shadow: 0 0 0 3px rgb(100 116 139 / .15);
            box-shadow: 0 0 0 3px color-mix(in srgb, var(--c) 20%, transparent);
        }

        .pt-stat__name {
            display: block;
            font-size: .875rem;
            font-weight: 700;
            line-height: 1.2;
            color: var(--pt-ink);
        }

        .pt-stat__desc {
            font-size: .75rem;
            color: var(--pt-muted);
        }

        .pt-stat__num {
            margin-left: auto;
            text-align: right;
            line-height: 1.15;
            font-variant-numeric: tabular-nums;
        }

        .pt-stat__num strong {
            display: block;
            font-size: 1.125rem;
            color: var(--c);
        }

        .pt-stat__num small {
            font-size: .75rem;
            font-weight: 600;
            color: var(--pt-muted);
        }

        .pt-help {
            margin: .75rem 0 0;
            font-size: .75rem;
            color: var(--pt-muted);
        }

        .pt-warn {
            display: flex;
            gap: .5rem;
            margin-top: .75rem;
            padding: .625rem .75rem;
            font-size: .75rem;
            color: #92400e;
            background: #fffbeb;
            border: 1px solid #fde68a;
            border-radius: .75rem;
        }

        .pt-warn.d-none {
            display: none !important;
        }

        .pt-search {
            margin-bottom: .5rem;
        }

        .pt-search .input-group-text {
            color: var(--pt-muted);
            background: #fff;
            border-color: var(--pt-line);
        }

        .pt-search .form-control {
            font-size: .875rem;
            border-color: var(--pt-line);
        }

        .pt-search .form-control:focus {
            border-color: #93c5fd;
            box-shadow: 0 0 0 .2rem rgb(29 78 216 / .15);
        }

        .pt-badge {
            padding: .125rem .5rem;
            font-size: .75rem;
            font-weight: 700;
            color: var(--pt-blue);
            background: #dbeafe;
            border-radius: 9999px;
            font-variant-numeric: tabular-nums;
        }

        .pt-list {
            max-height: 16rem;
            margin: 0 -.375rem;
            padding: 0 .375rem;
            overflow-y: auto;
            scrollbar-width: thin;
        }

        .pt-item {
            display: flex;
            align-items: center;
            gap: .625rem;
            width: 100%;
            padding: .5rem .625rem;
            text-align: left;
            font: inherit;
            background: transparent;
            border: 0;
            border-radius: .625rem;
            cursor: pointer;
        }

        .pt-item:hover,
        .pt-item:focus-visible {
            background: var(--pt-soft);
            outline: none;
        }

        .pt-item__name {
            display: block;
            font-size: .8125rem;
            font-weight: 600;
            line-height: 1.25;
            color: var(--pt-ink);
        }

        .pt-item__sub {
            display: block;
            font-size: .6875rem;
            color: var(--pt-muted);
        }

        .pt-pill {
            margin-left: auto;
            padding: .125rem .5rem;
            font-size: .6875rem;
            font-weight: 700;
            color: var(--c);
            background: var(--pt-soft);
            background: color-mix(in srgb, var(--c) 14%, #fff);
            border-radius: 9999px;
        }

        .pt-list__empty {
            padding: 1.25rem .5rem;
            text-align: center;
            font-size: .8125rem;
            color: var(--pt-muted);
        }

        .pt-side-card-note {
            grid-column: 1 / -1;
        }

        .pt-blank {
            padding: 3rem 1.5rem;
        }

        @media (prefers-reduced-motion: reduce) {

            .pt *,
            .pt *::before,
            .pt *::after {
                transition: none !important;
                animation-duration: .01ms !important;
            }
        }



        /* ---------- Cetak ---------- */
        @page {
            size: A4 landscape;
            margin: 8mm;
        }

        @media print {

            html,
            body {
                width: 100% !important;
                height: auto !important;
                margin: 0 !important;
                padding: 0 !important;
                background: #fff !important;
            }

            .app-sidebar,
            .sb-backdrop,
            .topbar,
            .no-print,
            .pt .breadcrumb,
            .pt-overlay,
            .pt-hint,
            .pt .leaflet-top,
            .pt-card__foot,
            .pt-listcard {
                display: none !important;
            }

            .main-content {
                width: 100% !important;
                margin: 0 !important;
                padding: 0 !important;
            }

            .main-content>section {
                width: 100% !important;
                margin: 0 !important;
                padding: 0 !important;
            }

            .pt {
                --pt-map-h: 132mm;
                width: 100% !important;
                margin: 0 !important;
                padding: 0 !important;
            }

            .pt * {
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }

            /* Header laporan */
            .pt-head {
                margin-bottom: 4mm !important;
            }

            .pt-title {
                font-size: 15pt !important;
                margin-bottom: 1mm !important;
            }

            .pt-printmeta {
                display: block !important;
                font-size: 8pt !important;
                margin: 0 !important;
            }

            /* Peta dan statistik berdampingan */
            .pt-layout {
                display: grid !important;
                grid-template-columns: minmax(0, 1fr) 78mm !important;
                gap: 4mm !important;
                align-items: start !important;
                width: 100% !important;
            }

            /* Ukuran kartu peta */
            .pt-mapcard {
                width: 100% !important;
                break-inside: avoid !important;
                page-break-inside: avoid !important;
            }

            .pt-mapcard .pt-card__head {
                padding: 2.5mm 3mm !important;
            }

            .pt-card__title {
                font-size: 9pt !important;
            }

            .pt-mapwrap {
                padding: 2mm !important;
            }

            .pt-map {
                width: 100% !important;
                height: 132mm !important;
                min-height: 132mm !important;
                max-height: 132mm !important;
                border-radius: 2mm !important;
            }

            /* Statistik berada di samping peta */
            .pt-side {
                display: block !important;
                width: 100% !important;
                margin: 0 !important;
            }

            .pt-side>section:not(.pt-listcard) {
                width: 100% !important;
                break-inside: avoid !important;
                page-break-inside: avoid !important;
            }

            .pt-side .pt-card__head {
                padding: 3mm !important;
            }

            .pt-card__body {
                padding: 3mm !important;
            }

            .pt-total__label {
                font-size: 8pt !important;
            }

            .pt-total__num {
                font-size: 23pt !important;
            }

            .pt-seg {
                height: 2.5mm !important;
                margin: 3mm 0 !important;
            }

            .pt-stat {
                gap: 2mm !important;
                margin-bottom: 2mm !important;
                padding: 3mm !important;
                border-radius: 2mm !important;
            }

            .pt-stat__name {
                font-size: 8pt !important;
            }

            .pt-stat__desc {
                font-size: 7pt !important;
            }

            .pt-stat__num strong {
                font-size: 11pt !important;
            }

            .pt-stat__num small {
                font-size: 7pt !important;
            }

            .pt-help {
                display: none !important;
            }

            .pt-warn {
                font-size: 7pt !important;
                padding: 2mm !important;
            }

            .pt-maplegend {
                display: block !important;
                font-size: 7pt !important;
            }

            .pt-card {
                box-shadow: none !important;
            }
        }

        /* Memastikan seluruh layer Leaflet terlihat saat cetak */
        .pt.pt-printing .leaflet-pane,
        .pt.pt-printing .leaflet-tile-pane,
        .pt.pt-printing .leaflet-overlay-pane,
        .pt.pt-printing .leaflet-shadow-pane,
        .pt.pt-printing .leaflet-marker-pane,
        .pt.pt-printing .leaflet-tooltip-pane {
            display: block !important;
            visibility: visible !important;
            opacity: 1 !important;
        }

        /* Paksa lapisan marker berada di atas tile peta */
        .pt.pt-printing .leaflet-marker-pane {
            z-index: 650 !important;
        }

        /* Paksa ikon marker terlihat */
        .pt.pt-printing .leaflet-marker-icon,
        .pt.pt-printing .pt-marker-icon,
        .pt.pt-printing .pt-marker-halo,
        .pt.pt-printing .pt-marker-dot {
            display: block !important;
            visibility: visible !important;
            opacity: 1 !important;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }

        /* Paksa label kabupaten/kota terlihat */
        .pt.pt-printing .leaflet-tooltip-pane {
            z-index: 700 !important;
        }

        .pt.pt-printing .leaflet-tooltip.pt-label {
            display: block !important;
            visibility: visible !important;
            opacity: 1 !important;
            color: #0f172a !important;
            background: #ffffff !important;
            border: 1px solid #cbd5e1 !important;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }

        /* Memastikan SVG marker tetap terlihat saat cetak PDF */
        .pt.pt-printing .leaflet-overlay-pane svg {
            overflow: visible !important;
        }

        .pt.pt-printing .leaflet-overlay-pane path.leaflet-interactive {
            visibility: visible !important;
            opacity: 1 !important;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }

        @media print {
            .pt .leaflet-overlay-pane {
                display: block !important;
                visibility: visible !important;
                opacity: 1 !important;
            }

            .pt .leaflet-overlay-pane svg {
                display: block !important;
                overflow: visible !important;
            }
        }

        /* ---------- Penyelarasan visual BPBD: navy, cream, orange ---------- */
        .pt {
            --pt-ink: #263445;
            --pt-muted: #596779;
            --pt-line: #e4ddd2;
            --pt-soft: #f5f1e9;
            --pt-blue: #1b2d43;
        }

        .pt .pt-head {
            position: relative;
            overflow: hidden;
            align-items: center;
            margin: 0 0 1.25rem;
            padding: 1.5rem 1.75rem;
            color: #fff;
            background: linear-gradient(115deg, #17283d 0%, #203750 62%, #344b63 100%);
            border: 1px solid rgb(255 255 255 / 10%);
            border-radius: 1rem;
            box-shadow: 0 12px 28px rgb(23 40 61 / 14%);
        }

        .pt .pt-head::after {
            content: "";
            position: absolute;
            width: 17rem;
            height: 17rem;
            top: -11rem;
            right: 10%;
            border: 1px solid rgb(255 255 255 / 9%);
            border-radius: 50%;
            box-shadow: 0 0 0 2rem rgb(255 255 255 / 3%), 0 0 0 4rem rgb(255 255 255 / 2%);
            pointer-events: none;
        }

        .pt .pt-head>div,
        .pt .pt-tools {
            position: relative;
            z-index: 1;
        }

        .pt .pt-title {
            margin-bottom: .45rem;
            color: #fff;
            font-size: clamp(1.55rem, 2vw, 2rem);
            font-weight: 800;
            letter-spacing: -.025em;
        }

        .pt .pt-head .breadcrumb,
        .pt .pt-head .breadcrumb-item,
        .pt .pt-head .breadcrumb-item.active,
        .pt .pt-head .breadcrumb-item a {
            color: #e7edf4;
            font-size: .9rem;
            font-weight: 600;
        }

        .pt .pt-head .breadcrumb-item a {
            text-decoration-color: rgb(255 255 255 / 45%);
        }

        .pt .pt-subtitle {
            margin: .5rem 0 0;
            max-width: 48rem;
            color: #e0e8f1;
            font-size: .98rem;
            font-weight: 500;
            line-height: 1.55;
        }

        .pt .pt-tools {
            gap: .8rem;
        }

        .pt .pt-field label {
            color: #f1f4f8;
            font-size: .86rem;
            font-weight: 700;
        }

        .pt .pt-field .form-select,
        .pt .pt-field .input-group-text {
            min-height: 2.65rem;
            color: #263445;
            background: #fff;
            border-color: #d9dfe6;
            font-size: .9rem;
            font-weight: 600;
        }

        .pt .pt-field .input-group-text {
            color: #c85d16;
        }

        .pt .pt-field .form-select:focus,
        .pt .pt-search .form-control:focus {
            border-color: #e87519;
            box-shadow: 0 0 0 .2rem rgb(232 117 25 / 16%);
        }

        .pt .pt-export {
            min-height: 2.65rem;
            color: #fff;
            background: #e87519;
            border-color: #e87519;
            font-size: .9rem;
            font-weight: 750;
        }

        .pt .pt-export:hover,
        .pt .pt-export:focus {
            color: #fff;
            background: #c85d16;
            border-color: #c85d16;
        }

        .pt .pt-card {
            border-color: #e5dfd5;
            border-radius: 1rem;
            box-shadow: 0 5px 18px rgb(38 52 69 / 6%);
        }

        .pt .pt-card__head {
            min-height: 3.5rem;
            padding: 1rem 1.2rem;
            background: #fbf9f5;
            border-bottom-color: #e9e2d8;
        }

        .pt .pt-card__title {
            color: #263445;
            font-size: 1rem;
            font-weight: 800;
            line-height: 1.4;
        }

        .pt .pt-card__title i,
        .pt .pt-card__foot i {
            color: #c85d16;
        }

        .pt .pt-card__body {
            padding: 1.1rem 1.2rem 1.2rem;
        }

        .pt .pt-card__foot {
            padding: .85rem 1.2rem;
            color: #536174;
            background: #fbf9f5;
            font-size: .86rem;
            font-weight: 500;
            line-height: 1.55;
        }

        .pt .pt-total__label {
            color: #536174;
            font-size: .9rem;
            font-weight: 700;
        }

        .pt .pt-total__num {
            color: #1b2d43;
            font-size: 2.2rem;
        }

        .pt .pt-stat {
            min-height: 4.25rem;
            padding: .85rem 1rem;
            border-color: #e5dfd5;
        }

        .pt .pt-stat__name {
            color: #263445;
            font-size: .92rem;
            font-weight: 800;
        }

        .pt .pt-stat__desc {
            color: #596779;
            font-size: .82rem;
            line-height: 1.45;
        }

        .pt .pt-stat__num strong {
            font-size: 1.2rem;
        }

        .pt .pt-stat__num small,
        .pt .pt-help {
            color: #596779;
            font-size: .82rem;
        }

        .pt .pt-search .form-control,
        .pt .pt-search .input-group-text {
            min-height: 2.6rem;
            color: #263445;
            background: #fff;
            border-color: #ddd6cb;
            font-size: .9rem;
        }

        .pt .pt-search .input-group-text {
            color: #c85d16;
        }

        .pt .pt-badge {
            color: #fff;
            background: #1b2d43;
            font-size: .82rem;
            font-weight: 800;
        }

        .pt .pt-item {
            min-height: 3rem;
            padding: .65rem .7rem;
        }

        .pt .pt-item__name {
            color: #263445;
            font-size: .9rem;
            font-weight: 750;
        }

        .pt .pt-item__sub {
            color: #596779;
            font-size: .8rem;
        }

        .pt .pt-pill {
            font-size: .78rem;
            font-weight: 800;
        }

        .pt .pt-warn {
            font-size: .84rem;
            line-height: 1.5;
        }

        .pt .leaflet-tooltip.pt-label {
            padding: .2rem .55rem;
            font-size: .76rem;
            font-weight: 800;
            color: #17283d;
            border: 1px solid #d9e0e7;
        }

        @media (max-width: 767.98px) {
            .pt .pt-head {
                align-items: stretch;
                padding: 1.2rem;
            }

            .pt .pt-tools,
            .pt .pt-tools .pt-field,
            .pt .pt-tools .dropdown {
                width: 100%;
            }

            .pt .pt-subtitle {
                font-size: .9rem;
            }
        }

        @media print {
            .pt .pt-head {
                color: #17283d !important;
                background: #fff !important;
                border: 0 !important;
                box-shadow: none !important;
                padding: 0 !important;
            }

            .pt .pt-title,
            .pt .pt-head .breadcrumb,
            .pt .pt-head .breadcrumb-item,
            .pt .pt-head .breadcrumb-item.active,
            .pt .pt-head .breadcrumb-item a,
            .pt .pt-subtitle {
                color: #17283d !important;
            }

            .pt .pt-head::after {
                display: none !important;
            }
        }

        /* ---------- Header dan filter: selaras dengan halaman Riwayat Proses ---------- */
        .pt .pt-head {
            display: block;
            position: relative;
            overflow: hidden;
            margin: 0 0 1rem;
            padding: 1.55rem 1.8rem;
            color: #fff;
            background: linear-gradient(115deg, #17283d 0%, #203750 62%, #344b63 100%);
            border: 1px solid rgb(255 255 255 / 10%);
            border-radius: 1rem;
            box-shadow: 0 12px 28px rgb(23 40 61 / 14%);
        }

        .pt .pt-head__content {
            position: relative;
            z-index: 1;
            max-width: 58rem;
        }

        .pt .pt-eyebrow {
            margin-bottom: .55rem;
            color: #f5b879;
            font-size: .78rem;
            font-weight: 800;
            letter-spacing: .12em;
            text-transform: uppercase;
        }

        .pt .pt-head .pt-title {
            position: relative;
            z-index: 2;
            margin: 0 0 .45rem;
            color: #ffffff !important;
            opacity: 1 !important;
            visibility: visible !important;
            font-size: clamp(1.65rem, 2.2vw, 2.15rem);
            font-weight: 850;
            line-height: 1.2;
            letter-spacing: -.025em;
            text-shadow: 0 1px 2px rgb(0 0 0 / 12%);
        }

        .pt .pt-subtitle {
            margin: 0;
            max-width: 52rem;
            color: #e4ebf3;
            font-size: .98rem;
            font-weight: 500;
            line-height: 1.6;
        }

        .pt .pt-head .breadcrumb {
            margin-top: .8rem;
            margin-bottom: 0;
        }

        .pt .pt-head .breadcrumb,
        .pt .pt-head .breadcrumb-item,
        .pt .pt-head .breadcrumb-item.active,
        .pt .pt-head .breadcrumb-item a {
            color: #d5e0eb;
            font-size: .82rem;
            font-weight: 600;
        }

        .pt .pt-head .breadcrumb-item a {
            text-decoration-color: rgb(255 255 255 / 45%);
        }

        .pt-filterbar {
            display: grid;
            grid-template-columns: minmax(12rem, .72fr) minmax(0, 2.5fr);
            align-items: end;
            gap: 1rem 1.5rem;
            margin-bottom: 1.15rem;
            padding: 1rem 1.2rem;
            background: #fbf9f5;
            border: 1px solid #e5dfd5;
            border-radius: 1rem;
            box-shadow: 0 5px 18px rgb(38 52 69 / 5%);
        }

        .pt-filterbar__intro {
            display: flex;
            flex-direction: column;
            gap: .2rem;
            min-width: 0;
            padding-bottom: .1rem;
        }

        .pt-filterbar__eyebrow {
            color: #a6531c;
            font-size: .68rem;
            font-weight: 800;
            letter-spacing: .1em;
            text-transform: uppercase;
        }

        .pt-filterbar__intro strong {
            color: #263445;
            font-size: 1rem;
            font-weight: 800;
        }

        .pt-filterbar__intro small {
            color: #596779;
            font-size: .78rem;
            line-height: 1.45;
        }

        .pt .pt-tools {
            display: grid;
            grid-template-columns: minmax(15rem, 1.8fr) minmax(7rem, .65fr) minmax(10rem, 1fr) minmax(8.5rem, auto);
            align-items: end;
            gap: .75rem;
            min-width: 0;
        }

        .pt .pt-field {
            min-width: 0;
        }

        .pt .pt-field label,
        .pt .pt-export-label {
            display: block;
            margin-bottom: .35rem;
            color: #465569;
            font-size: .76rem;
            font-weight: 800;
        }

        .pt .pt-field .input-group {
            display: flex;
            flex-wrap: nowrap;
            align-items: stretch;
            width: 100%;
            min-width: 0;
        }

        .pt .pt-field .input-group-text {
            display: inline-flex;
            flex: 0 0 2.65rem;
            align-items: center;
            justify-content: center;
            min-height: 2.7rem;
            padding: .55rem .7rem;
            color: #c85d16;
            background: #fffaf5;
            border-color: #d9dfe6;
            border-radius: .65rem 0 0 .65rem;
            font-size: .9rem;
        }

        .pt .pt-field .input-group .form-select {
            flex: 1 1 0%;
            width: 1%;
            min-width: 0;
            min-height: 2.7rem;
            color: #263445;
            background-color: #fff;
            border-color: #d9dfe6;
            border-left: 0;
            border-radius: 0 .65rem .65rem 0;
            font-size: .82rem;
            font-weight: 650;
            text-overflow: ellipsis;
        }

        .pt .pt-field>.form-select {
            display: block;
            width: 100%;
            min-width: 0;
            min-height: 2.7rem;
            color: #263445;
            background-color: #fff;
            border-color: #d9dfe6;
            border-radius: .65rem;
            font-size: .82rem;
            font-weight: 650;
        }

        .pt .pt-field .input-group:focus-within .input-group-text,
        .pt .pt-field .input-group:focus-within .form-select {
            border-color: #e87519;
            box-shadow: 0 0 0 .15rem rgb(232 117 25 / 10%);
        }

        .pt .pt-export-wrap {
            min-width: 8.5rem;
        }

        .pt .pt-export {
            width: 100%;
            min-height: 2.7rem;
            color: #fff;
            background: #e87519;
            border-color: #e87519;
            font-size: .86rem;
            font-weight: 800;
            white-space: nowrap;
        }

        .pt .pt-export:hover,
        .pt .pt-export:focus {
            color: #fff;
            background: #c85d16;
            border-color: #c85d16;
        }

        @media (max-width: 1199.98px) {
            .pt-filterbar {
                grid-template-columns: 1fr;
            }

            .pt .pt-tools {
                grid-template-columns: minmax(12rem, 1.7fr) minmax(7rem, .7fr) minmax(9rem, 1fr) auto;
            }
        }

        @media (max-width: 767.98px) {
            .pt .pt-head {
                padding: 1.2rem;
            }

            .pt-filterbar {
                padding: 1rem;
            }

            .pt .pt-tools {
                grid-template-columns: 1fr 1fr;
            }

            .pt .pt-field--process,
            .pt .pt-export-wrap {
                grid-column: 1 / -1;
            }

            .pt .pt-export-wrap,
            .pt .pt-export {
                width: 100%;
            }
        }

        @media (max-width: 420px) {
            .pt .pt-tools {
                grid-template-columns: 1fr;
            }

            .pt .pt-field--process,
            .pt .pt-export-wrap {
                grid-column: auto;
            }
        }

        @media print {
            .pt .pt-head {
                color: #17283d !important;
                background: #fff !important;
                border: 0 !important;
                box-shadow: none !important;
                padding: 0 !important;
            }

            .pt .pt-title,
            .pt .pt-head .breadcrumb,
            .pt .pt-head .breadcrumb-item,
            .pt .pt-head .breadcrumb-item.active,
            .pt .pt-head .breadcrumb-item a,
            .pt .pt-subtitle,
            .pt .pt-eyebrow {
                color: #17283d !important;
            }

            .pt .pt-head::after {
                display: none !important;
            }

            /* PERBAIKAN JUDUL BANNER PETA */
            #pt .pt-head {
                background: linear-gradient(115deg, #17263A 0%, #203A55 60%, #304B68 100%) !important;
            }

            #pt .pt-head .pt-head__content {
                position: relative !important;
                z-index: 5 !important;
            }

            #pt .pt-head .pt-title {
                display: block !important;
                color: #FFFFFF !important;
                -webkit-text-fill-color: #FFFFFF !important;
                opacity: 1 !important;
                visibility: visible !important;
                font-size: clamp(28px, 2.5vw, 38px) !important;
                font-weight: 800 !important;
                line-height: 1.25 !important;
                text-shadow: none !important;
            }

            #pt .pt-head .pt-eyebrow {
                color: #F4B875 !important;
            }

            #pt .pt-head .pt-subtitle,
            #pt .pt-head .breadcrumb,
            #pt .pt-head .breadcrumb-item,
            #pt .pt-head .breadcrumb-item a {
                color: #E7EEF6 !important;
            }
        }

        /* FIX TAMPILAN LAYAR: judul banner peta harus putih dan terbaca.
               Diletakkan di luar @media print agar berlaku pada halaman normal. */
        @media screen {
            #pt .pt-head {
                background: linear-gradient(115deg, #17263A 0%, #203A55 60%, #304B68 100%) !important;
            }

            #pt .pt-head .pt-head__content {
                position: relative !important;
                z-index: 5 !important;
            }

            #pt .pt-head .pt-title {
                display: block !important;
                position: relative !important;
                z-index: 6 !important;
                margin: 0 0 .45rem !important;
                color: #FFFFFF !important;
                -webkit-text-fill-color: #FFFFFF !important;
                opacity: 1 !important;
                visibility: visible !important;
                font-size: clamp(1.65rem, 2.2vw, 2.15rem) !important;
                font-weight: 850 !important;
                line-height: 1.2 !important;
                letter-spacing: -.025em !important;
                text-shadow: 0 1px 2px rgb(0 0 0 / 12%) !important;
            }

            #pt .pt-head .pt-eyebrow {
                color: #F4B875 !important;
                -webkit-text-fill-color: #F4B875 !important;
            }

            #pt .pt-head .pt-subtitle,
            #pt .pt-head .breadcrumb,
            #pt .pt-head .breadcrumb-item,
            #pt .pt-head .breadcrumb-item a {
                color: #E7EEF6 !important;
                -webkit-text-fill-color: #E7EEF6 !important;
            }
        }
    </style>
@endpush

@section('content')
    <div class="pt" id="pt">

        <header class="pt-head">
            <div class="pt-head__content">
                <div class="pt-eyebrow">Visualisasi Wilayah</div>
                <h1 class="pt-title">Peta Persebaran Dampak Banjir</h1>
                <p class="pt-subtitle">Visualisasi tingkat dampak banjir dan rob berdasarkan hasil pengelompokan K-Means.
                </p>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Beranda</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Peta Persebaran</li>
                    </ol>
                </nav>
                <p class="pt-printmeta" id="ptPrintMeta"></p>
            </div>
        </header>

        @if ($tahun->isNotEmpty())
            <section class="pt-filterbar no-print" aria-label="Filter dan ekspor peta">
                <div class="pt-filterbar__intro">
                    <span class="pt-filterbar__eyebrow">Pengaturan tampilan</span>
                    <strong>Filter Data Peta</strong>
                    <small>Pilih proses, tahun, dan tingkat cluster yang ingin ditampilkan.</small>
                </div>
                <div class="pt-tools">
                    <div class="pt-field pt-field--process">
                        <label for="fProses">Versi Proses K-Means</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-clock-history"></i></span>
                            <select id="fProses" class="form-select">
                                @foreach ($prosesList as $p)
                                    <option value="{{ $p->id }}"
                                        {{ $prosesTerpilih && $prosesTerpilih->id === $p->id ? 'selected' : '' }}>
                                        Versi {{ $p->versi }} - {{ $p->nama_proses }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="pt-field pt-field--year">
                        <label for="fTahun">Tahun Data</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-calendar3"></i></span>
                            <select id="fTahun" class="form-select">
                                @foreach ($tahun as $t)
                                    <option value="{{ $t->tahun }}"
                                        {{ $tahunTerpilih && $tahunTerpilih->tahun === $t->tahun ? 'selected' : '' }}>
                                        {{ $t->tahun }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="pt-field pt-field--cluster">
                        <label for="fCluster">Tingkat Dampak</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-funnel"></i></span>
                            <select id="fCluster" class="form-select">
                                <option value="">Semua cluster</option>
                                <option value="1">Cluster 1 (Tinggi)</option>
                                <option value="2">Cluster 2 (Sedang)</option>
                                <option value="3">Cluster 3 (Rendah)</option>
                            </select>
                        </div>
                    </div>

                    <div class="dropdown pt-export-wrap">
                        <label class="pt-export-label">Unduh</label>
                        <button class="btn btn-primary pt-export dropdown-toggle" type="button" data-bs-toggle="dropdown"
                            aria-expanded="false">
                            <i class="bi bi-download me-1"></i> Export Peta
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end pt-menu">
                            <li><button type="button" class="dropdown-item" id="btnPrint"><i
                                        class="bi bi-printer"></i>Cetak atau simpan PDF</button></li>
                            <li><button type="button" class="dropdown-item" id="btnCsv"><i
                                        class="bi bi-filetype-csv"></i>Unduh CSV</button></li>
                            <li><button type="button" class="dropdown-item" id="btnGeo"><i
                                        class="bi bi-filetype-json"></i>Unduh GeoJSON</button></li>
                        </ul>
                    </div>
                </div>
            </section>
        @endif

        @if ($tahun->isEmpty())
            <div class="pt-card pt-blank">
                <div class="pt-blank-box mx-auto">
                    <i class="bi bi-calendar-x"></i>
                    <h3>Belum ada data tahun</h3>
                    <p>Tambahkan data tahun di Master Data, lalu jalankan Proses K-Means untuk menampilkan peta persebaran.
                    </p>
                </div>
            </div>
        @else
            <div class="pt-layout">

                {{-- ============ PETA ============ --}}
                <div class="pt-card pt-mapcard" id="ptMapCard">
                    <div class="pt-card__head">
                        <h2 class="pt-card__title" id="ptMapTitle"><i class="bi bi-map"></i>Persebaran Hasil Clustering
                            Kalimantan Selatan
                        </h2>
                        <div class="form-check form-switch m-0 no-print">
                            <input class="form-check-input" type="checkbox" role="switch" id="swLabel" checked>
                            <label class="form-check-label small" for="swLabel" id="swLabelText">Label
                                kabupaten/kota</label>
                        </div>
                    </div>

                    <div class="pt-mapwrap">
                        <div class="pt-map" id="ptMap" aria-label="Peta persebaran hasil clustering" aria-busy="true">
                        </div>

                        <div class="pt-overlay pt-overlay--loading" id="ptLoading" role="status" aria-live="polite">
                            <span class="pt-chip"><span class="spinner-border spinner-border-sm text-primary"
                                    aria-hidden="true"></span>Memuat peta</span>
                        </div>

                        <div class="pt-overlay pt-overlay--block" id="ptEmpty">
                            <div class="pt-blank-box">
                                <i class="bi bi-geo-alt"></i>
                                <h3 id="ptEmptyTitle">Belum ada data</h3>
                                <p id="ptEmptyText"></p>
                            </div>
                        </div>

                        <div class="pt-overlay pt-overlay--block pt-overlay--error" id="ptError" role="alert">
                            <div class="pt-blank-box">
                                <i class="bi bi-exclamation-triangle"></i>
                                <h3>Peta gagal dimuat</h3>
                                <p id="ptErrorText"></p>
                                <button type="button" class="btn btn-primary btn-sm" id="ptRetry"><i
                                        class="bi bi-arrow-repeat me-1"></i>Coba lagi</button>
                            </div>
                        </div>

                        <div class="pt-hint d-none" id="ptHint" aria-hidden="true">
                            <span class="pt-chip"><i class="bi bi-zoom-in"></i><span id="ptHintText">Perbesar peta untuk
                                    menampilkan label kabupaten/kota</span></span>
                        </div>
                    </div>

                    <div class="pt-card__foot">
                        <i class="bi bi-info-circle"></i>
                        <span id="ptMapFootText">Peta ini menampilkan persebaran hasil clustering K-Means berdasarkan
                            tingkat dampak banjir
                            pada 13 kabupaten/kota di Provinsi Kalimantan Selatan. Setiap titik merupakan titik
                            representatif wilayah, bukan lokasi kantor pemerintahan.</span>
                    </div>
                </div>

                {{-- ============ PANEL KANAN ============ --}}
                <aside class="pt-side">
                    <section class="pt-card" aria-labelledby="ttStat">
                        <div class="pt-card__head">
                            <h2 class="pt-card__title" id="ttStat"><i class="bi bi-pie-chart"></i>Legenda dan
                                statistik</h2>
                        </div>
                        <div class="pt-card__body">
                            <div class="pt-total">
                                <div>
                                    <div class="pt-total__label">Total unit analisis</div>
                                    <div class="pt-total__num" id="stTotal">0</div>
                                </div>
                            </div>
                            <div class="pt-seg" id="stSeg" aria-hidden="true"></div>
                            <div id="stList" role="group" aria-label="Filter cluster" aria-live="polite"></div>
                            <p class="pt-help no-print">Klik salah satu cluster untuk memfilter peta.</p>
                            <div class="pt-warn d-none" id="stWarn">
                                <i class="bi bi-exclamation-triangle"></i>
                                <span><strong id="stWarnNum">0</strong> unit analisis belum memiliki titik representatif
                                    wilayah, sehingga tidak tampil di peta.</span>
                            </div>
                        </div>
                    </section>

                    <section class="pt-card pt-listcard" aria-labelledby="ttList">
                        <div class="pt-card__head">
                            <h2 class="pt-card__title" id="ttList"><i class="bi bi-list-ul"></i><span
                                    id="ttListText">Daftar kabupaten/kota</span>
                            </h2>
                            <span class="pt-badge" id="liCount">0</span>
                        </div>
                        <div class="pt-card__body">
                            <div class="input-group input-group-sm pt-search">
                                <span class="input-group-text"><i class="bi bi-search"></i></span>
                                <input type="search" class="form-control" id="liSearch"
                                    placeholder="Cari kabupaten/kota" autocomplete="off"
                                    aria-label="Cari kabupaten/kota">
                            </div>
                            <div class="pt-list" id="liList"></div>
                        </div>
                    </section>
                </aside>
            </div>
        @endif
    </div>
@endsection

@if ($tahun->isNotEmpty())
    @push('scripts')
        <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
            integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
        <script>
            (function() {
                'use strict';

                const URL_DATA = @json(route('peta.data'));
                const DEFAULT_VIEW = {
                    center: [-2.85, 115.22],
                    zoom: 8
                };

                const LABEL_MIN_ZOOM = 9;
                const CLUSTER = {
                    1: {
                        nama: 'Cluster 1',
                        level: 'Tinggi',
                        warna: '#ef4444',
                        desc: 'Dampak banjir tinggi'
                    },
                    2: {
                        nama: 'Cluster 2',
                        level: 'Sedang',
                        warna: '#f59e0b',
                        desc: 'Dampak banjir sedang'
                    },
                    3: {
                        nama: 'Cluster 3',
                        level: 'Rendah',
                        warna: '#16a34a',
                        desc: 'Dampak banjir rendah'
                    }
                };

                const $ = (id) => document.getElementById(id);
                const el = {
                    root: $('pt'),
                    card: $('ptMapCard'),
                    map: $('ptMap'),
                    proses: $('fProses'),
                    tahun: $('fTahun'),
                    cluster: $('fCluster'),
                    labels: $('swLabel'),
                    loading: $('ptLoading'),
                    empty: $('ptEmpty'),
                    emptyTitle: $('ptEmptyTitle'),
                    emptyText: $('ptEmptyText'),
                    error: $('ptError'),
                    errorText: $('ptErrorText'),
                    retry: $('ptRetry'),
                    hint: $('ptHint'),
                    total: $('stTotal'),
                    seg: $('stSeg'),
                    stats: $('stList'),
                    warn: $('stWarn'),
                    warnNum: $('stWarnNum'),
                    search: $('liSearch'),
                    list: $('liList'),
                    count: $('liCount'),
                    btnPrint: $('btnPrint'),
                    btnCsv: $('btnCsv'),
                    btnGeo: $('btnGeo'),
                    printMeta: $('ptPrintMeta'),
                    mapTitle: $('ptMapTitle'),
                    mapFootText: $('ptMapFootText'),
                    listTitle: $('ttListText'),
                    searchInput: $('liSearch'),
                    labelText: $('swLabelText'),
                    hintText: $('ptHintText')
                };

                if (typeof L === 'undefined') {
                    el.errorText.textContent =
                        'Pustaka peta (Leaflet) gagal dimuat. Periksa koneksi internet, lalu muat ulang halaman.';
                    el.retry.classList.add('d-none');
                    el.loading.classList.remove('is-on');
                    el.error.classList.add('is-on');
                    return;
                }

                const nfInt = new Intl.NumberFormat('id-ID');
                const nfPct = new Intl.NumberFormat('id-ID', {
                    maximumFractionDigits: 2
                });

                let current = {
                    total: 0,
                    stat: [],
                    titik: [],
                    poligon: {
                        type: 'FeatureCollection',
                        features: []
                    },
                    jenis_dataset: 'DIBI'
                };
                let items = []; // {i, t, marker|shape}
                let lastBounds = null;
                let controller = null;
                let seq = 0;
                let savedView = null;

                /* ---------- Util ---------- */
                function esc(value) {
                    const d = document.createElement('div');
                    d.textContent = value == null ? '' : String(value);
                    return d.innerHTML;
                }

                function norm(s) {
                    return String(s).toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, '');
                }

                function selectedText(select) {
                    return select.selectedOptions[0] ? select.selectedOptions[0].text : '';
                }

                function byClusterThenName(a, b) {
                    return (b.cluster - a.cluster) ||
                        a.kabupaten_kota.localeCompare(b.kabupaten_kota, 'id');
                }

                /* ---------- Peta ---------- */
                const map = L.map(el.map, {
                        zoomControl: false,
                        zoomSnap: 0.5,
                        maxZoom: 19
                    })
                    .setView(DEFAULT_VIEW.center, DEFAULT_VIEW.zoom);


                const baseLayers = {
                    'OpenStreetMap': L.tileLayer(
                        'https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                            maxZoom: 19,
                            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
                        }
                    )
                };

                // Basemap utama
                baseLayers['OpenStreetMap'].addTo(map);

                L.control.zoom({
                    position: 'topleft',
                    zoomInTitle: 'Perbesar',
                    zoomOutTitle: 'Perkecil'
                }).addTo(map);

                function addButton(icon, title, onClick) {
                    const Ctl = L.Control.extend({
                        options: {
                            position: 'topleft'
                        },
                        onAdd: function() {
                            const bar = L.DomUtil.create('div', 'leaflet-bar');
                            const a = L.DomUtil.create('a', 'pt-ctl', bar);
                            a.href = '#';
                            a.title = title;
                            a.setAttribute('role', 'button');
                            a.setAttribute('aria-label', title);
                            a.innerHTML = '<i class="bi ' + icon + '"></i>';
                            L.DomEvent.disableClickPropagation(bar);
                            L.DomEvent.on(a, 'click', function(e) {
                                L.DomEvent.preventDefault(e);
                                onClick();
                            });
                            this._a = a;
                            return bar;
                        }
                    });
                    const ctl = new Ctl();
                    ctl.addTo(map);
                    return ctl._a;
                }

                addButton('bi-crosshair', 'Kembali ke semua titik', () => fit(true));

                const fsTarget = el.card;
                const canFullscreen = !!(fsTarget.requestFullscreen || fsTarget.webkitRequestFullscreen);
                const fsOpen = () => document.fullscreenElement || document.webkitFullscreenElement;
                if (canFullscreen) {
                    const fsBtn = addButton('bi-fullscreen', 'Layar penuh', () => {
                        if (fsOpen()) {
                            (document.exitFullscreen || document.webkitExitFullscreen).call(document);
                        } else {
                            (fsTarget.requestFullscreen || fsTarget.webkitRequestFullscreen).call(fsTarget);
                        }
                    });
                    ['fullscreenchange', 'webkitfullscreenchange'].forEach((ev) => {
                        document.addEventListener(ev, () => {
                            const on = fsOpen() === fsTarget;
                            el.card.classList.toggle('is-fs', on);
                            fsBtn.innerHTML = '<i class="bi ' + (on ? 'bi-fullscreen-exit' :
                                'bi-fullscreen') + '"></i>';
                            fsBtn.title = on ? 'Keluar dari layar penuh' : 'Layar penuh';
                            setTimeout(() => {
                                map.invalidateSize();
                                fit(false);
                            }, 150);
                        });
                    });
                }

                const legend = L.control({
                    position: 'bottomleft'
                });
                legend.onAdd = function() {
                    const d = L.DomUtil.create('div', 'pt-maplegend');
                    d.innerHTML = '<b>Legenda</b>' + [1, 2, 3].map((n) =>
                        '<div><i class="pt-dot" style="--c:' + CLUSTER[n].warna + '"></i>' + CLUSTER[n].nama +
                        ' (' + CLUSTER[n].level + ')</div>'
                    ).join('');
                    return d;
                };
                legend.addTo(map);

                const layer = L.layerGroup().addTo(map);

                let resizeFrame = null;

                if (window.ResizeObserver) {
                    new ResizeObserver(() => {
                        if (resizeFrame !== null) {
                            cancelAnimationFrame(resizeFrame);
                        }

                        resizeFrame = requestAnimationFrame(() => {
                            resizeFrame = null;

                            map.invalidateSize({
                                pan: false,
                                animate: false
                            });
                            // Jangan mengubah posisi peta ketika proses cetak sedang berlangsung.
                            if (!el.root.classList.contains('pt-printing')) {
                                fit(false);
                            }
                        });
                    }).observe(el.map);
                }



                function fit(animate) {
                    const fallback = () => {
                        lastBounds = null;

                        if (current.jenis_dataset === 'ROB') {
                            map.setView([-3.32, 114.59], 12, {
                                animate: false
                            });
                        } else {
                            map.setView(DEFAULT_VIEW.center, DEFAULT_VIEW.zoom, {
                                animate: false
                            });
                        }
                    };

                    if (!items.length) {
                        fallback();
                        return;
                    }

                    // DIBI: gunakan titik koordinat marker.
                    if (current.jenis_dataset !== 'ROB') {
                        const points = items
                            .filter(item => item.marker && item.marker.getLatLng)
                            .map(item => item.marker.getLatLng())
                            .filter(point =>
                                Number.isFinite(point.lat) &&
                                Number.isFinite(point.lng) &&
                                Math.abs(point.lat) <= 90 &&
                                Math.abs(point.lng) <= 180
                            );

                        if (!points.length) {
                            fallback();
                            return;
                        }

                        const latitudes = points.map(point => point.lat);
                        const longitudes = points.map(point => point.lng);

                        const centerLat = (Math.min(...latitudes) + Math.max(...latitudes)) / 2;
                        const centerLng = (Math.min(...longitudes) + Math.max(...longitudes)) / 2;

                        lastBounds = null;
                        map.setView([centerLat, centerLng], 7, {
                            animate: animate !== false
                        });
                        return;
                    }

                    // ROB: ambil bounds langsung dari seluruh layer poligon.
                    try {
                        const polygonBounds = [];

                        items.forEach(item => {
                            if (!item.shape || !item.shape.getBounds) return;

                            const bounds = item.shape.getBounds();

                            if (!bounds || !bounds.isValid()) return;

                            const sw = bounds.getSouthWest();
                            const ne = bounds.getNorthEast();

                            if (
                                !Number.isFinite(sw.lat) ||
                                !Number.isFinite(sw.lng) ||
                                !Number.isFinite(ne.lat) ||
                                !Number.isFinite(ne.lng)
                            ) return;

                            polygonBounds.push(bounds);
                        });

                        if (!polygonBounds.length) {
                            fallback();
                            return;
                        }

                        const combined = L.latLngBounds(
                            polygonBounds[0].getSouthWest(),
                            polygonBounds[0].getNorthEast()
                        );

                        for (let i = 1; i < polygonBounds.length; i++) {
                            combined.extend(polygonBounds[i]);
                        }

                        if (!combined.isValid()) {
                            fallback();
                            return;
                        }
                        map.invalidateSize({
                            pan: false
                        });

                        map.setView([-3.32, 114.59], 12);

                    } catch (error) {
                        console.error('Gagal mengatur batas peta ROB:', error);
                        fallback();
                    }
                }




                function popupHtml(t) {
                    const c = CLUSTER[t.cluster];
                    const nama = t.kelurahan || t.kabupaten_kota || 'Wilayah';
                    const sub = t.kecamatan || t.tipe || '-';
                    return '<div class="pt-pop" style="--c:' + (c ? c.warna : '#64748b') + '">' +
                        '<span class="pt-pop__tag">' + (c ? esc(c.nama + ' (' + c.level + ')') : '-') +
                        '</span><div class="pt-pop__title">' + esc(nama) + '</div>' +
                        '<div class="pt-pop__row"><i class="bi bi-geo-alt"></i>' + esc(sub) + '</div></div>';
                }

                function updateDatasetText() {
                    const isRob = current.jenis_dataset === 'ROB';
                    const unit = isRob ? 'kelurahan' : 'kabupaten/kota';

                    if (el.mapTitle) {
                        el.mapTitle.innerHTML = '<i class="bi bi-map"></i>' +
                            (isRob ?
                                'Persebaran Hasil Clustering Kota Banjarmasin' :
                                'Persebaran Hasil Clustering Kalimantan Selatan');
                    }
                    if (el.listTitle) {
                        el.listTitle.textContent = isRob ? 'Daftar Kelurahan' : 'Daftar kabupaten/kota';
                    }
                    if (el.searchInput) {
                        el.searchInput.placeholder = isRob ? 'Cari kelurahan atau kecamatan' : 'Cari kabupaten/kota';
                        el.searchInput.setAttribute('aria-label', el.searchInput.placeholder);
                    }
                    if (el.labelText) {
                        el.labelText.textContent = isRob ? 'Label kelurahan' : 'Label kabupaten/kota';
                    }
                    if (el.hintText) {
                        el.hintText.textContent = isRob ?
                            'Perbesar peta untuk menampilkan label kelurahan' :
                            'Perbesar peta untuk menampilkan label kabupaten/kota';
                    }
                    if (el.mapFootText) {
                        el.mapFootText.textContent = isRob ?
                            'Peta ini menampilkan persebaran hasil clustering K-Means berdasarkan tingkat dampak genangan rob pada kelurahan di Kota Banjarmasin. Wilayah yang ditampilkan merupakan kelurahan dengan hasil clustering pada data Januari–Februari 2026.' :
                            'Peta ini menampilkan persebaran hasil clustering K-Means berdasarkan tingkat dampak banjir pada 13 kabupaten/kota di Provinsi Kalimantan Selatan. Setiap titik merupakan titik representatif wilayah, bukan lokasi kantor pemerintahan.';
                    }
                }

                function render(data) {
                    current = data;
                    updateDatasetText();
                    layer.clearLayers();
                    items = [];

                    if (data.jenis_dataset === 'ROB' && data.poligon && Array.isArray(data.poligon.features)) {
                        data.poligon.features.forEach((feature) => {
                            const p = feature.properties || {};
                            const t = {
                                kelurahan: String(p.kelurahan || p.WADMKD || ''),
                                kecamatan: String(p.kecamatan || p.WADMKC || ''),
                                kabupaten_kota: String(p.kabupaten_kota || p.WADMKK || 'Kota Banjarmasin'),
                                tipe: 'Kelurahan',
                                cluster: Number(p.cluster),
                                geometry: feature.geometry
                            };
                            if (!t.kelurahan || !feature.geometry || ![1, 2, 3].includes(t.cluster)) return;
                            const warna = (CLUSTER[t.cluster] || {}).warna || p.warna || '#64748b';
                            const shape = L.geoJSON(feature, {
                                style: () => ({
                                    color: '#ffffff',
                                    weight: 1.5,
                                    opacity: 1,
                                    fillColor: warna,
                                    fillOpacity: 0.62
                                }),
                                onEachFeature: (f, lyr) => {
                                    lyr.bindTooltip(esc(t.kelurahan), {
                                        permanent: true,
                                        direction: 'center',
                                        className: 'pt-label',
                                        opacity: 1
                                    });
                                    lyr.bindPopup(popupHtml(t), {
                                        maxWidth: 280
                                    });
                                }
                            }).addTo(layer);
                            items.push({
                                i: items.length,
                                t,
                                shape
                            });
                        });
                    } else {
                        const pts = data.titik.slice().sort((a, b) =>
                            (b.cluster - a.cluster) || a.kabupaten_kota.localeCompare(b.kabupaten_kota, 'id')
                        );
                        pts.forEach((t) => {
                            const warna = (CLUSTER[t.cluster] || {}).warna || '#64748b';
                            const marker = L.marker([t.lat, t.lng], {
                                pane: 'markerPane',
                                icon: L.divIcon({
                                    className: 'pt-marker-icon',
                                    html: '<span class="pt-marker-halo" style="--c:' + warna +
                                        '"></span><span class="pt-marker-dot" style="--c:' + warna +
                                        '"></span>',
                                    iconSize: [30, 30],
                                    iconAnchor: [15, 15]
                                }),
                                keyboard: true,
                                title: t.kabupaten_kota
                            });
                            marker.bindTooltip(esc(t.kabupaten_kota), {
                                permanent: true,
                                direction: 'top',
                                offset: [0, -10],
                                className: 'pt-label',
                                opacity: 1,
                                pane: 'tooltipPane'
                            });
                            marker.bindPopup(popupHtml(t), {
                                autoPanPadding: [24, 24],
                                maxWidth: 280
                            });
                            marker.addTo(layer);
                            items.push({
                                i: items.length,
                                t,
                                marker
                            });
                        });
                    }
                    fit(true);
                    renderStats();
                    renderList();
                    updateEmpty();
                    updateLabels();
                    el.btnCsv.disabled = el.btnGeo.disabled = items.length === 0;
                }

                /* ---------- Panel statistik & daftar ---------- */

                function renderStats() {
                    const active = Number(el.cluster.value) || 0;
                    const isPrinting = el.root.classList.contains('pt-printing');

                    // Saat PDF dicetak dengan filter cluster,
                    // tampilkan hanya statistik cluster yang dipilih.
                    const selectedRow = current.stat.find((s) => s.cluster === active);

                    const statsToShow = (isPrinting && active) ?
                        current.stat.filter((s) => s.cluster === active) :
                        current.stat;

                    const totalToShow = active ?
                        (selectedRow ? selectedRow.jumlah : 0) :
                        current.total;
                    el.total.textContent = nfInt.format(totalToShow);

                    el.stats.innerHTML = statsToShow.map((s) => {
                        const c = CLUSTER[s.cluster];
                        if (!c) return '';

                        const on = active === s.cluster;

                        return '<button type="button" class="pt-stat' +
                            (on ? ' is-active' : '') +
                            '" style="--c:' + c.warna +
                            '" data-cluster="' + s.cluster +
                            '" aria-pressed="' + on + '">' +
                            '<span class="pt-dot"></span>' +
                            '<span><span class="pt-stat__name">' +
                            c.nama + ' (' + c.level +
                            ')</span><span class="pt-stat__desc">' +
                            c.desc + '</span></span>' +
                            '<span class="pt-stat__num"><strong>' +
                            nfInt.format(s.jumlah) +
                            '</strong><small>' +
                            nfPct.format(s.persen) +
                            '%</small></span>' +
                            '</button>';
                    }).join('');

                    el.seg.innerHTML = statsToShow.map((s) => {
                        const c = CLUSTER[s.cluster];

                        return c ?
                            '<i style="--c:' + c.warna +
                            '" data-w="' + Number(s.persen) + '"></i>' :
                            '';
                    }).join('');

                    requestAnimationFrame(() => requestAnimationFrame(() => {
                        el.seg.querySelectorAll('i').forEach((i) => {
                            i.style.width = i.dataset.w + '%';
                        });
                    }));

                    const expected = active ?
                        (selectedRow ? selectedRow.jumlah : 0) :
                        current.total;

                    const missing = Math.max(0, expected - items.length);

                    el.warnNum.textContent = nfInt.format(missing);
                    el.warn.classList.toggle('d-none', !missing);
                }


                function renderList() {
                    const q = norm(el.search.value.trim());

                    const rows = items
                        .filter((i) =>
                            !q || norm(
                                (i.t.kelurahan || i.t.kabupaten_kota || '') + ' ' + (i.t.kecamatan || i.t.tipe || '')
                            ).includes(q)
                        )
                        .sort((a, b) => byClusterThenName(a.t, b.t));

                    el.count.textContent = nfInt.format(rows.length);

                    if (!rows.length) {
                        el.list.innerHTML = '<div class="pt-list__empty">' +
                            (items.length ?
                                'Tidak ada wilayah yang cocok.' :
                                'Belum ada wilayah untuk ditampilkan.') +
                            '</div>';
                        return;
                    }

                    el.list.innerHTML = rows.map((i) => {
                        const c = CLUSTER[i.t.cluster] || {
                            warna: '#64748b',
                            level: '-'
                        };

                        return '<button type="button" class="pt-item" style="--c:' + c.warna +
                            '" data-i="' + i.i + '">' +
                            '<span class="pt-dot"></span>' +
                            '<span><span class="pt-item__name">' +
                            esc(i.t.kelurahan || i.t.kabupaten_kota) +
                            '</span><span class="pt-item__sub">' +
                            esc(i.t.kecamatan || i.t.tipe || '-') +
                            '</span></span>' +
                            '<span class="pt-pill">' + c.level + '</span></button>';
                    }).join('');
                }

                function focusItem(it) {
                    if (!it) return;
                    if (window.matchMedia('(max-width: 1199.98px)').matches) {
                        el.card.scrollIntoView({
                            behavior: 'smooth',
                            block: 'center'
                        });
                    }
                    if (it.shape && it.shape.getBounds) {
                        const b = it.shape.getBounds();
                        if (b.isValid()) {
                            map.fitBounds(b, {
                                padding: [35, 35],
                                maxZoom: 15
                            });
                            it.shape.eachLayer((lyr) => lyr.openPopup && lyr.openPopup());
                        }
                        return;
                    }
                    const target = L.latLng(it.t.lat, it.t.lng);
                    const already = map.getZoom() >= 15 && map.getCenter().distanceTo(target) < 5;
                    if (already) {
                        it.marker.openPopup();
                        return;
                    }
                    map.once('moveend', () => it.marker.openPopup());
                    map.flyTo(target, Math.max(map.getZoom(), 15), {
                        duration: 0.7
                    });
                }

                /* ---------- Label & status ---------- */
                function updateLabels() {
                    const showLabels = el.labels.checked;

                    el.map.classList.toggle(
                        'pt-nolabels',
                        !showLabels
                    );

                    el.hint.classList.add('d-none');
                }


                function setLoading(on) {
                    el.loading.classList.toggle('is-on', on);
                    el.map.setAttribute('aria-busy', on ? 'true' : 'false');
                }

                function updateEmpty() {
                    const empty = items.length === 0;
                    el.empty.classList.toggle('is-on', empty);
                    if (!empty) return;
                    if (!current.total) {
                        el.emptyTitle.textContent = 'Belum ada hasil clustering';
                        el.emptyText.textContent = 'Data clustering tahun ' + selectedText(el.tahun) +
                            ' belum tersedia. Jalankan Proses K-Means terlebih dahulu.';
                    } else {
                        el.emptyTitle.textContent = 'Tidak ada wilayah untuk ditampilkan';
                        el.emptyText.textContent = current.jenis_dataset === 'ROB' ?
                            'Belum ada poligon kelurahan yang cocok dengan hasil clustering ROB.' :
                            'Belum ada kabupaten/kota dengan koordinat representatif pada filter ini.';
                    }
                }

                function showError(status) {
                    let msg = 'Terjadi kesalahan saat mengambil data. Periksa koneksi internet, lalu coba lagi.';
                    if (status === 401 || status === 419) msg =
                        'Sesi Anda sudah berakhir. Muat ulang halaman dan masuk kembali.';
                    else if (status === 422) msg = 'Filter yang dipilih tidak valid. Pilih tahun lain, lalu coba lagi.';
                    else if (status >= 500) msg = 'Server sedang bermasalah. Coba lagi beberapa saat lagi.';
                    el.errorText.textContent = msg;
                    el.error.classList.add('is-on');
                }

                function normalize(d) {
                    const titik = (Array.isArray(d && d.titik) ? d.titik : [])
                        .map((t) => ({
                            kabupaten_kota: String(t.kabupaten_kota == null ? '' : t.kabupaten_kota),
                            tipe: String(t.tipe == null ? '-' : t.tipe),
                            lat: Number(t.lat),
                            lng: Number(t.lng),
                            cluster: Number(t.cluster)
                        }))
                        .filter((t) => t.kabupaten_kota !== '' && Number.isFinite(t.lat) &&
                            Number.isFinite(t.lng) && t.lat >= -90 && t.lat <= 90 &&
                            t.lng >= -180 && t.lng <= 180);
                    const stat = (Array.isArray(d && d.stat) ? d.stat : []).map((s) => ({
                        cluster: Number(s.cluster),
                        jumlah: Number(s.jumlah) || 0,
                        persen: Number(s.persen) || 0
                    }));
                    const poligon = d && d.poligon && Array.isArray(d.poligon.features) ?
                        d.poligon : {
                            type: 'FeatureCollection',
                            features: []
                        };
                    return {
                        total: Number(d && d.total) || 0,
                        stat,
                        titik,
                        poligon,
                        jenis_dataset: String(d && d.jenis_dataset || 'DIBI').toUpperCase()
                    };
                }

                /* ---------- Ambil data ---------- */
                function syncUrl() {
                    const p = new URLSearchParams();

                    if (el.proses) {
                        p.set('proses_id', el.proses.value);
                    }

                    p.set('tahun', el.tahun.value);

                    if (el.cluster.value) {
                        p.set('cluster', el.cluster.value);
                    }

                    history.replaceState(null, '', location.pathname + '?' + p.toString());
                }

                function updateMeta() {
                    const tgl = new Date().toLocaleDateString('id-ID', {
                        day: 'numeric',
                        month: 'long',
                        year: 'numeric'
                    });

                    const versi = el.proses ?
                        selectedText(el.proses) :
                        'Proses K-Means';

                    el.printMeta.textContent =
                        versi + ', Tahun ' + selectedText(el.tahun) +
                        ', ' + selectedText(el.cluster).toLowerCase() +
                        '. Dicetak ' + tgl + '.';
                }

                async function muat() {
                    syncUrl();
                    updateMeta();
                    if (controller) controller.abort();
                    controller = new AbortController();
                    const mine = ++seq;

                    el.error.classList.remove('is-on');
                    setLoading(true);

                    const qs = new URLSearchParams({
                        proses_id: el.proses.value,
                        tahun_id: el.tahun.value
                    });
                    if (el.cluster.value) qs.set('cluster', el.cluster.value);

                    try {
                        const res = await fetch(URL_DATA + '?' + qs.toString(), {
                            headers: {
                                'Accept': 'application/json',
                                'X-Requested-With': 'XMLHttpRequest'
                            },
                            credentials: 'same-origin',
                            signal: controller.signal
                        });
                        if (!res.ok) {
                            const err = new Error('HTTP ' + res.status);
                            err.status = res.status;
                            throw err;
                        }
                        const data = await res.json();
                        if (mine !== seq) return;
                        render(normalize(data));
                    } catch (e) {
                        if (e.name === 'AbortError') return;
                        console.error('Peta:', e);
                        if (mine === seq) showError(e.status || 0);
                    } finally {
                        if (mine === seq) setLoading(false);
                    }
                }

                /* ---------- Export ---------- */
                function download(name, text, type) {
                    const url = URL.createObjectURL(new Blob([text], {
                        type: type
                    }));
                    const a = document.createElement('a');
                    a.href = url;
                    a.download = name;
                    document.body.appendChild(a);
                    a.click();
                    a.remove();
                    setTimeout(() => URL.revokeObjectURL(url), 1000);
                }

                function fileBase() {
                    const th = selectedText(el.tahun).replace(/[^\w-]+/g, '-');
                    return 'peta-clustering-' + th + (el.cluster.value ? '-cluster' + el.cluster.value : '');
                }

                function csvText(v) {
                    let s = String(v == null ? '' : v);
                    if (/^[=+\-@]/.test(s)) s = "'" + s; // cegah formula injection di Excel
                    return /[";\r\n]/.test(s) ? '"' + s.replace(/"/g, '""') + '"' : s;
                }

                el.btnCsv.addEventListener('click', () => {
                    const head = ['Nama Wilayah', 'Kecamatan', 'Kabupaten/Kota', 'Jenis Geometri', 'Cluster',
                        'Kategori', 'Latitude', 'Longitude'
                    ];
                    const rows = items.map((item) => {
                        const t = item.t;
                        let lat = '',
                            lng = '';
                        if (item.marker) {
                            const ll = item.marker.getLatLng();
                            lat = String(ll.lat).replace('.', ',');
                            lng = String(ll.lng).replace('.', ',');
                        }
                        return [
                            csvText(t.kelurahan || t.kabupaten_kota), csvText(t.kecamatan || ''),
                            csvText(t.kabupaten_kota || ''), item.shape ? 'Polygon' : 'Point',
                            t.cluster, (CLUSTER[t.cluster] || {}).level || '', lat, lng
                        ];
                    });
                    const csv = '\ufeff' + [head, ...rows].map((r) => r.join(';')).join('\r\n');
                    download(fileBase() + '.csv', csv, 'text/csv;charset=utf-8;');
                });

                el.btnGeo.addEventListener('click', () => {
                    let features = [];
                    if (current.jenis_dataset === 'ROB') {
                        features = (current.poligon.features || []).map((f) => ({
                            ...f,
                            properties: {
                                ...(f.properties || {})
                            }
                        }));
                    } else {
                        features = current.titik.map((t) => ({
                            type: 'Feature',
                            geometry: {
                                type: 'Point',
                                coordinates: [t.lng, t.lat]
                            },
                            properties: {
                                kabupaten_kota: t.kabupaten_kota,
                                tipe: t.tipe,
                                jenis_titik: 'Titik representatif wilayah',
                                cluster: t.cluster,
                                kategori: (CLUSTER[t.cluster] || {}).level || ''
                            }
                        }));
                    }
                    download(fileBase() + '.geojson', JSON.stringify({
                            type: 'FeatureCollection',
                            features
                        }, null, 2),
                        'application/geo+json');
                });

                /* ---------- Cetak ---------- */


                async function preparePrint() {
                    if (!savedView) {
                        savedView = {
                            center: map.getCenter(),
                            zoom: map.getZoom()
                        };
                    }

                    updateMeta();

                    el.root.classList.add('pt-printing');

                    // Tampilkan label saat cetak.
                    el.map.classList.remove('pt-nolabels');

                    // Pastikan semua marker dan label terlihat.
                    items.forEach((item) => {
                        if (item.marker) {
                            item.marker.setOpacity(1);
                            const tooltip = item.marker.getTooltip();
                            if (tooltip) item.marker.openTooltip();
                        } else if (item.shape) {
                            item.shape.eachLayer((lyr) => {
                                if (lyr.getTooltip && lyr.getTooltip()) lyr.openTooltip();
                            });
                        }
                    });

                    renderStats();

                    // Tunggu perubahan layout diterapkan.
                    await new Promise(resolve => {
                        requestAnimationFrame(() => {
                            requestAnimationFrame(resolve);
                        });
                    });

                    // Perbarui ukuran peta terlebih dahulu.
                    map.invalidateSize({
                        animate: false,
                        pan: false
                    });

                    await new Promise(resolve => setTimeout(resolve, 300));

                    // Sesuaikan peta dengan seluruh titik setelah ukuran stabil.
                    fit(false);

                    // Tunggu posisi marker dan tile selesai diperbarui.
                    await new Promise(resolve => {
                        requestAnimationFrame(() => {
                            requestAnimationFrame(resolve);
                        });
                    });

                    await new Promise(resolve => setTimeout(resolve, 300));

                    console.log('PEMERIKSAAN PETA CETAK:', {
                        lebar: el.map.clientWidth,
                        tinggi: el.map.clientHeight,
                        zoom: map.getZoom(),
                        pusat: map.getCenter(),
                        jumlahMarker: items.length,
                        posisiMarker: items.map(item => ({
                            nama: item.t.kabupaten_kota,
                            posisi: map.latLngToContainerPoint(item.marker.getLatLng())
                        }))
                    });
                }


                async function waitForMapTiles(timeout = 30000) {
                    const start = Date.now();
                    let lastSignature = '';
                    let stableSince = 0;

                    while (Date.now() - start < timeout) {
                        const tiles = Array.from(
                            el.map.querySelectorAll('.leaflet-tile')
                        );

                        const loaded = tiles.length > 0 && tiles.every(tile =>
                            tile.complete && tile.naturalWidth > 0
                        );

                        const signature = tiles
                            .map(tile => tile.currentSrc || tile.src)
                            .sort()
                            .join('|');

                        if (loaded && signature === lastSignature) {
                            if (!stableSince) {
                                stableSince = Date.now();
                            }

                            // Pastikan susunan tile stabil minimal 1 detik.
                            if (Date.now() - stableSince >= 1000) {
                                await new Promise(resolve => {
                                    requestAnimationFrame(() => {
                                        requestAnimationFrame(resolve);
                                    });
                                });

                                return true;
                            }
                        } else {
                            lastSignature = signature;
                            stableSince = 0;
                        }

                        await new Promise(resolve => setTimeout(resolve, 200));
                    }

                    console.warn('Tile peta belum stabil setelah 30 detik.');
                    return false;
                }


                function afterPrint() {
                    el.root.classList.remove('pt-printing');

                    renderStats();

                    // Kembalikan label sesuai pengaturan pengguna.
                    updateLabels();

                    setTimeout(() => {
                        map.invalidateSize({
                            animate: false,
                            pan: false
                        });

                        if (savedView) {
                            map.setView(savedView.center, savedView.zoom, {
                                animate: false
                            });

                            savedView = null;
                        }
                    }, 100);
                }



                el.btnPrint.addEventListener('click', async () => {
                    await preparePrint();

                    // Tunggu seluruh tile peta selesai dimuat.
                    const tilesReady = await waitForMapTiles(30000);

                    if (!tilesReady) {
                        console.warn('Peta belum sepenuhnya siap dicetak.');
                    }

                    // Beri kesempatan browser menyelesaikan render.
                    await new Promise(resolve => {
                        requestAnimationFrame(() => {
                            requestAnimationFrame(resolve);
                        });
                    });

                    // Cetak tanpa memanggil invalidateSize lagi.
                    window.print();
                });


                window.addEventListener('beforeprint', () => {
                    // Hitung ulang ukuran peta setelah masuk mode cetak.
                    map.invalidateSize({
                        animate: false,
                        pan: false
                    });

                    // Sesuaikan kembali posisi seluruh marker.
                    fit(false);

                    // Pastikan semua marker dan label terlihat.
                    items.forEach((item) => {
                        if (item.marker) {
                            item.marker.setOpacity(1);
                            const tooltip = item.marker.getTooltip();
                            if (tooltip) item.marker.openTooltip();
                        } else if (item.shape) {
                            item.shape.eachLayer((lyr) => {
                                if (lyr.getTooltip && lyr.getTooltip()) lyr.openTooltip();
                            });
                        }
                    });
                });

                window.addEventListener('afterprint', afterPrint);



                /* ---------- Event ---------- */
                el.proses.addEventListener('change', () => {
                    const url = new URL(location.href);

                    url.search = '';
                    url.searchParams.set('proses_id', el.proses.value);

                    location.href = url.toString();
                });

                el.tahun.addEventListener('change', muat);
                el.cluster.addEventListener('change', muat);
                el.retry
                    .addEventListener('click', muat);
                el.labels.addEventListener('change', updateLabels);
                el.search
                    .addEventListener('input', renderList);
                map.on('zoomend', updateLabels);

                el.stats.addEventListener('click', (e) => {
                    const btn = e.target.closest('.pt-stat');
                    if (!btn) return;
                    el.cluster.value = (el.cluster.value === btn.dataset.cluster) ? '' : btn.dataset
                        .cluster;
                    muat();
                });
                el.list.addEventListener('click', (e) => {
                    const btn = e.target.closest('.pt-item');
                    if (btn) focusItem(items[Number(btn.dataset.i)]);
                });

                /* ---------- Mulai (baca filter dari URL) ---------- */
                (function initFromUrl() {
                    const p = new URLSearchParams(location.search);
                    const th = p.get('tahun');
                    if (th && Array.prototype.some.call(el.tahun.options, (o) => o.value === th)) el.tahun
                        .value =
                        th;
                    const cl = p.get('cluster');
                    if (cl === '1' || cl === '2' || cl === '3') el.cluster.value = cl;
                })();

                el.btnCsv.disabled = el.btnGeo.disabled = true;
                requestAnimationFrame(() => map
                    .invalidateSize());
                updateLabels();
                muat();
            })();
        </script>
    @endpush
@endif
