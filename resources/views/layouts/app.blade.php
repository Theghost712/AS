<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Migastl Assets' }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link
        href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=JetBrains+Mono:wght@500&display=swap"
        rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        :root {
            --bg: #f8fafc;
            --card: #fff;
            --ink: #172033;
            --muted: #64748b;
            --line: #e2e8f0;
            --navy: #0f172a;
            --blue: #4f46e5;
            --blue-soft: #eef2ff;
            --green: #047857;
            --green-soft: #ecfdf5;
            --rose: #be123c;
            --rose-soft: #fff1f2;
            --amber: #b45309;
            --amber-soft: #fffbeb
        }

        * {
            box-sizing: border-box
        }

        body {
            margin: 0;
            background: var(--bg);
            color: var(--ink);
            font: 14px/1.5 'DM Sans', sans-serif
        }

        .app {
            display: flex;
            min-height: 100vh
        }

        .sidebar {
            width: 248px;
            flex: none;
            padding: 26px 16px;
            background: var(--navy);
            color: #cbd5e1;
            display: flex;
            flex-direction: column
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 0 12px 34px;
            color: #fff;
            font-size: 17px;
            font-weight: 700
        }

        .mark {
            display: grid;
            place-items: center;
            width: 30px;
            height: 30px;
            border-radius: 8px;
            background: #4f46e5
        }

        .mark svg {
            width: 17px
        }

        .nav-label {
            padding: 0 12px 9px;
            color: #71809a;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: .1em;
            text-transform: uppercase
        }

        .nav {
            display: grid;
            gap: 4px
        }

        .nav a {
            display: flex;
            gap: 11px;
            align-items: center;
            padding: 10px 12px;
            border-radius: 7px;
            color: #aebbd0;
            text-decoration: none;
            font-weight: 600
        }

        .nav a:hover,
        .nav a.active {
            background: #1e293b;
            color: #fff
        }

        .nav svg {
            width: 17px
        }

        .sidebar-footer {
            margin-top: auto;
            border-top: 1px solid #263656;
            padding: 20px 12px 0
        }

        .profile {
            display: flex;
            gap: 10px;
            align-items: center
        }

        .avatar {
            display: grid;
            place-items: center;
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: #e0e7ff;
            color: #3730a3;
            font-size: 12px;
            font-weight: 700
        }

        .profile strong {
            display: block;
            color: #fff;
            font-size: 12px
        }

        .profile span {
            display: block;
            color: #8190aa;
            font-size: 11px;
            text-transform: capitalize
        }

        .content {
            min-width: 0;
            flex: 1
        }

        .topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            padding: 22px clamp(20px, 4vw, 48px);
            border-bottom: 1px solid var(--line);
            background: #fff
        }

        .topbar h1 {
            margin: 0;
            font-size: 23px;
            letter-spacing: -.04em
        }

        .topbar p {
            margin: 3px 0 0;
            color: var(--muted);
            font-size: 13px
        }

        .page {
            max-width: 1440px;
            margin: auto;
            padding: 30px clamp(20px, 4vw, 48px) 60px
        }

        .button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 9px 13px;
            border: 1px solid transparent;
            border-radius: 7px;
            background: var(--blue);
            color: #fff;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer
        }

        .button:hover {
            background: #4338ca
        }

        .button.secondary {
            border-color: var(--line);
            background: #fff;
            color: #334155
        }

        .button svg {
            width: 16px
        }

        .panel {
            background: var(--card);
            border: 1px solid var(--line);
            border-radius: 12px;
            box-shadow: 0 1px 2px #0f172a08
        }

        .panel-head {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 12px;
            padding: 20px 22px;
            border-bottom: 1px solid var(--line)
        }

        .panel-head h2 {
            margin: 0;
            font-size: 16px
        }

        .panel-head p {
            margin: 4px 0 0;
            color: var(--muted);
            font-size: 12px
        }

        .panel-body {
            padding: 20px 22px
        }

        .field-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0 16px
        }

        label {
            display: block;
            margin: 15px 0 6px;
            color: #334155;
            font-size: 12px;
            font-weight: 700
        }

        label:first-child {
            margin-top: 0
        }

        input,
        select,
        textarea {
            width: 100%;
            padding: 10px 11px;
            border: 1px solid #cbd5e1;
            border-radius: 7px;
            background: #fff;
            color: var(--ink);
            font: inherit;
            outline: 0
        }

        input:focus,
        select:focus,
        textarea:focus {
            border-color: #818cf8;
            box-shadow: 0 0 0 3px #e0e7ff
        }

        textarea {
            min-height: 100px;
            resize: vertical
        }

        .mono {
            font-family: 'JetBrains Mono', monospace
        }

        .form-submit {
            width: 100%;
            margin-top: 18px
        }

        .table-wrap {
            overflow: auto
        }

        table {
            width: 100%;
            min-width: 680px;
            border-collapse: collapse
        }

        th,
        td {
            padding: 13px 20px;
            text-align: left;
            border-bottom: 1px solid var(--line);
            vertical-align: middle
        }

        th {
            color: #94a3b8;
            font-size: 10px;
            letter-spacing: .08em;
            text-transform: uppercase
        }

        td {
            color: #475569;
            font-size: 13px
        }

        tr:last-child td {
            border-bottom: 0
        }

        .asset-name {
            color: var(--ink);
            font-weight: 700
        }

        .sub {
            display: block;
            margin-top: 2px;
            color: #94a3b8;
            font-family: 'JetBrains Mono', monospace;
            font-size: 10px
        }

        .badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 4px 8px;
            border: 1px solid transparent;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 700
        }

        .badge.available {
            border-color: #a7f3d0;
            background: var(--green-soft);
            color: var(--green)
        }

        .badge.assigned {
            border-color: #bfdbfe;
            background: #eff6ff;
            color: #1d4ed8
        }

        .badge.lost,
        .badge.damaged {
            border-color: #fecdd3;
            background: var(--rose-soft);
            color: var(--rose)
        }

        .holder {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #334155;
            font-weight: 600
        }

        .holder .avatar {
            width: 26px;
            height: 26px;
            font-size: 10px
        }

        .empty {
            padding: 32px;
            color: var(--muted);
            text-align: center
        }

        .flash {
            margin-bottom: 18px;
            padding: 11px 14px;
            border: 1px solid #a7f3d0;
            border-radius: 8px;
            background: var(--green-soft);
            color: var(--green);
            font-weight: 600
        }

        .flash.error {
            border-color: #fecdd3;
            background: var(--rose-soft);
            color: var(--rose)
        }

        .kpis {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 16px;
            margin-bottom: 24px
        }

        .kpi {
            padding: 19px;
            background: #fff;
            border: 1px solid var(--line);
            border-radius: 12px;
            box-shadow: 0 1px 2px #0f172a08
        }

        .kpi-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            color: var(--muted);
            font-size: 12px;
            font-weight: 600
        }

        .kpi-icon {
            display: grid;
            place-items: center;
            width: 32px;
            height: 32px;
            border-radius: 8px;
            background: var(--blue-soft);
            color: var(--blue)
        }

        .kpi-icon.green {
            background: var(--green-soft);
            color: var(--green)
        }

        .kpi-icon.amber {
            background: var(--amber-soft);
            color: var(--amber)
        }

        .kpi-icon.rose {
            background: var(--rose-soft);
            color: var(--rose)
        }

        .kpi-icon svg {
            width: 17px
        }

        .kpi strong {
            display: block;
            margin-top: 13px;
            font-size: 28px;
            letter-spacing: -.04em
        }

        .trend {
            margin-left: 7px;
            color: var(--green);
            font-size: 11px
        }

        .two-col {
            display: grid;
            grid-template-columns: repeat(12, minmax(0, 1fr));
            gap: 24px
        }

        .span-4 {
            grid-column: span 4
        }

        .span-8 {
            grid-column: span 8
        }

        .history {
            margin-top: 18px
        }

        .tools {
            display: flex;
            gap: 8px
        }

        .tools input {
            width: 190px;
            padding: 8px 10px;
            font-size: 12px
        }

        .tools select {
            width: 145px;
            padding: 8px 10px;
            font-size: 12px
        }

        .back {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            color: var(--blue);
            font-size: 12px;
            font-weight: 700;
            text-decoration: none
        }

        .back svg {
            width: 14px
        }

        @media(max-width:1000px) {
            .sidebar {
                width: 210px
            }

            .kpis {
                grid-template-columns: repeat(2, 1fr)
            }

            .span-4,
            .span-8 {
                grid-column: span 12
            }
        }

        @media(max-width:650px) {
            .app {
                display: block
            }

            .sidebar {
                width: 100%;
                padding: 14px 12px
            }

            .brand {
                padding: 0 8px 12px
            }

            .nav-label,
            .sidebar-footer {
                display: none
            }

            .nav {
                display: flex;
                overflow: auto
            }

            .nav a {
                flex: none;
                white-space: nowrap
            }

            .topbar {
                padding: 17px 18px
            }

            .topbar p {
                display: none
            }

            .page {
                padding: 20px 14px
            }

            .kpis {
                gap: 9px
            }

            .kpi {
                padding: 13px
            }

            .kpi strong {
                font-size: 23px
            }

            .panel-head,
            .panel-body {
                padding: 16px
            }

            .tools {
                flex-direction: column
            }

            .tools input,
            .tools select {
                width: 100%
            }

            .field-grid {
                grid-template-columns: 1fr
            }
        }

        .modal-backdrop {
            display: none;
            position: fixed;
            inset: 0;
            z-index: 10;
            align-items: center;
            justify-content: center;
            padding: 20px;
            background: #0f172a66
        }

        .modal-backdrop.open {
            display: flex
        }

        .modal {
            width: min(440px, 100%);
            border-radius: 12px;
            background: #fff;
            box-shadow: 0 20px 50px #0f172a33
        }

        .close {
            border: 0;
            background: transparent;
            color: var(--muted);
            cursor: pointer;
            font-size: 20px
        }
    </style>
</head>

<body>
    <div class="app">
        <aside class="sidebar">
            <div class="brand"><span class="mark"><i data-lucide="box"></i></span>Migastl Assets</div><span
                class="nav-label">Workspace</span>
            <nav class="nav">
                <a class="{{ request()->routeIs('overview') ? 'active' : '' }}" href="{{ route('overview') }}"><i
                        data-lucide="layout-dashboard"></i> Overview</a>
                <a class="{{ request()->routeIs('register-asset') ? 'active' : '' }}"
                    href="{{ route('register-asset') }}"><i data-lucide="plus-square"></i> Register asset</a>
                <a class="{{ request()->routeIs('current-stock') ? 'active' : '' }}"
                    href="{{ route('current-stock') }}"><i data-lucide="package-search"></i> Current stock</a>
                <a class="{{ request()->routeIs('movement-history') ? 'active' : '' }}"
                    href="{{ route('movement-history') }}"><i data-lucide="history"></i> Movement history</a>
                @if(auth()->user()->isAdmin())<a class="{{ request()->routeIs('users-permissions') ? 'active' : '' }}"
                href="{{ route('users-permissions') }}"><i data-lucide="users"></i> Users & permissions</a>@endif
                <a class="{{ request()->routeIs('gemini-assistant') ? 'active' : '' }}"
                    href="{{ route('gemini-assistant') }}"><i data-lucide="sparkles"></i> Gemini assistant</a>
            </nav>
            <div class="sidebar-footer">
                <div class="profile"><span class="avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
                    <div><strong>{{ auth()->user()->name }}</strong><span>{{ auth()->user()->role }}</span></div>
                </div>
            </div>
        </aside>
        <main class="content">
            <header class="topbar">
                <div>
                    <h1>{{ $heading ?? 'Asset operations' }}</h1>
                    <p>{{ $subtitle ?? 'Manage your inventory with confidence.' }}</p>
                </div>
                <form method="POST" action="{{ route('logout') }}">@csrf<button class="button secondary"
                        type="submit"><i data-lucide="log-out"></i> Logout</button></form>
            </header>
            <div class="page">
                @if (session('success'))
                    <div class="flash">{{ session('success') }}</div>
                @endif
                @if (isset($errors) && $errors->any())
                    <div class="flash error">{{ $errors->first() }}</div>
                @endif
                @yield('content')
            </div>
        </main>
    </div>
    <script>lucide.createIcons();</script>
</body>

</html>