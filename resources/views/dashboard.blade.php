@extends('layouts.app')

@section('title', 'Dashboard | BPBD Kota Banjarmasin')

@section('content')
    <style>
        .dash-page {
            --navy-900: #071a4a;
            --navy-800: #0b2a6f;
            --brand-50: #eff6ff;
            --brand-100: #dbeafe;
            --brand-200: #bfdbfe;
            --brand-400: #60a5fa;
            --brand-500: #3b82f6;
            --brand-600: #2563eb;
            --brand-700: #1d4ed8;
            --orange-400: #fb923c;
            --orange-500: #f97316;
            --orange-600: #ea580c;
            --slate-50: #f8fafc;
            --slate-100: #f1f5f9;
            --slate-200: #e2e8f0;
            --slate-300: #cbd5e1;
            --slate-400: #94a3b8;
            --slate-500: #64748b;
            --slate-600: #475569;
            --slate-700: #334155;
            --slate-800: #1e293b;
            --slate-900: #0f172a;
            --risk-1: #ef4444;
            --risk-1-bg: #fee2e2;
            --risk-1-fg: #991b1b;
            --risk-2: #f59e0b;
            --risk-2-bg: #fef3c7;
            --risk-2-fg: #92400e;
            --risk-3: #22c55e;
            --risk-3-bg: #dcfce7;
            --risk-3-fg: #166534;
            --radius-lg: 0.75rem;
            --radius-xl: 1rem;
            --radius-2xl: 1.5rem;
            --shadow-sm: 0 1px 2px rgb(15 23 42 / 0.06), 0 1px 3px rgb(15 23 42 / 0.04);
            --shadow-md: 0 10px 24px -8px rgb(15 23 42 / 0.14), 0 2px 6px rgb(15 23 42 / 0.05);
            --shadow-lg: 0 24px 48px -16px rgb(7 26 74 / 0.55);

            color: var(--slate-800);
            line-height: 1.5;
            max-width: 80rem;
            margin: 0 auto;
        }

        .dash-page *,
        .dash-page *::before,
        .dash-page *::after {
            box-sizing: border-box;
        }

        .dash-page svg {
            flex-shrink: 0;
        }

        .dash-page p,
        .dash-page h1,
        .dash-page h2,
        .dash-page h3 {
            margin: 0;
        }

        @keyframes dash-rise {
            from {
                opacity: 0;
                transform: translateY(12px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes dash-wave {
            from {
                transform: translateX(0);
            }

            to {
                transform: translateX(-50%);
            }
        }

        @keyframes dash-pulse {
            0% {
                box-shadow: 0 0 0 0 rgb(249 115 22 / 0.65);
            }

            70% {
                box-shadow: 0 0 0 0.6rem rgb(249 115 22 / 0);
            }

            100% {
                box-shadow: 0 0 0 0 rgb(249 115 22 / 0);
            }
        }

        /* ================= HERO ================= */
        .dash-page .hero {
            position: relative;
            overflow: hidden;
            display: grid;
            gap: 1.75rem;
            padding: 1.75rem 1.5rem 6.5rem;
            color: #fff;
            background:
                radial-gradient(circle at 85% 0%, rgb(56 189 248 / 0.35), transparent 45%),
                radial-gradient(circle at 0% 100%, rgb(249 115 22 / 0.22), transparent 40%),
                linear-gradient(135deg, var(--navy-900) 0%, var(--navy-800) 45%, var(--brand-700) 100%);
            border-radius: var(--radius-2xl);
            box-shadow: var(--shadow-lg);
            animation: dash-rise 0.5s ease both;
        }

        /* garis aksen oranye khas BPBD */
        .dash-page .hero::before {
            content: "";
            position: absolute;
            left: 0;
            right: 0;
            top: 0;
            height: 0.3125rem;
            background: linear-gradient(90deg, var(--orange-500), var(--orange-400) 40%, #fde68a 70%, var(--orange-500));
        }

        @media (min-width: 992px) {
            .dash-page .hero {
                grid-template-columns: minmax(0, 1.5fr) minmax(0, 1fr);
                align-items: center;
                padding: 2.5rem 2.75rem 7rem;
            }
        }

        .dash-page .hero__body {
            position: relative;
            z-index: 2;
            min-width: 0;
        }

        .dash-page .hero__tags {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
        }

        .dash-page .pill {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.3125rem 0.875rem;
            font-size: 0.75rem;
            font-weight: 600;
            letter-spacing: 0.05em;
            text-transform: uppercase;
            color: #fff;
            background: rgb(255 255 255 / 0.14);
            border: 1px solid rgb(255 255 255 / 0.26);
            border-radius: 9999px;
            backdrop-filter: blur(6px);
        }

        .dash-page .pill--alert {
            background: rgb(249 115 22 / 0.22);
            border-color: rgb(251 146 60 / 0.6);
        }

        .dash-page .pill i.dot {
            width: 0.5rem;
            height: 0.5rem;
            border-radius: 50%;
            background: var(--orange-500);
            animation: dash-pulse 1.8s infinite;
        }

        .dash-page .pill i.dot--ok {
            background: #4ade80;
            animation: none;
        }

        .dash-page .hero__greeting {
            display: flex;
            align-items: center;
            gap: 0.625rem;
            margin-top: 1.25rem !important;
            font-size: 0.9375rem;
            font-weight: 600;
            color: #bfdbfe;
        }

        .dash-page .hero__greeting i {
            font-size: 1.25rem;
            color: #fde68a;
        }

        .dash-page .hero__title {
            margin-top: 0.375rem !important;
            font-size: 1.75rem;
            font-weight: 800;
            letter-spacing: -0.02em;
            line-height: 1.2;
            color: #fff;
        }

        @media (min-width: 768px) {
            .dash-page .hero__title {
                font-size: 2.375rem;
            }
        }

        .dash-page .hero__subtitle {
            margin-top: 0.75rem !important;
            max-width: 36rem;
            font-size: 0.975rem;
            color: #dbeafe;
        }

        .dash-page .hero__meta {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 0.75rem;
            margin-top: 1.5rem;
        }

        .dash-page .chip-glass {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.5rem 0.875rem;
            font-size: 0.8125rem;
            font-weight: 500;
            color: #e0edff;
            background: rgb(255 255 255 / 0.1);
            border: 1px solid rgb(255 255 255 / 0.2);
            border-radius: 0.75rem;
        }

        .dash-page .btn-run {
            display: inline-flex;
            align-items: center;
            gap: 0.625rem;
            height: 2.875rem;
            padding: 0 1.375rem;
            font: inherit;
            font-size: 0.9375rem;
            font-weight: 700;
            color: #fff;
            background: linear-gradient(135deg, var(--orange-400), var(--orange-600));
            border: none;
            border-radius: 0.875rem;
            cursor: pointer;
            box-shadow: 0 10px 20px -6px rgb(234 88 12 / 0.7);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .dash-page .btn-run:hover {
            transform: translateY(-2px);
            box-shadow: 0 14px 26px -6px rgb(234 88 12 / 0.8);
        }

        .dash-page .btn-run:focus-visible {
            outline: 3px solid rgb(255 255 255 / 0.6);
            outline-offset: 2px;
        }

        .dash-page .btn-run i {
            font-size: 1.125rem;
        }

        /* Kartu proporsi (ring) */
        .dash-page .glass {
            position: relative;
            z-index: 2;
            display: flex;
            align-items: center;
            gap: 1.5rem;
            padding: 1.25rem 1.5rem;
            background: rgb(255 255 255 / 0.1);
            border: 1px solid rgb(255 255 255 / 0.22);
            border-radius: var(--radius-xl);
            backdrop-filter: blur(10px);
        }

        .dash-page .ring {
            position: relative;
            display: grid;
            place-items: center;
            width: 8.5rem;
            height: 8.5rem;
            flex-shrink: 0;
            border-radius: 50%;
            background: conic-gradient(var(--risk-1) 0 var(--p1),
                    var(--risk-2) var(--p1) var(--p2),
                    var(--risk-3) var(--p2) 100%);
            box-shadow: 0 0 0 0.375rem rgb(255 255 255 / 0.08);
        }

        .dash-page .ring--empty {
            background: rgb(255 255 255 / 0.18);
        }

        .dash-page .ring::after {
            content: "";
            position: absolute;
            inset: 0.875rem;
            border-radius: 50%;
            background: var(--navy-800);
        }

        .dash-page .ring__center {
            position: relative;
            z-index: 1;
            text-align: center;
            line-height: 1.1;
        }

        .dash-page .ring__center strong {
            display: block;
            font-size: 1.75rem;
            font-weight: 800;
            font-variant-numeric: tabular-nums;
        }

        .dash-page .ring__center span {
            font-size: 0.6875rem;
            font-weight: 600;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: #bfdbfe;
        }

        .dash-page .glass__legend {
            min-width: 0;
            display: flex;
            flex-direction: column;
            gap: 0.625rem;
            flex: 1;
        }

        .dash-page .glass__title {
            font-size: 0.75rem;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: #bfdbfe;
        }

        .dash-page .legend-row {
            display: flex;
            align-items: center;
            gap: 0.625rem;
            font-size: 0.875rem;
            color: #fff;
        }

        .dash-page .legend-row i {
            width: 0.625rem;
            height: 0.625rem;
            border-radius: 50%;
            flex-shrink: 0;
        }

        .dash-page .legend-row b {
            margin-left: auto;
            font-variant-numeric: tabular-nums;
        }

        .dash-page .legend-row span {
            color: #dbeafe;
        }

        /* Gelombang air */
        .dash-page .waves {
            position: absolute;
            left: 0;
            right: 0;
            bottom: 0;
            height: 5.5rem;
            overflow: hidden;
            z-index: 1;
            pointer-events: none;
        }

        .dash-page .waves svg {
            position: absolute;
            left: 0;
            bottom: 0;
            width: 200%;
            height: 100%;
        }

        .dash-page .waves .w1 {
            animation: dash-wave 14s linear infinite;
            opacity: 0.35;
        }

        .dash-page .waves .w2 {
            animation: dash-wave 22s linear infinite reverse;
            opacity: 0.2;
            bottom: -0.25rem;
        }

        /* ================= STAT CARDS ================= */
        .dash-page .stats {
            position: relative;
            z-index: 3;
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 0.75rem;
            margin: 1.25rem 0 1.75rem;
        }

        @media (min-width: 1100px) {
            .dash-page .stats {
                grid-template-columns: repeat(4, minmax(0, 1fr));
                gap: 1rem;
                margin: 1.25rem 0 1.75rem;
            }
        }

        .dash-page .stat {
            position: relative;
            overflow: hidden;
            min-width: 0;
            padding: 1.125rem 1.125rem 1rem;
            background: #fff;
            border: 1px solid var(--slate-100);
            border-radius: var(--radius-xl);
            box-shadow: var(--shadow-md);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            animation: dash-rise 0.5s ease both;
        }

        .dash-page .stat:nth-child(2) {
            animation-delay: 0.06s;
        }

        .dash-page .stat:nth-child(3) {
            animation-delay: 0.12s;
        }

        .dash-page .stat:nth-child(4) {
            animation-delay: 0.18s;
        }

        .dash-page .stat:hover {
            transform: translateY(-4px);
            box-shadow: 0 18px 32px -10px rgb(15 23 42 / 0.2);
        }

        .dash-page .stat::after {
            content: "";
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            width: 0.25rem;
            background: var(--accent);
        }

        .dash-page .stat--total {
            --accent: var(--brand-600);
        }

        .dash-page .stat--r1 {
            --accent: var(--risk-1);
        }

        .dash-page .stat--r2 {
            --accent: var(--risk-2);
        }

        .dash-page .stat--r3 {
            --accent: var(--risk-3);
        }

        .dash-page .stat__row {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 0.75rem;
        }

        .dash-page .stat__label {
            font-size: 0.6875rem;
            font-weight: 700;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            color: var(--slate-500);
        }

        .dash-page .stat__value {
            margin-top: 0.375rem !important;
            font-size: 2rem;
            font-weight: 800;
            line-height: 1.1;
            letter-spacing: -0.02em;
            color: var(--slate-900);
            font-variant-numeric: tabular-nums;
        }

        .dash-page .stat__icon {
            display: grid;
            place-items: center;
            width: 2.75rem;
            height: 2.75rem;
            flex-shrink: 0;
            font-size: 1.25rem;
            border-radius: var(--radius-lg);
        }

        .dash-page .stat--total .stat__icon {
            background: var(--brand-100);
            color: var(--brand-600);
        }

        .dash-page .stat--r1 .stat__icon {
            background: var(--risk-1-bg);
            color: var(--risk-1-fg);
        }

        .dash-page .stat--r2 .stat__icon {
            background: var(--risk-2-bg);
            color: var(--risk-2-fg);
        }

        .dash-page .stat--r3 .stat__icon {
            background: var(--risk-3-bg);
            color: var(--risk-3-fg);
        }

        .dash-page .stat__meter {
            margin-top: 0.875rem;
            height: 0.375rem;
            background: var(--slate-100);
            border-radius: 9999px;
            overflow: hidden;
        }

        .dash-page .stat__meter i {
            display: block;
            height: 100%;
            width: 0;
            background: var(--accent);
            border-radius: 9999px;
            transition: width 1.1s cubic-bezier(.2, .8, .2, 1);
        }

        .dash-page .stat__note {
            margin-top: 0.5rem !important;
            font-size: 0.75rem;
            color: var(--slate-500);
        }

        .dash-page .stat__note b {
            color: var(--slate-700);
        }

        /* ================= PANELS ================= */
        .dash-page .grid-2 {
            display: grid;
            gap: 1.25rem;
            margin-bottom: 1.25rem;
        }

        @media (min-width: 992px) {
            .dash-page .grid-2 {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 1.5rem;
                margin-bottom: 1.5rem;
            }
        }

        .dash-page .panel {
            min-width: 0;
            background: #fff;
            border: 1px solid var(--slate-200);
            border-radius: var(--radius-2xl);
            box-shadow: var(--shadow-md);
            animation: dash-rise 0.5s ease 0.2s both;
        }

        .dash-page .panel__head {
            display: flex;
            align-items: center;
            gap: 0.875rem;
            padding: 1.25rem 1.5rem;
            border-bottom: 1px solid var(--slate-100);
        }

        .dash-page .panel__icon {
            display: grid;
            place-items: center;
            width: 2.25rem;
            height: 2.25rem;
            flex-shrink: 0;
            font-size: 1.0625rem;
            color: #fff;
            background: linear-gradient(135deg, var(--brand-500), var(--brand-700));
            border-radius: 0.625rem;
            box-shadow: 0 4px 10px -2px rgb(37 99 235 / 0.5);
        }

        .dash-page .panel__icon--orange {
            background: linear-gradient(135deg, var(--orange-400), var(--orange-600));
            box-shadow: 0 4px 10px -2px rgb(234 88 12 / 0.5);
        }

        .dash-page .panel__title {
            font-size: 1rem;
            font-weight: 700;
            color: var(--slate-900);
        }

        .dash-page .panel__desc {
            margin-top: 0.125rem !important;
            font-size: 0.8125rem;
            color: var(--slate-500);
        }

        .dash-page .panel__body {
            padding: 1.25rem 1.5rem 1.5rem;
        }

        .dash-page .chart-box {
            position: relative;
            height: 18rem;
        }

        .dash-page .chart-empty {
            display: none;
            position: absolute;
            inset: 0;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            text-align: center;
            color: var(--slate-500);
            font-size: 0.875rem;
        }

        .dash-page .chart-empty i {
            font-size: 2rem;
            color: var(--slate-300);
        }

        .dash-page .chart-box.is-empty .chart-empty {
            display: flex;
        }

        .dash-page .chart-box.is-empty canvas {
            display: none;
        }

        /* Ringkasan kerawanan */
        .dash-page .risk-list {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        .dash-page .risk-item {
            padding: 0.875rem 1rem;
            background: var(--slate-50);
            border: 1px solid var(--slate-100);
            border-radius: var(--radius-lg);
        }

        .dash-page .risk-item__top {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .dash-page .risk-item__dot {
            width: 0.75rem;
            height: 0.75rem;
            border-radius: 50%;
            flex-shrink: 0;
        }

        .dash-page .risk-item__name {
            font-weight: 700;
            color: var(--slate-900);
            font-size: 0.9375rem;
        }

        .dash-page .risk-item__count {
            margin-left: auto;
            font-weight: 800;
            font-variant-numeric: tabular-nums;
            color: var(--slate-900);
        }

        .dash-page .risk-item__count small {
            font-size: 0.75rem;
            font-weight: 500;
            color: var(--slate-500);
            margin-left: 0.25rem;
        }

        .dash-page .risk-item__desc {
            margin: 0.25rem 0 0.625rem 1.5rem !important;
            font-size: 0.8125rem;
            color: var(--slate-500);
        }

        .dash-page .risk-item__bar {
            height: 0.4375rem;
            background: var(--slate-200);
            border-radius: 9999px;
            overflow: hidden;
        }

        .dash-page .risk-item__bar i {
            display: block;
            height: 100%;
            width: 0;
            border-radius: 9999px;
            transition: width 1.1s cubic-bezier(.2, .8, .2, 1);
        }

        .dash-page .risk-item--1 .risk-item__dot,
        .dash-page .risk-item--1 .risk-item__bar i {
            background: var(--risk-1);
        }

        .dash-page .risk-item--2 .risk-item__dot,
        .dash-page .risk-item--2 .risk-item__bar i {
            background: var(--risk-2);
        }

        .dash-page .risk-item--3 .risk-item__dot,
        .dash-page .risk-item--3 .risk-item__bar i {
            background: var(--risk-3);
        }

        /* Aksi cepat */
        .dash-page .actions {
            display: grid;
            gap: 0.75rem;
            grid-template-columns: repeat(auto-fit, minmax(13rem, 1fr));
        }

        .dash-page .action {
            display: flex;
            align-items: center;
            gap: 0.875rem;
            padding: 0.875rem 1rem;
            color: var(--slate-800);
            text-decoration: none;
            background: #fff;
            border: 1px solid var(--slate-200);
            border-radius: var(--radius-lg);
            transition: transform 0.18s ease, box-shadow 0.18s ease, border-color 0.18s ease;
        }

        .dash-page .action:hover {
            transform: translateY(-3px);
            border-color: var(--brand-400);
            box-shadow: var(--shadow-md);
            color: var(--slate-900);
        }

        .dash-page .action:focus-visible {
            outline: 3px solid var(--brand-200);
            outline-offset: 2px;
        }

        .dash-page .action__icon {
            display: grid;
            place-items: center;
            width: 2.75rem;
            height: 2.75rem;
            flex-shrink: 0;
            font-size: 1.25rem;
            border-radius: var(--radius-lg);
        }

        .dash-page .action--blue .action__icon {
            background: var(--brand-100);
            color: var(--brand-700);
        }

        .dash-page .action--green .action__icon {
            background: var(--risk-3-bg);
            color: var(--risk-3-fg);
        }

        .dash-page .action--red .action__icon {
            background: var(--risk-1-bg);
            color: var(--risk-1-fg);
        }

        .dash-page .action--orange .action__icon {
            background: #ffedd5;
            color: var(--orange-600);
        }

        .dash-page .action__text {
            min-width: 0;
            line-height: 1.3;
        }

        .dash-page .action__title {
            display: block;
            font-size: 0.9375rem;
            font-weight: 700;
        }

        .dash-page .action__desc {
            display: block;
            font-size: 0.75rem;
            color: var(--slate-500);
        }

        .dash-page .action__arrow {
            margin-left: auto;
            color: var(--slate-300);
            transition: transform 0.18s ease, color 0.18s ease;
        }

        .dash-page .action:hover .action__arrow {
            color: var(--brand-600);
            transform: translateX(3px);
        }

        @media (max-width: 575px) {
            .dash-page .glass {
                flex-direction: column;
                text-align: center;
            }

            .dash-page .legend-row {
                justify-content: center;
            }

            .dash-page .btn-run {
                width: 100%;
                justify-content: center;
            }

            .dash-page .stat__value {
                font-size: 1.625rem;
            }

            .dash-page .stat__icon {
                width: 2.25rem;
                height: 2.25rem;
                font-size: 1.0625rem;
            }
        }

        @media (prefers-reduced-motion: reduce) {

            .dash-page *,
            .dash-page *::before,
            .dash-page *::after {
                animation: none !important;
                transition: none !important;
            }
        }

        /* ==========================================
                                                                               BPBD MODERN THEME - BURNT ORANGE EDITION
                                                                               ========================================== */

        .dash-page {
            --navy-900: #54230F;
            --navy-800: #71300F;

            --brand-50: #FFF7F0;
            --brand-100: #FCE8D9;
            --brand-200: #F8D0B5;
            --brand-400: #E99A62;
            --brand-500: #D96B25;
            --brand-600: #C4571C;
            --brand-700: #A94713;

            --orange-400: #F49A50;
            --orange-500: #E87925;
            --orange-600: #B94F18;

            --slate-50: #FFFAF6;
            --slate-100: #F5EEE8;
            --slate-200: #E9DDD3;
            --slate-300: #D8C7B9;

            --shadow-lg: 0 20px 45px -16px rgb(112 48 15 / 0.30);
        }

        /* HERO */
        .dash-page .hero {
            background:
                radial-gradient(circle at 90% 10%,
                    rgb(255 190 130 / 0.25),
                    transparent 40%),
                radial-gradient(circle at 0% 100%,
                    rgb(255 255 255 / 0.08),
                    transparent 40%),
                linear-gradient(125deg,
                    #71300F 0%,
                    #A94713 48%,
                    #D96B25 100%) !important;

            box-shadow: 0 20px 45px -16px rgb(112 48 15 / 0.30);
        }

        /* HERO TEXT */
        .dash-page .hero__greeting {
            color: #FFE0C5 !important;
        }

        .dash-page .hero__subtitle {
            color: #FFF0E4 !important;
        }

        /* RING DONUT */
        .dash-page .ring::after {
            background: #71300F !important;
        }

        .dash-page .ring__center span {
            color: #F8D0B5 !important;
        }

        /* TOTAL WILAYAH */
        .dash-page .stat--total {
            --accent: #D96B25 !important;
        }

        .dash-page .stat--total .stat__icon {
            background: #FCE8D9 !important;
            color: #B94F18 !important;
        }

        /* PANEL ICON */
        .dash-page .panel__icon {
            background: linear-gradient(135deg,
                    #E99A62,
                    #B94F18) !important;

            box-shadow: 0 4px 12px rgb(185 79 24 / 0.22) !important;
        }

        /* PANEL ORANGE */
        .dash-page .panel__icon--orange {
            background: linear-gradient(135deg,
                    #F49A50,
                    #B94F18) !important;
        }

        /* ACTION QUICK MENU */
        .dash-page .action--blue .action__icon,
        .dash-page .action--green .action__icon,
        .dash-page .action--red .action__icon,
        .dash-page .action--orange .action__icon {
            background: #FCE8D9 !important;
            color: #B94F18 !important;
        }

        .dash-page .action:hover {
            border-color: #D96B25 !important;
            background: #FFFAF6 !important;
            box-shadow: 0 8px 22px rgb(112 48 15 / 0.10);
        }

        .dash-page .action:hover .action__arrow {
            color: #B94F18 !important;
        }

        /* RISK ITEMS */
        .dash-page .risk-item {
            background: #FFFAF6 !important;
            border-color: #F0E5DC !important;
        }

        /* PANEL */
        .dash-page .panel {
            border-color: #E9DDD3 !important;
            box-shadow: 0 8px 25px rgb(112 48 15 / 0.07) !important;
        }

        .dash-page .panel__head {
            border-bottom-color: #F0E5DC !important;
        }

        /* STAT CARDS */
        .dash-page .stat {
            border-color: #F0E5DC !important;
        }

        .dash-page .stat:hover {
            box-shadow: 0 15px 30px rgb(112 48 15 / 0.12) !important;
        }

        /* BUTTON K-MEANS */
        .dash-page .btn-run {
            background: linear-gradient(135deg,
                    #F49A50,
                    #C4571C) !important;

            box-shadow: 0 8px 20px rgb(185 79 24 / 0.28) !important;
        }

        .dash-page .btn-run:hover {
            background: #A94713 !important;
        }

        /* MOBILE */
        @media (max-width: 575px) {
            .dash-page .hero {
                border-radius: 18px;
            }

            .dash-page .panel {
                border-radius: 18px;
            }
        }

        /* =========================================================
               FINAL PALETTE ALIGNMENT — NAVY + BPBD ORANGE
               Scope: Dashboard presentation only. Keep data, Blade logic,
               routes, forms, chart values and JavaScript unchanged.
               ========================================================= */
        .dash-page {
            --navy-900: #17263A !important;
            --navy-800: #22364F !important;
            --brand-50: #FFF7F0 !important;
            --brand-100: #FFF1E7 !important;
            --brand-200: #F8D0B5 !important;
            --brand-400: #F49A50 !important;
            --brand-500: #E87519 !important;
            --brand-600: #C85D16 !important;
            --brand-700: #A94713 !important;
            --orange-400: #F49A50 !important;
            --orange-500: #E87519 !important;
            --orange-600: #C85D16 !important;
            --slate-50: #F8F7F4 !important;
            --slate-100: #F1EEE9 !important;
            --slate-200: #E7E2DA !important;
            --slate-300: #D8D1C7 !important;
            --slate-500: #788292 !important;
            --slate-700: #354052 !important;
            --slate-800: #263445 !important;
            --slate-900: #17263A !important;
            color: #263445 !important;
        }

        /* Administrator hero: navy, not burnt orange */
        .dash-page .hero {
            background:
                radial-gradient(circle at 88% 8%, rgba(232, 117, 25, .20), transparent 42%),
                radial-gradient(circle at 0% 100%, rgba(255, 255, 255, .07), transparent 42%),
                linear-gradient(125deg, #17263A 0%, #1D3048 56%, #263D59 100%) !important;
            box-shadow: 0 20px 45px -16px rgba(16, 28, 45, .38) !important;
        }

        .dash-page .hero::before {
            background: linear-gradient(90deg, #E87519, #F49A50 42%, #F8C08D 70%, #E87519) !important;
        }

        .dash-page .hero__greeting {
            color: #F8DCC6 !important;
        }

        .dash-page .hero__greeting i {
            color: #F49A50 !important;
        }

        .dash-page .hero__title {
            color: #FFFFFF !important;
        }

        .dash-page .hero__subtitle {
            color: #DCE5EF !important;
        }

        .dash-page .pill--alert {
            background: rgba(232, 117, 25, .20) !important;
            border-color: rgba(244, 154, 80, .48) !important;
        }

        .dash-page .pill i.dot {
            background: #F49A50 !important;
        }

        .dash-page .ring::after {
            background: #1D3048 !important;
        }

        .dash-page .ring__center span,
        .dash-page .glass__title {
            color: #DCE5EF !important;
        }

        .dash-page .glass {
            background: rgba(255, 255, 255, .085) !important;
            border-color: rgba(255, 255, 255, .18) !important;
        }

        .dash-page .chip-glass {
            color: #F2F5F8 !important;
            background: rgba(255, 255, 255, .09) !important;
            border-color: rgba(255, 255, 255, .18) !important;
        }

        .dash-page .btn-run {
            background: linear-gradient(135deg, #F49A50, #D96A18) !important;
            box-shadow: 0 8px 20px rgba(200, 93, 22, .25) !important;
        }

        .dash-page .btn-run:hover {
            background: linear-gradient(135deg, #E87519, #B94F13) !important;
        }

        /* Decorative water waves use cool navy tints */
        .dash-page .waves .w1 {
            opacity: .16 !important;
        }

        .dash-page .waves .w2 {
            opacity: .10 !important;
        }

        .dash-page .waves svg path {
            fill: #DCE5EF !important;
        }

        /* DIBI/ROB model summary cards (inline styles safely overridden) */
        .dash-page>section[style*="grid-template-columns"]>div {
            background: #FFFFFF !important;
            border: 1px solid #E7E2DA !important;
            box-shadow: 0 5px 16px rgba(23, 38, 58, .055) !important;
            border-radius: 14px !important;
        }

        .dash-page>section[style*="grid-template-columns"]>div>div:first-child {
            color: #17263A !important;
        }

        .dash-page>section[style*="grid-template-columns"]>div>div:nth-child(2) {
            color: #17263A !important;
        }

        .dash-page>section[style*="grid-template-columns"]>div>div:nth-child(2) span {
            color: #788292 !important;
        }

        .dash-page>section[style*="grid-template-columns"]>div>div:nth-child(n+3) {
            color: #596579 !important;
        }

        /* Statistics: total uses orange brand; risk colors stay semantic */
        .dash-page .stat--total {
            --accent: #E87519 !important;
        }

        .dash-page .stat--total .stat__icon {
            background: #FFF1E7 !important;
            color: #B94F13 !important;
        }

        .dash-page .stat,
        .dash-page .panel {
            background: #FFFFFF !important;
            border-color: #E7E2DA !important;
            box-shadow: 0 7px 22px rgba(23, 38, 58, .055) !important;
        }

        .dash-page .stat__label {
            color: #788292 !important;
        }

        .dash-page .stat__value,
        .dash-page .panel__title,
        .dash-page .risk-item__name,
        .dash-page .risk-item__count {
            color: #17263A !important;
        }

        /* Panel headers and icon tiles */
        .dash-page .panel__head {
            border-bottom-color: #EEEAE4 !important;
        }

        .dash-page .panel__icon,
        .dash-page .panel__icon--orange {
            color: #FFFFFF !important;
            background: linear-gradient(135deg, #F49A50, #C85D16) !important;
            box-shadow: 0 4px 12px rgba(200, 93, 22, .20) !important;
        }

        .dash-page .panel__desc {
            color: #788292 !important;
        }

        /* Risk items retain red / amber / green indicators */
        .dash-page .risk-item {
            background: #FAF9F6 !important;
            border-color: #EAE5DD !important;
        }

        .dash-page .risk-item__bar {
            background: #E7E2DA !important;
        }

        /* Quick action tiles share one orange icon language */
        .dash-page .action {
            color: #263445 !important;
            background: #FFFFFF !important;
            border-color: #E7E2DA !important;
        }

        .dash-page .action--blue .action__icon,
        .dash-page .action--green .action__icon,
        .dash-page .action--red .action__icon,
        .dash-page .action--orange .action__icon {
            color: #B94F13 !important;
            background: #FFF1E7 !important;
        }

        .dash-page .action__title {
            color: #263445 !important;
        }

        .dash-page .action:hover {
            color: #17263A !important;
            background: #FFFCF9 !important;
            border-color: #E87519 !important;
            box-shadow: 0 8px 22px rgba(23, 38, 58, .08) !important;
        }

        .dash-page .action:hover .action__arrow {
            color: #C85D16 !important;
        }

        @media (prefers-reduced-motion: reduce) {

            .dash-page *,
            .dash-page *::before,
            .dash-page *::after {
                animation: none !important;
                transition: none !important;
            }
        }


        /* =========================================================
               WARM NEUTRAL SURFACES — mengurangi putih yang menyilaukan
               ========================================================= */
        .dash-page {
            --slate-50: #F1EEE8 !important;
            --slate-100: #EAE5DC !important;
            --slate-200: #DED7CC !important;
            --slate-300: #CFC6B9 !important;
            --slate-400: #A49A8D !important;
            --slate-500: #756F67 !important;
            --slate-600: #5C574F !important;
            --slate-700: #403D38 !important;
            --slate-800: #302F2C !important;
            --slate-900: #242B35 !important;
            color: #302F2C !important;
        }

        /* Area konten dibuat abu-abu hangat, bukan putih terang */
        .dash-page {
            background: transparent !important;
        }

        .dash-page .stat,
        .dash-page .panel,
        .dash-page .action {
            background: #F5F2EC !important;
            border-color: #DED7CC !important;
            box-shadow: 0 5px 18px rgba(49, 43, 34, .07) !important;
        }

        .dash-page .stat:hover,
        .dash-page .action:hover {
            background: #F8F5EF !important;
            border-color: #D98A4C !important;
            box-shadow: 0 9px 22px rgba(49, 43, 34, .11) !important;
        }

        .dash-page .panel__head {
            background: #F0ECE5 !important;
            border-bottom-color: #DED7CC !important;
            border-radius: var(--radius-2xl) var(--radius-2xl) 0 0;
        }

        .dash-page .panel__body {
            background: #F5F2EC !important;
            border-radius: 0 0 var(--radius-2xl) var(--radius-2xl);
        }

        .dash-page .risk-item {
            background: #EEE9E0 !important;
            border-color: #DED7CC !important;
        }

        .dash-page .risk-item__bar,
        .dash-page .stat__meter {
            background: #DDD6CA !important;
        }

        .dash-page .stat__label,
        .dash-page .stat__note,
        .dash-page .panel__desc,
        .dash-page .action__desc,
        .dash-page .risk-item__desc {
            color: #756F67 !important;
        }

        .dash-page .stat__value,
        .dash-page .panel__title,
        .dash-page .risk-item__name,
        .dash-page .risk-item__count,
        .dash-page .action__title {
            color: #263445 !important;
        }

        /* Ringkasan model DIBI/ROB memakai inline style di Blade */
        .dash-page>section[style*="grid-template-columns"]>div {
            background: #F5F2EC !important;
            border-color: #DED7CC !important;
            box-shadow: 0 5px 18px rgba(49, 43, 34, .07) !important;
        }

        .dash-page>section[style*="grid-template-columns"]>div>div:first-child {
            color: #263445 !important;
        }

        .dash-page>section[style*="grid-template-columns"]>div>div:nth-child(2) {
            color: #C85D16 !important;
        }

        .dash-page>section[style*="grid-template-columns"]>div>div:nth-child(2) span,
        .dash-page>section[style*="grid-template-columns"]>div>div:nth-child(n+3) {
            color: #756F67 !important;
        }

        /* Ikon dan elemen aksi tetap oranye lembut */
        .dash-page .stat--total .stat__icon,
        .dash-page .action__icon {
            background: #F6E4D5 !important;
            color: #A94B13 !important;
        }

        .dash-page .panel__icon,
        .dash-page .panel__icon--orange {
            background: linear-gradient(135deg, #E88A45, #B94F18) !important;
            box-shadow: 0 4px 10px rgba(185, 79, 24, .18) !important;
        }

        /* Grafik: grid halus dan area panel tidak putih menyilaukan */
        .dash-page .chart-box {
            border-radius: 12px;
        }

        @media (prefers-color-scheme: dark) {
            /* Tetap gunakan tema terang hangat agar konsisten dengan identitas BPBD */
        }
    
        /* =====================================================
           RESPONSIVE WIDTH FIX - AREA KONTEN PENUH
           Mengikuti lebar area kerja seperti halaman Data Wilayah.
           Tidak menggunakan CSS zoom/transform scale.
           ===================================================== */
        .dash-page {
            display: block;
            width: 100%;
            max-width: none !important;
            min-width: 0;
            margin: 0 !important;
            padding: 0 .25rem 2rem;
        }

        @media (max-width: 767.98px) {
            .dash-page {
                padding: 0 0 1.25rem;
            }
        }
</style>

    @php
        $total = (int) ($total ?? 0);
        $tinggi = (int) ($tinggi ?? 0);
        $sedang = (int) ($sedang ?? 0);
        $rendah = (int) ($rendah ?? 0);

        $p1 = $total > 0 ? ($tinggi / $total) * 100 : 0;
        $p2 = $total > 0 ? (($tinggi + $sedang) / $total) * 100 : 0;

        // Persentase dengan metode largest remainder.
        $persentase = [0, 0, 0];

        if ($total > 0) {
            $nilaiAsli = [($tinggi / $total) * 100, ($sedang / $total) * 100, ($rendah / $total) * 100];

            $persentase = array_map('floor', $nilaiAsli);

            $sisa = 100 - array_sum($persentase);

            $urutan = [0, 1, 2];

            usort($urutan, function ($a, $b) use ($nilaiAsli, $persentase) {
                return $nilaiAsli[$b] - $persentase[$b] <=> $nilaiAsli[$a] - $persentase[$a];
            });

            for ($i = 0; $i < $sisa; $i++) {
                $persentase[$urutan[$i]]++;
            }
        }

        [$pctTinggi, $pctSedang, $pctRendah] = $persentase;
        // Tetap disediakan untuk pemanggilan persentase lama.
        $pct = fn($n) => $total > 0 ? round(($n / $total) * 100) : 0;

        $hour = (int) now()->format('H');
        if ($hour < 11) {
            $greeting = 'Selamat Pagi';
            $greetIcon = 'bi-sun';
        } elseif ($hour < 15) {
            $greeting = 'Selamat Siang';
            $greetIcon = 'bi-brightness-high';
        } elseif ($hour < 18) {
            $greeting = 'Selamat Sore';
            $greetIcon = 'bi-sunset';
        } else {
            $greeting = 'Selamat Malam';
            $greetIcon = 'bi-moon-stars';
        }

        $isAdmin = auth()->user()->role == 'admin';
    @endphp

    <div class="dash-page">

        {{-- ================= HERO ================= --}}
        <section class="hero">
            <div class="hero__body">
                <div class="hero__tags">
                    <span class="pill"><i class="bi bi-shield-check"></i> Dashboard BPBD</span>
                    @if ($total === 0)
                        <span class="pill"><i class="dot dot--ok" style="background:#94a3b8"></i> Belum ada data</span>
                    @elseif($tinggi > 0)
                        <span class="pill pill--alert"><i class="dot"></i> {{ number_format($tinggi, 0, ',', '.') }}
                            unit analisis dampak tinggi</span>
                    @else
                        <span class="pill"><i class="dot dot--ok"></i> Tidak ada risiko tinggi</span>
                    @endif
                </div>

                <p class="hero__greeting"><i class="bi {{ $greetIcon }}"></i> {{ $greeting }}</p>
                <h1 class="hero__title">{{ auth()->user()->name }}</h1>
                <p class="hero__subtitle">
                    Sistem pengelompokan dampak bencana banjir Provinsi Kalimantan Selatan menggunakan algoritma K-Means.
                </p>

                <div class="hero__meta">
                    @if ($isAdmin)
                        <div style="display:flex; gap:.5rem; flex-wrap:wrap; width:100%; margin-top:.5rem;">
                            @foreach (['DIBI' => 'Jalankan DIBI (3 fitur)', 'ROB' => 'Jalankan ROB (2 fitur)'] as $sumber => $label)
                                <form action="{{ route('kmeans.proses-sumber') }}" method="POST"
                                    style="display:flex; gap:.4rem; flex-wrap:wrap; align-items:center;">
                                    @csrf
                                    <input type="hidden" name="sumber" value="{{ $sumber }}">
                                    <input type="text" name="nama_proses"
                                        value="{{ $sumber }} - {{ now()->format('d/m/Y H:i') }}" maxlength="255"
                                        required aria-label="Nama proses {{ $sumber }}"
                                        style="height:2.35rem; padding:0 .65rem; border:1px solid #cbd5e1; border-radius:.625rem; background:#fff; color:#1e293b; min-width:190px;">
                                    <button type="submit" class="btn-run"
                                        style="height:2.35rem; padding:0 .85rem; font-size:.82rem;">{{ $label }}</button>
                                </form>
                            @endforeach
                        </div>
                    @endif
                    <span class="chip-glass"><i class="bi bi-clock-history"></i> Update:
                        {{ now()->translatedFormat('d F Y • H:i') }}</span>
                </div>
            </div>

            {{-- Proporsi Dampak --}}
            <div class="glass" aria-label="Proporsi tingkat risiko">
                <div class="ring {{ $total === 0 ? 'ring--empty' : '' }}"
                    style="--p1: {{ round($p1, 2) }}%; --p2: {{ round($p2, 2) }}%;">
                    <div class="ring__center">
                        <strong>{{ number_format($total, 0, ',', '.') }}</strong>
                        <span>Unit DIBI</span>
                    </div>
                </div>
                <div class="glass__legend">
                    <p class="glass__title">Proporsi Dampak DIBI</p>
                    <div class="legend-row"><i style="background:var(--risk-1)"></i>Tinggi <b>{{ $pct($tinggi) }}%</b>
                    </div>
                    <div class="legend-row"><i style="background:var(--risk-2)"></i>Sedang <b>{{ $pct($sedang) }}%</b>
                    </div>
                    <div class="legend-row"><i style="background:var(--risk-3)"></i>Rendah <b>{{ $pct($rendah) }}%</b>
                    </div>
                </div>
            </div>

            {{-- Gelombang air --}}
            <div class="waves" aria-hidden="true">
                <svg class="w1" viewBox="0 0 2400 120" preserveAspectRatio="none">
                    <path fill="#fff"
                        d="M0 60 C 200 10 400 110 600 60 S 1000 10 1200 60 S 1600 110 1800 60 S 2200 10 2400 60 V120 H0 Z" />
                </svg>
                <svg class="w2" viewBox="0 0 2400 120" preserveAspectRatio="none">
                    <path fill="#fff"
                        d="M0 70 C 200 110 400 20 600 70 S 1000 110 1200 70 S 1600 20 1800 70 S 2200 110 2400 70 V120 H0 Z" />
                </svg>
            </div>
        </section>

        {{-- Ringkasan model terbaru per sumber data --}}
        <section style="display:grid;grid-template-columns:repeat(auto-fit,minmax(240px,1fr));gap:1rem;margin:1.25rem 0;">
            @foreach ($ringkasanSumber ?? [] as $namaSumber => $ringkas)
                <div
                    style="background:#fff;border:1px solid #e2e8f0;border-radius:1rem;padding:1rem 1.15rem;box-shadow:0 4px 12px rgba(15,23,42,.06);">
                    <div style="font-weight:800;color:#0f172a;font-size:1rem;">Model {{ $namaSumber }}</div>
                    <div style="font-size:1.8rem;font-weight:800;color:#1d4ed8;margin:.2rem 0;">
                        {{ number_format($ringkas['total'], 0, ',', '.') }} <span
                            style="font-size:.8rem;font-weight:600;color:#64748b;">data terklaster</span></div>
                    <div style="font-size:.8rem;color:#475569;">Tinggi:
                        {{ number_format($ringkas['tinggi'], 0, ',', '.') }} ·
                        Sedang: {{ number_format($ringkas['sedang'], 0, ',', '.') }} · Rendah:
                        {{ number_format($ringkas['rendah'], 0, ',', '.') }}</div>
                    <div style="font-size:.75rem;color:#64748b;margin-top:.35rem;">
                        {{ $namaSumber === 'DIBI' ? '3 fitur: penduduk terdampak/mengungsi, rumah terendam, rumah rusak berat.' : '2 fitur: tinggi genangan dan durasi genangan. Periode data: Januari–Februari 2026.' }}
                    </div>
                    <div style="font-size:.75rem;color:#64748b;margin-top:.35rem;">
                        {{ $ringkas['proses'] ? 'Versi ' . $ringkas['proses']->versi . ' · ' . $ringkas['proses']->tanggal_selesai?->format('d/m/Y H:i') : 'Belum ada proses berhasil' }}
                    </div>
                </div>
            @endforeach
        </section>

        {{-- ================= STATISTIK ================= --}}
        <section class="stats" aria-label="Statistik model DIBI">
            <div class="stat stat--total">
                <div class="stat__row">
                    <div>
                        <p class="stat__label">Jumlah Unit Analisis DIBI</p>
                        <p class="stat__value counter" data-target="{{ $total }}">0</p>
                    </div>
                    <span class="stat__icon"><i class="bi bi-geo-alt-fill"></i></span>
                </div>
                <div class="stat__meter"><i data-width="100"></i></div>
                <p class="stat__note">Total unit analisis yang berhasil dikelompokkan</p>
            </div>

            <div class="stat stat--r1">
                <div class="stat__row">
                    <div>
                        <p class="stat__label">Cluster Tinggi</p>
                        <p class="stat__value counter" data-target="{{ $tinggi }}">0</p>
                    </div>
                    <span class="stat__icon"><i class="bi bi-exclamation-triangle-fill"></i></span>
                </div>
                <div class="stat__meter"><i data-width="{{ $pct($tinggi) }}"></i></div>
                <p class="stat__note"><b>{{ $pct($tinggi) }}%</b> dari total unit analisis</p>
            </div>

            <div class="stat stat--r2">
                <div class="stat__row">
                    <div>
                        <p class="stat__label">Cluster Sedang</p>
                        <p class="stat__value counter" data-target="{{ $sedang }}">0</p>
                    </div>
                    <span class="stat__icon"><i class="bi bi-shield-exclamation"></i></span>
                </div>
                <div class="stat__meter"><i data-width="{{ $pct($sedang) }}"></i></div>
                <p class="stat__note"><b>{{ $pct($sedang) }}%</b> dari total unit analisis</p>
            </div>

            <div class="stat stat--r3">
                <div class="stat__row">
                    <div>
                        <p class="stat__label">Cluster Rendah</p>
                        <p class="stat__value counter" data-target="{{ $rendah }}">0</p>
                    </div>
                    <span class="stat__icon"><i class="bi bi-check-circle-fill"></i></span>
                </div>
                <div class="stat__meter"><i data-width="{{ $pct($rendah) }}"></i></div>
                <p class="stat__note"><b>{{ $pct($rendah) }}%</b> dari total unit analisis</p>
            </div>
        </section>

        {{-- ================= GRAFIK ================= --}}
        <section class="grid-2">
            <article class="panel">
                <div class="panel__head">
                    <span class="panel__icon"><i class="bi bi-pie-chart-fill"></i></span>
                    <div>
                        <h2 class="panel__title">Distribusi Cluster</h2>
                        <p class="panel__desc">Komposisi tingkat risiko berdasarkan model DIBI (3 fitur).</p>
                    </div>
                </div>
                <div class="panel__body">
                    <div class="chart-box {{ $total === 0 ? 'is-empty' : '' }}">
                        <canvas id="pie" role="img" aria-label="Grafik donat distribusi cluster"></canvas>
                        <div class="chart-empty"><i class="bi bi-inbox"></i>Belum ada hasil cluster.<br>Jalankan K-Means
                            terlebih dahulu.</div>
                    </div>
                </div>
            </article>

            <article class="panel">
                <div class="panel__head">
                    <span class="panel__icon"><i class="bi bi-bar-chart-fill"></i></span>
                    <div>
                        <h2 class="panel__title">Jumlah Unit Analisis per Cluster</h2>
                        <p class="panel__desc">Perbandingan jumlah unit analisis DIBI di tiap tingkat risiko.</p>
                    </div>
                </div>
                <div class="panel__body">
                    <div class="chart-box {{ $total === 0 ? 'is-empty' : '' }}">
                        <canvas id="bar" role="img"
                            aria-label="Grafik batang jumlah unit analisis per cluster"></canvas>
                        <div class="chart-empty"><i class="bi bi-inbox"></i>Belum ada hasil cluster.<br>Jalankan K-Means
                            terlebih dahulu.</div>
                    </div>
                </div>
            </article>
        </section>

        {{-- ================= RINGKASAN + AKSI ================= --}}
        <section class="grid-2">
            <article class="panel">
                <div class="panel__head">
                    <span class="panel__icon panel__icon--orange"><i class="bi bi-activity"></i></span>
                    <div>
                        <h2 class="panel__title">Ringkasan Kerawanan DIBI</h2>
                        <p class="panel__desc">Panduan prioritas berdasarkan tingkat risiko.</p>
                    </div>
                </div>
                <div class="panel__body">
                    <div class="risk-list">
                        <div class="risk-item risk-item--1">
                            <div class="risk-item__top">
                                <span class="risk-item__dot"></span>
                                <span class="risk-item__name">Dampak Tinggi</span>
                                <span class="risk-item__count">{{ number_format($tinggi, 0, ',', '.') }}<small>unit
                                        analisis ·
                                        {{ $pct($tinggi) }}%</small></span>
                            </div>
                            <p class="risk-item__desc">Prioritas utama untuk mitigasi dan kesiapsiagaan.</p>
                            <div class="risk-item__bar"><i data-width="{{ $pct($tinggi) }}"></i></div>
                        </div>
                        <div class="risk-item risk-item--2">
                            <div class="risk-item__top">
                                <span class="risk-item__dot"></span>
                                <span class="risk-item__name">Dampak Sedang</span>
                                <span class="risk-item__count">{{ number_format($sedang, 0, ',', '.') }}<small>unit
                                        analisis ·
                                        {{ $pct($sedang) }}%</small></span>
                            </div>
                            <p class="risk-item__desc">Perlu pemantauan berkala dan persiapan antisipasi.</p>
                            <div class="risk-item__bar"><i data-width="{{ $pct($sedang) }}"></i></div>
                        </div>
                        <div class="risk-item risk-item--3">
                            <div class="risk-item__top">
                                <span class="risk-item__dot"></span>
                                <span class="risk-item__name">Dampak Rendah</span>
                                <span class="risk-item__count">{{ number_format($rendah, 0, ',', '.') }}<small>unit
                                        analisis ·
                                        {{ $pct($rendah) }}%</small></span>
                            </div>
                            <p class="risk-item__desc">Kondisi relatif aman, tetap dipantau saat cuaca ekstrem.</p>
                            <div class="risk-item__bar"><i data-width="{{ $pct($rendah) }}"></i></div>
                        </div>
                    </div>
                </div>
            </article>

            <article class="panel">
                <div class="panel__head">
                    <span class="panel__icon"><i class="bi bi-lightning-charge-fill"></i></span>
                    <div>
                        <h2 class="panel__title">Aksi Cepat</h2>
                        <p class="panel__desc">Pintasan ke menu yang paling sering dipakai.</p>
                    </div>
                </div>
                <div class="panel__body">
                    <div class="actions">
                        @if ($isAdmin)
                            <a href="{{ route('wilayah.index') }}" class="action action--blue">
                                <span class="action__icon"><i class="bi bi-geo-alt-fill"></i></span>
                                <span class="action__text"><span class="action__title">Data Wilayah</span><span
                                        class="action__desc">Kelola data banjir</span></span>
                                <i class="bi bi-chevron-right action__arrow"></i>
                            </a>
                        @endif
                        <a href="{{ route('kmeans.perhitungan') }}" class="action action--green">
                            <span class="action__icon"><i class="bi bi-calculator-fill"></i></span>
                            <span class="action__text"><span class="action__title">Perhitungan</span><span
                                    class="action__desc">Centroid & jarak</span></span>
                            <i class="bi bi-chevron-right action__arrow"></i>
                        </a>
                        <a href="{{ route('cluster.index') }}" class="action action--red">
                            <span class="action__icon"><i class="bi bi-diagram-3-fill"></i></span>
                            <span class="action__text"><span class="action__title">Hasil Cluster</span><span
                                    class="action__desc">Klasifikasi risiko</span></span>
                            <i class="bi bi-chevron-right action__arrow"></i>
                        </a>
                        <a href="{{ route('cluster.analysis') }}" class="action action--orange">
                            <span class="action__icon"><i class="bi bi-bar-chart-fill"></i></span>
                            <span class="action__text"><span class="action__title">Grafik Analisis</span><span
                                    class="action__desc">Visualisasi data</span></span>
                            <i class="bi bi-chevron-right action__arrow"></i>
                        </a>
                    </div>
                </div>
            </article>
        </section>
    </div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        (function() {
            const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            const nf = new Intl.NumberFormat('id-ID');

            /* ---- Animasi angka ---- */
            document.querySelectorAll('.counter').forEach(function(el) {
                const target = parseInt(el.dataset.target, 10) || 0;
                if (reduce || target === 0) {
                    el.textContent = nf.format(target);
                    return;
                }
                const duration = 1000;
                const start = performance.now();

                function tick(now) {
                    const t = Math.min(1, (now - start) / duration);
                    const eased = 1 - Math.pow(1 - t, 3);
                    el.textContent = nf.format(Math.round(target * eased));
                    if (t < 1) requestAnimationFrame(tick);
                }
                requestAnimationFrame(tick);
            });

            /* ---- Animasi bar ---- */
            requestAnimationFrame(function() {
                document.querySelectorAll('[data-width]').forEach(function(el) {
                    el.style.width = el.dataset.width + '%';
                });
            });

            /* ---- Grafik ---- */
            if (typeof Chart === 'undefined') return;

            const data = [{{ $tinggi }}, {{ $sedang }}, {{ $rendah }}];
            const total = data.reduce(function(a, b) {
                return a + b;
            }, 0);
            if (total === 0) return;

            const labels = ['Dampak Tinggi', 'Dampak Sedang', 'Dampak Rendah'];
            const colors = ['#ef4444', '#f59e0b', '#22c55e'];

            Chart.defaults.font.family = getComputedStyle(document.body).fontFamily;
            Chart.defaults.color = '#64748b';

            // Teks total di tengah donat
            const centerText = {
                id: 'centerText',
                afterDraw: function(chart) {
                    const meta = chart.getDatasetMeta(0).data[0];
                    if (!meta) return;
                    const ctx = chart.ctx;
                    ctx.save();
                    ctx.textAlign = 'center';
                    ctx.textBaseline = 'middle';
                    ctx.fillStyle = '#0f172a';
                    ctx.font = '800 1.75rem ' + Chart.defaults.font.family;
                    ctx.fillText(nf.format(total), meta.x, meta.y - 8);
                    ctx.fillStyle = '#64748b';
                    ctx.font = '600 0.6875rem ' + Chart.defaults.font.family;
                    ctx.fillText('UNIT ANALISIS', meta.x, meta.y + 16);
                    ctx.restore();
                }
            };

            new Chart(document.getElementById('pie'), {
                type: 'doughnut',
                data: {
                    labels: labels,
                    datasets: [{
                        data: data,
                        backgroundColor: colors,
                        borderColor: '#fff',
                        borderWidth: 3,
                        hoverOffset: 8
                    }]
                },
                options: {
                    maintainAspectRatio: false,
                    cutout: '68%',
                    animation: reduce ? false : undefined,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                usePointStyle: true,
                                pointStyle: 'circle',
                                padding: 18
                            }
                        },
                        tooltip: {
                            callbacks: {
                                label: function(c) {
                                    const pct = total ? Math.round((c.parsed / total) * 100) : 0;
                                    return ' ' + c.label + ': ' + nf.format(c.parsed) + ' unit analisis (' +
                                        pct +
                                        '%)';
                                }
                            }
                        }
                    }
                },
                plugins: [centerText]
            });

            new Chart(document.getElementById('bar'), {
                type: 'bar',
                data: {
                    labels: labels,
                    datasets: [{
                        data: data,
                        backgroundColor: colors,
                        borderRadius: 10,
                        borderSkipped: false,
                        maxBarThickness: 64
                    }]
                },
                options: {
                    maintainAspectRatio: false,
                    animation: reduce ? false : undefined,
                    plugins: {
                        legend: {
                            display: false
                        },
                        tooltip: {
                            callbacks: {
                                label: function(c) {
                                    return ' ' + nf.format(c.parsed.y) + ' unit analisis';
                                }
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                precision: 0
                            },
                            grid: {
                                color: '#E2DCD2'
                            },
                            border: {
                                display: false
                            }
                        },
                        x: {
                            grid: {
                                display: false
                            },
                            border: {
                                display: false
                            }
                        }
                    }
                }
            });
        })();
    </script>
@endpush
