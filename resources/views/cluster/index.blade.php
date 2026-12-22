@extends('layouts.app')

@section('title', 'Hasil Cluster | BPBD Kota Banjarmasin')

@section('content')
    <style>
        .cluster-page {
            --brand-50: #fff4eb;
            --brand-100: #ffe5d1;
            --brand-200: #f7c9a8;
            --brand-400: #e8955d;
            --brand-500: #d96b2b;
            --brand-600: #b94f18;
            --brand-700: #8f3b12;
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
            --shadow-lg: 0 20px 40px -12px rgb(143 59 18 / 0.28);

            color: var(--slate-800);
            line-height: 1.5;
            max-width: 80rem;
            margin: 0 auto;
        }

        .cluster-page *,
        .cluster-page *::before,
        .cluster-page *::after {
            box-sizing: border-box;
        }

        .cluster-page svg {
            display: block;
            flex-shrink: 0;
        }

        .cluster-page p,
        .cluster-page h1,
        .cluster-page h2 {
            margin: 0;
        }

        .cluster-page .sr-only {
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

        @keyframes cl-rise {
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
        .cluster-page .hero {
            position: relative;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            gap: 1.25rem;
            padding: 1.75rem 1.5rem 4.5rem;
            color: #fff;
            background: linear-gradient(120deg, #17263A 0%, #203B56 58%, #344B61 100%);
            border-radius: var(--radius-2xl);
            box-shadow: var(--shadow-lg);
            animation: cl-rise 0.5s ease both;
        }

        .cluster-page .hero::before,
        .cluster-page .hero::after {
            content: "";
            position: absolute;
            border-radius: 50%;
            pointer-events: none;
        }

        .cluster-page .hero::before {
            width: 22rem;
            height: 22rem;
            right: -6rem;
            top: -10rem;
            background: radial-gradient(circle, rgb(255 255 255 / 0.22), transparent 65%);
        }

        .cluster-page .hero::after {
            width: 16rem;
            height: 16rem;
            left: -5rem;
            bottom: -9rem;
            background: radial-gradient(circle, rgb(56 189 248 / 0.35), transparent 65%);
        }

        @media (min-width: 768px) {
            .cluster-page .hero {
                flex-direction: row;
                align-items: center;
                justify-content: space-between;
                padding: 2.25rem 2.5rem 5.25rem;
            }
        }

        .cluster-page .hero__body {
            position: relative;
            z-index: 1;
            min-width: 0;
        }

        .cluster-page .hero__eyebrow {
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

        .cluster-page .hero__eyebrow i {
            width: 0.5rem;
            height: 0.5rem;
            border-radius: 50%;
            background: #FFD19E;
            box-shadow: 0 0 0 3px rgb(255 209 158 / 0.3);
        }

        .cluster-page .hero__title {
            margin-top: 0.75rem !important;
            font-size: 1.75rem;
            font-weight: 700;
            letter-spacing: -0.02em;
            line-height: 1.2;
            color: #fff;
        }

        @media (min-width: 768px) {
            .cluster-page .hero__title {
                font-size: 2.25rem;
            }
        }

        .cluster-page .hero__subtitle {
            margin-top: 0.5rem !important;
            font-size: 0.95rem;
            color: rgb(255 255 255 / 0.85);
            max-width: 38rem;
        }

        .cluster-page .hero__subtitle strong {
            color: #fff;
            font-weight: 700;
        }

        .cluster-page .btn-dashboard {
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

        .cluster-page .btn-dashboard:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 22px -6px rgb(0 0 0 / 0.3);
        }

        .cluster-page .btn-dashboard:focus-visible {
            outline: 3px solid rgb(255 255 255 / 0.6);
            outline-offset: 2px;
        }

        /* ================= STAT CARDS ================= */
        .cluster-page .stats {
            position: relative;
            z-index: 2;
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 0.75rem;
            margin: -3rem 0.75rem 1.5rem;
        }

        @media (min-width: 900px) {
            .cluster-page .stats {
                grid-template-columns: repeat(4, minmax(0, 1fr));
                gap: 1rem;
                margin: -3.25rem 2rem 1.75rem;
            }
        }

        .cluster-page .stat {
            position: relative;
            min-width: 0;
            padding: 1rem;
            background: #fff;
            border: 1px solid var(--slate-100);
            border-radius: var(--radius-xl);
            box-shadow: var(--shadow-md);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            animation: cl-rise 0.5s ease both;
        }

        .cluster-page .stat:nth-child(2) {
            animation-delay: 0.06s;
        }

        .cluster-page .stat:nth-child(3) {
            animation-delay: 0.12s;
        }

        .cluster-page .stat:nth-child(4) {
            animation-delay: 0.18s;
        }

        .cluster-page .stat:hover {
            transform: translateY(-3px);
            box-shadow: 0 14px 28px -8px rgb(15 23 42 / 0.18);
        }

        .cluster-page .stat__top {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .cluster-page .stat__icon {
            display: grid;
            place-items: center;
            width: 2.5rem;
            height: 2.5rem;
            border-radius: var(--radius-lg);
            flex-shrink: 0;
        }

        .cluster-page .stat__icon svg {
            width: 1.25rem;
            height: 1.25rem;
        }

        .cluster-page .stat--total .stat__icon {
            background: var(--brand-100);
            color: var(--brand-600);
        }

        .cluster-page .stat--r1 .stat__icon {
            background: var(--risk-1-bg);
            color: var(--risk-1-fg);
        }

        .cluster-page .stat--r2 .stat__icon {
            background: var(--risk-2-bg);
            color: var(--risk-2-fg);
        }

        .cluster-page .stat--r3 .stat__icon {
            background: var(--risk-3-bg);
            color: var(--risk-3-fg);
        }

        .cluster-page .stat__label {
            font-size: 0.6875rem;
            font-weight: 600;
            letter-spacing: 0.05em;
            text-transform: uppercase;
            color: var(--slate-500);
        }

        .cluster-page .stat__value {
            margin-top: 0.125rem !important;
            font-size: 1.5rem;
            font-weight: 700;
            line-height: 1.15;
            color: var(--slate-900);
            font-variant-numeric: tabular-nums;
        }

        .cluster-page .stat__unit {
            margin-left: 0.25rem;
            font-size: 0.8125rem;
            font-weight: 500;
            color: var(--slate-500);
        }

        .cluster-page .stat__meter {
            margin-top: 0.875rem;
            height: 0.375rem;
            background: var(--slate-100);
            border-radius: 9999px;
            overflow: hidden;
        }

        .cluster-page .stat__meter i {
            display: block;
            height: 100%;
            border-radius: 9999px;
        }

        .cluster-page .stat--total .stat__meter i {
            background: linear-gradient(90deg, #F49A50, #B94F18);
        }

        .cluster-page .stat--r1 .stat__meter i {
            background: var(--risk-1);
        }

        .cluster-page .stat--r2 .stat__meter i {
            background: var(--risk-2);
        }

        .cluster-page .stat--r3 .stat__meter i {
            background: var(--risk-3);
        }

        .cluster-page .stat__note {
            margin-top: 0.375rem !important;
            font-size: 0.75rem;
            color: var(--slate-400);
        }

        /* ================= TABLE CARD ================= */
        .cluster-page .table-card {
            background: #fff;
            border: 1px solid var(--slate-200);
            border-radius: var(--radius-2xl);
            box-shadow: var(--shadow-md);
            overflow: hidden;
            animation: cl-rise 0.5s ease 0.1s both;
        }

        .cluster-page .table-card__header {
            display: flex;
            flex-direction: column;
            gap: 1rem;
            padding: 1.25rem;
        }

        @media (min-width: 768px) {
            .cluster-page .table-card__header {
                flex-direction: row;
                align-items: center;
                justify-content: space-between;
                padding: 1.375rem 1.75rem;
            }
        }

        .cluster-page .table-card__title {
            font-size: 1.0625rem;
            font-weight: 700;
            color: var(--slate-900);
        }

        .cluster-page .table-card__desc {
            margin-top: 0.25rem !important;
            font-size: 0.8125rem;
            color: var(--slate-500);
        }

        /* ---- Search ---- */
        .cluster-page .search-form {
            display: flex;
            gap: 0.5rem;
            width: 100%;
        }

        @media (min-width: 768px) {
            .cluster-page .search-form {
                width: auto;
            }
        }

        .cluster-page .search-box {
            position: relative;
            flex: 1 1 auto;
            min-width: 0;
        }

        @media (min-width: 768px) {
            .cluster-page .search-box {
                width: 22rem;
                flex: none;
            }
        }

        .cluster-page .search-box__icon {
            position: absolute;
            left: 0.875rem;
            top: 50%;
            width: 1.125rem;
            height: 1.125rem;
            transform: translateY(-50%);
            color: var(--slate-400);
            pointer-events: none;
            transition: color 0.2s ease;
        }

        .cluster-page .search-box:focus-within .search-box__icon {
            color: var(--brand-600);
        }

        .cluster-page .search-box__input {
            display: block;
            width: 100%;
            height: 2.75rem;
            padding: 0 3.5rem 0 2.75rem;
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

        .cluster-page .search-box__input::-webkit-search-cancel-button {
            display: none;
        }

        .cluster-page .search-box__input::placeholder {
            color: var(--slate-400);
        }

        .cluster-page .search-box__input:hover {
            border-color: var(--slate-300);
        }

        .cluster-page .search-box__input:focus {
            background: #fff;
            border-color: var(--brand-500);
            box-shadow: 0 0 0 4px var(--brand-100);
        }

        .cluster-page .search-box__kbd {
            position: absolute;
            right: 0.75rem;
            top: 50%;
            transform: translateY(-50%);
            min-width: 1.5rem;
            padding: 0.125rem 0.4rem;
            font-size: 0.6875rem;
            font-family: inherit;
            font-weight: 700;
            text-align: center;
            color: var(--slate-500);
            background: #fff;
            border: 1px solid var(--slate-300);
            border-bottom-width: 2px;
            border-radius: 0.375rem;
            pointer-events: none;
        }

        .cluster-page .search-box__clear {
            position: absolute;
            right: 0.5rem;
            top: 50%;
            transform: translateY(-50%);
            display: none;
            align-items: center;
            justify-content: center;
            width: 1.75rem;
            height: 1.75rem;
            padding: 0;
            color: var(--slate-500);
            background: var(--slate-200);
            border: none;
            border-radius: 50%;
            cursor: pointer;
            transition: background 0.15s ease, color 0.15s ease;
        }

        .cluster-page .search-box__clear svg {
            width: 0.875rem;
            height: 0.875rem;
        }

        .cluster-page .search-box__clear:hover {
            background: var(--slate-300);
            color: var(--slate-800);
        }

        .cluster-page .search-box__clear:focus-visible {
            outline: 2px solid var(--brand-500);
            outline-offset: 1px;
        }

        .cluster-page .search-box.has-value .search-box__clear {
            display: inline-flex;
        }

        .cluster-page .search-box.has-value .search-box__kbd {
            display: none;
        }

        .cluster-page .btn-search {
            min-height: 2.75rem;
            padding: 0 1.25rem;
            font-size: 0.875rem;
            font-weight: 600;
            font-family: inherit;
            color: #fff;
            background: linear-gradient(135deg, var(--brand-600), var(--brand-700));
            border: none;
            border-radius: 9999px;
            cursor: pointer;
            white-space: nowrap;
            box-shadow: 0 4px 10px -2px rgb(185 79 24 / 0.35);
            transition: transform 0.15s ease, box-shadow 0.15s ease;
        }

        .cluster-page .btn-search:hover {
            transform: translateY(-1px);
            box-shadow: 0 8px 16px -4px rgb(185 79 24 / 0.4);
        }

        .cluster-page .btn-search:focus-visible {
            outline: 3px solid var(--brand-200);
            outline-offset: 2px;
        }

        /* ---- Filter chips ---- */
        .cluster-page .filters {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
            padding: 0 1.25rem 1.125rem;
        }

        @media (min-width: 768px) {
            .cluster-page .filters {
                padding: 0 1.75rem 1.25rem;
            }
        }

        .cluster-page .filter {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            height: 2.125rem;
            padding: 0 0.875rem;
            font-size: 0.8125rem;
            font-weight: 600;
            font-family: inherit;
            color: var(--slate-600);
            background: #fff;
            border: 1px solid var(--slate-200);
            border-radius: 9999px;
            cursor: pointer;
            transition: all 0.15s ease;
        }

        .cluster-page .filter:hover {
            border-color: var(--slate-300);
            background: var(--slate-50);
        }

        .cluster-page .filter:focus-visible {
            outline: 3px solid var(--brand-200);
            outline-offset: 1px;
        }

        .cluster-page .filter i {
            width: 0.5rem;
            height: 0.5rem;
            border-radius: 50%;
            background: var(--slate-400);
        }

        .cluster-page .filter[data-filter="1"] i {
            background: var(--risk-1);
        }

        .cluster-page .filter[data-filter="2"] i {
            background: var(--risk-2);
        }

        .cluster-page .filter[data-filter="3"] i {
            background: var(--risk-3);
        }

        .cluster-page .filter.is-active {
            color: #fff;
            border-color: transparent;
            background: linear-gradient(135deg, #71300F, #A94713);
            box-shadow: 0 4px 10px -3px rgb(112 48 15 / 0.3);
        }

        .cluster-page .filter.is-active[data-filter="1"] {
            background: linear-gradient(135deg, #f87171, #dc2626);
        }

        .cluster-page .filter.is-active[data-filter="2"] {
            background: linear-gradient(135deg, #fbbf24, #d97706);
        }

        .cluster-page .filter.is-active[data-filter="3"] {
            background: linear-gradient(135deg, #4ade80, #16a34a);
        }

        .cluster-page .filter.is-active i {
            background: #fff;
        }

        /* ---- Result bar ---- */
        .cluster-page .result-bar {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 0.5rem;
            padding: 0.625rem 1.25rem;
            font-size: 0.8125rem;
            color: var(--slate-500);
            background: var(--slate-50);
            border-top: 1px solid var(--slate-200);
            border-bottom: 1px solid var(--slate-200);
        }

        @media (min-width: 768px) {
            .cluster-page .result-bar {
                padding: 0.625rem 1.75rem;
            }
        }

        .cluster-page .result-bar strong {
            color: var(--slate-800);
            font-weight: 700;
        }

        .cluster-page .result-bar__tag {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.1875rem 0.625rem;
            font-size: 0.75rem;
            font-weight: 600;
            color: var(--brand-700);
            background: var(--brand-50);
            border: 1px solid var(--brand-200);
            border-radius: 9999px;
        }

        .cluster-page .result-bar__tag a {
            color: var(--brand-700);
            font-weight: 700;
            text-decoration: none;
        }

        .cluster-page .result-bar__tag a:hover {
            text-decoration: underline;
        }

        /* ---- Table ---- */
        .cluster-page .table-wrapper {
            overflow: auto;
            max-height: 72vh;
            -webkit-overflow-scrolling: touch;
        }

        .cluster-page .data-table {
            width: 100%;
            min-width: 860px;
            border-collapse: separate;
            border-spacing: 0;
            font-size: 0.875rem;
        }

        .cluster-page .data-table th {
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

        .cluster-page .data-table th:first-child {
            padding-left: 1.75rem;
        }

        .cluster-page .data-table th:last-child {
            padding-right: 1.75rem;
        }

        .cluster-page .data-table td {
            padding: 0.8125rem 1rem;
            color: var(--slate-600);
            vertical-align: middle;
            border-bottom: 1px solid var(--slate-100);
            transition: background 0.15s ease;
        }

        .cluster-page .data-table td:first-child {
            padding-left: 1.75rem;
        }

        .cluster-page .data-table td:last-child {
            padding-right: 1.75rem;
        }

        .cluster-page .data-table tbody tr {
            animation: cl-rise 0.4s ease both;
        }

        .cluster-page .data-table tbody tr:nth-child(even) td {
            background: rgb(248 250 252 / 0.7);
        }

        .cluster-page .data-table tbody tr:hover td {
            background: var(--brand-50);
        }

        .cluster-page .data-table tbody tr:last-child td {
            border-bottom: none;
        }

        .cluster-page .data-table tbody tr[hidden] {
            display: none;
        }

        .cluster-page .text-center {
            text-align: center !important;
        }

        .cluster-page .text-right {
            text-align: right !important;
        }

        .cluster-page .loc {
            display: flex;
            align-items: center;
            gap: 0.625rem;
            min-width: 0;
        }

        .cluster-page .loc__dot {
            width: 0.5rem;
            height: 0.5rem;
            border-radius: 50%;
            flex-shrink: 0;
            background: var(--slate-300);
            box-shadow: 0 0 0 3px var(--slate-100);
        }

        .cluster-page .loc__dot--1 {
            background: var(--risk-1);
            box-shadow: 0 0 0 3px var(--risk-1-bg);
        }

        .cluster-page .loc__dot--2 {
            background: var(--risk-2);
            box-shadow: 0 0 0 3px var(--risk-2-bg);
        }

        .cluster-page .loc__dot--3 {
            background: var(--risk-3);
            box-shadow: 0 0 0 3px var(--risk-3-bg);
        }

        .cluster-page .col-wilayah {
            font-weight: 600;
            color: var(--slate-900);
        }

        .cluster-page .col-kecamatan {
            color: var(--slate-700);
            white-space: nowrap;
        }

        .cluster-page .col-num {
            font-variant-numeric: tabular-nums;
            font-weight: 600;
            color: var(--slate-800);
            white-space: nowrap;
        }

        .cluster-page .muted {
            color: var(--slate-300);
        }

        .cluster-page .water {
            display: inline-flex;
            flex-direction: column;
            align-items: stretch;
            gap: 0.3125rem;
            min-width: 5.5rem;
        }

        .cluster-page .water__val {
            font-variant-numeric: tabular-nums;
            font-weight: 700;
            color: var(--slate-800);
        }

        .cluster-page .water__val small {
            margin-left: 0.125rem;
            font-size: 0.6875rem;
            font-weight: 500;
            color: var(--slate-400);
        }

        .cluster-page .water__bar {
            height: 0.375rem;
            background: var(--slate-100);
            border-radius: 9999px;
            overflow: hidden;
        }

        .cluster-page .water__bar i {
            display: block;
            height: 100%;
            background: linear-gradient(90deg, #F49A50, #B94F18);
            border-radius: 9999px;
        }

        /* Badge risiko */
        .cluster-page .risk {
            display: inline-flex;
            align-items: center;
            gap: 0.4375rem;
            padding: 0.3125rem 0.75rem;
            font-size: 0.75rem;
            font-weight: 700;
            line-height: 1.2;
            white-space: nowrap;
            border-radius: 9999px;
        }

        .cluster-page .risk::before {
            content: "";
            width: 0.4375rem;
            height: 0.4375rem;
            border-radius: 50%;
            background: currentColor;
        }

        .cluster-page .risk--1 {
            background: var(--risk-1-bg);
            color: var(--risk-1-fg);
        }

        .cluster-page .risk--2 {
            background: var(--risk-2-bg);
            color: var(--risk-2-fg);
        }

        .cluster-page .risk--3 {
            background: var(--risk-3-bg);
            color: var(--risk-3-fg);
        }

        .cluster-page .risk--0 {
            background: var(--slate-100);
            color: var(--slate-600);
        }

        .cluster-page .empty-state {
            padding: 3.5rem 1rem !important;
            text-align: center;
            color: var(--slate-500);
            font-size: 0.9rem;
        }

        .cluster-page .empty-state svg {
            width: 2.5rem;
            height: 2.5rem;
            margin: 0 auto 0.75rem;
            color: var(--slate-300);
        }

        .cluster-page .empty-state__title {
            display: block;
            margin-bottom: 0.25rem;
            font-size: 1rem;
            font-weight: 700;
            color: var(--slate-700);
        }

        /* ---- Pagination ---- */
        .cluster-page .pagination-wrapper {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 0.875rem;
            padding: 1rem 1.25rem;
            background: var(--slate-50);
            border-top: 1px solid var(--slate-200);
        }

        @media (min-width: 768px) {
            .cluster-page .pagination-wrapper {
                flex-direction: row;
                justify-content: space-between;
                padding: 1rem 1.75rem;
            }
        }

        .cluster-page .pagination-summary {
            font-size: 0.8125rem;
            color: var(--slate-500);
        }

        .cluster-page .pagination-summary strong {
            color: var(--slate-800);
            font-weight: 700;
        }

        .cluster-page .pager {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: center;
            gap: 0.25rem;
        }

        .cluster-page .pager__btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.25rem;
            min-width: 2.25rem;
            height: 2.25rem;
            padding: 0 0.625rem;
            font-size: 0.8125rem;
            font-weight: 600;
            color: var(--slate-700);
            background: #fff;
            border: 1px solid var(--slate-200);
            border-radius: var(--radius-lg);
            text-decoration: none;
            transition: all 0.15s ease;
        }

        .cluster-page .pager__btn svg {
            width: 0.875rem;
            height: 0.875rem;
        }

        .cluster-page a.pager__btn:hover {
            color: var(--brand-700);
            background: var(--brand-50);
            border-color: var(--brand-400);
            transform: translateY(-1px);
        }

        .cluster-page a.pager__btn:focus-visible {
            outline: 3px solid var(--brand-200);
            outline-offset: 1px;
        }

        .cluster-page .pager__btn.is-current {
            color: #fff;
            background: linear-gradient(135deg, var(--brand-600), var(--brand-700));
            border-color: transparent;
            box-shadow: 0 4px 10px -2px rgb(185 79 24 / 0.35);
        }

        .cluster-page .pager__btn.is-disabled {
            color: var(--slate-300);
            background: var(--slate-50);
            cursor: not-allowed;
        }

        .cluster-page .pager__gap {
            padding: 0 0.25rem;
            color: var(--slate-400);
            font-weight: 700;
        }

        .cluster-page .pager__label {
            display: none;
        }

        @media (min-width: 640px) {
            .cluster-page .pager__label {
                display: inline;
            }
        }

        /* ================= MOBILE: tabel jadi kartu ================= */
        @media (max-width: 767px) {
            .cluster-page .btn-dashboard {
                width: 100%;
            }

            .cluster-page .btn-search {
                display: none;
            }

            .cluster-page .table-wrapper {
                max-height: none;
                overflow: visible;
            }

            .cluster-page .data-table,
            .cluster-page .data-table tbody,
            .cluster-page .data-table tr,
            .cluster-page .data-table td {
                display: block;
                width: 100%;
                min-width: 0;
            }

            .cluster-page .data-table thead {
                position: absolute;
                width: 1px;
                height: 1px;
                overflow: hidden;
                clip: rect(0, 0, 0, 0);
            }

            .cluster-page .data-table tbody {
                padding: 0.75rem;
                background: var(--slate-50);
            }

            .cluster-page .data-table tbody tr {
                margin-bottom: 0.75rem;
                padding: 0.25rem 1rem;
                background: #fff;
                border: 1px solid var(--slate-200);
                border-radius: var(--radius-xl);
                box-shadow: var(--shadow-sm);
            }

            .cluster-page .data-table tbody tr:last-child {
                margin-bottom: 0;
            }

            .cluster-page .data-table tbody tr:nth-child(even) td,
            .cluster-page .data-table tbody tr:hover td {
                background: transparent;
            }

            .cluster-page .data-table td,
            .cluster-page .data-table td:first-child,
            .cluster-page .data-table td:last-child {
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 1rem;
                padding: 0.625rem 0;
                text-align: right !important;
                border-bottom: 1px dashed var(--slate-200);
            }

            .cluster-page .data-table td:last-child {
                border-bottom: none;
            }

            .cluster-page .data-table td[data-label]::before {
                content: attr(data-label);
                flex-shrink: 0;
                font-size: 0.6875rem;
                font-weight: 700;
                letter-spacing: 0.06em;
                text-transform: uppercase;
                color: var(--slate-400);
            }

            .cluster-page .water {
                align-items: flex-end;
            }

            .cluster-page .water__bar {
                width: 6rem;
            }

            .cluster-page .data-table td.empty-state {
                display: block;
                text-align: center !important;
            }

            .cluster-page .data-table td.empty-state::before {
                content: none;
            }
        }

        @media (prefers-reduced-motion: reduce) {

            .cluster-page *,
            .cluster-page *::before,
            .cluster-page *::after {
                animation: none !important;
                transition: none !important;
            }
        }

        .cluster-page .table-wrapper::-webkit-scrollbar {
            height: 8px;
            width: 8px;
        }

        .cluster-page .table-wrapper::-webkit-scrollbar-track {
            background: var(--slate-100);
        }

        .cluster-page .table-wrapper::-webkit-scrollbar-thumb {
            background: var(--slate-300);
            border-radius: 4px;
        }

        .cluster-page .table-wrapper::-webkit-scrollbar-thumb:hover {
            background: var(--slate-400);
        }
    

        /* ================= FINAL LAYOUT REFINEMENT ================= */
        .cluster-page {
            width: 100%;
            max-width: 86rem;
            padding: 0 1.25rem 2rem;
            margin-inline: auto;
        }

        .cluster-page .hero {
            background: linear-gradient(120deg, #17263A 0%, #203B56 58%, #344B61 100%);
            padding: 2rem 2rem;
            min-height: 0;
        }

        .cluster-page .hero::before {
            background: radial-gradient(circle, rgb(255 255 255 / .10), transparent 68%);
        }

        .cluster-page .hero::after {
            background: radial-gradient(circle, rgb(232 117 25 / .18), transparent 68%);
        }

        .cluster-page .hero__eyebrow {
            color: #ffd2a8;
            background: rgb(255 255 255 / .09);
            border-color: rgb(255 255 255 / .16);
        }

        .cluster-page .hero__eyebrow i {
            background: #E87519;
            box-shadow: 0 0 0 3px rgb(232 117 25 / .2);
        }

        .cluster-page .hero__title {
            color: #fff !important;
            font-size: clamp(1.65rem, 2.2vw, 2.2rem);
        }

        .cluster-page .stats {
            margin: 1.25rem 0 1.5rem;
        }

        .cluster-page .stat {
            min-height: 7.1rem;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 1rem 1.1rem;
            border-color: #e8edf2;
        }

        .cluster-page .stat__top {
            min-height: 2.6rem;
        }

        .cluster-page .stat__label {
            letter-spacing: .055em;
        }

        .cluster-page .cluster-filter-panel {
            display: grid;
            grid-template-columns: minmax(13rem, .85fr) minmax(0, 2.15fr);
            align-items: center;
            gap: 1.5rem;
            padding: 1.15rem 1.35rem;
            margin: 0 0 1.25rem;
            background: #fff;
            border: 1px solid #e5eaf0;
            border-radius: 1rem;
            box-shadow: 0 5px 18px rgb(23 38 58 / .055);
        }

        .cluster-page .cluster-filter-intro {
            min-width: 0;
        }

        .cluster-page .cluster-filter-eyebrow {
            display: block;
            margin-bottom: .3rem;
            color: #B95A1A;
            font-size: .66rem;
            font-weight: 800;
            letter-spacing: .11em;
            text-transform: uppercase;
        }

        .cluster-page .cluster-filter-intro h2 {
            margin: 0 !important;
            color: #1e293b;
            font-size: 1rem;
            font-weight: 750;
        }

        .cluster-page .cluster-filter-intro p {
            margin-top: .3rem !important;
            color: #718096;
            font-size: .78rem;
            line-height: 1.5;
        }

        .cluster-page .cluster-filter-form {
            display: grid;
            grid-template-columns: minmax(10rem, 1fr) minmax(16rem, 1.8fr) minmax(9rem, .9fr);
            align-items: end;
            gap: .85rem;
            min-width: 0;
        }

        .cluster-page .cluster-filter-field {
            min-width: 0;
        }

        .cluster-page .cluster-filter-field label {
            display: block;
            margin: 0 0 .45rem;
            color: #475569;
            font-size: .76rem;
            font-weight: 700;
        }

        .cluster-page .cluster-filter-field select {
            display: block;
            width: 100%;
            min-width: 0;
            height: 2.75rem;
            padding: 0 2.1rem 0 .85rem;
            color: #263445;
            background-color: #fbfcfd;
            border: 1px solid #dce3ea;
            border-radius: .65rem;
            font: inherit;
            font-size: .8rem;
            font-weight: 600;
            outline: none;
            transition: border-color .18s ease, box-shadow .18s ease, background .18s ease;
        }

        .cluster-page .cluster-filter-field select:hover {
            border-color: #c3ced9;
            background: #fff;
        }

        .cluster-page .cluster-filter-field select:focus {
            border-color: #E87519;
            box-shadow: 0 0 0 3px rgb(232 117 25 / .13);
            background: #fff;
        }

        .cluster-page .table-card {
            border-color: #e5eaf0;
            box-shadow: 0 8px 24px rgb(23 38 58 / .06);
        }

        .cluster-page .table-card__header {
            display: grid;
            grid-template-columns: minmax(13rem, 1fr) minmax(0, 2.2fr);
            align-items: center;
            gap: 1rem 1.5rem;
            padding: 1.2rem 1.4rem;
        }

        .cluster-page .table-card__title {
            font-size: 1.02rem;
        }

        .cluster-page .table-card__desc {
            max-width: 27rem;
            line-height: 1.5;
        }

        .cluster-page .table-actions {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: .55rem;
            min-width: 0;
        }

        .cluster-page .search-form {
            display: flex;
            align-items: center;
            gap: .5rem;
            min-width: 0;
            width: auto;
        }

        .cluster-page .search-box {
            width: clamp(13rem, 20vw, 19rem);
            flex: 1 1 13rem;
        }

        .cluster-page .search-box__input {
            height: 2.65rem;
            font-size: .8rem;
        }

        .cluster-page .btn-search {
            min-height: 2.65rem;
            padding-inline: 1rem;
            font-size: .8rem;
        }

        .cluster-page .btn-export-excel {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: .5rem;
            min-height: 2.65rem;
            padding: 0 1rem;
            color: #fff !important;
            background: #16834a;
            border: 1px solid #16834a;
            border-radius: .7rem;
            font-size: .8rem;
            font-weight: 700;
            text-decoration: none;
            white-space: nowrap;
            box-shadow: 0 4px 10px rgb(22 131 74 / .16);
            transition: transform .18s ease, background .18s ease, box-shadow .18s ease;
        }

        .cluster-page .btn-export-excel:hover {
            color: #fff !important;
            background: #126b3c;
            transform: translateY(-1px);
            box-shadow: 0 7px 14px rgb(22 131 74 / .2);
        }

        .cluster-page .filters {
            padding-top: .1rem;
        }

        .cluster-page .data-table th {
            background: #f8fafc;
        }

        .cluster-page .data-table td {
            padding-top: .9rem;
            padding-bottom: .9rem;
        }

        @media (max-width: 1100px) {
            .cluster-page .cluster-filter-panel {
                grid-template-columns: 1fr;
                gap: .85rem;
            }

            .cluster-page .cluster-filter-form {
                grid-template-columns: minmax(0, 1fr) minmax(0, 1.5fr) minmax(0, .8fr);
            }

            .cluster-page .table-card__header {
                grid-template-columns: 1fr;
            }

            .cluster-page .table-actions {
                justify-content: flex-start;
                flex-wrap: wrap;
            }
        }

        @media (max-width: 767px) {
            .cluster-page {
                padding: 0 .75rem 1.25rem;
            }

            .cluster-page .hero {
                padding: 1.5rem 1.25rem;
                gap: 1rem;
            }

            .cluster-page .hero__title {
                font-size: 1.65rem;
            }

            .cluster-page .stats {
                margin: 1rem 0 1.1rem;
                gap: .65rem;
            }

            .cluster-page .stat {
                min-height: 6.5rem;
                padding: .85rem;
            }

            .cluster-page .cluster-filter-panel {
                padding: 1rem;
                margin-bottom: 1rem;
            }

            .cluster-page .cluster-filter-form {
                grid-template-columns: 1fr;
                gap: .75rem;
            }

            .cluster-page .table-card__header {
                padding: 1rem;
            }

            .cluster-page .table-actions {
                display: grid;
                grid-template-columns: 1fr auto;
                width: 100%;
                gap: .5rem;
            }

            .cluster-page .search-form {
                grid-column: 1 / -1;
                display: grid;
                grid-template-columns: minmax(0, 1fr) auto auto;
                width: 100%;
            }

            .cluster-page .search-box {
                width: auto;
                min-width: 0;
            }

            .cluster-page .btn-search {
                display: inline-flex;
                min-height: 2.5rem;
                padding-inline: .8rem;
            }

            .cluster-page .btn-export-excel {
                grid-column: 1 / -1;
                width: 100%;
            }

            .cluster-page .filters {
                padding-inline: 1rem;
            }
        }

        @media (max-width: 420px) {
            .cluster-page .stats {
                grid-template-columns: 1fr 1fr;
            }

            .cluster-page .stat__label {
                font-size: .62rem;
            }

            .cluster-page .stat__value {
                font-size: 1.3rem;
            }

            .cluster-page .search-form {
                grid-template-columns: 1fr auto;
            }

            .cluster-page .search-form .btn-search[type="submit"] {
                display: none;
            }
        }

        /* Final spacing and alignment corrections */
        .cluster-page .hero__body { max-width: 58rem; }
        .cluster-page .stats { align-items: stretch; }
        .cluster-page .stat { height: 100%; }
        .cluster-page .cluster-filter-panel { margin-top: 0; }
        .cluster-page .table-card__header { min-width: 0; }
        .cluster-page .table-actions { flex-wrap: nowrap; }
        .cluster-page .search-form { flex: 1 1 auto; }
        .cluster-page .search-box { width: clamp(12rem, 18vw, 18rem); flex: 1 1 12rem; }
        .cluster-page .btn-export-excel { flex: 0 0 auto; }
        .cluster-page .data-table { table-layout: auto; }
        @media (max-width: 1100px) {
            .cluster-page .table-actions { flex-wrap: wrap; }
            .cluster-page .search-form { flex: 1 1 100%; }
        }
        @media (max-width: 767px) {
            .cluster-page .table-actions { display: grid; grid-template-columns: 1fr auto; }
            .cluster-page .search-form { display: grid; grid-template-columns: minmax(0, 1fr) auto auto; }
            .cluster-page .search-box { width: auto; min-width: 0; }
        }

    
        /* ===== FINAL FIX: FILTER RISIKO - WARNA KREM & KONTRAS TEKS ===== */
        .cluster-page .filters .filter,
        .cluster-page .filters a.filter {
            min-height: 2.35rem !important;
            height: auto !important;
            padding: .48rem .95rem !important;
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            gap: .5rem !important;
            border: 1px solid #E8D9C5 !important;
            border-radius: 999px !important;
            background: #FFF4E5 !important;
            color: #754018 !important;
            font-size: .82rem !important;
            font-weight: 750 !important;
            line-height: 1.25 !important;
            text-decoration: none !important;
            opacity: 1 !important;
            text-shadow: none !important;
            box-shadow: 0 1px 2px rgba(73, 48, 25, .06) !important;
        }

        .cluster-page .filters .filter i,
        .cluster-page .filters a.filter i {
            flex: 0 0 .52rem !important;
            width: .52rem !important;
            height: .52rem !important;
            border-radius: 50% !important;
            background: #B77943 !important;
            opacity: 1 !important;
        }

        .cluster-page .filters .filter[data-filter="1"] i { background: #DC4545 !important; }
        .cluster-page .filters .filter[data-filter="2"] i { background: #E99A08 !important; }
        .cluster-page .filters .filter[data-filter="3"] i { background: #20A45A !important; }

        .cluster-page .filters .filter:hover,
        .cluster-page .filters a.filter:hover {
            background: #FCE8CE !important;
            border-color: #D99A60 !important;
            color: #60320F !important;
            transform: translateY(-1px);
        }

        .cluster-page .filters .filter.is-active,
        .cluster-page .filters a.filter.is-active {
            background: #F4DFC2 !important;
            border: 1.5px solid #C87532 !important;
            color: #572B0D !important;
            box-shadow: inset 0 0 0 1px rgba(200, 117, 50, .08),
                        0 3px 8px rgba(125, 71, 27, .12) !important;
        }

        .cluster-page .filters .filter.is-active i,
        .cluster-page .filters a.filter.is-active i {
            background: #B85D1D !important;
            box-shadow: 0 0 0 2px rgba(184, 93, 29, .13) !important;
        }

        .cluster-page .filters .filter:focus-visible,
        .cluster-page .filters a.filter:focus-visible {
            outline: 3px solid #E7B77E !important;
            outline-offset: 2px !important;
        }

        @media (max-width: 575.98px) {
            .cluster-page .filters {
                gap: .45rem !important;
                padding-left: 1rem !important;
                padding-right: 1rem !important;
            }
            .cluster-page .filters .filter,
            .cluster-page .filters a.filter {
                min-height: 2.25rem !important;
                padding: .42rem .72rem !important;
                font-size: .76rem !important;
            }
        }


        /* ==========================================================
           FINAL THEME ALIGNMENT — WARM CREAM / BPBD
           Hanya mengatur tampilan; tidak mengubah data atau proses.
        ========================================================== */
        .cluster-page {
            --cream-canvas: #F5F1E8;
            --cream-panel: #FBF8F1;
            --cream-card: #FFFCF6;
            --cream-soft: #F4EDE1;
            --cream-head: #EDE4D5;
            --cream-line: #E4D9C8;
            --ink-main: #263445;
            --ink-muted: #667080;
            display: block !important;
            width: 100% !important;
            max-width: none !important;
            min-width: 0 !important;
            flex: 1 1 100% !important;
            align-self: stretch !important;
            margin: 0 !important;
            padding: 1.25rem clamp(.85rem, 1.7vw, 1.6rem) 2rem;
            color: var(--ink-main);
        }

        /* Pastikan wrapper konten Hasil Cluster menggunakan seluruh lebar area utama. */
        .main-content:has(.cluster-page) {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        .main-content:has(.cluster-page) > section {
            display: block !important;
            flex: 1 0 auto;
            width: 100% !important;
            max-width: none !important;
            min-height: calc(100vh - 4.5rem);
        }

        .main-content:has(.cluster-page) .cluster-page .hero,
        .main-content:has(.cluster-page) .cluster-page .stats,
        .main-content:has(.cluster-page) .cluster-page .cluster-filter-panel,
        .main-content:has(.cluster-page) .cluster-page .table-card {
            width: 100%;
            max-width: none;
        }

        .cluster-page .hero {
            padding: 2rem clamp(1.25rem, 2.5vw, 2.25rem);
            margin-bottom: 1.35rem;
            background: linear-gradient(118deg, #17263A 0%, #203B56 58%, #344B61 100%);
            border: 1px solid rgba(255,255,255,.08);
            box-shadow: 0 12px 28px rgba(23,38,58,.13);
        }

        /* Kartu statistik dibuat berdiri sendiri agar tidak menimpa banner. */
        .cluster-page .stats {
            position: static;
            z-index: auto;
            margin: 0 0 1.25rem;
            gap: 1rem;
        }

        .cluster-page .stat {
            min-height: 7.25rem;
            height: auto;
            padding: 1rem 1.1rem;
            background: var(--cream-card);
            border: 1px solid var(--cream-line);
            border-radius: 1rem;
            box-shadow: 0 4px 14px rgba(67,52,34,.055);
        }

        .cluster-page .stat:hover {
            box-shadow: 0 8px 20px rgba(67,52,34,.09);
        }

        .cluster-page .stat__label { color: #687181; }
        .cluster-page .stat__value { color: #202D3D; }
        .cluster-page .stat__unit { color: #687181; }
        .cluster-page .stat__note { color: #818895; }
        .cluster-page .stat__meter { background: #E9E5DC; }

        /* Panel filter utama: cream lembut seperti halaman Data Wilayah. */
        .cluster-page .cluster-filter-panel {
            grid-template-columns: minmax(13rem, .85fr) minmax(0, 2.15fr);
            gap: 1.25rem;
            padding: 1.15rem 1.35rem;
            margin: 0 0 1.25rem;
            background: var(--cream-panel);
            border: 1px solid var(--cream-line);
            border-radius: 1rem;
            box-shadow: 0 4px 14px rgba(67,52,34,.045);
        }

        .cluster-page .cluster-filter-intro h2 { color: #263445; }
        .cluster-page .cluster-filter-intro p { color: #697383; }
        .cluster-page .cluster-filter-field label { color: #465264; }

        .cluster-page .cluster-filter-field select {
            min-height: 2.8rem;
            color: #263445;
            background-color: #FFFCF6;
            border: 1px solid #DED3C2;
            border-radius: .7rem;
            font-size: .82rem;
            font-weight: 650;
        }

        .cluster-page .cluster-filter-field select:hover,
        .cluster-page .cluster-filter-field select:focus {
            background-color: #FFFDF9;
            border-color: #C98750;
        }

        /* Kartu daftar, area pencarian, dan tabel memakai satu palet cream. */
        .cluster-page .table-card {
            background: var(--cream-card);
            border: 1px solid var(--cream-line);
            border-radius: 1rem;
            box-shadow: 0 6px 18px rgba(67,52,34,.055);
        }

        .cluster-page .table-card__header {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 1rem 1.5rem;
            padding: 1.2rem 1.4rem;
            background: #FFFCF6;
        }

        .cluster-page .table-card__header > div:first-child {
            flex: 1 1 16rem;
            min-width: 0;
        }

        .cluster-page .table-card__title { color: #263445; }
        .cluster-page .table-card__desc { color: #697383; }

        .cluster-page .table-actions {
            display: flex;
            flex: 1 1 34rem;
            flex-wrap: wrap;
            align-items: center;
            justify-content: flex-end;
            gap: .6rem;
            min-width: 0;
        }

        .cluster-page .search-form {
            display: flex;
            flex: 1 1 25rem;
            flex-wrap: wrap;
            align-items: center;
            gap: .55rem;
            min-width: 0;
        }

        .cluster-page .search-box {
            flex: 1 1 15rem;
            width: auto;
            min-width: 10rem;
        }

        .cluster-page .search-box__input {
            color: #263445;
            background: #FFFDF9;
            border-color: #DED3C2;
            border-radius: .7rem;
        }

        .cluster-page .search-box__input:focus {
            background: #fff;
            border-color: #C98750;
            box-shadow: 0 0 0 3px rgba(200,117,50,.13);
        }

        .cluster-page .btn-search {
            min-height: 2.65rem;
            color: #754018;
            background: #F4E8D6;
            border: 1px solid #E2CFB5;
            border-radius: .7rem;
            box-shadow: none;
        }

        .cluster-page .btn-search:hover {
            color: #60320F;
            background: #EEDCC3;
            box-shadow: 0 3px 8px rgba(125,71,27,.10);
        }

        .cluster-page .btn-export-excel {
            min-height: 2.65rem;
            border-radius: .7rem;
        }

        .cluster-page .filters {
            display: flex;
            flex-wrap: wrap;
            gap: .55rem;
            padding: .15rem 1.4rem 1rem;
            background: #FFFCF6;
        }

        .cluster-page .filters .filter,
        .cluster-page .filters a.filter {
            min-height: 2.35rem;
            padding: .48rem .95rem;
            color: #754018 !important;
            background: #F7F0E5 !important;
            border: 1px solid #E5D7C3 !important;
            border-radius: 999px;
            font-size: .82rem;
            font-weight: 750;
            line-height: 1.25;
            box-shadow: 0 1px 2px rgba(73,48,25,.045) !important;
        }

        .cluster-page .filters .filter:hover,
        .cluster-page .filters a.filter:hover {
            color: #60320F !important;
            background: #F1E3D0 !important;
            border-color: #D8B994 !important;
        }

        .cluster-page .filters .filter.is-active,
        .cluster-page .filters a.filter.is-active {
            color: #572B0D !important;
            background: #EBD8BC !important;
            border: 1px solid #C98750 !important;
            box-shadow: inset 0 0 0 1px rgba(200,117,50,.07), 0 2px 6px rgba(125,71,27,.09) !important;
        }

        .cluster-page .filters .filter i,
        .cluster-page .filters a.filter i {
            flex: 0 0 .52rem;
            width: .52rem;
            height: .52rem;
            border-radius: 50%;
            background: #B77943;
        }
        .cluster-page .filters .filter[data-filter="1"] i { background: #DC4545; }
        .cluster-page .filters .filter[data-filter="2"] i { background: #E99A08; }
        .cluster-page .filters .filter[data-filter="3"] i { background: #20A45A; }

        .cluster-page .result-bar {
            padding: .7rem 1.4rem;
            color: #687181;
            background: #F1E9DC;
            border-top: 1px solid #E5DACA;
            border-bottom: 1px solid #E5DACA;
        }
        .cluster-page .result-bar strong { color: #263445; }

        .cluster-page .table-wrapper { background: #FFFCF6; }
        .cluster-page .data-table {
            color: #344052;
            background: #FFFCF6;
        }
        .cluster-page .data-table th {
            color: #536071;
            background: #EDE4D5 !important;
            border-bottom: 1px solid #DCCFBC;
        }
        .cluster-page .data-table td {
            color: #4D5868;
            border-bottom: 1px solid #EDE5D9;
        }
        .cluster-page .data-table tbody tr:nth-child(odd) td { background: #FFFCF6; }
        .cluster-page .data-table tbody tr:nth-child(even) td { background: #F7F2E9; }
        .cluster-page .data-table tbody tr:hover td { background: #F0E5D5 !important; }
        .cluster-page .col-wilayah,
        .cluster-page .col-num,
        .cluster-page .water__val { color: #263445; }
        .cluster-page .water__bar { background: #E8E1D6; }

        .cluster-page .pagination-wrapper {
            color: #687181;
            background: #F1E9DC;
            border-top: 1px solid #E5DACA;
        }
        .cluster-page .pagination-summary { color: #687181; }
        .cluster-page .pagination-summary strong { color: #263445; }
        .cluster-page .pager__btn {
            color: #754018;
            background: #FFFCF6;
            border-color: #E2D5C3;
        }
        .cluster-page a.pager__btn:hover { background: #F1E3D0; }
        .cluster-page .pager__btn.is-current {
            color: #fff;
            background: linear-gradient(135deg, #B95A1A, #8F3F16);
        }
        .cluster-page .empty-state { color: #697383; background: #FFFCF6; }
        .cluster-page .empty-state__title { color: #263445; }

        /* Responsif: kontrol turun baris secara rapi, tidak saling menimpa. */
        @media (max-width: 1100px) {
            .cluster-page .cluster-filter-panel {
                grid-template-columns: 1fr;
                gap: .85rem;
            }
            .cluster-page .cluster-filter-form {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }
            .cluster-page .table-card__header { align-items: flex-start; }
            .cluster-page .table-actions { justify-content: flex-start; }
        }

        @media (max-width: 767px) {
            .cluster-page { padding: .85rem .75rem 1.5rem; }
            .cluster-page .hero { padding: 1.35rem 1.15rem; margin-bottom: 1rem; }
            .cluster-page .stats {
                position: static;
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: .65rem;
                margin: 0 0 1rem;
            }
            .cluster-page .stat { min-height: 7rem; padding: .8rem; }
            .cluster-page .cluster-filter-panel { padding: 1rem; margin-bottom: 1rem; }
            .cluster-page .cluster-filter-form { grid-template-columns: 1fr; }
            .cluster-page .table-card__header { display: flex; padding: 1rem; }
            .cluster-page .table-actions { display: flex; flex-direction: column; align-items: stretch; width: 100%; }
            .cluster-page .search-form { display: flex; flex-wrap: wrap; width: 100%; }
            .cluster-page .search-box { flex: 1 1 100%; width: 100%; min-width: 0; }
            .cluster-page .btn-search,
            .cluster-page .btn-export-excel { flex: 1 1 auto; }
            .cluster-page .filters { padding: .15rem 1rem 1rem; }
            .cluster-page .result-bar { padding: .7rem 1rem; }
        }

        @media (max-width: 420px) {
            .cluster-page .stats { grid-template-columns: 1fr 1fr; }
            .cluster-page .stat__label { font-size: .62rem; }
            .cluster-page .stat__value { font-size: 1.25rem; }
            .cluster-page .filters .filter { font-size: .74rem; padding-inline: .7rem; }
        }

    </style>

    @php
        $clusters->withQueryString();
        $rows = $clusters->getCollection();
        $keyword = trim((string) request('q', ''));
        $labels = [1 => 'Tinggi', 2 => 'Sedang', 3 => 'Rendah'];
        $totalAll = collect($counts ?? [])->sum();
        $jenisDataset = strtoupper(
            $jenisDataset ?? ($prosesTerpilih?->jenis_dataset ?? request('jenis_dataset', 'DIBI')),
        );
        $isRob = $jenisDataset === 'ROB';
        $namaUnit = $isRob ? 'Kelurahan' : 'Kabupaten/Kota';
        $judulFitur1 = $isRob ? 'Tinggi Genangan (cm)' : 'Terdampak/Mengungsi';
        $judulFitur2 = $isRob ? 'Durasi Genangan (jam)' : 'Rumah Terendam';
        $judulFitur3 = 'Rumah Rusak Berat';

        $maxTerdampak = $rows->max(fn($row) => $row->unitAnalisis?->fitur_1 ?? 0);

        $current = $clusters->currentPage();
        $last = $clusters->lastPage();
        $from = max(1, $current - 2);
        $to = min($last, $current + 2);

        $pctOf = fn($n) => $totalAll > 0 ? round(($n / $totalAll) * 100) : 0;
    @endphp

    <div class="cluster-page">

        {{-- ================= HERO ================= --}}
        <section class="hero">
            <div class="hero__body">
                <span class="hero__eyebrow"><i></i> Hasil Analisis</span>
                <h1 class="hero__title">Hasil Cluster {{ $isRob ? 'Kelurahan' : 'Kabupaten/Kota' }}</h1>
                <p class="hero__subtitle">
                    Pengelompokan tingkat dampak banjir berdasarkan
                    {{ $isRob ? 'kelurahan di Kota Banjarmasin' : 'kabupaten/kota di Provinsi Kalimantan Selatan' }}
                    menggunakan algoritma K-Means.
                </p>
            </div>
            <a href="{{ route('dashboard') }}" class="btn-dashboard">
                <x-heroicon-o-squares-2x2 width="18" height="18"
                    style="width:1.125rem;height:1.125rem;flex-shrink:0;" />
                Dashboard
            </a>
        </section>

        {{-- ================= RINGKASAN ================= --}}
        <section class="stats" aria-label="Ringkasan hasil cluster">
            <div class="stat stat--total">
                <div class="stat__top">
                    <span class="stat__icon">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path
                                d="M3.75 21h16.5M4.5 3h15M5.25 3v18m13.5-18v18M9 6.75h1.5m-1.5 3h1.5m-1.5 3h1.5m3-6H15m-1.5 3H15m-1.5 3H15M9 21v-3.375c0-.621.504-1.125 1.125-1.125h3.75c.621 0 1.125.504 1.125 1.125V21" />
                        </svg>
                    </span>
                    <div>
                        <p class="stat__label">Total {{ $namaUnit }}</p>
                        <p class="stat__value">{{ number_format($totalAll, 0, ',', '.') }}</p>
                    </div>
                </div>
                <div class="stat__meter"><i style="width:100%"></i></div>
                <p class="stat__note">seluruh unit analisis {{ strtolower($namaUnit) }}</p>
            </div>

            @foreach ($labels as $key => $label)
                @php $n = $counts[$key] ?? 0; @endphp
                <div class="stat stat--r{{ $key }}">
                    <div class="stat__top">
                        <span class="stat__icon">
                            @if ($key === 1)
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path
                                        d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" />
                                </svg>
                            @elseif($key === 2)
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                </svg>
                            @else
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                </svg>
                            @endif
                        </span>
                        <div>
                            <p class="stat__label">Risiko {{ $label }}</p>
                            <p class="stat__value">{{ number_format($n, 0, ',', '.') }}<span
                                    class="stat__unit">{{ strtolower($namaUnit) }}</span></p>
                        </div>
                    </div>
                    <div class="stat__meter"><i style="width: {{ $pctOf($n) }}%"></i></div>
                    <p class="stat__note">{{ $pctOf($n) }}% dari total {{ strtolower($namaUnit) }}</p>
                </div>
            @endforeach
        </section>

        {{-- ================= TABEL ================= --}}


        <section class="cluster-filter-panel" aria-label="Filter hasil cluster">
            <div class="cluster-filter-intro">
                <span class="cluster-filter-eyebrow">Pengaturan data</span>
                <h2>Filter Hasil Cluster</h2>
                <p>Pilih dataset, versi proses, dan tahun data yang ingin ditampilkan.</p>
            </div>
            <form class="cluster-filter-form" method="GET" action="{{ route('cluster.index') }}">

                <div class="cluster-filter-field cluster-filter-field--dataset">
                    <label for="jenis_dataset">
                        Jenis Dataset
                    </label>
                    <select name="jenis_dataset" id="jenis_dataset" onchange="this.form.submit()">
                        <option value="DIBI" {{ $jenisDataset === 'DIBI' ? 'selected' : '' }}>DIBI - Kabupaten/Kota
                        </option>
                        <option value="ROB" {{ $jenisDataset === 'ROB' ? 'selected' : '' }}>ROB - Kelurahan Kota
                            Banjarmasin</option>
                    </select>
                </div>

                <div class="cluster-filter-field cluster-filter-field--process">
                    <label for="proses_id">
                        Versi Proses K-Means
                    </label>
                    <select name="proses_id" id="proses_id" onchange="this.form.submit()">
                        @forelse ($prosesList as $p)
                            <option value="{{ $p->id }}"
                                {{ (int) ($prosesTerpilih?->id ?? 0) === (int) $p->id ? 'selected' : '' }}>
                                Versi {{ $p->versi }} - {{ $p->nama_proses }}
                            </option>
                        @empty
                            <option value="">Belum ada proses berhasil untuk dataset ini</option>
                        @endforelse
                    </select>
                </div>

                <div class="cluster-filter-field cluster-filter-field--year">
                    <label for="tahun">
                        Tahun Data
                    </label>
                    <select name="tahun" id="tahun" onchange="this.form.submit()">
                        @forelse ($tahunList as $tahun)
                            <option value="{{ $tahun }}"
                                {{ (int) $tahunTerpilih === (int) $tahun ? 'selected' : '' }}>
                                Tahun {{ $tahun }}
                            </option>
                        @empty
                            <option value="">Belum ada tahun</option>
                        @endforelse
                    </select>
                </div>
                <input type="hidden" name="cluster" value="{{ request('cluster') }}">
                <input type="hidden" name="q" value="{{ request('q') }}">
            </form>
        </section>

        <section class="table-card">

            <div class="table-card__header">
                <div>
                    <h2 class="table-card__title">Daftar Hasil Cluster</h2>
                    <p class="table-card__desc">
                        Cari dan filter hasil pengelompokan dari data wilayah yang berhasil dianalisis.
                    </p>
                </div>

                <div class="table-actions">
                <form class="search-form" method="GET" action="{{ route('cluster.index') }}" role="search">

                    <input type="hidden" name="jenis_dataset" value="{{ $jenisDataset }}">
                    <input type="hidden" name="proses_id" value="{{ $prosesTerpilih?->id }}">
                    <input type="hidden" name="tahun" value="{{ $tahunTerpilih }}">

                    @if (request('cluster'))
                        <input type="hidden" name="cluster" value="{{ request('cluster') }}">
                    @endif

                    <div class="search-box {{ $keyword !== '' ? 'has-value' : '' }}" data-search-box>
                        <label for="cluster-search" class="sr-only">
                            Cari {{ strtolower($namaUnit) }}
                        </label>

                        <svg class="search-box__icon" width="18" height="18" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="1.9" stroke-linecap="round" aria-hidden="true">
                            <circle cx="11" cy="11" r="6" />
                            <path d="m16 16 4 4" />
                        </svg>


                        <input id="cluster-search" type="search" name="q" value="{{ $keyword }}"
                            data-table-search class="search-box__input" autocomplete="off"
                            placeholder="Cari {{ strtolower($namaUnit) }} atau risiko...">

                        <kbd class="search-box__kbd" aria-hidden="true">/</kbd>


                        <button type="button" class="search-box__clear" data-search-clear aria-label="Hapus pencarian">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2.4" stroke-linecap="round" aria-hidden="true">
                                <path d="M6 6l12 12M18 6 6 18" />
                            </svg>
                        </button>
                    </div>

                    <button type="submit" class="btn-search">Cari</button>

                    <a href="{{ route('cluster.index', [
                        'jenis_dataset' => $jenisDataset,
                        'proses_id' => $prosesTerpilih?->id,
                        'tahun' => $tahunTerpilih,
                    ]) }}"
                        class="btn-search"
                        style="text-decoration:none; display:inline-flex; align-items:center; justify-content:center;">
                        Reset
                    </a>
                </form>

                <a href="{{ route('cluster.export', [
                    'jenis_dataset' => $jenisDataset,
                    'proses_id' => $prosesTerpilih?->id,
                    'tahun' => $tahunTerpilih,
                    'cluster' => request('cluster'),
                    'q' => request('q'),
                ]) }}"
                    class="btn-export-excel">

                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round">

                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                        <path d="M14 2v6h6" />
                        <path d="M8 13l3 5 3-5" />
                        <path d="M11 13v5" />

                    </svg>

                    Export Excel
                </a>
                </div>
            </div>

            {{-- Filter cepat berdasarkan tingkat risiko (halaman ini) --}}

            <div class="filters" role="group" aria-label="Filter tingkat risiko">

                <a href="{{ route('cluster.index', [
                    'jenis_dataset' => $jenisDataset,
                    'proses_id' => $prosesTerpilih?->id,
                    'tahun' => $tahunTerpilih,
                ]) }}"
                    class="filter {{ !request('cluster') ? 'is-active' : '' }}" style="text-decoration:none;">
                    <i></i> Semua
                </a>

                @foreach ($labels as $key => $label)
                    <a href="{{ route('cluster.index', [
                        'jenis_dataset' => $jenisDataset,
                        'proses_id' => $prosesTerpilih?->id,
                        'tahun' => $tahunTerpilih,
                        'cluster' => $key,
                    ]) }}"
                        class="filter {{ (string) request('cluster') === (string) $key ? 'is-active' : '' }}"
                        data-filter="{{ $key }}" style="text-decoration:none;">
                        <i></i> Risiko {{ $label }}
                    </a>
                @endforeach
            </div>


            <div class="result-bar" aria-live="polite">
                <span data-result-count>
                    Menampilkan
                    <strong>{{ $rows->count() }}</strong>
                    dari
                    <strong>{{ number_format($clusters->total(), 0, ',', '.') }}</strong>
                    hasil pencarian
                </span>
                @if ($keyword !== '')
                    <span class="result-bar__tag">
                        Pencarian: “{{ $keyword }}”
                        <a
                            href="{{ route('cluster.index', [
                                'jenis_dataset' => $jenisDataset,
                                'proses_id' => $prosesTerpilih?->id,
                                'tahun' => $tahunTerpilih,
                                'cluster' => request('cluster'),
                            ]) }}">Reset
                            ✕</a>
                    </span>
                @endif
            </div>

            <div class="table-wrapper">
                <table class="data-table" data-searchable-table>

                    <caption class="sr-only">Hasil cluster {{ $isRob ? 'kelurahan' : 'kabupaten/kota' }} berdasarkan
                        dampak banjir</caption>
                    <thead>
                        <tr>
                            <th scope="col">{{ $isRob ? 'Kecamatan' : 'Kabupaten/Kota' }}</th>
                            @if ($isRob)
                                <th scope="col">Kelurahan</th>
                                <th scope="col" class="text-right">{{ $judulFitur1 }}</th>
                                <th scope="col" class="text-right">{{ $judulFitur2 }}</th>
                            @else
                                <th scope="col" class="text-center">{{ $judulFitur1 }}</th>
                                <th scope="col" class="text-right">{{ $judulFitur2 }}</th>
                                <th scope="col" class="text-right">{{ $judulFitur3 }}</th>
                            @endif
                            <th scope="col" class="text-center">Cluster</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($clusters as $index => $row)
                            @php
                                $unit = $row->unitAnalisis;

                                $c = (int) $row->cluster;
                                $label = $labels[$c] ?? null;

                                $kabupatenKota = $unit?->kabupaten_kota ?? '-';
                                $kecamatan = $unit?->kecamatan ?? '-';
                                $kelurahan = $unit?->kelurahan ?? '-';
                                $terdampak = $unit?->fitur_1;
                                $rumahTerendam = $unit?->fitur_2;
                                $rumahRusakBerat = $unit?->fitur_3;

                                $pct =
                                    $maxTerdampak > 0 && $terdampak !== null
                                        ? min(100, max(4, round(($terdampak / $maxTerdampak) * 100)))
                                        : 0;
                            @endphp

                            <tr data-search-row data-cluster="{{ $label ? $c : 0 }}"
                                style="animation-delay: {{ min($index, 14) * 0.025 }}s"
                                data-search="{{ \Illuminate\Support\Str::lower(trim(($isRob ? $kecamatan . ' ' . $kelurahan : $kabupatenKota) . ' ' . ($label ? 'risiko ' . $label : ''))) }}">

                                @if ($isRob)
                                    <td class="col-kecamatan" data-label="Kecamatan">{{ $kecamatan }}</td>
                                    <td class="col-wilayah" data-label="Kelurahan">
                                        <span class="loc">
                                            <span class="loc__dot loc__dot--{{ $label ? $c : 0 }}"></span>
                                            {{ $kelurahan }}
                                        </span>
                                    </td>
                                    <td class="text-right col-num" data-label="{{ $judulFitur1 }}">
                                        {{ $terdampak !== null ? number_format((float) $terdampak, 2, ',', '.') : '-' }}
                                        <small>cm</small>
                                    </td>
                                    <td class="text-right col-num" data-label="{{ $judulFitur2 }}">
                                        {{ $rumahTerendam !== null ? number_format((float) $rumahTerendam, 2, ',', '.') : '-' }}
                                        <small>jam</small>
                                    </td>
                                @else
                                    <td class="col-wilayah" data-label="Kabupaten/Kota">
                                        <span class="loc">
                                            <span class="loc__dot loc__dot--{{ $label ? $c : 0 }}"></span>
                                            {{ $kabupatenKota }}
                                        </span>
                                    </td>
                                    <td class="text-center" data-label="{{ $judulFitur1 }}">
                                        @if ($terdampak !== null)
                                            <span class="water">
                                                <span class="water__val">{{ number_format($terdampak, 0, ',', '.') }}
                                                    <small>Jiwa</small></span>
                                                <span class="water__bar"><i
                                                        style="width: {{ $pct }}%"></i></span>
                                            </span>
                                        @else
                                            <span class="muted">-</span>
                                        @endif
                                    </td>
                                    <td class="text-right col-num" data-label="{{ $judulFitur2 }}">
                                        {{ $rumahTerendam !== null ? number_format($rumahTerendam, 0, ',', '.') : '-' }}
                                    </td>
                                    <td class="text-right col-num" data-label="{{ $judulFitur3 }}">
                                        {{ $rumahRusakBerat !== null ? number_format($rumahRusakBerat, 0, ',', '.') : '-' }}
                                    </td>
                                @endif

                                <td class="text-center" data-label="Cluster">
                                    <span class="risk risk--{{ $label ? $c : 0 }}">
                                        {{ $label ? 'Risiko ' . $label : '-' }}
                                    </span>
                                </td>
                            </tr>
                        @empty

                            <tr>
                                <td colspan="{{ $isRob ? 5 : 5 }}" class="empty-state">
                                    <svg width="40" height="40" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                        stroke-linejoin="round" aria-hidden="true">
                                        <circle cx="11" cy="11" r="6" />
                                        <path d="m16 16 4 4" />
                                    </svg>
                                    <span
                                        class="empty-state__title">{{ $keyword !== '' ? 'Wilayah tidak ditemukan' : 'Belum ada hasil cluster' }}</span>
                                    {{ $keyword !== '' ? 'Coba kata kunci lain atau reset pencarian.' : 'Jalankan Proses K-Means untuk menghasilkan cluster.' }}
                                </td>
                            </tr>
                        @endforelse

                        <tr data-empty-search hidden>
                            <td colspan="{{ $isRob ? 5 : 5 }}" class="empty-state">
                                <svg width="40" height="40" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                    stroke-linejoin="round" aria-hidden="true">
                                    <circle cx="11" cy="11" r="6" />
                                    <path d="m16 16 4 4" />
                                </svg>
                                <span class="empty-state__title">Tidak ada yang cocok di halaman ini</span>
                                Ubah filter, atau tekan Enter untuk mencari di seluruh data.
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            @if ($clusters->hasPages())
                <div class="pagination-wrapper">
                    <p class="pagination-summary">
                        Baris <strong>{{ $clusters->firstItem() }}–{{ $clusters->lastItem() }}</strong>
                        dari <strong>{{ number_format($clusters->total(), 0, ',', '.') }}</strong>
                    </p>

                    <nav class="pager" aria-label="Navigasi halaman">
                        @if ($clusters->onFirstPage())
                            <span class="pager__btn is-disabled" aria-disabled="true">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"
                                    stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="m15 18-6-6 6-6" />
                                </svg>
                                <span class="pager__label">Sebelumnya</span>
                            </span>
                        @else
                            <a class="pager__btn" href="{{ $clusters->previousPageUrl() }}" rel="prev">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"
                                    stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="m15 18-6-6 6-6" />
                                </svg>
                                <span class="pager__label">Sebelumnya</span>
                            </a>
                        @endif

                        @if ($from > 1)
                            <a class="pager__btn" href="{{ $clusters->url(1) }}">1</a>
                            @if ($from > 2)
                                <span class="pager__gap">…</span>
                            @endif
                        @endif

                        @for ($p = $from; $p <= $to; $p++)
                            @if ($p === $current)
                                <span class="pager__btn is-current" aria-current="page">{{ $p }}</span>
                            @else
                                <a class="pager__btn" href="{{ $clusters->url($p) }}"
                                    aria-label="Halaman {{ $p }}">{{ $p }}</a>
                            @endif
                        @endfor

                        @if ($to < $last)
                            @if ($to < $last - 1)
                                <span class="pager__gap">…</span>
                            @endif
                            <a class="pager__btn" href="{{ $clusters->url($last) }}">{{ $last }}</a>
                        @endif

                        @if ($clusters->hasMorePages())
                            <a class="pager__btn" href="{{ $clusters->nextPageUrl() }}" rel="next">
                                <span class="pager__label">Berikutnya</span>
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"
                                    stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="m9 18 6-6-6-6" />
                                </svg>
                            </a>
                        @else
                            <span class="pager__btn is-disabled" aria-disabled="true">
                                <span class="pager__label">Berikutnya</span>
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"
                                    stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="m9 18 6-6-6-6" />
                                </svg>
                            </span>
                        @endif
                    </nav>
                </div>
            @endif
        </section>
    </div>


    <script>
        (function() {
            const init = function() {
                const input = document.querySelector('[data-table-search]');
                const clearBtn = document.querySelector('[data-search-clear]');
                const box = document.querySelector('[data-search-box]');

                if (!input) return;

                // Menampilkan tombol hapus saat input berisi teks.
                function updateSearchBox() {
                    if (box) {
                        box.classList.toggle('has-value', input.value !== '');
                    }
                }

                input.addEventListener('input', updateSearchBox);

                // Hapus pencarian dan kirim ulang form.
                if (clearBtn) {
                    clearBtn.addEventListener('click', function() {
                        input.value = '';
                        input.form.submit();
                    });
                }

                // Pintasan tombol Escape.
                input.addEventListener('keydown', function(e) {
                    if (e.key === 'Escape' && input.value !== '') {
                        e.preventDefault();
                        input.value = '';
                        input.form.submit();
                    }
                });

                // Pintasan tombol / untuk fokus ke pencarian.
                document.addEventListener('keydown', function(e) {
                    const el = document.activeElement;
                    const tag = (el && el.tagName) || '';
                    const typing = ['INPUT', 'TEXTAREA', 'SELECT'].includes(tag) ||
                        (el && el.isContentEditable);

                    if (
                        e.key === '/' &&
                        !typing &&
                        !e.ctrlKey &&
                        !e.metaKey &&
                        !e.altKey
                    ) {
                        e.preventDefault();
                        input.focus();
                        input.select();
                    }
                });

                updateSearchBox();
            };

            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', init);
            } else {
                init();
            }
        })();
    </script>

@endsection
