<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />

    <title>{{ config('app.name', 'TaskFlow') }} — @yield('title', 'Dashboard')</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet" />

    <!-- Scripts & Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        /* ── CSS Variables ──────────────────────────────────── */
        :root {
            --blue-50:  #eff6ff;
            --blue-100: #dbeafe;
            --blue-200: #bfdbfe;
            --blue-400: #60a5fa;
            --blue-500: #3b82f6;
            --blue-600: #2563eb;
            --blue-700: #1d4ed8;
            --blue-800: #1e40af;
            --blue-900: #1e3a8a;

            --slate-50:  #f8fafc;
            --slate-100: #f1f5f9;
            --slate-200: #e2e8f0;
            --slate-300: #cbd5e1;
            --slate-400: #94a3b8;
            --slate-500: #64748b;
            --slate-600: #475569;
            --slate-700: #334155;
            --slate-800: #1e293b;
            --slate-900: #0f172a;

            --font-sans: 'Plus Jakarta Sans', sans-serif;
            --font-mono: 'JetBrains Mono', monospace;

            --radius-sm:  6px;
            --radius-md:  10px;
            --radius-lg:  16px;
            --radius-xl:  24px;

            --shadow-sm: 0 1px 3px rgba(0,0,0,.06), 0 1px 2px rgba(0,0,0,.04);
            --shadow-md: 0 4px 12px rgba(0,0,0,.08), 0 2px 4px rgba(0,0,0,.04);
            --shadow-lg: 0 10px 30px rgba(0,0,0,.10), 0 4px 8px rgba(0,0,0,.04);
        }

        *, *::before, *::after { box-sizing: border-box; }

        body {
            font-family: var(--font-sans);
            background: var(--slate-50);
            color: var(--slate-800);
            min-height: 100vh;
            margin: 0;
        }

        /* ── Top Navigation ─────────────────────────────────── */
        .nav-bar {
            background: #fff;
            border-bottom: 1px solid var(--slate-200);
            position: sticky;
            top: 0;
            z-index: 50;
            box-shadow: var(--shadow-sm);
        }

        .nav-inner {
            max-width: 1280px;
            margin: 0 auto;
            padding: 0 1.5rem;
            height: 64px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
        }

        .nav-brand {
            display: flex;
            align-items: center;
            gap: .6rem;
            text-decoration: none;
            font-weight: 800;
            font-size: 1.2rem;
            color: var(--blue-700);
            letter-spacing: -.5px;
        }

        .nav-brand-icon {
            width: 36px;
            height: 36px;
            background: linear-gradient(135deg, var(--blue-500), var(--blue-700));
            border-radius: var(--radius-md);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-size: .9rem;
            font-weight: 800;
            flex-shrink: 0;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: .25rem;
            list-style: none;
            margin: 0;
            padding: 0;
        }

        .nav-links a {
            padding: .45rem .9rem;
            border-radius: var(--radius-sm);
            font-size: .875rem;
            font-weight: 600;
            color: var(--slate-600);
            text-decoration: none;
            transition: background .15s, color .15s;
        }

        .nav-links a:hover,
        .nav-links a.active {
            background: var(--blue-50);
            color: var(--blue-700);
        }

        .nav-right {
            display: flex;
            align-items: center;
            gap: .75rem;
        }

        .nav-user {
            display: flex;
            align-items: center;
            gap: .5rem;
            font-size: .875rem;
            font-weight: 600;
            color: var(--slate-700);
        }

        .nav-avatar {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--blue-400), var(--blue-600));
            color: #fff;
            font-weight: 700;
            font-size: .8rem;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        /* ── Buttons ─────────────────────────────────────────── */
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: .4rem;
            padding: .5rem 1.1rem;
            border-radius: var(--radius-sm);
            font-family: var(--font-sans);
            font-size: .875rem;
            font-weight: 600;
            border: none;
            cursor: pointer;
            text-decoration: none;
            transition: all .15s ease;
            white-space: nowrap;
            line-height: 1.4;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--blue-500), var(--blue-700));
            color: #fff;
            box-shadow: 0 2px 8px rgba(37,99,235,.30);
        }
        .btn-primary:hover {
            background: linear-gradient(135deg, var(--blue-600), var(--blue-800));
            box-shadow: 0 4px 14px rgba(37,99,235,.40);
            transform: translateY(-1px);
        }

        .btn-secondary {
            background: #fff;
            color: var(--slate-700);
            border: 1.5px solid var(--slate-200);
        }
        .btn-secondary:hover {
            background: var(--slate-50);
            border-color: var(--slate-300);
        }

        .btn-danger {
            background: #fff;
            color: #dc2626;
            border: 1.5px solid #fecaca;
        }
        .btn-danger:hover {
            background: #fef2f2;
            border-color: #fca5a5;
        }

        .btn-sm {
            padding: .35rem .75rem;
            font-size: .8rem;
        }

        /* ── Alerts ──────────────────────────────────────────── */
        .alert {
            padding: .8rem 1.1rem;
            border-radius: var(--radius-md);
            font-size: .875rem;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: .6rem;
            margin-bottom: 1rem;
            animation: slideDown .25s ease;
        }
        .alert-success {
            background: #f0fdf4;
            color: #166534;
            border: 1px solid #bbf7d0;
        }
        .alert-error {
            background: #fef2f2;
            color: #991b1b;
            border: 1px solid #fecaca;
        }

        @keyframes slideDown {
            from { opacity: 0; transform: translateY(-8px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        /* ── Page wrapper ────────────────────────────────────── */
        .page-content {
            max-width: 1280px;
            margin: 0 auto;
            padding: 2rem 1.5rem;
        }

        /* ── Cards ───────────────────────────────────────────── */
        .card {
            background: #fff;
            border-radius: var(--radius-lg);
            border: 1px solid var(--slate-200);
            box-shadow: var(--shadow-sm);
            overflow: hidden;
        }

        .card-header {
            padding: 1.25rem 1.5rem;
            border-bottom: 1px solid var(--slate-100);
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: .75rem;
        }

        .card-title {
            font-size: 1rem;
            font-weight: 700;
            color: var(--slate-800);
            margin: 0;
        }

        .card-body {
            padding: 1.5rem;
        }

        /* ── Status Badges ───────────────────────────────────── */
        .badge {
            display: inline-flex;
            align-items: center;
            gap: .3rem;
            padding: .25rem .65rem;
            border-radius: 999px;
            font-size: .75rem;
            font-weight: 700;
            letter-spacing: .02em;
            text-transform: uppercase;
        }
        .badge-pending     { background: #fef9c3; color: #854d0e; }
        .badge-in_progress { background: #dbeafe; color: #1e40af; }
        .badge-done        { background: #dcfce7; color: #166534; }
        .badge-overdue     { background: #fef2f2; color: #991b1b; }

        /* ── Form controls ───────────────────────────────────── */
        .form-group {
            margin-bottom: 1.25rem;
        }
        .form-label {
            display: block;
            font-size: .875rem;
            font-weight: 600;
            color: var(--slate-700);
            margin-bottom: .4rem;
        }
        .form-control {
            width: 100%;
            padding: .6rem .9rem;
            border: 1.5px solid var(--slate-200);
            border-radius: var(--radius-sm);
            font-family: var(--font-sans);
            font-size: .9rem;
            color: var(--slate-800);
            background: #fff;
            transition: border-color .15s, box-shadow .15s;
            outline: none;
        }
        .form-control:focus {
            border-color: var(--blue-400);
            box-shadow: 0 0 0 3px rgba(96,165,250,.18);
        }
        .form-control.is-invalid {
            border-color: #f87171;
        }
        .invalid-feedback {
            color: #dc2626;
            font-size: .8rem;
            margin-top: .3rem;
        }
        textarea.form-control { resize: vertical; min-height: 110px; }

        /* ── Page header ─────────────────────────────────────── */
        .page-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 1rem;
            margin-bottom: 1.75rem;
        }
        .page-title {
            font-size: 1.6rem;
            font-weight: 800;
            color: var(--slate-900);
            margin: 0;
            letter-spacing: -.5px;
        }
        .page-subtitle {
            font-size: .9rem;
            color: var(--slate-500);
            margin: .2rem 0 0;
        }
    </style>

    @stack('styles')
</head>
<body>

    {{-- ── Navigation ──────────────────────────────────────────────────────── --}}
    <nav class="nav-bar">
        <div class="nav-inner">
            <a href="{{ route('dashboard') }}" class="nav-brand">
                <div class="nav-brand-icon">TF</div>
                TaskFlow
            </a>

            <ul class="nav-links">
                <li>
                    <a href="{{ route('dashboard') }}"
                       class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                        Dashboard
                    </a>
                </li>
                <li>
                    <a href="{{ route('tasks.index') }}"
                       class="{{ request()->routeIs('tasks.*') ? 'active' : '' }}">
                        My Tasks
                    </a>
                </li>
            </ul>

            <div class="nav-right">
                <div class="nav-user">
                    <div class="nav-avatar">
                        {{ strtoupper(substr(Auth::user()->name, 0, 2)) }}
                    </div>
                    <span>{{ Auth::user()->name }}</span>
                </div>

                <form method="POST" action="{{ route('logout') }}" style="margin:0">
                    @csrf
                    <button type="submit" class="btn btn-secondary btn-sm">
                        Logout
                    </button>
                </form>
            </div>
        </div>
    </nav>

    {{-- ── Main Content ─────────────────────────────────────────────────────── --}}
    <main class="page-content">

        {{-- Flash messages --}}
        @if (session('success'))
            <div class="alert alert-success">
                <svg width="16" height="16" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"/>
                </svg>
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-error">
                <svg width="16" height="16" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z"/>
                </svg>
                {{ session('error') }}
            </div>
        @endif

        {{ $slot }}
    </main>

    @stack('scripts')
</body>
</html>