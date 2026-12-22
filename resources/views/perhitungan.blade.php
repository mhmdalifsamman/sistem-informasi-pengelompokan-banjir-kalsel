@extends('layouts.app')

@section('title', 'Detail Perhitungan K-Means | BPBD Kota Banjarmasin')

@section('content')
    <style>
        .calc-page {
            --brand-50: #eff6ff;
            --brand-100: #dbeafe;
            --brand-200: #bfdbfe;
            --brand-400: #60a5fa;
            --brand-500: #3b82f6;
            --brand-600: #2563eb;
            --brand-700: #1d4ed8;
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
            --radius-lg: 0.625rem;
            --radius-xl: 0.875rem;
            --radius-2xl: 1.25rem;
            --shadow-sm: 0 1px 2px rgb(15 23 42 / 0.06), 0 1px 3px rgb(15 23 42 / 0.04);
            --shadow-md: 0 8px 20px -6px rgb(15 23 42 / 0.12), 0 2px 6px rgb(15 23 42 / 0.05);
            --shadow-lg: 0 20px 40px -12px rgb(30 64 175 / 0.35);

            color: var(--slate-800);
            line-height: 1.5;
            max-width: 80rem;
            margin: 0 auto;
        }

        .calc-page *,
        .calc-page *::before,
        .calc-page *::after {
            box-sizing: border-box;
        }

        .calc-page svg {
            display: block;
            flex-shrink: 0;
        }

        .calc-page p,
        .calc-page h1,
        .calc-page h2 {
            margin: 0;
        }

        .calc-page .sr-only {
            position: absolute;
            width: 1px;
            height: 1px;
            padding: 0;
            margin: -1px;
            overflow: hidden;
            clip: rect(0, 0, 0, 0);
            white-space: nowrap;
            border: 0;
        }

        @keyframes calc-rise {
            from {
                opacity: 0;
                transform: translateY(10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* ================= HERO ================= */
        .calc-page .hero {
            position: relative;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            gap: 1.25rem;
            padding: 1.75rem 1.5rem 4.5rem;
            color: #fff;
            background: linear-gradient(135deg, #1e3a8a 0%, #2563eb 55%, #0ea5e9 100%);
            border-radius: var(--radius-2xl);
            box-shadow: var(--shadow-lg);
            animation: calc-rise 0.5s ease both;
        }

        .calc-page .hero::before,
        .calc-page .hero::after {
            content: "";
            position: absolute;
            border-radius: 50%;
            pointer-events: none;
        }

        .calc-page .hero::before {
            width: 22rem;
            height: 22rem;
            right: -6rem;
            top: -10rem;
            background: radial-gradient(circle, rgb(255 255 255 / 0.22), transparent 65%);
        }

        .calc-page .hero::after {
            width: 16rem;
            height: 16rem;
            left: -5rem;
            bottom: -9rem;
            background: radial-gradient(circle, rgb(56 189 248 / 0.35), transparent 65%);
        }

        @media (min-width: 768px) {
            .calc-page .hero {
                flex-direction: row;
                align-items: center;
                justify-content: space-between;
                padding: 2.25rem 2.5rem 5.25rem;
            }
        }

        .calc-page .hero__body {
            position: relative;
            z-index: 1;
            min-width: 0;
        }

        .calc-page .hero__eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.25rem 0.75rem;
            font-size: 0.75rem;
            font-weight: 600;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            color: #fff;
            background: rgb(255 255 255 / 0.16);
            border: 1px solid rgb(255 255 255 / 0.28);
            border-radius: 9999px;
            backdrop-filter: blur(6px);
        }

        .calc-page .hero__eyebrow i {
            width: 0.5rem;
            height: 0.5rem;
            border-radius: 50%;
            background: #7dd3fc;
            box-shadow: 0 0 0 3px rgb(125 211 252 / 0.3);
        }

        .calc-page .hero__title {
            margin-top: 0.75rem !important;
            font-size: 1.75rem;
            font-weight: 700;
            letter-spacing: -0.02em;
            line-height: 1.2;
            color: #fff;
        }

        @media (min-width: 768px) {
            .calc-page .hero__title {
                font-size: 2.25rem;
            }
        }

        .calc-page .hero__subtitle {
            margin-top: 0.5rem !important;
            font-size: 0.95rem;
            color: rgb(255 255 255 / 0.85);
            max-width: 38rem;
        }

        .calc-page .btn-back {
            position: relative;
            z-index: 1;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            min-height: 2.75rem;
            padding: 0 1.125rem;
            font-size: 0.875rem;
            font-weight: 600;
            color: var(--brand-700);
            background: #fff;
            border-radius: var(--radius-xl);
            box-shadow: 0 6px 16px -4px rgb(0 0 0 / 0.25);
            text-decoration: none;
            white-space: nowrap;
            flex-shrink: 0;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .calc-page .btn-back svg {
            width: 1rem;
            height: 1rem;
        }

        .calc-page .btn-back:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 22px -6px rgb(0 0 0 / 0.3);
        }

        .calc-page .btn-back:focus-visible {
            outline: 3px solid rgb(255 255 255 / 0.6);
            outline-offset: 2px;
        }


        /* ================= STAT CARDS ================= */
        .calc-page .stats {
            position: relative;
            z-index: 2;
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 0.75rem;
            margin: 1.25rem 0 1.5rem;
        }

        @media (min-width: 900px) {
            .calc-page .stats {
                grid-template-columns: repeat(4, minmax(0, 1fr));
                gap: 1rem;
                margin: 1.5rem 0 1.75rem;
            }
        }

        .calc-page .stat {
            display: flex;
            align-items: center;
            gap: 0.875rem;
            min-width: 0;
            padding: 1rem;
            background: #fff;
            border: 1px solid var(--slate-100);
            border-radius: var(--radius-xl);
            box-shadow: var(--shadow-md);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            animation: calc-rise 0.5s ease both;
        }

        .calc-page .stat:nth-child(2) {
            animation-delay: 0.06s;
        }

        .calc-page .stat:nth-child(3) {
            animation-delay: 0.12s;
        }

        .calc-page .stat:nth-child(4) {
            animation-delay: 0.18s;
        }

        .calc-page .stat:hover {
            transform: translateY(-3px);
            box-shadow: 0 14px 28px -8px rgb(15 23 42 / 0.18);
        }

        .calc-page .stat__icon {
            display: grid;
            place-items: center;
            width: 2.75rem;
            height: 2.75rem;
            border-radius: var(--radius-lg);
            flex-shrink: 0;
        }

        .calc-page .stat__icon svg {
            width: 1.375rem;
            height: 1.375rem;
        }

        .calc-page .stat--blue .stat__icon {
            background: var(--brand-100);
            color: var(--brand-600);
        }

        .calc-page .stat--amber .stat__icon {
            background: #fef3c7;
            color: #d97706;
        }

        .calc-page .stat--violet .stat__icon {
            background: #ede9fe;
            color: #7c3aed;
        }

        .calc-page .stat--cyan .stat__icon {
            background: #cffafe;
            color: #0891b2;
        }

        .calc-page .stat__text {
            min-width: 0;
        }

        .calc-page .stat__label {
            font-size: 0.6875rem;
            font-weight: 600;
            letter-spacing: 0.05em;
            text-transform: uppercase;
            color: var(--slate-500);
        }

        .calc-page .stat__value {
            margin-top: 0.125rem !important;
            font-size: 1.5rem;
            font-weight: 700;
            line-height: 1.15;
            color: var(--slate-900);
            font-variant-numeric: tabular-nums;
        }

        .calc-page .stat__note {
            margin-top: 0.125rem !important;
            font-size: 0.75rem;
            color: var(--slate-400);
        }

        /* ================= PROGRESS BAR STATISTIK ================= */
        .calc-page .stat {
            position: relative;
            padding-bottom: 1.65rem;
        }

        .calc-page .stat__text {
            flex: 1;
            min-width: 0;
        }

        .calc-page .stat__progress {
            position: absolute;
            left: 1rem;
            right: 1rem;
            bottom: 0.55rem;
            height: 6px;
            overflow: hidden;
            background: #f1e2d7;
            border-radius: 999px;
        }

        .calc-page .stat__progress-fill {
            display: block;
            height: 100%;
            border-radius: inherit;
            background: linear-gradient(90deg, #b94e19, #ed7628);
            transition: width 0.6s ease;
        }

        /* ================= ANIMASI PROGRESS BAR ================= */

        @keyframes calc-progress-fill {
            from {
                transform: scaleX(0);
            }

            to {
                transform: scaleX(1);
            }
        }

        .calc-page .stat__progress-fill {
            transform-origin: left center;
            animation: calc-progress-fill 1s cubic-bezier(0.22, 1, 0.36, 1) both;
        }

        /* Animasi bertahap setiap kartu */
        .calc-page .stat:nth-child(1) .stat__progress-fill {
            animation-delay: 0.1s;
        }

        .calc-page .stat:nth-child(2) .stat__progress-fill {
            animation-delay: 0.2s;
        }

        .calc-page .stat:nth-child(3) .stat__progress-fill {
            animation-delay: 0.3s;
        }

        .calc-page .stat:nth-child(4) .stat__progress-fill {
            animation-delay: 0.4s;
        }

        /* ================= STEP NAV ================= */
        .calc-page .steps {
            display: flex;
            gap: 0.5rem;
            overflow-x: auto;
            margin-bottom: 1.5rem;
            padding: 0.25rem;
            scrollbar-width: none;
        }

        .calc-page .steps::-webkit-scrollbar {
            display: none;
        }

        .calc-page .step-link {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            height: 2.5rem;
            padding: 0 1rem 0 0.5rem;
            font-size: 0.8125rem;
            font-weight: 600;
            white-space: nowrap;
            color: var(--slate-600);
            background: #fff;
            border: 1px solid var(--slate-200);
            border-radius: 9999px;
            text-decoration: none;
            transition: all 0.15s ease;
        }

        .calc-page .step-link b {
            display: grid;
            place-items: center;
            width: 1.5rem;
            height: 1.5rem;
            font-size: 0.75rem;
            font-weight: 700;
            color: var(--brand-700);
            background: var(--brand-100);
            border-radius: 50%;
        }

        .calc-page .step-link:hover {
            color: var(--brand-700);
            border-color: var(--brand-400);
            background: var(--brand-50);
            transform: translateY(-1px);
        }

        .calc-page .step-link:focus-visible {
            outline: 3px solid var(--brand-200);
            outline-offset: 1px;
        }

        /* ================= CARD ================= */
        .calc-page .stack {
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
        }

        .calc-page .card {
            scroll-margin-top: 5.5rem;
            background: #fff;
            border: 1px solid var(--slate-200);
            border-radius: var(--radius-2xl);
            box-shadow: var(--shadow-md);
            overflow: hidden;
            animation: calc-rise 0.5s ease both;
        }

        .calc-page .card__header {
            display: flex;
            flex-direction: column;
            gap: 1rem;
            padding: 1.25rem;
            border-bottom: 1px solid var(--slate-200);
        }

        @media (min-width: 768px) {
            .calc-page .card__header {
                flex-direction: row;
                align-items: center;
                justify-content: space-between;
                padding: 1.375rem 1.75rem;
            }
        }

        .calc-page .card__title-wrap {
            display: flex;
            align-items: center;
            gap: 0.875rem;
            min-width: 0;
        }

        .calc-page .card__num {
            display: grid;
            place-items: center;
            width: 2.25rem;
            height: 2.25rem;
            flex-shrink: 0;
            font-size: 0.9375rem;
            font-weight: 700;
            color: #fff;
            background: linear-gradient(135deg, var(--brand-500), var(--brand-700));
            border-radius: var(--radius-lg);
            box-shadow: 0 4px 10px -2px rgb(37 99 235 / 0.5);
        }

        .calc-page .card__title {
            font-size: 1.0625rem;
            font-weight: 700;
            color: var(--slate-900);
        }

        .calc-page .card__desc {
            margin-top: 0.125rem !important;
            font-size: 0.8125rem;
            color: var(--slate-500);
        }

        .calc-page .btn-ghost {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            height: 2.25rem;
            padding: 0 0.875rem;
            font-size: 0.8125rem;
            font-weight: 600;
            font-family: inherit;
            color: var(--slate-700);
            background: #fff;
            border: 1px solid var(--slate-200);
            border-radius: var(--radius-lg);
            cursor: pointer;
            transition: all 0.15s ease;
        }

        .calc-page .btn-ghost:hover {
            background: var(--slate-50);
            border-color: var(--slate-300);
        }

        .calc-page .btn-ghost:focus-visible {
            outline: 3px solid var(--brand-200);
            outline-offset: 1px;
        }

        .calc-page .btn-ghost svg {
            width: 0.875rem;
            height: 0.875rem;
        }

        /* ---- Search ---- */
        .calc-page .search-box {
            position: relative;
            width: 100%;
        }

        @media (min-width: 768px) {
            .calc-page .search-box {
                width: 18rem;
            }
        }

        .calc-page .search-box__icon {
            position: absolute;
            left: 0.875rem;
            top: 50%;
            width: 1.0625rem;
            height: 1.0625rem;
            transform: translateY(-50%);
            color: var(--slate-400);
            pointer-events: none;
            transition: color 0.2s ease;
        }

        .calc-page .search-box:focus-within .search-box__icon {
            color: var(--brand-600);
        }

        .calc-page .search-box__input {
            display: block;
            width: 100%;
            height: 2.5rem;
            padding: 0 1rem 0 2.5rem;
            font-size: 0.875rem;
            font-family: inherit;
            color: var(--slate-800);
            background: var(--slate-50);
            border: 1px solid var(--slate-200);
            border-radius: 9999px;
            outline: none;
            transition: background 0.2s ease, border-color 0.2s ease, box-shadow 0.2s ease;
            -webkit-appearance: none;
            appearance: none;
        }

        .calc-page .search-box__input::placeholder {
            color: var(--slate-400);
        }

        .calc-page .search-box__input:hover {
            border-color: var(--slate-300);
        }

        .calc-page .search-box__input:focus {
            background: #fff;
            border-color: var(--brand-500);
            box-shadow: 0 0 0 4px var(--brand-100);
        }

        /* ---- Table ---- */
        .calc-page .table-wrapper {
            overflow: auto;
            max-height: 34rem;
            -webkit-overflow-scrolling: touch;
        }

        .calc-page .table-wrapper--free {
            max-height: none;
        }

        .calc-page .data-table {
            width: 100%;
            min-width: 560px;
            border-collapse: separate;
            border-spacing: 0;
            font-size: 0.875rem;
        }

        .calc-page .data-table th {
            position: sticky;
            top: 0;
            z-index: 1;
            padding: 0.8125rem 1rem;
            font-size: 0.6875rem;
            font-weight: 700;
            letter-spacing: 0.07em;
            text-transform: uppercase;
            text-align: left;
            white-space: nowrap;
            color: var(--slate-500);
            background: #fff;
            border-bottom: 2px solid var(--slate-200);
        }

        .calc-page .data-table th:first-child {
            padding-left: 1.75rem;
        }

        .calc-page .data-table th:last-child {
            padding-right: 1.75rem;
        }

        .calc-page .data-table td {
            padding: 0.75rem 1rem;
            color: var(--slate-600);
            vertical-align: middle;
            white-space: nowrap;
            border-bottom: 1px solid var(--slate-100);
            transition: background 0.15s ease;
        }

        .calc-page .data-table td:first-child {
            padding-left: 1.75rem;
        }

        .calc-page .data-table td:last-child {
            padding-right: 1.75rem;
        }

        .calc-page .data-table tbody tr:nth-child(even) td {
            background: rgb(248 250 252 / 0.7);
        }

        .calc-page .data-table tbody tr:hover td {
            background: var(--brand-50);
        }

        .calc-page .data-table tbody tr:last-child td {
            border-bottom: none;
        }

        .calc-page .data-table tbody tr[hidden] {
            display: none;
        }

        .calc-page .text-center {
            text-align: center !important;
        }

        .calc-page .text-right {
            text-align: right !important;
        }

        .calc-page .num {
            font-variant-numeric: tabular-nums;
            font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace;
            font-size: 0.8125rem;
            color: var(--slate-700);
        }

        .calc-page .num.is-min {
            font-weight: 700;
            color: var(--brand-700);
            background: var(--brand-50) !important;
            box-shadow: inset 0 -2px 0 var(--brand-500);
        }

        .calc-page .id-pill {
            display: inline-grid;
            place-items: center;
            min-width: 2rem;
            height: 1.75rem;
            padding: 0 0.625rem;
            font-size: 0.75rem;
            font-weight: 700;
            font-variant-numeric: tabular-nums;
            color: var(--slate-600);
            background: var(--slate-100);
            border-radius: 9999px;
        }

        /* Tag cluster */
        .calc-page .tag {
            display: inline-flex;
            align-items: center;
            gap: 0.4375rem;
            padding: 0.25rem 0.75rem;
            font-size: 0.75rem;
            font-weight: 700;
            line-height: 1.2;
            white-space: nowrap;
            border-radius: 9999px;
        }

        .calc-page .tag::before {
            content: "";
            width: 0.4375rem;
            height: 0.4375rem;
            border-radius: 50%;
            background: currentColor;
        }

        .calc-page .tag--1 {
            background: var(--risk-1-bg);
            color: var(--risk-1-fg);
        }

        .calc-page .tag--2 {
            background: var(--risk-2-bg);
            color: var(--risk-2-fg);
        }

        .calc-page .tag--3 {
            background: var(--risk-3-bg);
            color: var(--risk-3-fg);
        }

        .calc-page .tag--0 {
            background: var(--slate-100);
            color: var(--slate-600);
        }

        .calc-page .empty-state {
            padding: 3rem 1rem !important;
            text-align: center;
            color: var(--slate-500);
            font-size: 0.9rem;
            white-space: normal !important;
        }

        .calc-page .empty-state svg {
            width: 2.25rem;
            height: 2.25rem;
            margin: 0 auto 0.625rem;
            color: var(--slate-300);
        }

        .calc-page .empty-state__title {
            display: block;
            margin-bottom: 0.25rem;
            font-size: 0.9375rem;
            font-weight: 700;
            color: var(--slate-700);
        }

        .calc-page .empty-block {
            padding: 3rem 1rem;
            text-align: center;
            color: var(--slate-500);
            font-size: 0.9rem;
        }

        /* ---- Card footer (load more) ---- */
        .calc-page .card__footer {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
            padding: 0.875rem 1.25rem;
            font-size: 0.8125rem;
            color: var(--slate-500);
            background: var(--slate-50);
            border-top: 1px solid var(--slate-200);
        }

        @media (min-width: 768px) {
            .calc-page .card__footer {
                padding: 0.875rem 1.75rem;
            }
        }

        .calc-page .card__footer strong {
            color: var(--slate-800);
            font-weight: 700;
        }

        .calc-page .card__footer-actions {
            display: flex;
            gap: 0.5rem;
        }

        .calc-page .btn-primary {
            height: 2.25rem;
            padding: 0 1rem;
            font-size: 0.8125rem;
            font-weight: 600;
            font-family: inherit;
            color: #fff;
            background: linear-gradient(135deg, var(--brand-600), var(--brand-700));
            border: none;
            border-radius: var(--radius-lg);
            cursor: pointer;
            box-shadow: 0 4px 10px -2px rgb(37 99 235 / 0.5);
            transition: transform 0.15s ease;
        }

        .calc-page .btn-primary:hover {
            transform: translateY(-1px);
        }

        .calc-page .btn-primary:focus-visible {
            outline: 3px solid var(--brand-200);
            outline-offset: 2px;
        }

        .calc-page [data-more][hidden],
        .calc-page [data-all][hidden] {
            display: none;
        }

        /* ---- Iterasi (accordion) ---- */
        .calc-page .iter {
            border-top: 1px solid var(--slate-200);
        }

        .calc-page .iter:first-of-type {
            border-top: none;
        }

        .calc-page .iter__summary {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.875rem 1.25rem;
            cursor: pointer;
            list-style: none;
            user-select: none;
            background: var(--slate-50);
            transition: background 0.15s ease;
        }

        @media (min-width: 768px) {
            .calc-page .iter__summary {
                padding: 0.875rem 1.75rem;
            }
        }

        .calc-page .iter__summary::-webkit-details-marker {
            display: none;
        }

        .calc-page .iter__summary:hover {
            background: var(--brand-50);
        }

        .calc-page .iter__summary:focus-visible {
            outline: 3px solid var(--brand-200);
            outline-offset: -3px;
        }

        .calc-page .iter__chev {
            width: 1.125rem;
            height: 1.125rem;
            color: var(--slate-400);
            transition: transform 0.2s ease;
        }

        .calc-page .iter[open] .iter__chev {
            transform: rotate(90deg);
            color: var(--brand-600);
        }

        .calc-page .iter__name {
            font-weight: 700;
            color: var(--slate-900);
        }

        .calc-page .iter__meta {
            margin-left: auto;
            font-size: 0.75rem;
            color: var(--slate-400);
        }

        .calc-page .iter__badge {
            padding: 0.125rem 0.5rem;
            font-size: 0.6875rem;
            font-weight: 700;
            letter-spacing: 0.04em;
            text-transform: uppercase;
            color: var(--risk-3-fg);
            background: var(--risk-3-bg);
            border-radius: 9999px;
        }

        .calc-page .iter__badge--first {
            color: var(--brand-700);
            background: var(--brand-100);
        }

        /* ================= INFO ITERASI ================= */
        .calc-page .iteration-info {
            display: flex;
            align-items: flex-start;
            gap: 0.75rem;
            margin: 1rem 1.25rem;
            padding: 1rem;
            background: #fff7ed;
            border: 1px solid #fed7aa;
            border-left: 4px solid #ea6b24;
            border-radius: 0.75rem;
        }

        .calc-page .iteration-info svg {
            width: 1.25rem;
            height: 1.25rem;
            flex-shrink: 0;
            color: #c3541b;
            margin-top: 2px;
        }

        .calc-page .iteration-info__title {
            font-size: 0.875rem;
            font-weight: 700;
            color: #9a3412;
        }

        .calc-page .iteration-info__text {
            margin-top: 0.25rem !important;
            font-size: 0.8125rem;
            line-height: 1.6;
            color: #9a5b36;
        }

        @media (min-width: 768px) {
            .calc-page .iteration-info {
                margin: 1rem 1.75rem;
            }
        }

        /* ================= INFO JARAK EUCLIDEAN ================= */
        .calc-page .distance-info {
            display: flex;
            align-items: flex-start;
            gap: 0.75rem;
            margin: 1rem 1.25rem;
            padding: 1rem;
            background: #eff6ff;
            border: 1px solid #bfdbfe;
            border-left: 4px solid #3b82f6;
            border-radius: 0.75rem;
        }

        .calc-page .distance-info svg {
            width: 1.25rem;
            height: 1.25rem;
            flex-shrink: 0;
            color: #2563eb;
            margin-top: 2px;
        }

        .calc-page .distance-info__title {
            font-size: 0.875rem;
            font-weight: 700;
            color: #1e40af;
        }

        .calc-page .distance-info__text {
            margin-top: 0.25rem !important;
            font-size: 0.8125rem;
            line-height: 1.6;
            color: #475569;
        }

        @media (min-width: 768px) {
            .calc-page .distance-info {
                margin: 1rem 1.75rem;
            }
        }

        @media (max-width: 767px) {
            .calc-page .btn-back {
                width: 100%;
            }

            .calc-page .stat {
                padding: 0.875rem;
                gap: 0.625rem;
            }

            .calc-page .stat__icon {
                width: 2.25rem;
                height: 2.25rem;
            }

            .calc-page .stat__value {
                font-size: 1.25rem;
            }

            .calc-page .iter__meta {
                display: none;
            }
        }

        @media (prefers-reduced-motion: reduce) {

            .calc-page *,
            .calc-page *::before,
            .calc-page *::after {
                animation: none !important;
                transition: none !important;
            }
        }

        .calc-page .table-wrapper::-webkit-scrollbar {
            height: 8px;
            width: 8px;
        }

        .calc-page .table-wrapper::-webkit-scrollbar-track {
            background: var(--slate-100);
        }

        .calc-page .table-wrapper::-webkit-scrollbar-thumb {
            background: var(--slate-300);
            border-radius: 4px;
        }

        .calc-page .table-wrapper::-webkit-scrollbar-thumb:hover {
            background: var(--slate-400);
        }

        /* RINGKASAN HASIL CLUSTER */
        .calc-page .cluster-summary {
            margin-top: 1.25rem;
        }

        .calc-page .cluster-summary__grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 1rem;
            padding: 1.25rem;
        }

        .calc-page .summary-stat {
            padding: 1.1rem;
            border: 1px solid var(--slate-200);
            border-radius: 14px;
            background: #fff;
            min-width: 0;
        }

        .calc-page .summary-stat__top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 1rem;
        }

        .calc-page .summary-stat__icon {
            font-size: 1.1rem;
            font-weight: 800;
        }

        .calc-page .summary-stat__percentage {
            font-size: .75rem;
            font-weight: 700;
            color: var(--slate-500);
        }

        .calc-page .summary-stat__label {
            font-size: .8rem;
            font-weight: 650;
            color: var(--slate-600);
            margin-bottom: .35rem;
        }

        .calc-page .summary-stat__value {
            font-size: 1.7rem;
            line-height: 1.2;
            font-weight: 800;
            color: var(--slate-900);
        }

        .calc-page .summary-stat__note {
            font-size: .75rem;
            color: var(--slate-500);
            margin-top: .25rem;
        }

        .calc-page .summary-stat__progress {
            height: 6px;
            margin-top: 1rem;
            background: var(--slate-100);
            border-radius: 20px;
            overflow: hidden;
        }

        .calc-page .summary-stat__progress span {
            display: block;
            height: 100%;
            border-radius: inherit;
        }

        .calc-page .summary-stat--orange .summary-stat__icon {
            color: #ea580c;
            background-color: #ffedd5;
        }

        .calc-page .summary-stat--orange .summary-stat__progress span {
            background-color: #ea580c;
        }

        .calc-page .summary-stat--red .summary-stat__icon {
            color: #dc2626;
            background-color: #fee2e2;
        }

        .calc-page .summary-stat--red .summary-stat__progress span {
            background-color: #dc2626;
        }

        .calc-page .summary-stat--amber .summary-stat__icon {
            color: #d97706;
            background-color: #fef3c7;
        }

        .calc-page .summary-stat--amber .summary-stat__progress span {
            background-color: #d97706;
        }

        .calc-page .summary-stat--green .summary-stat__icon {
            color: #16a34a;
            background-color: #dcfce7;
        }

        .calc-page .summary-stat--green .summary-stat__progress span {
            background-color: #16a34a;
        }

        .calc-page .summary-stat--slate .summary-stat__icon {
            color: #64748b;
            background-color: #f1f5f9;
        }

        .calc-page .summary-stat--slate .summary-stat__progress span {
            background-color: #64748b;
        }

        @media (max-width: 768px) {
            .calc-page .cluster-summary__grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 480px) {
            .calc-page .cluster-summary__grid {
                grid-template-columns: 1fr;
            }
        }
    
        /* =====================================================
           RESPONSIVE WIDTH FIX - AREA KONTEN PENUH
           Mengikuti lebar area kerja seperti halaman Data Wilayah.
           Tidak menggunakan CSS zoom/transform scale.
           ===================================================== */
        .calc-page {
            display: block;
            width: 100%;
            max-width: none !important;
            min-width: 0;
            margin: 0 !important;
            padding: 0 .25rem 2rem;
        }

        @media (max-width: 767.98px) {
            .calc-page {
                padding: 0 0 1.25rem;
            }
        }
</style>

    @php
        $labels = [1 => 'Tinggi', 2 => 'Sedang', 3 => 'Rendah'];
        $isRob = ($jenisDataset ?? 'DIBI') === 'ROB';
        $fiturLabels = $isRob
            ? ['Tinggi Genangan Air (cm)', 'Durasi Genangan (jam)']
            : ['Terdampak/Mengungsi', 'Rumah Terendam', 'Rumah Rusak Berat'];
        $namaUnit = $isRob ? 'Kelurahan' : 'Kabupaten/Kota';
        $riwayatGrp = $riwayat->groupBy('iterasi');
        $jumIterasi = $riwayatGrp->count();
        $iterKeys = $riwayatGrp->keys();
        $firstIter = $iterKeys->first();
        $lastIter = $iterKeys->last();
        $jumCentroid = $centroidAwal->count();
        $jumNormal = count($normalisasi);
        $jumJarak = count($perhitunganJarak);

        // Hasil akhir K-Means berdasarkan tahun terpilih.
        $nilaiSSE = $hasilKmeans ? (float) $hasilKmeans->sse : null;

        $jumlahDataKmeans = $hasilKmeans ? (int) $hasilKmeans->jumlah_data : 0;

        $iterasiKmeans = $hasilKmeans ? (int) $hasilKmeans->iterasi : 0;

        $statusKonvergen = $hasilKmeans
            ? ($hasilKmeans->konvergen
                ? 'Konvergen'
                : 'Belum Konvergen')
            : 'Belum Diproses';

        // Persentase progress bar berdasarkan nilai aktual
        $progressCentroid = min(($jumCentroid / 3) * 100, 100);
        $progressIterasi = min(($jumIterasi / 20) * 100, 100);
        $progressNormal = min(($jumNormal / max($jumlahDataKmeans, 1)) * 100, 100);
        $progressJarak = min(($jumJarak / 50) * 100, 100);

        $fmt = fn($v) => number_format((float) $v, 6);
        $emptyIcon =
            '<svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="6"/><path d="m16 16 4 4"/></svg>';
    @endphp

    <div class="calc-page">

        {{-- ================= HERO ================= --}}
        <section class="hero">
            <div class="hero__body">
                <span class="hero__eyebrow"><i></i> Transparansi Analisis</span>
                <h1 class="hero__title">Detail Perhitungan K-Means</h1>
                <p class="hero__subtitle">Nilai centroid, normalisasi, serta jarak Euclidean dari proses clustering.</p>
            </div>
            <a href="{{ route('dashboard') }}" class="btn-back">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"
                    stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M19 12H5m6-6-6 6 6 6" />
                </svg>
                Kembali ke dashboard
            </a>
        </section>


        {{-- ================= FILTER VERSI DAN TAHUN ================= --}}
        <section class="card" style="margin-top: 1.25rem;">
            <div class="card__header">
                <div class="card__title-wrap">
                    <div>
                        <h2 class="card__title">Periode Perhitungan</h2>
                        <p class="card__desc">
                            Pilih dataset, versi proses, dan tahun untuk melihat hasil clustering K-Means.
                        </p>
                    </div>
                </div>

                @if ($prosesList->isNotEmpty())
                    <form method="GET" action="{{ route('kmeans.perhitungan') }}"
                        style="display:flex; gap:0.75rem; align-items:center; flex-wrap:wrap;">

                        <select name="jenis_dataset" onchange="this.form.submit()"
                            style="height:2.5rem; padding:0 1rem; border:1px solid #cbd5e1; border-radius:0.625rem; background:#fff; color:#1e293b; font-weight:600;">
                            <option value="DIBI" {{ ($jenisDataset ?? 'DIBI') === 'DIBI' ? 'selected' : '' }}>DIBI -
                                Kabupaten/Kota</option>
                            <option value="ROB" {{ ($jenisDataset ?? 'DIBI') === 'ROB' ? 'selected' : '' }}>ROB -
                                Kelurahan Kota Banjarmasin</option>
                        </select>

                        <select name="proses_id" onchange="this.form.submit()"
                            style="height:2.5rem; padding:0 1rem; border:1px solid #cbd5e1;
                               border-radius:0.625rem; background:#fff;
                               color:#1e293b; font-weight:600;">

                            @foreach ($prosesList as $proses)
                                <option value="{{ $proses->id }}"
                                    {{ $prosesTerpilih && $prosesTerpilih->id == $proses->id ? 'selected' : '' }}>
                                    Versi {{ $proses->versi }} - {{ $proses->nama_proses }}
                                </option>
                            @endforeach
                        </select>

                        <select name="tahun" onchange="this.form.submit()"
                            style="height:2.5rem; padding:0 1rem; border:1px solid #cbd5e1;
                               border-radius:0.625rem; background:#fff;
                               color:#1e293b; font-weight:600;">

                            @foreach ($tahunList as $tahun)
                                <option value="{{ $tahun }}"
                                    {{ (int) $tahunTerpilih === (int) $tahun ? 'selected' : '' }}>
                                    Tahun {{ $tahun }}
                                </option>
                            @endforeach
                        </select>

                        <noscript>
                            <button type="submit" class="btn-primary">
                                Tampilkan
                            </button>
                        </noscript>
                    </form>
                @endif
            </div>

            @if (!$prosesTerpilih)
                <div class="empty-block">
                    Belum ada proses K-Means yang berhasil.
                    Jalankan proses K-Means terlebih dahulu setelah seluruh penyesuaian selesai.
                </div>
            @else
                <div style="padding: 0 1.75rem 1.25rem;">
                    <p class="card__desc">
                        Nama proses:
                        <strong>{{ $prosesTerpilih->nama_proses }}</strong>
                        &nbsp;|&nbsp;
                        Versi:
                        <strong>{{ $prosesTerpilih->versi }}</strong>
                    </p>
                </div>
            @endif
        </section>



        {{-- ================= RINGKASAN ================= --}}
        <section class="stats" aria-label="Ringkasan perhitungan">

            {{-- KARTU ITERASI --}}
            <div class="stat stat--blue">
                <span class="stat__icon">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M16.023 9.348h4.992" />
                        <path d="M2.985 19.644v-4.992" />
                        <path d="M2.985 14.652h4.992" />
                        <path d="M3 14.652l3.2 3.2a8.25 8.25 0 0 0 13.8-3.7" />
                        <path d="M21 9.348l-3.2-3.2A8.25 8.25 0 0 0 4 9.85" />
                    </svg>
                </span>

                <div class="stat__text">
                    <p class="stat__label">Jumlah Iterasi</p>
                    <p class="stat__value">
                        {{ number_format($iterasiKmeans, 0, ',', '.') }}
                    </p>
                    <p class="stat__note">sampai proses berhenti</p>
                </div>
            </div>

            {{-- KARTU JUMLAH DATA --}}
            <div class="stat stat--amber">
                <span class="stat__icon">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                        <ellipse cx="12" cy="5" rx="8" ry="3" />
                        <path d="M4 5v14c0 1.66 3.58 3 8 3s8-1.34 8-3V5" />
                        <path d="M4 12c0 1.66 3.58 3 8 3s8-1.34 8-3" />
                    </svg>
                </span>

                <div class="stat__text">
                    <p class="stat__label">Data Dikelompokkan</p>
                    <p class="stat__value">
                        {{ number_format($jumlahDataKmeans, 0, ',', '.') }}
                    </p>
                    <p class="stat__note">wilayah dengan data lengkap</p>
                </div>
            </div>

            {{-- KARTU SSE --}}
            <div class="stat stat--violet">
                <span class="stat__icon">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M4 19V5" />
                        <path d="M4 19h16" />
                        <path d="m7 15 4-4 3 2 5-6" />
                        <path d="M16 7h3v3" />
                    </svg>
                </span>

                <div class="stat__text">
                    <p class="stat__label">Nilai SSE</p>
                    <p class="stat__value" style="font-size: 1.15rem;">
                        {{ $nilaiSSE !== null ? number_format($nilaiSSE, 6, ',', '.') : '-' }}
                    </p>
                    <p class="stat__note">Sum of Squared Errors</p>
                </div>
            </div>

            {{-- KARTU STATUS KONVERGENSI --}}
            <div class="stat stat--cyan">
                <span class="stat__icon">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                        <path d="m5 12 4 4L19 6" />
                        <circle cx="12" cy="12" r="10" />
                    </svg>
                </span>

                <div class="stat__text">
                    <p class="stat__label">Status Konvergensi</p>
                    <p class="stat__value" style="font-size: 1.15rem;">
                        {{ $statusKonvergen }}
                    </p>
                    <p class="stat__note">kondisi penghentian iterasi</p>
                </div>
            </div>

        </section>


        {{-- ================= NAV LANGKAH ================= --}}
        <nav class="steps" aria-label="Langkah perhitungan">
            <a class="step-link" href="#centroid-awal"><b>1</b> Centroid awal</a>
            <a class="step-link" href="#riwayat-iterasi"><b>2</b> Riwayat iterasi</a>
            <a class="step-link" href="#normalisasi"><b>3</b> Normalisasi</a>
            <a class="step-link" href="#jarak-euclidean"><b>4</b> Jarak Euclidean</a>
        </nav>

        <div class="stack">

            {{-- ========== 1. CENTROID AWAL ========== --}}
            <article class="card" id="centroid-awal">
                <div class="card__header">
                    <div class="card__title-wrap">
                        <span class="card__num">1</span>
                        <div>
                            <h2 class="card__title">Centroid awal</h2>
                            <p class="card__desc">Titik awal pembentukan tiga cluster menggunakan
                                {{ $isRob ? '2 variabel ROB' : '3 variabel DIBI' }}.</p>
                        </div>
                    </div>
                </div>
                <div class="table-wrapper table-wrapper--free">
                    <table class="data-table">
                        <caption class="sr-only">Centroid awal</caption>
                        <thead>
                            <tr>
                                <th scope="col">Cluster</th>
                                @foreach ($fiturLabels as $fiturLabel)
                                    <th scope="col" class="text-right">{{ $fiturLabel }}</th>
                                @endforeach
                        </thead>
                        <tbody>
                            @forelse($centroidAwal as $c)
                                @php $k = isset($labels[(int) $c->cluster]) ? (int) $c->cluster : 0; @endphp
                                <tr>
                                    <td><span class="tag tag--{{ $k }}">Cluster {{ $c->cluster }}</span>
                                    </td>
                                    <td class="text-right num">{{ $fmt($c->fitur_1_normal) }}</td>
                                    <td class="text-right num">{{ $fmt($c->fitur_2_normal) }}</td>
                                    @unless ($isRob)
                                        <td class="text-right num">{{ $fmt($c->fitur_3_normal) }}</td>
                                    @endunless
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="{{ $isRob ? 3 : 4 }}" class="empty-state">{!! $emptyIcon !!}<span
                                            class="empty-state__title">Belum ada data centroid</span>Jalankan Proses
                                        K-Means terlebih dahulu.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </article>

            {{-- ========== 2. RIWAYAT ITERASI ========== --}}
            <article class="card" id="riwayat-iterasi">
                <div class="card__header">
                    <div class="card__title-wrap">
                        <span class="card__num">2</span>
                        <div>
                            <h2 class="card__title">Riwayat iterasi</h2>
                            <p class="card__desc">Perubahan centroid setiap iterasi.</p>
                        </div>
                    </div>
                    @if ($jumIterasi > 0)
                        <div class="card__footer-actions">
                            <button type="button" class="btn-ghost" data-iter-toggle="open">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"
                                    stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="m6 9 6 6 6-6" />
                                </svg>
                                Buka semua
                            </button>
                            <button type="button" class="btn-ghost" data-iter-toggle="close">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"
                                    stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="m18 15-6-6-6 6" />
                                </svg>
                                Tutup semua
                            </button>
                        </div>
                    @endif
                </div>

                <div class="iteration-info">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="12" cy="12" r="10" />
                        <path d="M12 16v-4" />
                        <path d="M12 8h.01" />
                    </svg>

                    <div>
                        <p class="iteration-info__title">
                            Informasi Proses Iterasi
                        </p>

                        <p class="iteration-info__text">
                            Tabel ini menampilkan perubahan nilai centroid
                            pada setiap iterasi. Proses pengelompokan dilakukan
                            secara berulang hingga mencapai kondisi konvergen.
                            Iterasi terakhir menunjukkan tahap akhir perhitungan.
                        </p>
                    </div>
                </div>

                @forelse($riwayatGrp as $iterasi => $rows)
                    <details class="iter" @if ($loop->first || $loop->last) open @endif>
                        <summary class="iter__summary">
                            <svg class="iter__chev" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="m9 18 6-6-6-6" />
                            </svg>
                            <span class="iter__name">Iterasi {{ $iterasi }}</span>
                            @if ($iterasi === $firstIter)
                                <span class="iter__badge iter__badge--first">Awal</span>
                            @endif
                            @if ($iterasi === $lastIter && $jumIterasi > 1)
                                <span class="iter__badge">Terakhir</span>
                            @endif
                            <span class="iter__meta">{{ $rows->count() }} centroid</span>
                        </summary>
                        <div class="table-wrapper table-wrapper--free">
                            <table class="data-table">
                                <caption class="sr-only">Centroid iterasi {{ $iterasi }}</caption>
                                <thead>
                                    <tr>
                                        <th scope="col">Cluster</th>
                                        @foreach ($fiturLabels as $fiturLabel)
                                            <th scope="col" class="text-right">{{ $fiturLabel }}</th>
                                        @endforeach
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($rows as $row)
                                        @php $k = isset($labels[(int) $row->cluster]) ? (int) $row->cluster : 0; @endphp
                                        <tr>
                                            <td><span class="tag tag--{{ $k }}">Cluster
                                                    {{ $row->cluster }}</span></td>
                                            <td class="text-right num">{{ $fmt($row->fitur_1_normal) }}</td>
                                            <td class="text-right num">{{ $fmt($row->fitur_2_normal) }}</td>
                                            @unless ($isRob)
                                                <td class="text-right num">{{ $fmt($row->fitur_3_normal) }}</td>
                                            @endunless
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </details>
                @empty
                    <div class="empty-block">Belum ada riwayat iterasi.</div>
                @endforelse
            </article>

            {{-- ========== 3. NORMALISASI ========== --}}
            <article class="card" id="normalisasi" data-card data-page-size="25">
                <div class="card__header">
                    <div class="card__title-wrap">
                        <span class="card__num">3</span>
                        <div>
                            <h2 class="card__title">Data hasil normalisasi</h2>
                            <p class="card__desc">Nilai {{ strtolower($namaUnit) }} setelah normalisasi untuk setiap
                                variabel {{ $isRob ? 'ROB' : 'DIBI' }}.</p>
                        </div>
                    </div>
                    <div class="search-box">
                        <label for="search-normalisasi" class="sr-only">Cari wilayah atau tahun</label>
                        <svg class="search-box__icon" width="17" height="17" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="1.9" stroke-linecap="round" aria-hidden="true">
                            <circle cx="11" cy="11" r="6" />
                            <path d="m16 16 4 4" />
                        </svg>
                        <input id="search-normalisasi" type="search" class="search-box__input" data-card-search
                            autocomplete="off" placeholder="Cari wilayah atau tahun...">
                    </div>
                </div>
                <div class="table-wrapper">
                    <table class="data-table" style="min-width: {{ $isRob ? '760px' : '560px' }};">
                        <caption class="sr-only">Data hasil normalisasi</caption>
                        <thead>
                            <tr>
                                @if ($isRob)
                                    <th scope="col">Kecamatan</th>
                                    <th scope="col">Kelurahan</th>
                                @else
                                    <th scope="col">Kabupaten/Kota</th>
                                @endif
                                @foreach ($fiturLabels as $fiturLabel)
                                    <th scope="col" class="text-right">{{ $fiturLabel }}</th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($normalisasi as $row)
                                @php
                                    $unitNama = $isRob
                                        ? $row->unitAnalisis?->kelurahan ?? 'Unit tidak ditemukan'
                                        : $row->unitAnalisis?->kabupaten_kota ?? 'Unit tidak ditemukan';
                                    $identitasWilayah = $isRob ? $row->unitAnalisis?->kecamatan ?? '' : '';
                                @endphp
                                <tr data-row
                                    data-search="{{ $unitNama }} {{ $identitasWilayah }} {{ $row->tahun }}">
                                    @if ($isRob)
                                        <td>{{ $identitasWilayah !== '' ? $identitasWilayah : 'Kecamatan tidak tersedia' }}
                                        </td>
                                        <td><span class="id-pill">{{ $unitNama }} ({{ $row->tahun }})</span></td>
                                    @else
                                        <td><span class="id-pill">{{ $unitNama }} ({{ $row->tahun }})</span></td>
                                    @endif
                                    <td class="text-right num">{{ $fmt($row->fitur_1_normal) }}</td>
                                    <td class="text-right num">{{ $fmt($row->fitur_2_normal) }}</td>
                                    @unless ($isRob)
                                        <td class="text-right num">{{ $fmt($row->fitur_3_normal) }}</td>
                                    @endunless
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="{{ $isRob ? 4 : 4 }}" class="empty-state">{!! $emptyIcon !!}<span
                                            class="empty-state__title">Belum ada data normalisasi</span>Jalankan Proses
                                        K-Means terlebih dahulu.</td>
                                </tr>
                            @endforelse
                            <tr data-card-empty hidden>
                                <td colspan="{{ $isRob ? 3 : 4 }}" class="empty-state">{!! $emptyIcon !!}<span
                                        class="empty-state__title">Tidak ada yang cocok</span>Coba kata kunci lain.</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                @if ($jumNormal > 0)
                    <div class="card__footer">
                        <span data-card-count aria-live="polite">Menampilkan <strong>{{ min(25, $jumNormal) }}</strong>
                            dari <strong>{{ $jumNormal }}</strong> baris</span>
                        <span class="card__footer-actions">
                            <button type="button" class="btn-ghost" data-more>Tampilkan 25 lagi</button>
                            <button type="button" class="btn-primary" data-all>Tampilkan semua</button>
                        </span>
                    </div>
                @endif
            </article>

            {{-- ========== 4. JARAK EUCLIDEAN ========== --}}
            <article class="card" id="jarak-euclidean" data-card data-page-size="25">
                <div class="card__header">
                    <div class="card__title-wrap">
                        <span class="card__num">4</span>
                        <div>
                            <h2 class="card__title">Jarak Euclidean</h2>
                            <p class="card__desc">
                                Menampilkan {{ $jumJarak }} baris perhitungan jarak {{ strtolower($namaUnit) }}
                                terhadap setiap centroid.
                                Jarak terkecil ditandai biru.
                            </p>
                        </div>
                    </div>
                    <div class="search-box">
                        <label for="search-jarak" class="sr-only">Cari iterasi atau wilayah</label>
                        <svg class="search-box__icon" width="17" height="17" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="1.9" stroke-linecap="round" aria-hidden="true">
                            <circle cx="11" cy="11" r="6" />
                            <path d="m16 16 4 4" />
                        </svg>
                        <input id="search-jarak" type="search" class="search-box__input" data-card-search
                            autocomplete="off" placeholder="Cari iterasi, wilayah, risiko...">
                    </div>
                </div>

                <!-- INFO JARAK EUCLIDEAN -->
                <div class="distance-info">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="12" cy="12" r="10" />
                        <path d="M12 16v-4" />
                        <path d="M12 8h.01" />
                    </svg>

                    <div>
                        <p class="distance-info__title">
                            Cara Membaca Jarak Euclidean
                        </p>

                        <p class="distance-info__text">
                            Setiap unit analisis dihitung jaraknya terhadap tiga centroid menggunakan metode Euclidean dan
                            fitur sesuai dataset yang dipilih.
                            Nilai jarak terkecil menentukan cluster tempat unit analisis tersebut dikelompokkan. Angka yang
                            ditandai warna biru menunjukkan jarak terkecil.
                        </p>
                    </div>
                </div>

                <div class="table-wrapper">
                    <table class="data-table" style="min-width: {{ $isRob ? '900px' : '720px' }};">
                        <caption class="sr-only">Jarak Euclidean terhadap setiap centroid</caption>
                        <thead>
                            <tr>
                                <th scope="col" class="text-center">Iterasi</th>
                                @if ($isRob)
                                    <th scope="col">Kecamatan</th>
                                    <th scope="col">Kelurahan</th>
                                @else
                                    <th scope="col">Kabupaten/Kota</th>
                                @endif
                                <th scope="col" class="text-right">D(C1)</th>
                                <th scope="col" class="text-right">D(C2)</th>
                                <th scope="col" class="text-right">D(C3)</th>
                                <th scope="col" class="text-center">Cluster</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($perhitunganJarak as $row)
                                @php
                                    $dMin = min($row->jarak_c1, $row->jarak_c2, $row->jarak_c3);
                                    $cNum = (int) $row->cluster;
                                    $label = $labels[$cNum] ?? null;
                                    $k = $label ? $cNum : 0;
                                @endphp
                                <tr data-row
                                    data-search="{{ \Illuminate\Support\Str::lower('iterasi ' . $row->iterasi . ' ' . ($isRob ? $row->unitAnalisis?->kelurahan ?? '' : $row->unitAnalisis?->kabupaten_kota ?? '') . ' ' . ($isRob ? $row->unitAnalisis?->kecamatan ?? '' : '') . ' ' . $row->tahun . ' risiko ' . $label . ' cluster ' . $k) }}">

                                    <td class="text-center">
                                        <span class="id-pill">{{ $row->iterasi }}</span>
                                    </td>

                                    @if ($isRob)
                                        <td>{{ $row->unitAnalisis?->kecamatan ?? 'Kecamatan tidak tersedia' }}</td>
                                        <td class="num" style="font-weight:600;color:var(--slate-800)">
                                            {{ $row->unitAnalisis?->kelurahan ?? 'Unit tidak ditemukan' }}
                                            ({{ $row->tahun }})
                                        </td>
                                    @else
                                        <td class="num" style="font-weight:600;color:var(--slate-800)">
                                            {{ $row->unitAnalisis?->kabupaten_kota ?? 'Unit tidak ditemukan' }}
                                            ({{ $row->tahun }})
                                        </td>
                                    @endif

                                    <td class="text-right num {{ $row->jarak_c1 == $dMin ? 'is-min' : '' }}">
                                        {{ $fmt($row->jarak_c1) }}
                                    </td>

                                    <td class="text-right num {{ $row->jarak_c2 == $dMin ? 'is-min' : '' }}">
                                        {{ $fmt($row->jarak_c2) }}
                                    </td>

                                    <td class="text-right num {{ $row->jarak_c3 == $dMin ? 'is-min' : '' }}">
                                        {{ $fmt($row->jarak_c3) }}
                                    </td>

                                    <td class="text-center">
                                        <span class="tag tag--{{ $k }}">
                                            {{ $label ? 'Risiko ' . $label : '-' }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="{{ $isRob ? 7 : 6 }}" class="empty-state">{!! $emptyIcon !!}<span
                                            class="empty-state__title">Belum ada data perhitungan jarak</span>Jalankan
                                        Proses K-Means terlebih dahulu.</td>
                                </tr>
                            @endforelse
                            <tr data-card-empty hidden>
                                <td colspan="{{ $isRob ? 7 : 6 }}" class="empty-state">{!! $emptyIcon !!}<span
                                        class="empty-state__title">Tidak ada yang cocok</span>Coba kata kunci lain.</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                @if ($jumJarak > 0)
                    <div class="card__footer">
                        <span data-card-count aria-live="polite">Menampilkan <strong>{{ min(25, $jumJarak) }}</strong>
                            dari <strong>{{ $jumJarak }}</strong> baris</span>
                        <span class="card__footer-actions">
                            <button type="button" class="btn-ghost" data-more>Tampilkan 25 lagi</button>
                            <button type="button" class="btn-primary" data-all>Tampilkan semua</button>
                        </span>
                    </div>
                @endif
            </article>
        </div>
        <!-- RINGKASAN HASIL CLUSTERING -->
        <section class="card cluster-summary" id="ringkasan-cluster">

            <div class="card__header">
                <div class="card__title-wrap">
                    <span class="card__num">5</span>
                    <div>
                        <h2 class="card__title">Ringkasan Hasil Pengelompokan</h2>
                        <p class="card__desc">
                            Distribusi unit analisis {{ strtolower($namaUnit) }} berdasarkan hasil pengelompokan K-Means.
                        </p>
                    </div>
                </div>
            </div>

            @php
                $summaryItems = [
                    [
                        'label' => 'Total Unit Analisis',
                        'value' => $totalWilayah,
                        'note' => $isRob ? 'Kelurahan yang dianalisis' : 'Kabupaten/kota yang dianalisis',
                        'color' => 'orange',
                        'icon' => '◈',
                    ],
                    [
                        'label' => 'Dampak Tinggi',
                        'value' => $counts[1],
                        'note' => 'Cluster 1',
                        'color' => 'red',
                        'icon' => '▲',
                    ],
                    [
                        'label' => 'Dampak Sedang',
                        'value' => $counts[2],
                        'note' => 'Cluster 2',
                        'color' => 'amber',
                        'icon' => '◆',
                    ],
                    [
                        'label' => 'Dampak Rendah',
                        'value' => $counts[3],
                        'note' => 'Cluster 3',
                        'color' => 'green',
                        'icon' => '●',
                    ],
                    [
                        'label' => 'Belum Tercluster',
                        'value' => $counts['belum'],
                        'note' => 'Belum memiliki cluster',
                        'color' => 'slate',
                        'icon' => '○',
                    ],
                ];
            @endphp

            <div class="cluster-summary__grid">
                @foreach ($summaryItems as $item)
                    @php
                        $percentage = $totalWilayah > 0 ? ($item['value'] / $totalWilayah) * 100 : 0;
                    @endphp

                    <div class="summary-stat summary-stat--{{ $item['color'] }}">
                        <div class="summary-stat__top">
                            <span class="summary-stat__icon">
                                {{ $item['icon'] }}
                            </span>
                            <span class="summary-stat__percentage">
                                {{ number_format($percentage, 1, ',', '.') }}%
                            </span>
                        </div>

                        <p class="summary-stat__label">{{ $item['label'] }}</p>

                        <h3 class="summary-stat__value">
                            {{ number_format($item['value'], 0, ',', '.') }}
                        </h3>

                        <p class="summary-stat__note">{{ $item['note'] }}</p>

                        <div class="summary-stat__progress">
                            <span style="width: {{ min(100, $percentage) }}%"></span>
                        </div>
                    </div>
                @endforeach
            </div>

        </section>

        <script>
            (function() {
                const init = function() {
                    const normalize = (str) => (str || '')
                        .toString()
                        .normalize('NFD')
                        .replace(/[\u0300-\u036f]/g, '')
                        .toLowerCase()
                        .replace(/\s+/g, ' ')
                        .trim();

                    /* ---- Tabel dengan pencarian + "tampilkan lebih banyak" ---- */
                    document.querySelectorAll('[data-card]').forEach(function(card) {
                        const pageSize = parseInt(card.dataset.pageSize || '25', 10);
                        const input = card.querySelector('[data-card-search]');
                        const rows = Array.from(card.querySelectorAll('[data-row]'));
                        const emptyRow = card.querySelector('[data-card-empty]');
                        const counter = card.querySelector('[data-card-count]');
                        const moreBtn = card.querySelector('[data-more]');
                        const allBtn = card.querySelector('[data-all]');
                        const index = rows.map((r) => normalize(r.dataset.search));
                        let limit = pageSize;

                        function apply() {
                            const query = normalize(input ? input.value : '');
                            const tokens = query === '' ? [] : query.split(' ');
                            let matches = 0;
                            let shown = 0;

                            rows.forEach(function(row, i) {
                                const ok = tokens.every((t) => index[i].includes(t));
                                if (ok) matches++;
                                const visible = ok && matches <= limit;
                                row.hidden = !visible;
                                if (visible) shown++;
                            });

                            if (emptyRow) emptyRow.hidden = !(rows.length > 0 && matches === 0);
                            if (counter) {
                                counter.innerHTML = 'Menampilkan <strong>' + shown + '</strong> dari <strong>' +
                                    matches + '</strong> baris' + (query !== '' ? ' (hasil pencarian)' : '');
                            }
                            const hasMore = matches > limit;
                            if (moreBtn) {
                                moreBtn.hidden = !hasMore;
                                moreBtn.textContent = 'Tampilkan ' + Math.min(pageSize, matches - limit) +
                                    ' lagi';
                            }
                            if (allBtn) allBtn.hidden = !hasMore;
                        }

                        let timer;
                        if (input) {
                            input.addEventListener('input', function() {
                                clearTimeout(timer);
                                timer = setTimeout(function() {
                                    limit = pageSize;
                                    apply();
                                }, 120);
                            });
                            input.addEventListener('keydown', function(e) {
                                if (e.key === 'Escape' && input.value !== '') {
                                    e.preventDefault();
                                    input.value = '';
                                    limit = pageSize;
                                    apply();
                                }
                            });
                        }
                        if (moreBtn) moreBtn.addEventListener('click', function() {
                            limit += pageSize;
                            apply();
                        });
                        if (allBtn) allBtn.addEventListener('click', function() {
                            limit = Infinity;
                            apply();
                        });

                        apply();
                    });

                    /* ---- Buka / tutup semua iterasi ---- */
                    document.querySelectorAll('[data-iter-toggle]').forEach(function(btn) {
                        btn.addEventListener('click', function() {
                            const open = btn.dataset.iterToggle === 'open';
                            document.querySelectorAll('.calc-page details.iter').forEach(function(d) {
                                d.open = open;
                            });
                        });
                    });

                    /* ---- Scroll halus untuk navigasi langkah ---- */
                    document.querySelectorAll('.step-link').forEach(function(a) {
                        a.addEventListener('click', function(e) {
                            const target = document.querySelector(a.getAttribute('href'));
                            if (!target) return;
                            e.preventDefault();
                            const reduce = window.matchMedia('(prefers-reduced-motion: reduce)')
                                .matches;
                            target.scrollIntoView({
                                behavior: reduce ? 'auto' : 'smooth',
                                block: 'start'
                            });
                            history.replaceState(null, '', a.getAttribute('href'));
                        });
                    });
                };

                if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init);
                else init();
            })();
        </script>
    @endsection
