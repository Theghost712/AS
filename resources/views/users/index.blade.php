<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Users & permissions | Migastl</title>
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
            --blue-bg: #eff6ff;
            --green: #047857;
            --green-bg: #ecfdf5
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
            color: #cbd5e1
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
            background: #3b82f6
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
            background: #1e3157;
            color: #fff
        }

        .nav svg {
            width: 17px
        }

        .content {
            min-width: 0;
            flex: 1
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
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
            max-width: 1100px;
            margin: auto;
            padding: 30px clamp(20px, 4vw, 48px) 60px
        }

        .grid {
            display: grid;
            grid-template-columns: 1fr 1.35fr;
            gap: 18px
        }

        .panel {
            background: #fff;
            border: 1px solid var(--line);
            border-radius: 12px;
            box-shadow: 0 1px 2px #0f172a08
        }

        .panel-head {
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
        select {
            width: 100%;
            padding: 10px 11px;
            border: 1px solid #cbd5e1;
            border-radius: 7px;
            background: #fff;
            outline: 0;
            font: inherit
        }

        input:focus,
        select:focus {
            border-color: #60a5fa;
            box-shadow: 0 0 0 3px #dbeafe
        }

        button {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            margin-top: 18px;
            padding: 10px 14px;
            border: 0;
            border-radius: 7px;
            background: var(--blue);
            color: #fff;
            font-weight: 700;
            cursor: pointer
        }

        button:hover {
            background: #1d4ed8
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

        .flash {
            margin-bottom: 18px;
            padding: 11px 14px;
            border: 1px solid #a7f3d0;
            border-radius: 8px;
            background: var(--green-bg);
            color: var(--green);
            font-weight: 600
        }

        .table-wrap {
            overflow: auto
        }

        table {
            width: 100%;
            min-width: 520px;
            border-collapse: collapse
        }

        th,
        td {
            padding: 13px 20px;
            text-align: left;
            border-bottom: 1px solid var(--line)
        }

        th {
            color: #94a3b8;
            font-size: 10px;
            letter-spacing: .08em;
            text-transform: uppercase
        }

        td {
            color: #475569
        }

        .name {
            display: flex;
            align-items: center;
            gap: 9px;
            color: var(--ink);
            font-weight: 700
        }

        .avatar {
            display: grid;
            place-items: center;
            width: 29px;
            height: 29px;
            border-radius: 50%;
            background: #dbeafe;
            color: #1d4ed8;
            font-size: 11px;
            font-weight: 700
        }

        .role {
            display: inline-flex;
            padding: 4px 8px;
            border: 1px solid #bfdbfe;
            border-radius: 999px;
            background: var(--blue-bg);
            color: #1d4ed8;
            font-size: 11px;
            font-weight: 700;
            text-transform: capitalize
        }

        .logout {
            border: 1px solid var(--line);
            background: #fff;
            color: #475569;
            margin: 0
        }

        .logout:hover {
            background: #f1f5f9
        }

        @media(max-width:900px) {
            .grid {
                grid-template-columns: 1fr
            }

            .sidebar {
                width: 210px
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

            .nav-label {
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

            .page {
                padding: 20px 14px
            }

            .topbar p {
                display: none
            }

            .panel-body,
            .panel-head {
                padding: 16px
            }
        }
    </style>
</head>

<body>
    <div class="app">
        <aside class="sidebar">
            <div class="brand"><span class="mark"><i data-lucide="box"></i></span>Migastl Assets</div><span
                class="nav-label">Workspace</span>
            <nav class="nav"><a href="{{ route('dashboard') }}"><i data-lucide="layout-dashboard"></i> Overview</a><a
                    class="active" href="{{ route('users.index') }}"><i data-lucide="users"></i> Users &
                    permissions</a><a href="{{ url('/test') }}"><i data-lucide="sparkles"></i> Gemini assistant</a>
            </nav>
        </aside>
        <main class="content">
            <header class="topbar">
                <div>
                    <h1>Users & permissions</h1>
                    <p>Control access to your asset operations.</p>
                </div>
                <form method="POST" action="{{ route('logout') }}">@csrf<button class="logout" title="Log out"><i
                            data-lucide="log-out"></i> Logout</button></form>
            </header>
            <div class="page"><a class="back" href="{{ route('dashboard') }}"><i data-lucide="arrow-left"></i> Back to
                    overview</a>@if(session('success'))
                    <div class="flash" style="margin-top:20px">{{session('success')}}</div>@endif@if($errors->any())
                    <div class="flash" style="margin-top:20px;background:#fff1f2;border-color:#fecdd3;color:#be123c">
                {{$errors->first()}}</div>@endif<div class="grid" style="margin-top:20px">
                    <section class="panel">
                        <div class="panel-head">
                            <h2>Add a team member</h2>
                            <p>New users are also available as asset holders.</p>
                        </div>
                        <div class="panel-body">
                            <form method="POST" action="{{route('users.store')}}">@csrf<label for="name">Full
                                    name</label><input id="name" name="name" placeholder="Amina Hassan" required><label
                                    for="email">Email address</label><input id="email" name="email" type="email"
                                    placeholder="amina@company.com" required><label for="role">Role</label><select
                                    id="role" name="role" required>
                                    <option value="viewer">Viewer Â· read only</option>
                                    <option value="storekeeper">Storekeeper Â· stock actions</option>
                                    <option value="manager">Manager Â· transfers</option>
                                    <option value="admin">Admin Â· full access</option>
                                </select><label for="password">Temporary password</label><input id="password"
                                    name="password" type="password" minlength="8" required><button type="submit"><i
                                        data-lucide="user-plus"></i> Create user</button></form>
                        </div>
                    </section>
                    <section class="panel">
                        <div class="panel-head">
                            <h2>Team directory</h2>
                            <p>{{ $users->count() }} people with system access.</p>
                        </div>
                        <div class="table-wrap">
                            <table>
                                <thead>
                                    <tr>
                                        <th>Member</th>
                                        <th>Role</th>
                                        <th>Access</th>
                                    </tr>
                                </thead>
                                <tbody>@foreach($users as $user)
                                    <tr>
                                        <td><span class="name"><span
                                                    class="avatar">{{strtoupper(substr($user->name, 0, 1))}}</span><span>{{$user->name}}<small
                                                        style="display:block;color:#94a3b8;font-weight:400">{{$user->email}}</small></span></span>
                                        </td>
                                        <td><span class="role">{{ucfirst($user->role)}}</span></td>
                                        <td style="color:#64748b;font-size:12px">
                                            {{ $user->role === 'admin' ? 'Full access' : ($user->role === 'viewer' ? 'View only' : 'Asset operations') }}
                                        </td>
                                </tr>@endforeach
                                </tbody>
                            </table>
                        </div>
                    </section>
                </div>
            </div>
        </main>
    </div>
    <script>lucide.createIcons();</script>
</body>

</html>