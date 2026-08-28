<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Overview | Migastl</title>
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
            --navy: #111c35;
            --blue: #2563eb;
            --blue-soft: #eff6ff;
            --green: #047857;
            --green-soft: #ecfdf5;
            --rose: #be123c;
            --rose-soft: #fff1f2;
            --amber: #b45309;
            --amber-soft: #fffbeb;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: var(--bg);
            color: var(--ink);
            font: 14px/1.5 'DM Sans', sans-serif;
        }

        button,
        input,
        select,
        textarea {
            font: inherit;
        }

        .app {
            display: flex;
            min-height: 100vh;
        }

        .sidebar {
            width: 248px;
            flex: none;
            background: var(--navy);
            color: #cbd5e1;
            padding: 26px 16px;
            display: flex;
            flex-direction: column;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 0 12px 34px;
            color: #fff;
            font-size: 17px;
            font-weight: 700;
            letter-spacing: -.02em;
        }

        .brand-mark {
            display: grid;
            place-items: center;
            width: 30px;
            height: 30px;
            border-radius: 8px;
            background: #3b82f6;
            color: #fff;
        }

        .nav-label {
            padding: 0 12px 9px;
            color: #71809a;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: .1em;
            text-transform: uppercase;
        }

        .nav {
            display: grid;
            gap: 4px;
        }

        .nav a {
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 10px 12px;
            border-radius: 7px;
            color: #aebbd0;
            text-decoration: none;
            font-weight: 600;
        }

        .nav a:hover,
        .nav a.active {
            background: #1e3157;
            color: #fff;
        }

        .nav svg {
            width: 17px;
            height: 17px;
        }

        .sidebar-footer {
            margin-top: auto;
            border-top: 1px solid #263656;
            padding: 20px 12px 0;
        }

        .profile {
            display: flex;
            gap: 10px;
            align-items: center;
        }

        .avatar {
            display: grid;
            place-items: center;
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: #dbeafe;
            color: #1d4ed8;
            font-size: 12px;
            font-weight: 700;
        }

        .profile strong {
            display: block;
            color: #fff;
            font-size: 12px;
        }

        .profile span {
            display: block;
            color: #8190aa;
            font-size: 11px;
            text-transform: capitalize;
        }

        .content {
            min-width: 0;
            flex: 1;
        }

        .topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            padding: 22px clamp(20px, 4vw, 48px);
            border-bottom: 1px solid var(--line);
            background: #fff;
        }

        .topbar h1 {
            margin: 0;
            font-size: 23px;
            letter-spacing: -.03em;
        }

        .topbar p {
            margin: 3px 0 0;
            color: var(--muted);
            font-size: 13px;
        }

        .top-actions {
            display: flex;
            gap: 8px;
            align-items: center;
        }

        .page {
            max-width: 1440px;
            margin: 0 auto;
            padding: 30px clamp(20px, 4vw, 48px) 60px;
        }

        .button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            border: 1px solid transparent;
            border-radius: 7px;
            padding: 9px 13px;
            color: #fff;
            background: var(--blue);
            font-weight: 700;
            cursor: pointer;
            box-shadow: 0 1px 2px #1d4ed81a;
        }

        .button:hover {
            background: #1d4ed8;
        }

        .button.secondary {
            border-color: var(--line);
            background: #fff;
            color: #334155;
            box-shadow: none;
        }

        .button svg {
            width: 16px;
            height: 16px;
        }

        .kpis {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 16px;
            margin-bottom: 24px;
        }

        .kpi {
            min-width: 0;
            padding: 19px;
            background: var(--card);
            border: 1px solid var(--line);
            border-radius: 12px;
            box-shadow: 0 1px 2px #0f172a08;
        }

        .kpi-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            color: var(--muted);
            font-size: 12px;
            font-weight: 600;
        }

        .kpi-icon {
            display: grid;
            place-items: center;
            width: 32px;
            height: 32px;
            border-radius: 8px;
            background: var(--blue-soft);
            color: var(--blue);
        }

        .kpi-icon.green {
            background: var(--green-soft);
            color: var(--green);
        }

        .kpi-icon.amber {
            background: var(--amber-soft);
            color: var(--amber);
        }

        .kpi-icon.rose {
            background: var(--rose-soft);
            color: var(--rose);
        }

        .kpi-icon svg {
            width: 17px;
        }

        .kpi strong {
            display: block;
            margin-top: 13px;
            font-size: 28px;
            letter-spacing: -.04em;
        }

        .trend {
            margin-left: 7px;
            color: var(--green);
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0;
        }

        .workspace {
            display: grid;
            grid-template-columns: repeat(12, minmax(0, 1fr));
            gap: 24px;
            align-items: start;
        }

        .form-panel {
            grid-column: span 4;
        }

        .stock-panel {
            grid-column: span 8;
        }

        .table-tools {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .search {
            width: 190px;
            padding: 8px 10px;
            font-size: 12px;
        }

        .filter {
            width: 150px;
            padding: 8px 10px;
            font-size: 12px;
        }

        .panel {
            background: var(--card);
            border: 1px solid var(--line);
            border-radius: 12px;
            box-shadow: 0 1px 2px #0f172a08;
        }

        .panel-head {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 12px;
            padding: 20px 22px;
            border-bottom: 1px solid var(--line);
        }

        .panel-head h2 {
            margin: 0;
            font-size: 16px;
            letter-spacing: -.02em;
        }

        .panel-head p {
            margin: 4px 0 0;
            color: var(--muted);
            font-size: 12px;
        }

        .panel-body {
            padding: 20px 22px;
        }

        label {
            display: block;
            margin: 15px 0 6px;
            color: #334155;
            font-size: 12px;
            font-weight: 700;
        }

        label:first-child {
            margin-top: 0;
        }

        input,
        select,
        textarea {
            width: 100%;
            border: 1px solid #cbd5e1;
            border-radius: 7px;
            padding: 10px 11px;
            outline: 0;
            background: #fff;
            color: var(--ink);
        }

        input:focus,
        select:focus,
        textarea:focus {
            border-color: #60a5fa;
            box-shadow: 0 0 0 3px #dbeafe;
        }

        textarea {
            min-height: 78px;
            resize: vertical;
        }

        .mono {
            font-family: 'JetBrains Mono', monospace;
        }

        .form-submit {
            width: 100%;
            margin-top: 18px;
        }

        .table-wrap {
            overflow: auto;
        }

        table {
            width: 100%;
            min-width: 720px;
            border-collapse: collapse;
        }

        th,
        td {
            padding: 13px 20px;
            text-align: left;
            border-bottom: 1px solid var(--line);
            vertical-align: middle;
        }

        th {
            color: #94a3b8;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: .08em;
            text-transform: uppercase;
        }

        td {
            color: #475569;
            font-size: 13px;
        }

        tr:last-child td {
            border-bottom: 0;
        }

        .asset-name {
            color: var(--ink);
            font-weight: 700;
        }

        .sub {
            display: block;
            margin-top: 2px;
            color: #94a3b8;
            font-family: 'JetBrains Mono', monospace;
            font-size: 10px;
        }

        .badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 4px 8px;
            border: 1px solid transparent;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 700;
        }

        .badge.available {
            border-color: #a7f3d0;
            background: var(--green-soft);
            color: var(--green);
        }

        .badge.assigned {
            border-color: #bfdbfe;
            background: var(--blue-soft);
            color: #1d4ed8;
        }

        .badge.lost,
        .badge.damaged {
            border-color: #fecdd3;
            background: var(--rose-soft);
            color: var(--rose);
        }

        .holder {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #334155;
            font-weight: 600;
        }

        .holder .avatar {
            width: 26px;
            height: 26px;
            font-size: 10px;
        }

        .unassigned {
            color: #94a3b8;
            font-weight: 500;
        }

        .row-actions {
            display: flex;
            gap: 6px;
            align-items: center;
        }

        .icon-button {
            display: grid;
            place-items: center;
            width: 30px;
            height: 30px;
            border: 1px solid var(--line);
            border-radius: 6px;
            background: #fff;
            color: #64748b;
            cursor: pointer;
        }

        .icon-button:hover {
            border-color: #93c5fd;
            color: var(--blue);
            background: var(--blue-soft);
        }

        .icon-button svg {
            width: 15px;
        }

        .menu {
            position: relative;
        }

        .menu-content {
            display: none;
            position: absolute;
            right: 0;
            top: 35px;
            z-index: 3;
            width: 150px;
            padding: 5px;
            border: 1px solid var(--line);
            border-radius: 8px;
            background: #fff;
            box-shadow: 0 8px 24px #0f172a1a;
        }

        .menu.open .menu-content {
            display: block;
        }

        .menu-content button {
            display: block;
            width: 100%;
            padding: 8px 9px;
            border: 0;
            border-radius: 5px;
            background: transparent;
            color: #475569;
            text-align: left;
            cursor: pointer;
        }

        .menu-content button:hover {
            background: #f1f5f9;
            color: var(--ink);
        }

        .menu-content .danger {
            color: var(--rose);
        }

        .history {
            margin-top: 18px;
        }

        .history .panel-head {
            align-items: center;
        }

        .history .panel-head a {
            color: var(--blue);
            font-size: 12px;
            font-weight: 700;
            text-decoration: none;
        }

        .movement {
            display: flex;
            align-items: center;
            gap: 9px;
        }

        .movement-icon {
            display: grid;
            place-items: center;
            width: 28px;
            height: 28px;
            border-radius: 7px;
            background: #f1f5f9;
            color: #475569;
        }

        .movement-icon svg {
            width: 14px;
        }

        .empty {
            padding: 30px;
            color: var(--muted);
            text-align: center;
        }

        .flash {
            margin-bottom: 18px;
            padding: 11px 14px;
            border: 1px solid #a7f3d0;
            border-radius: 8px;
            background: var(--green-soft);
            color: var(--green);
            font-weight: 600;
        }

        .flash.error {
            border-color: #fecdd3;
            background: var(--rose-soft);
            color: var(--rose);
        }

        .modal-backdrop {
            display: none;
            position: fixed;
            inset: 0;
            z-index: 10;
            align-items: center;
            justify-content: center;
            padding: 20px;
            background: #0f172a66;
        }

        .modal-backdrop.open {
            display: flex;
        }

        .modal {
            width: min(440px, 100%);
            border-radius: 12px;
            background: #fff;
            box-shadow: 0 20px 50px #0f172a33;
        }

        .modal .panel-head {
            padding: 18px 20px;
        }

        .modal .panel-body {
            padding: 20px;
        }

        .close {
            border: 0;
            background: transparent;
            color: var(--muted);
            cursor: pointer;
        }

        .close svg {
            width: 18px;
        }

        @media (max-width:1000px) {
            .sidebar {
                width: 210px;
            }

            .kpis {
                grid-template-columns: repeat(2, 1fr);
            }

            .workspace {
                grid-template-columns: 1fr;
            }

            .form-panel,
            .stock-panel {
                grid-column: span 1;
            }
        }

        @media (max-width:680px) {
            .app {
                display: block;
            }

            .sidebar {
                width: 100%;
                padding: 14px 12px;
            }

            .brand {
                padding: 0 8px 12px;
            }

            .nav-label,
            .sidebar-footer {
                display: none;
            }

            .nav {
                display: flex;
                overflow: auto;
                gap: 3px;
            }

            .nav a {
                flex: none;
                padding: 8px 10px;
                white-space: nowrap;
            }

            .topbar {
                padding: 17px 18px;
            }

            .topbar p {
                display: none;
            }

            .top-actions .button.secondary {
                display: none;
            }

            .page {
                padding: 20px 14px 40px;
            }

            .kpis {
                gap: 9px;
            }

            .kpi {
                padding: 13px;
            }

            .kpi strong {
                font-size: 23px;
            }

            .trend {
                display: none;
            }

            .panel-head,
            .panel-body {
                padding: 16px;
            }

            th,
            td {
                padding: 12px 14px;
            }
        }
    </style>

</head>


<body>
    <div class="app">
        <aside class="sidebar">
            <div class="brand"><span class="brand-mark"><i data-lucide="box"></i></span> Migastl Assets</div>
            <span class="nav-label">Workspace</span>
            <nav class="nav">
                <a class="active" href="{{ route('dashboard') }}"><i data-lucide="layout-dashboard"></i> Overview</a>
                <a href="#register-asset"><i data-lucide="plus-square"></i> Register asset</a>
                <a href="#current-stock"><i data-lucide="package-search"></i> Current stock</a>
                <a href="#movement-history"><i data-lucide="history"></i> Movement history</a>
                @if(auth()->user()->isAdmin()) <a href="{{ route('users.index') }}"><i data-lucide="users"></i> Users
                & permissions</a> @endif
                <a href="{{ url('/test') }}"><i data-lucide="sparkles"></i> Gemini assistant</a>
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
                    <h1>Overview</h1>
                    <p>Track your inventory, ownership and movement activity.</p>
                </div>
                <div class="top-actions"><button class="button secondary" type="button"
                        onclick="document.getElementById('register-asset').scrollIntoView({behavior:'smooth'})"><i
                            data-lucide="plus"></i> Add asset</button>
                    <form method="POST" action="{{ route('logout') }}">@csrf<button class="icon-button" title="Log out"
                            type="submit"><i data-lucide="log-out"></i></button></form>
                </div>
            </header>
            <div class="page">
                @if(session('success'))
                <div class="flash">{{ session('success') }}</div> @endif
                @if($errors->any())
                <div class="flash error">{{ $errors->first() }}</div> @endif
                <section class="kpis">
                    <div class="kpi">
                        <div class="kpi-top"><span>Total asset records</span><span class="kpi-icon"><i
                                    data-lucide="box"></i></span></div><strong>{{ number_format($stats['assets']) }}
                            <span class="trend">+12%</span></strong>
                    </div>
                    <div class="kpi">
                        <div class="kpi-top"><span>Available stock</span><span class="kpi-icon green"><i
                                    data-lucide="check-circle-2"></i></span></div>
                        <strong>{{ number_format($stats['available']) }} <span class="trend">+8%</span></strong>
                    </div>
                    <div class="kpi">
                        <div class="kpi-top"><span>Assigned items</span><span class="kpi-icon amber"><i
                                    data-lucide="user-check"></i></span></div>
                        <strong>{{ number_format($stats['assigned']) }}</strong>
                    </div>
                    <div class="kpi">
                        <div class="kpi-top"><span>Lost / damaged</span><span class="kpi-icon rose"><i
                                    data-lucide="triangle-alert"></i></span></div>
                        <strong>{{ number_format($stats['attention']) }}</strong>
                    </div>
                </section>
                <div class="workspace">
                    <section class="panel form-panel" id="register-asset">
                        <div class="panel-head">
                            <div>
                                <h2>Register asset / stock</h2>
                                <p>Add an item to your inventory.</p>
                            </div><i data-lucide="clipboard-plus" style="color:#94a3b8"></i>
                        </div>
                        <div class="panel-body">
                            <form method="POST" action="{{ route('assets.store') }}">@csrf
                                <label for="name">Asset name</label><input id="name" name="name" required
                                    placeholder="Dell Latitude 5440">
                                <label for="asset_tag">Asset tag</label><input id="asset_tag" class="mono"
                                    name="asset_tag" required placeholder="AST-0001">
                                <label for="category_id">Category</label><select id="category_id" name="category_id"
                                    required>
                                    <option value="">Select category</option>@foreach($categories as $category)
                                        <option value="{{ $category->id }}">{{ $category->name }} Â·
                                            {{ ucfirst($category->type) }}
                                    </option>@endforeach
                                </select>
                                <label for="quantity">Quantity</label><input id="quantity" type="number" name="quantity"
                                    min="1" value="1" required>
                                <label for="location_id">Location</label><select id="location_id" name="location_id">
                                    <option value="">Select location</option>@foreach($locations as $location)
                                    <option value="{{ $location->id }}">{{ $location->name }}</option>@endforeach
                                </select>
                                <label for="unit_cost">Unit cost <span
                                        style="font-weight:400;color:#94a3b8">(optional)</span></label><input
                                    id="unit_cost" type="number" step="0.01" min="0" name="unit_cost"
                                    placeholder="0.00">
                                <label for="description">Notes</label><textarea id="description" name="description"
                                    placeholder="Condition, supplier or notes..."></textarea>
                                <button class="button form-submit" type="submit"><i data-lucide="plus"></i> Register
                                    asset</button>
                            </form>
                        </div>
                    </section>
                    <section class="panel stock-panel" id="current-stock">
                        <div class="panel-head">
                            <div>
                                <h2>Current stock & ownership</h2>
                                <p>Live view of every item and its current holder.</p>
                            </div>
                            <div class="table-tools">
                                <input class="search" id="asset-search" type="search" placeholder="Search assets..."
                                    aria-label="Search assets">
                                <select class="filter" id="category-filter" aria-label="Filter by category">
                                    <option value="">All categories</option>@foreach($categories as $category)
                                        <option value="{{ strtolower($category->name) }}">{{ $category->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="table-wrap">@if($assets->isEmpty())
                        <div class="empty">No assets registered yet.</div>@else<table>
                                <thead>
                                    <tr>
                                        <th>Asset</th>
                                        <th>Category</th>
                                        <th>State</th>
                                        <th>Holder</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($assets as $asset)
                                        <tr data-asset="{{ strtolower($asset->name . ' ' . $asset->asset_tag) }}"
                                            data-category="{{ strtolower($asset->category->name) }}">
                                            <td><span class="asset-name">{{ $asset->name }}</span><span
                                                    class="sub">{{ $asset->asset_tag }} Â·
                                                    {{ $asset->available_quantity }}/{{ $asset->quantity }} qty</span></td>
                                            <td>{{ $asset->category->name }}</td>
                                            <td><span
                                                    class="badge {{ $asset->status === 'assigned' ? 'assigned' : ($asset->status === 'available' ? 'available' : $asset->status) }}"><span>â—</span>
                                                    {{ ucfirst($asset->status) }}</span></td>
                                            <td>@if($asset->employee)<span class="holder"><span
                                            class="avatar">{{ strtoupper(substr($asset->employee->name, 0, 1)) }}</span>{{ $asset->employee->name }}</span>@else<span
                                                            class="holder unassigned"><span class="avatar"
                                                                style="background:#f1f5f9;color:#94a3b8">â€”</span>
                                                        Unassigned</span>@endif</td>
                                            <td>
                                                <div class="row-actions">
                                                    @if($asset->status !== 'assigned' && $asset->status !== 'lost' && $asset->status !== 'damaged')<button
                                                        class="button" type="button" style="padding:7px 10px;font-size:11px"
                                                        onclick="openIssue({{ $asset->id }}, '{{ addslashes($asset->name) }}')">Issue
                                                    asset</button>@elseif($asset->status === 'assigned')
                                                            <form method="POST" action="{{ route('assets.return', $asset) }}">
                                                                @csrf<button class="icon-button" title="Return asset"
                                                                    type="submit"><i data-lucide="corner-down-left"></i></button>
                                                        </form>@endif
                                                    <div class="menu"><button class="icon-button menu-trigger" type="button"
                                                            title="More actions"><i
                                                                data-lucide="more-horizontal"></i></button>
                                                        <div class="menu-content">
                                                            <form method="POST"
                                                                action="{{ route('assets.status', $asset) }}">@csrf<input
                                                                    type="hidden" name="status"
                                                                    value="{{ $asset->status === 'lost' ? 'available' : 'lost' }}"><button
                                                                    type="submit">{{ $asset->status === 'lost' ? 'Restore asset' : 'Mark as lost' }}</button>
                                                            </form><button type="button"
                                                                onclick="alert('Edit form can be added here.')">Edit
                                                                details</button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>
                                    </tr>@endforeach

                                </tbody>
                            </table>@endif
                        </div>
                    </section>
                </div>
                <section class="panel history" id="movement-history">
                    <div class="panel-head">
                        <div>
                            <h2>Movement history</h2>
                            <p>Recent inventory activity across your workspace.</p>
                        </div><a href="#movement-history">View all <i data-lucide="arrow-up-right"
                                style="width:13px;vertical-align:middle"></i></a>
                    </div>
                    <div class="table-wrap">@if($movements->isEmpty())
                    <div class="empty">Movement history will appear here.</div>@else<table>
                            <thead>
                                <tr>
                                    <th>Asset</th>
                                    <th>Action taken</th>
                                    <th>Performed by</th>
                                    <th>Date / time</th>
                                </tr>
                            </thead>
                            <tbody>@foreach($movements as $movement)
                                <tr>
                                    <td><span class="asset-name">{{ $movement->asset->name }}</span><span
                                            class="sub">{{ $movement->asset->asset_tag }}</span></td>
                                    <td><span class="movement"><span class="movement-icon"><i
                                                    data-lucide="{{ $movement->type === 'issued' ? 'arrow-up-right' : ($movement->type === 'returned' ? 'corner-down-left' : 'package') }}"></i></span>{{ ucfirst($movement->type) }}</span>
                                    </td>
                                    <td>{{ $movement->user?->name ?? 'System' }}</td>
                                    <td>{{ $movement->moved_at->format('d M Y, H:i') }}</td>
                            </tr>@endforeach
                            </tbody>
                        </table>@endif
                    </div>
                </section>

            </div>
        </main>
    </div>
    <div class="modal-backdrop" id="issue-modal">
        <div class="modal">
            <div class="panel-head">
                <div>
                    <h2>Issue asset</h2>
                    <p id="issue-subtitle">Assign this item to an employee.</p>
                </div><button class="close" type="button" onclick="closeIssue()"><i data-lucide="x"></i></button>
            </div>
            <div class="panel-body">
                <form method="POST" id="issue-form" action="">@csrf<label for="employee_id">Employee</label><select
                        id="employee_id" name="employee_id" required>
                        <option value="">Choose a holder</option>@foreach($employees as $employee)
                            <option value="{{ $employee->id }}">{{ $employee->name }}@if($employee->department) Â·
                            {{ $employee->department->name }} @endif
                        </option>@endforeach
                    </select><label for="issue_quantity">Quantity</label><input id="issue_quantity" type="number"
                        name="quantity" value="1" min="1" required><label for="issue_notes">Notes <span
                            style="font-weight:400;color:#94a3b8">(optional)</span></label><textarea id="issue_notes"
                        name="notes" placeholder="Add a handover note..."></textarea><button class="button form-submit"
                        type="submit"><i data-lucide="send"></i> Confirm issue</button></form>
            </div>
        </div>
    </div>

    <script>
        lucide.createIcons();
        document.querySelectorAll('.menu-trigger').forEach(button => button.addEventListener('click', event => {
            event.stopPropagation();
            button.closest('.menu').classList.toggle('open');
        }));
        document.addEventListener('click', () => document.querySelectorAll('.menu.open').forEach(menu => menu.classList.remove('open')));
        function openIssue(id, name) {
            document.getElementById('issue-modal').classList.add('open');
            document.getElementById('issue-subtitle').textContent = 'Assign ' + name + ' to an employee.';
            document.getElementById('issue-form').action = '/assets/' + id + '/issue';
        }
        function closeIssue() { document.getElementById('issue-modal').classList.remove('open'); }
        document.getElementById('issue-modal').addEventListener('click', event => { if (event.target.id === 'issue-modal') closeIssue(); });
        const search = document.getElementById('asset-search');
        const category = document.getElementById('category-filter');
        function filterAssets() {
            const query = search.value.toLowerCase().trim();
            const selected = category.value;
            document.querySelectorAll('#current-stock tbody tr').forEach(row => {
                row.hidden = Boolean((query && !row.dataset.asset.includes(query)) || (selected && row.dataset.category !== selected));
            });
        }
        search.addEventListener('input', filterAssets);
        category.addEventListener('change', filterAssets);
    </script>

</body>


</html>