<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'BPBD Banjarmasin')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {{-- Style sidebar (ditaruh setelah app.css supaya menang atas style lama) --}}
    <style>
        :root {
            --sb-w: 17.5rem;
        }

        /* ================= SIDEBAR ================= */
        .app-sidebar.sb {
            width: var(--sb-w);
            height: 100vh;
            z-index: 1040;
            color: #fff;
            background: linear-gradient(180deg, #1e40af 0%, #1d4ed8 48%, #0b3a9e 100%);
            border: 0;
            box-shadow: 4px 0 24px -8px rgb(15 23 42 / 0.35);
            overflow: hidden;
            transition: transform 0.28s ease;
        }

        /* cahaya dekoratif di pojok atas */
        .app-sidebar.sb::before {
            content: "";
            position: absolute;
            top: -7rem;
            right: -7rem;
            width: 16rem;
            height: 16rem;
            border-radius: 50%;
            background: radial-gradient(circle, rgb(255 255 255 / 0.18), transparent 65%);
            pointer-events: none;
        }

        .app-sidebar.sb>* {
            position: relative;
        }

        /* ---- Brand ---- */
        .sb-brand {
            display: flex;
            align-items: center;
            gap: 0.875rem;
            padding: 1.25rem 1.25rem 1.125rem;
            color: #fff;
            text-decoration: none;
            border-bottom: 1px solid rgb(255 255 255 / 0.14);
        }

        .sb-brand:hover {
            color: #fff;
        }

        .sb-logo {
            display: grid;
            place-items: center;
            width: 3rem;
            height: 3rem;
            padding: 0.25rem;
            flex-shrink: 0;
            background: #fff;
            /* latar putih agar logo tidak tembus pandang */
            border-radius: 0.875rem;
            box-shadow: 0 6px 14px -4px rgb(0 0 0 / 0.35);
        }

        .sb-logo img {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .sb-brand__text {
            display: flex;
            flex-direction: column;
            min-width: 0;
            line-height: 1.2;
        }

        .sb-brand__text strong {
            font-size: 1.25rem;
            font-weight: 800;
            letter-spacing: 0.02em;
            color: #fff;
            opacity: 1;
        }

        .sb-brand__text span {
            margin-top: 0.125rem;
            font-size: 0.8125rem;
            font-weight: 600;
            color: #fff;
            opacity: 1;
            /* teks tidak transparan */
        }

        /* ---- Navigasi ---- */
        .sb-nav {
            flex: 1 1 auto;
            min-height: 0;
            overflow-y: auto;
            padding: 0.5rem 0.875rem 1rem;
            scrollbar-width: thin;
            scrollbar-color: #3b6fe0 transparent;
        }

        .sb-nav::-webkit-scrollbar {
            width: 6px;
        }

        .sb-nav::-webkit-scrollbar-thumb {
            background: #3b6fe0;
            border-radius: 4px;
        }

        .sb-section {
            margin: 1.125rem 0.5rem 0.5rem;
            font-size: 0.6875rem;
            font-weight: 700;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            color: #9cc0ff;
        }

        .sb-section:first-child {
            margin-top: 0.75rem;
        }

        .sb-nav form {
            margin: 0;
        }

        .sb-link {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            width: 100%;
            margin-bottom: 0.25rem;
            padding: 0.5rem 0.75rem 0.5rem 0.5rem;
            font: inherit;
            font-size: 0.9375rem;
            font-weight: 500;
            text-align: left;
            text-decoration: none;
            color: #e4eeff;
            background: transparent;
            border: 0;
            border-radius: 0.875rem;
            cursor: pointer;
            transition: background 0.18s ease, color 0.18s ease, transform 0.18s ease, box-shadow 0.18s ease;
        }

        .sb-ico {
            display: grid;
            place-items: center;
            width: 2.25rem;
            height: 2.25rem;
            flex-shrink: 0;
            font-size: 1.0625rem;
            color: #fff;
            background: rgb(255 255 255 / 0.12);
            border-radius: 0.625rem;
            transition: background 0.18s ease, transform 0.18s ease;
        }

        .sb-link:hover {
            color: #fff;
            background: rgb(255 255 255 / 0.13);
            transform: translateX(2px);
        }

        .sb-link:hover .sb-ico {
            background: rgb(255 255 255 / 0.2);
        }

        .sb-link:focus-visible {
            outline: 3px solid rgb(255 255 255 / 0.55);
            outline-offset: 1px;
        }

        .sb-link.is-active {
            color: #A94713;
            font-weight: 700;
            background: #fff;
            box-shadow: 0 8px 18px -6px rgb(0 0 0 / 0.35);
            transform: none;
        }

        .sb-link.is-active .sb-ico {
            color: #fff;
            background: linear-gradient(135deg, #F49A50, #B94F18);
            box-shadow: 0 4px 10px -2px rgb(185 79 24 / 0.25);
        }

        .sb-link.is-active::after {
            content: "";
            margin-left: auto;
            width: 0.375rem;
            height: 0.375rem;
            border-radius: 50%;
            background: #2563eb;
        }

        /* ---- Footer ---- */
        .sb-footer {
            padding: 0.875rem;
            border-top: 1px solid rgb(255 255 255 / 0.14);
            background: rgb(8 30 90 / 0.28);
        }

        .sb-user {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            margin-bottom: 0.75rem;
            padding: 0.5rem;
            color: #fff;
            text-decoration: none;
            border-radius: 0.875rem;
            transition: background 0.18s ease;
        }

        .sb-user:hover {
            background: rgb(255 255 255 / 0.1);
            color: #fff;
        }

        .sb-user__avatar {
            display: grid;
            place-items: center;
            width: 2.25rem;
            height: 2.25rem;
            flex-shrink: 0;
            font-size: 0.9375rem;
            font-weight: 700;
            color: #A94713;
            background: #FFE3CF;
            border-radius: 50%;
        }

        .sb-user__text {
            min-width: 0;
            line-height: 1.25;
        }

        .sb-user__name {
            display: block;
            overflow: hidden;
            font-size: 0.875rem;
            font-weight: 600;
            color: #fff;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .sb-user__role {
            display: block;
            font-size: 0.75rem;
            color: #b9d3ff;
            text-transform: capitalize;
        }

        .sb-logout {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            width: 100%;
            height: 2.5rem;
            font: inherit;
            font-size: 0.875rem;
            font-weight: 600;
            color: #fff;
            background: rgb(255 255 255 / 0.1);
            border: 1px solid rgb(255 255 255 / 0.3);
            border-radius: 0.75rem;
            cursor: pointer;
            transition: background 0.18s ease, border-color 0.18s ease, transform 0.18s ease;
        }

        .sb-logout:hover {
            background: #ef4444;
            border-color: #ef4444;
            transform: translateY(-1px);
        }

        .sb-logout:focus-visible {
            outline: 3px solid rgb(255 255 255 / 0.55);
            outline-offset: 2px;
        }

        /* ---- Backdrop (mobile) ---- */
        .sb-backdrop {
            position: fixed;
            inset: 0;
            z-index: 1035;
            background: rgb(15 23 42 / 0.55);
            backdrop-filter: blur(2px);
            opacity: 0;
            visibility: hidden;
            transition: opacity 0.25s ease, visibility 0.25s ease;
        }

        .sb-backdrop.is-open {
            opacity: 1;
            visibility: visible;
        }

        /* ---- Responsif ---- */
        @media (max-width: 991.98px) {
            .app-sidebar.sb {
                transform: translateX(-100%) !important;
            }

            .app-sidebar.sb.is-open {
                transform: translateX(0) !important;
            }

            .main-content {
                margin-left: 0 !important;
            }
        }

        @media (min-width: 992px) {
            .app-sidebar.sb {
                transform: none !important;
            }

            .main-content {
                margin-left: var(--sb-w) !important;
            }

            .sb-backdrop {
                display: none;
            }
        }

        @media (prefers-reduced-motion: reduce) {

            .app-sidebar.sb,
            .sb-link,
            .sb-ico,
            .sb-logout,
            .sb-backdrop {
                transition: none !important;
            }
        }

        /* ================= TOPBAR ================= */
        .topbar.tb {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 0.75rem 1rem;
            background: rgb(255 255 255 / 0.88);
            -webkit-backdrop-filter: blur(10px) saturate(1.4);
            backdrop-filter: blur(10px) saturate(1.4);
            border-bottom: 1px solid #E7E2DA;
            transition: box-shadow 0.2s ease;
        }

        @media (min-width: 992px) {
            .topbar.tb {
                padding: 0.875rem 1.75rem;
            }
        }

        .topbar.tb.is-scrolled {
            box-shadow: 0 10px 24px -14px rgb(15 23 42 / 0.3);
        }

        /* garis aksen oranye khas BPBD */
        .topbar.tb::after {
            content: "";
            position: absolute;
            left: 0;
            right: 0;
            bottom: -1px;
            height: 2px;
            background: linear-gradient(90deg, #f97316 0%, #fb923c 14%, rgb(251 146 60 / 0) 42%);
            pointer-events: none;
        }

        .tb-toggle {
            display: grid;
            place-items: center;
            width: 2.5rem;
            height: 2.5rem;
            flex-shrink: 0;
            padding: 0;
            font-size: 1.375rem;
            color: #A94713;
            background: #fff;
            border: 1px solid #dbeafe;
            border-radius: 0.75rem;
            box-shadow: 0 1px 2px rgb(15 23 42 / 0.06);
            cursor: pointer;
            transition: background 0.18s ease, transform 0.18s ease;
        }

        .tb-toggle:hover {
            background: #FFF3E9;
            transform: translateY(-1px);
        }

        .tb-toggle:focus-visible {
            outline: 3px solid #F4C7A5;
            outline-offset: 1px;
        }

        .tb-title {
            position: relative;
            flex: 1 1 auto;
            min-width: 0;
            padding-left: 0.875rem;
            line-height: 1.25;
        }

        .tb-title::before {
            content: "";
            position: absolute;
            left: 0;
            top: 0.125rem;
            bottom: 0.125rem;
            width: 0.25rem;
            border-radius: 9999px;
            background: linear-gradient(180deg, #F49A50, #A94713);
        }

        .tb-eyebrow {
            display: block;
            font-size: 0.6875rem;
            font-weight: 600;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: #64748b;
        }

        .tb-heading {
            display: block;
            overflow: hidden;
            font-size: 0.9375rem;
            font-weight: 700;
            color: #0f172a;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        @media (min-width: 992px) {
            .tb-heading {
                font-size: 1.0625rem;
            }
        }

        .tb-right {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            flex-shrink: 0;
        }

        .tb-chip {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            height: 2.25rem;
            padding: 0 0.875rem;
            font-size: 0.8125rem;
            font-weight: 600;
            color: #334155;
            white-space: nowrap;
            background: #F7F4EF;
            border: 1px solid #E7E2DA;
            border-radius: 9999px;
        }

        .tb-chip i {
            font-size: 0.9375rem;
            color: #B94F18;
        }

        .tb-chip small {
            font-size: 0.6875rem;
            font-weight: 700;
            letter-spacing: 0.04em;
            opacity: 0.85;
        }

        .tb-chip--clock {
            color: #fff;
            font-variant-numeric: tabular-nums;
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
            border-color: transparent;
            box-shadow: 0 4px 10px -3px rgb(37 99 235 / 0.55);
        }

        .tb-chip--clock i {
            color: #fff;
        }

        @media (max-width: 767.98px) {
            .tb-chip--date {
                display: none;
            }
        }

        @media (max-width: 575.98px) {
            .tb-eyebrow {
                display: none;
            }

            .tb-chip--clock small {
                display: none;
            }
        }


        /* ==========================================
   RESPONSIVE MAIN LAYOUT
   SIDEBAR DAN HEADER TETAP
   ========================================== */

        .main-content {
            width: calc(100% - var(--sb-w));
            min-width: 0;
            min-height: 100vh;
            overflow-x: clip;
        }

        .main-content>section {
            width: 100%;
            min-width: 0;
            max-width: none;
        }

        /* Header tetap memenuhi area konten */
        .topbar.tb {
            width: 100%;
            min-width: 0;
            flex-shrink: 0;
        }

        /* Desktop */
        @media (min-width: 992px) {
            .main-content {
                margin-left: var(--sb-w) !important;
                width: calc(100% - var(--sb-w));
            }
        }

        /* Tablet dan HP */
        @media (max-width: 991.98px) {
            .main-content {
                width: 100%;
                margin-left: 0 !important;
            }
        }
    </style>



    <style>
        /* =========================================================
           BPBD MODERN THEME — DARK NAVY SIDEBAR
           Presentation-only overrides. Blade logic and JS unchanged.
           ========================================================= */
        :root {
            --sb-w: 17.5rem;
            --bpbd-navy: #17263A;
            --bpbd-navy-deep: #101C2D;
            --bpbd-navy-soft: #22364F;
            --bpbd-orange: #E87519;
            --bpbd-orange-dark: #C85D16;
            --bpbd-orange-light: #FFF1E7;
            --bpbd-canvas: #F3F1ED;
            --bpbd-border: #E7E2DA;
            --bpbd-text: #263445;
            --bpbd-muted: #788292;
        }

        /* Sidebar */
        .app-sidebar.sb {
            background: linear-gradient(180deg, #1C2D43 0%, #17263A 52%, #101C2D 100%) !important;
            color: #F8FAFC !important;
            border-right: 1px solid rgba(255, 255, 255, .07) !important;
            box-shadow: 8px 0 28px rgba(15, 23, 42, .16) !important;
        }

        .app-sidebar.sb::before {
            background: radial-gradient(circle, rgba(232, 117, 25, .17), transparent 68%) !important;
        }

        .sb-brand {
            border-bottom: 1px solid rgba(255, 255, 255, .10) !important;
        }

        .sb-logo {
            border-radius: 12px !important;
            box-shadow: 0 5px 16px rgba(0, 0, 0, .22) !important;
        }

        .sb-brand__text strong {
            color: #FFFFFF !important;
        }

        .sb-brand__text span {
            color: #C7D2E0 !important;
        }

        .sb-nav {
            scrollbar-color: #52647A transparent !important;
        }

        .sb-nav::-webkit-scrollbar-thumb {
            background: #52647A !important;
            border-radius: 8px !important;
        }

        .sb-section {
            color: #91A2B8 !important;
            letter-spacing: .11em !important;
            font-size: .66rem !important;
            font-weight: 750 !important;
        }

        .sb-link {
            color: #DCE5EF !important;
            background: transparent !important;
            border: 1px solid transparent !important;
            border-radius: 11px !important;
            font-weight: 500 !important;
            transition: background .18s ease, color .18s ease, border-color .18s ease, transform .18s ease !important;
        }

        .sb-link:hover {
            color: #FFFFFF !important;
            background: rgba(255, 255, 255, .09) !important;
            border-color: rgba(255, 255, 255, .06) !important;
            transform: translateX(2px);
        }

        .sb-ico {
            color: #D8E1EC !important;
            background: rgba(255, 255, 255, .08) !important;
            border: 1px solid rgba(255, 255, 255, .06) !important;
            border-radius: 9px !important;
        }

        .sb-link:hover .sb-ico {
            color: #FFFFFF !important;
            background: rgba(232, 117, 25, .22) !important;
        }

        .sb-link.is-active,
        .sb-link.active {
            color: #FFFFFF !important;
            background: linear-gradient(100deg, rgba(232, 117, 25, .22), rgba(232, 117, 25, .10)) !important;
            border-color: rgba(232, 117, 25, .36) !important;
            box-shadow: inset 3px 0 0 #E87519, 0 5px 14px rgba(0, 0, 0, .10) !important;
            font-weight: 700 !important;
            transform: none !important;
        }

        .sb-link.is-active .sb-ico,
        .sb-link.active .sb-ico {
            color: #FFFFFF !important;
            background: linear-gradient(135deg, #F18A36, #C85D16) !important;
            border-color: transparent !important;
            box-shadow: 0 4px 10px rgba(232, 117, 25, .22) !important;
        }

        .sb-link.is-active::after,
        .sb-link.active::after {
            background: #F49A50 !important;
        }

        /* Sidebar user and logout */
        .sb-footer {
            background: rgba(7, 15, 27, .34) !important;
            border-top: 1px solid rgba(255, 255, 255, .10) !important;
        }

        .sb-user {
            background: rgba(255, 255, 255, .045) !important;
            border-radius: 11px !important;
        }

        .sb-user:hover {
            background: rgba(255, 255, 255, .09) !important;
        }

        .sb-user__avatar {
            color: #FFFFFF !important;
            background: linear-gradient(135deg, #F18A36, #C85D16) !important;
        }

        .sb-user__name {
            color: #FFFFFF !important;
        }

        .sb-user__role {
            color: #AAB9CB !important;
        }

        .sb-logout {
            color: #DCE5EF !important;
            background: rgba(255, 255, 255, .055) !important;
            border: 1px solid rgba(255, 255, 255, .16) !important;
            border-radius: 10px !important;
        }

        .sb-logout:hover {
            color: #FFFFFF !important;
            background: #B93838 !important;
            border-color: #B93838 !important;
        }

        .sb-backdrop {
            background: rgba(8, 15, 27, .62) !important;
        }

        /* Topbar */
        .topbar.tb {
            background: rgba(255, 255, 255, .96) !important;
            border-bottom: 1px solid var(--bpbd-border) !important;
            box-shadow: 0 2px 10px rgba(38, 52, 69, .035);
        }

        .topbar.tb::after {
            height: 2px !important;
            background: linear-gradient(90deg, #E87519, #F4A35F, transparent 58%) !important;
        }

        .tb-toggle {
            color: var(--bpbd-navy) !important;
            background: #FFFFFF !important;
            border: 1px solid var(--bpbd-border) !important;
            border-radius: 10px !important;
        }

        .tb-toggle:hover {
            color: var(--bpbd-orange-dark) !important;
            background: var(--bpbd-orange-light) !important;
        }

        .tb-title::before {
            background: linear-gradient(180deg, #F49A50, #C85D16) !important;
        }

        .tb-eyebrow {
            color: var(--bpbd-muted) !important;
        }

        .tb-heading {
            color: var(--bpbd-text) !important;
        }

        .tb-chip {
            color: #354052 !important;
            background: #F7F5F1 !important;
            border-color: var(--bpbd-border) !important;
        }

        .tb-chip i {
            color: var(--bpbd-orange-dark) !important;
        }

        .tb-chip--clock {
            color: #FFFFFF !important;
            background: linear-gradient(135deg, #D96B18, #B94F13) !important;
            border-color: transparent !important;
            box-shadow: 0 4px 10px rgba(185, 79, 19, .20) !important;
        }

        .tb-chip--clock i {
            color: #FFFFFF !important;
        }

        /* Shared page canvas */
        body,
        .main-content {
            background: var(--bpbd-canvas) !important;
        }

        .main-content {
            color: var(--bpbd-text);
        }

        .main-content a:not(.btn):not(.sb-link) {
            color: #A94B13;
        }

        .main-content a:not(.btn):not(.sb-link):hover {
            color: #7F3C16;
        }

        @media (max-width: 991.98px) {
            .app-sidebar.sb {
                box-shadow: 10px 0 34px rgba(8, 15, 27, .30) !important;
            }
        }
    </style>

    @stack('styles')

    <style id="bpbd-modern-global">
        :root {
            --bpbd-ink: #1D2B3D;
            --bpbd-navy: #17263A;
            --bpbd-navy-2: #22364F;
            --bpbd-orange: #E87519;
            --bpbd-orange-dark: #C85D16;
            --bpbd-canvas: #EAE7E0;
            --bpbd-surface: #F5F1E9;
            --bpbd-surface-2: #EEE9DF;
            --bpbd-line: #DDD6CA;
            --bpbd-muted: #77808B;
            --bpbd-shadow: 0 10px 28px rgba(29,43,61,.07);
        }
        body { background: var(--bpbd-canvas) !important; color: var(--bpbd-ink); }
        .main-content { background: var(--bpbd-canvas) !important; color: var(--bpbd-ink); }
        .main-content > section { background: transparent; }
        .app-sidebar.sb {
            background: linear-gradient(180deg,#1C2D43 0%,#17263A 58%,#101C2D 100%) !important;
            box-shadow: 7px 0 24px rgba(15,23,42,.14) !important;
        }
        .sb-link { color:#DCE5EF !important; }
        .sb-link:hover { background:rgba(255,255,255,.08) !important; color:#fff !important; }
        .sb-link.is-active {
            background:linear-gradient(100deg,rgba(232,117,25,.24),rgba(232,117,25,.09)) !important;
            border:1px solid rgba(232,117,25,.34) !important;
            box-shadow:inset 3px 0 0 var(--bpbd-orange) !important;
        }
        .sb-link.is-active .sb-ico { background:linear-gradient(135deg,#F18A36,#C85D16) !important; color:#fff !important; }
        .topbar.tb { background:rgba(247,244,237,.97) !important; border-bottom:1px solid var(--bpbd-line) !important; }
        .tb-title::before { background:linear-gradient(180deg,#F49A50,#C85D16) !important; }
        .tb-heading { color:var(--bpbd-ink) !important; }
        .tb-chip { background:#EEE9DF !important; border-color:var(--bpbd-line) !important; color:#354052 !important; }
        .tb-chip--clock { background:linear-gradient(135deg,#E87519,#C85D16) !important; color:#fff !important; }
        .tb-chip--clock i { color:#fff !important; }

        /* Consistent page typography and spacing */
        .main-content h1,.main-content h2,.main-content h3,.main-content h4 { color:var(--bpbd-ink); letter-spacing:-.025em; }
        .main-content .text-muted { color:var(--bpbd-muted) !important; }
        .main-content .container-fluid { max-width: none; }
        .main-content .btn { border-radius:10px; font-weight:650; transition:all .18s ease; }
        .main-content .btn-primary {
            color:#fff !important; background:linear-gradient(135deg,#F18A36,#C85D16) !important;
            border:1px solid #C85D16 !important; box-shadow:0 5px 12px rgba(200,93,22,.16);
        }
        .main-content .btn-primary:hover { transform:translateY(-1px); filter:brightness(.97); box-shadow:0 8px 16px rgba(200,93,22,.2); }
        .main-content .btn-outline-primary {
            color:#A94B13 !important; border-color:#D98A52 !important; background:#F8F3EA !important;
        }
        .main-content .btn-outline-primary:hover { color:#fff !important; background:#C85D16 !important; border-color:#C85D16 !important; }
        .main-content .btn-outline-secondary { color:#596575 !important; border-color:#D5CEC2 !important; background:#F3EFE7 !important; }
        .main-content .btn-outline-warning { color:#A66A08 !important; border-color:#E7B94E !important; background:#FBF4DF !important; }
        .main-content .btn-outline-danger { color:#B84B4B !important; border-color:#D98B8B !important; background:#FBEEEE !important; }

        /* Surfaces: warm cream instead of glaring white */
        .main-content .card,.main-content .modal-content,.main-content .dropdown-menu {
            background:#F5F1E9 !important; border:1px solid var(--bpbd-line) !important;
            border-radius:16px !important; box-shadow:var(--bpbd-shadow) !important;
        }
        .main-content .card-header { background:#EEE9DF !important; border-bottom:1px solid var(--bpbd-line) !important; }
        .main-content .card-body.border-bottom { border-color:var(--bpbd-line) !important; }
        .main-content .form-control,.main-content .form-select,.main-content textarea {
            color:#29384A !important; background:#F9F6F0 !important; border:1px solid #D9D1C5 !important;
            border-radius:10px !important; min-height:42px; box-shadow:none !important;
        }
        .main-content textarea.form-control { min-height:100px; }
        .main-content .form-control:focus,.main-content .form-select:focus,.main-content textarea:focus {
            border-color:#D98A52 !important; box-shadow:0 0 0 3px rgba(232,117,25,.12) !important;
        }
        .main-content .form-label { color:#354052; font-weight:650; margin-bottom:.45rem; }

        /* Tables */
        .main-content .table-responsive { border-radius:12px; }
        .main-content table.table { --bs-table-bg:transparent; --bs-table-color:#354052; margin-bottom:0; border-color:#E3DDD3; }
        .main-content .table thead th {
            background:#E9E4DA !important; color:#526071 !important; font-size:.7rem;
            font-weight:800; text-transform:uppercase; letter-spacing:.065em;
            border-bottom:1px solid #D8D0C3 !important; padding:14px 16px !important;
            white-space:nowrap; vertical-align:middle;
        }
        .main-content .table tbody td {
            background:rgba(249,246,240,.68) !important; color:#354052;
            padding:13px 16px !important; border-color:#E4DED4 !important; vertical-align:middle;
        }
        .main-content .table tbody tr:nth-child(even) td { background:#F1EDE5 !important; }
        .main-content .table-hover tbody tr:hover td { background:#F8EBDD !important; }
        .main-content .table tbody tr:last-child td { border-bottom:0; }
        .main-content .pagination { gap:4px; }
        .main-content .page-link { color:#9E4C19; background:#F5F1E9; border-color:#DDD6CA; border-radius:8px !important; }
        .main-content .page-item.active .page-link { color:#fff; background:#C85D16; border-color:#C85D16; }
        .main-content .alert { border-radius:12px; }
        .main-content .badge { border-radius:7px; padding:.45em .7em; font-weight:700; }

        /* Page headers in list/detail modules */
        .main-content .container-fluid.py-3 > .d-flex:first-child,
        .main-content .container-fluid > .d-flex:first-child { margin-bottom:1.35rem !important; }
        .main-content .container-fluid.py-3 h2,
        .main-content .container-fluid > .d-flex h2 { font-size:1.45rem; font-weight:800; }
        .main-content .container-fluid.py-3 h2::before,
        .main-content .container-fluid > .d-flex h2::before {
            content:""; display:inline-block; width:4px; height:1.05em; margin-right:11px;
            vertical-align:-.12em; border-radius:5px; background:#E87519;
        }

        /* Master reference module */
        .master-page { padding:4px 2px 24px; }
        .master-page__head { display:flex; justify-content:space-between; align-items:flex-end; gap:1rem; margin-bottom:1.25rem; }
        .master-page__eyebrow { color:#A65B2A; font-size:.68rem; font-weight:800; letter-spacing:.12em; text-transform:uppercase; margin-bottom:.35rem; }
        .master-page__title { margin:0; font-size:1.55rem; font-weight:850; color:#1D2B3D; }
        .master-page__desc { margin:.3rem 0 0; color:#77808B; font-size:.88rem; }
        .master-page__count { display:inline-flex; align-items:center; gap:.45rem; padding:.42rem .75rem; border-radius:999px; background:#EEE5D8; color:#79502F; font-size:.76rem; font-weight:750; }
        .master-card { overflow:hidden; background:#F5F1E9; border:1px solid #DDD6CA; border-radius:16px; box-shadow:var(--bpbd-shadow); }
        .master-toolbar { display:flex; flex-wrap:wrap; align-items:center; justify-content:space-between; gap:.8rem; padding:1rem 1.1rem; background:#F0EBE2; border-bottom:1px solid #DED7CC; }
        .master-toolbar form { display:flex; flex-wrap:wrap; align-items:center; gap:.55rem; width:min(100%,650px); }
        .master-toolbar .form-control { flex:1 1 260px; }
        .master-table-wrap { padding:0 .5rem; }
        .master-table-wrap .table thead th:first-child,.master-table-wrap .table tbody td:first-child { padding-left:1.1rem !important; }
        .master-table-wrap .table thead th:last-child,.master-table-wrap .table tbody td:last-child { padding-right:1.1rem !important; }
        .master-actions { display:flex; justify-content:flex-end; gap:.4rem; }
        .master-actions .btn { width:36px; height:34px; display:inline-grid; place-items:center; padding:0; }
        .master-pagination { display:flex; align-items:center; justify-content:space-between; gap:1rem; padding:.8rem 1.1rem; border-top:1px solid #DED7CC; background:#F0EBE2; }
        .master-empty { padding:3rem 1rem !important; color:#7B8490 !important; text-align:center; }
        .master-form-card { max-width:850px; background:#F5F1E9; border:1px solid #DDD6CA; border-radius:18px; box-shadow:var(--bpbd-shadow); }
        .master-form-card .card-body { padding:1.6rem; }
        .master-form-actions { display:flex; flex-wrap:wrap; gap:.6rem; padding-top:.8rem; border-top:1px solid #E2DBD0; }

        /* K-Means history */
        .history-page { padding:4px 2px 24px; }
        .history-head { margin-bottom:1.25rem; }
        .history-head h1 { font-size:1.55rem; font-weight:850; margin:0; }
        .history-head p { color:#77808B; margin:.35rem 0 0; }
        .history-card { overflow:hidden; border:1px solid #DDD6CA; border-radius:16px; background:#F5F1E9; box-shadow:var(--bpbd-shadow); }
        .history-table .table { min-width:980px; }
        .history-table .table tbody td { font-size:.86rem; }
        .history-version { display:inline-flex; min-width:42px; justify-content:center; padding:.35rem .5rem; border-radius:8px; background:#E9E2D6; color:#354052; font-weight:800; }
        .history-dataset { display:inline-flex; justify-content:center; min-width:52px; padding:.34rem .55rem; border-radius:7px; background:#F8E7D7; color:#A64D16; font-weight:800; font-size:.75rem; }
        .history-status { display:inline-flex; align-items:center; gap:.4rem; padding:.38rem .65rem; border-radius:999px; font-size:.75rem; font-weight:800; }
        .history-status--ok { color:#226644; background:#DDEDE2; }
        .history-status--other { color:#8B5C1A; background:#F5E9CE; }

        @media(max-width:767.98px) {
            .master-page__head { align-items:flex-start; flex-direction:column; }
            .master-page__head .btn { width:100%; }
            .master-toolbar form { width:100%; }
            .master-pagination { align-items:flex-start; flex-direction:column; }
            .main-content .table thead th,.main-content .table tbody td { padding:11px 12px !important; }
        }
    
        /* High-specificity harmonization for pages with their own embedded styles */
        .main-content .dash-page { --navy-900:#17263A !important; --navy-800:#22364F !important; --brand-700:#314A67 !important; --brand-600:#405A77 !important; --brand-500:#526D89 !important; --brand-100:#EEE5D8 !important; }
        .main-content .dash-page .hero {
            background:radial-gradient(circle at 88% 8%,rgba(232,117,25,.18),transparent 38%),linear-gradient(125deg,#17263A 0%,#22364F 58%,#314A67 100%) !important;
            box-shadow:0 18px 38px rgba(23,38,58,.18) !important;
        }
        .main-content .dash-page .ring::after { background:#22364F !important; }
        .main-content .dash-page .stat,.main-content .dash-page .panel { background:#F5F1E9 !important; border-color:#DDD6CA !important; }
        .main-content .dash-page .panel__head,.main-content .dash-page .risk-item { background:#EEE9DF !important; border-color:#DDD6CA !important; }
        .main-content .dash-page .stat--total { --accent:#E87519 !important; }
        .main-content .dash-page .stat--total .stat__icon { color:#A94B13 !important; background:#F8E4D2 !important; }
        .main-content .dash-page .panel__icon { background:linear-gradient(135deg,#F18A36,#C85D16) !important; box-shadow:0 4px 12px rgba(200,93,22,.18) !important; }
        .main-content .dash-page .action { background:#F8F4EC !important; border-color:#DDD6CA !important; }
        .main-content .dash-page .action:hover { background:#F8EBDD !important; border-color:#D98A52 !important; }
        .main-content .dash-page .action__icon { color:#A94B13 !important; background:#F8E4D2 !important; }

        .main-content .cluster-page { --brand-50:#F8F3EA !important; --brand-100:#EEE5D8 !important; --brand-200:#E6D2BE !important; --brand-400:#D98A52 !important; --brand-500:#C87532 !important; --brand-600:#B65D20 !important; --brand-700:#8F4519 !important; }
        .main-content .cluster-page .hero { background:radial-gradient(circle at 90% 0%,rgba(232,117,25,.16),transparent 40%),linear-gradient(125deg,#17263A,#22364F 65%,#314A67) !important; box-shadow:0 18px 38px rgba(23,38,58,.16) !important; }
        .main-content .cluster-page .panel,.main-content .cluster-page .card { background:#F5F1E9 !important; border-color:#DDD6CA !important; }
        .main-content .cluster-page .panel__head,.main-content .cluster-page .table-wrap thead th { background:#EEE9DF !important; }
        .main-content .calc-page { --brand-50:#F8F3EA !important; --brand-100:#EEE5D8 !important; --brand-200:#E6D2BE !important; --brand-400:#D98A52 !important; --brand-500:#C87532 !important; --brand-600:#B65D20 !important; --brand-700:#8F4519 !important; }
        .main-content .calc-page .hero { background:radial-gradient(circle at 90% 0%,rgba(232,117,25,.16),transparent 40%),linear-gradient(125deg,#17263A,#22364F 65%,#314A67) !important; }
        .main-content .calc-page .card,.main-content .calc-page .panel,.main-content .calc-page .step-card { background:#F5F1E9 !important; border-color:#DDD6CA !important; }

        .main-content .analysis-page { --bpbd-orange:#C85D16 !important; --bpbd-orange-dark:#8F4519 !important; --bpbd-orange-deep:#713A1B !important; --bpbd-orange-soft:#F8EBDD !important; --bpbd-orange-pale:#F5F1E9 !important; --bpbd-ink:#1D2B3D !important; --bpbd-muted:#77808B !important; --bpbd-border:#DDD6CA !important; --bpbd-surface:#F5F1E9 !important; --bpbd-page:#EAE7E0 !important; }
        .main-content .analysis-page .analysis-hero { background:linear-gradient(125deg,#17263A,#22364F 65%,#314A67) !important; }
        .main-content .analysis-page .analysis-card,.main-content .analysis-page .chart-card,.main-content .analysis-page .panel { background:#F5F1E9 !important; border-color:#DDD6CA !important; }

        .main-content .wilayah-wrap { color:#263445 !important; }
        .main-content .wilayah-hero { background:linear-gradient(125deg,#17263A,#22364F 65%,#314A67) !important; box-shadow:0 14px 30px rgba(23,38,58,.15) !important; }
        .main-content .wilayah-hero a { background:#E87519 !important; color:#fff !important; }
        .main-content .wilayah-tabs a { background:#F5F1E9 !important; border:1px solid #DDD6CA !important; color:#526071 !important; }
        .main-content .wilayah-tabs a.active,.main-content .wilayah-tabs a[aria-current="page"] { background:#17263A !important; color:#fff !important; border-color:#17263A !important; }
        .main-content .wilayah-wrap .card,.main-content .wilayah-wrap .table-wrap { background:#F5F1E9 !important; border-color:#DDD6CA !important; }

        .main-content .pt { --pt-ink:#1D2B3D !important; --pt-muted:#77808B !important; --pt-line:#DDD6CA !important; --pt-soft:#EEE9DF !important; --pt-blue:#C85D16 !important; }
        .main-content .pt .pt-panel,.main-content .pt .pt-card,.main-content .pt .pt-filter { background:#F5F1E9 !important; border-color:#DDD6CA !important; }
        .main-content .pt .pt-title { color:#1D2B3D !important; }
        .main-content .pt .pt-btn-primary { background:#C85D16 !important; }
</style>

</head>

<body>
    @php
        $authUser = auth()->user();
        $initial = mb_strtoupper(mb_substr($authUser->name ?? 'U', 0, 1));
    @endphp

    <div class="sb-backdrop" id="sidebarBackdrop" aria-hidden="true"></div>

    <aside class="app-sidebar sb text-white position-fixed top-0 start-0 d-flex flex-column" id="sidebar"
        aria-label="Menu utama">

        {{-- Brand --}}
        <a class="sb-brand" href="{{ route('dashboard') }}">
            <span class="sb-logo"><img src="{{ asset('images/logo-bpbd.png') }}" alt="Logo BPBD"></span>
            <span class="sb-brand__text">
                <strong>BPBD</strong>
                <span>Kota Banjarmasin</span>
            </span>
        </a>

        {{-- Navigasi --}}
        <nav class="sb-nav" aria-label="Navigasi">
            {{-- MENU UTAMA --}}
            <div class="sb-section">Menu Utama</div>
            <a class="sb-link {{ request()->routeIs('dashboard') ? 'is-active' : '' }}" href="{{ route('dashboard') }}"
                @if (request()->routeIs('dashboard')) aria-current="page" @endif>
                <span class="sb-ico"><i class="bi bi-grid"></i></span>Dashboard
            </a>

            {{-- DATA BENCANA --}}
            <div class="sb-section">Data Bencana</div>
            <a class="sb-link {{ request()->routeIs('wilayah.*') ? 'is-active' : '' }}"
                href="{{ route('wilayah.index') }}" @if (request()->routeIs('wilayah.*')) aria-current="page" @endif>
                <span class="sb-ico"><i class="bi bi-table"></i></span>Data Wilayah
            </a>
            {{-- Menu Data Jenis Bencana disembunyikan sementara sesuai arahan. --}}
            {{--
            <a class="sb-link {{ request()->routeIs('jenis-bencana.*') ? 'is-active' : '' }}"
                href="{{ route('jenis-bencana.index') }}" @if (request()->routeIs('jenis-bencana.*')) aria-current="page" @endif>
                <span class="sb-ico"><i class="bi bi-cloud-rain"></i></span>Data Jenis Bencana
            </a>
            --}}

            {{-- MASTER WILAYAH DAN REFERENSI --}}
            <div class="sb-section">Master Wilayah & Referensi</div>
            <a class="sb-link {{ request()->routeIs('master-data.*') && request()->route('type') === 'kabupaten-kota' ? 'is-active' : '' }}"
                href="{{ route('master-data.index', 'kabupaten-kota') }}">
                <span class="sb-ico"><i class="bi bi-buildings"></i></span>Kabupaten/Kota
            </a>
            {{-- Menu Kecamatan disembunyikan sementara sesuai arahan. --}}
            {{--
            <a class="sb-link {{ request()->routeIs('kecamatan.*') ? 'is-active' : '' }}"
                href="{{ route('kecamatan.index') }}" @if (request()->routeIs('kecamatan.*')) aria-current="page" @endif>
                <span class="sb-ico"><i class="bi bi-geo-alt"></i></span>Kecamatan
            </a>
            --}}
            {{-- Menu Kelurahan disembunyikan sementara sesuai arahan. --}}
            {{--
            <a class="sb-link {{ request()->routeIs('kelurahan.*') ? 'is-active' : '' }}"
                href="{{ route('kelurahan.index') }}" @if (request()->routeIs('kelurahan.*')) aria-current="page" @endif>
                <span class="sb-ico"><i class="bi bi-house"></i></span>Kelurahan
            </a>
            --}}
            {{-- MASTER KECAMATAN --}}
            <a class="sb-link {{ request()->routeIs('master-data.*') && request()->route('type') === 'kecamatan' ? 'is-active' : '' }}"
                href="{{ route('master-data.index', 'kecamatan') }}">
                <span class="sb-ico"><i class="bi bi-geo-alt-fill"></i></span>Master Kecamatan
            </a>

            {{-- MASTER KELURAHAN --}}
            <a class="sb-link {{ request()->routeIs('master-data.*') && request()->route('type') === 'kelurahan' ? 'is-active' : '' }}"
                href="{{ route('master-data.index', 'kelurahan') }}">
                <span class="sb-ico"><i class="bi bi-houses"></i></span>Master Kelurahan
            </a>
            <a class="sb-link {{ request()->routeIs('master-data.*') && request()->route('type') === 'jenis-bencana' ? 'is-active' : '' }}"
                href="{{ route('master-data.index', 'jenis-bencana') }}">
                <span class="sb-ico"><i class="bi bi-cloud-rain"></i></span>Master Jenis Bencana
            </a>
            <a class="sb-link {{ request()->routeIs('master-data.*') && request()->route('type') === 'sumber-data' ? 'is-active' : '' }}"
                href="{{ route('master-data.index', 'sumber-data') }}">
                <span class="sb-ico"><i class="bi bi-database"></i></span>Master Sumber Data
            </a>
            <a class="sb-link {{ request()->routeIs('master-data.*') && request()->route('type') === 'model-cluster' ? 'is-active' : '' }}"
                href="{{ route('master-data.index', 'model-cluster') }}">
                <span class="sb-ico"><i class="bi bi-diagram-3"></i></span>Master Model Cluster
            </a>
            <a class="sb-link {{ request()->routeIs('master-data.*') && request()->route('type') === 'tahun' ? 'is-active' : '' }}"
                href="{{ route('master-data.index', 'tahun') }}">
                <span class="sb-ico"><i class="bi bi-calendar3"></i></span>Master Tahun
            </a>

            {{-- PENGELOLAAN MODEL --}}
            <div class="sb-section">Pengelolaan K-Means</div>
            <a class="sb-link {{ request()->routeIs('kmeans.riwayat') ? 'is-active' : '' }}"
                href="{{ route('kmeans.riwayat') }}" @if (request()->routeIs('kmeans.riwayat')) aria-current="page" @endif>
                <span class="sb-ico"><i class="bi bi-cpu"></i></span>Riwayat Proses
            </a>

            {{-- HASIL DAN ANALISIS --}}
            <div class="sb-section">Hasil & Analisis</div>
            <a class="sb-link {{ request()->routeIs('cluster.index') ? 'is-active' : '' }}"
                href="{{ route('cluster.index') }}" @if (request()->routeIs('cluster.index')) aria-current="page" @endif>
                <span class="sb-ico"><i class="bi bi-pie-chart"></i></span>Hasil Cluster
            </a>
            <a class="sb-link {{ request()->routeIs('kmeans.perhitungan') ? 'is-active' : '' }}"
                href="{{ route('kmeans.perhitungan') }}" @if (request()->routeIs('kmeans.perhitungan')) aria-current="page" @endif>
                <span class="sb-ico"><i class="bi bi-calculator"></i></span>Detail Perhitungan
            </a>
            <a class="sb-link {{ request()->routeIs('cluster.analysis') ? 'is-active' : '' }}"
                href="{{ route('cluster.analysis') }}" @if (request()->routeIs('cluster.analysis')) aria-current="page" @endif>
                <span class="sb-ico"><i class="bi bi-bar-chart"></i></span>Grafik Analisis
            </a>

            {{-- PETA --}}
            <div class="sb-section">Visualisasi Wilayah</div>
            <a class="sb-link {{ request()->routeIs('peta.*') ? 'is-active' : '' }}" href="{{ route('peta.index') }}"
                @if (request()->routeIs('peta.*')) aria-current="page" @endif>
                <span class="sb-ico"><i class="bi bi-geo-alt-fill"></i></span>Peta Sebaran Dampak Banjir
            </a>
        </nav>

        {{-- Footer: profil + logout --}}
        <div class="sb-footer">
            <a class="sb-user" href="{{ route('profile.edit') }}" title="Profil">
                <span class="sb-user__avatar">{{ $initial }}</span>
                <span class="sb-user__text">
                    <span class="sb-user__name">{{ $authUser->name }}</span>
                    <span class="sb-user__role">{{ $authUser->role === 'admin' ? 'Administrator' : 'User' }}</span>
                </span>
            </a>
            <form action="{{ route('logout') }}" method="post">
                @csrf
                <button type="submit" class="sb-logout"><i class="bi bi-box-arrow-right"></i>Logout</button>
            </form>
        </div>
    </aside>

    <main class="main-content min-vh-100">
        <header class="topbar tb sticky-top" id="topbar">
            <button class="tb-toggle d-lg-none" id="sidebarToggle" type="button" aria-label="Buka menu"
                aria-controls="sidebar" aria-expanded="false"><i class="bi bi-list"></i></button>

            <div class="tb-title">
                <span class="tb-eyebrow">Sistem Informasi</span>
                <strong class="tb-heading">Pengelompokan Dampak Bencana Banjir Kalimantan Selatan</strong>
            </div>

            <div class="tb-right">

                <span class="tb-chip tb-chip--date">
                    <i class="bi bi-calendar3"></i>
                    <span id="tbDate">{{ now('Asia/Makassar')->translatedFormat('l, d F Y') }}</span>
                </span>
                <span class="tb-chip tb-chip--clock" title="Waktu Indonesia Tengah">
                    <i class="bi bi-clock"></i>
                    <span id="tbClock">{{ now('Asia/Makassar')->format('H:i') }}</span>
                    <small>WITA</small>
                </span>
            </div>
        </header>

        <section class="p-3 p-lg-4">

            @if (session('success'))
                <div class="alert alert-success border-0 shadow-sm">
                    {{ session('success') }}
                </div>
            @endif

            @yield('content')

        </section>

    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        (function() {
            const sidebar = document.getElementById('sidebar');
            const backdrop = document.getElementById('sidebarBackdrop');
            const toggle = document.getElementById('sidebarToggle');
            if (!sidebar || !backdrop || !toggle) return;

            function setOpen(open) {
                sidebar.classList.toggle('is-open', open);
                backdrop.classList.toggle('is-open', open);
                toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
                document.body.style.overflow = open ? 'hidden' : '';
            }

            toggle.addEventListener('click', function() {
                setOpen(!sidebar.classList.contains('is-open'));
            });
            backdrop.addEventListener('click', function() {
                setOpen(false);
            });
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape') setOpen(false);
            });
            sidebar.querySelectorAll('a.sb-link').forEach(function(a) {
                a.addEventListener('click', function() {
                    setOpen(false);
                });
            });
            window.matchMedia('(min-width: 992px)').addEventListener('change', function(e) {
                if (e.matches) setOpen(false);
            });
        })();
    </script>
    <script>
        (function() {
            const topbar = document.getElementById('topbar');
            const dateEl = document.getElementById('tbDate');
            const clockEl = document.getElementById('tbClock');
            const tz = 'Asia/Makassar';

            // Bayangan topbar saat halaman di-scroll
            if (topbar) {
                const onScroll = function() {
                    topbar.classList.toggle('is-scrolled', window.scrollY > 4);
                };
                window.addEventListener('scroll', onScroll, {
                    passive: true
                });
                onScroll();
            }

            // Tanggal & jam (WITA) berjalan
            if (!dateEl || !clockEl) return;
            const fmtDate = new Intl.DateTimeFormat('id-ID', {
                timeZone: tz,
                weekday: 'long',
                day: '2-digit',
                month: 'long',
                year: 'numeric'
            });
            const fmtTime = new Intl.DateTimeFormat('id-ID', {
                timeZone: tz,
                hour: '2-digit',
                minute: '2-digit',
                hour12: false
            });

            function tick() {
                const now = new Date();
                dateEl.textContent = fmtDate.format(now);
                clockEl.textContent = fmtTime.format(now).replace('.', ':');
            }
            tick();
            setInterval(tick, 15000);
        })();
    </script>

    @stack('scripts')
</body>

</html>
