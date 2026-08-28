<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sign in | Migastl</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link
        href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=JetBrains+Mono:wght@500&display=swap"
        rel="stylesheet">
    <style>
        :root {
            --navy: #111c35;
            --blue: #2563eb;
            --ink: #172033;
            --muted: #64748b;
            --line: #e2e8f0;
            --bg: #f8fafc;
            --rose: #be123c;
            --rose-bg: #fff1f2
        }

        * {
            box-sizing: border-box
        }

        body {
            margin: 0;
            min-height: 100vh;
            background: var(--bg);
            color: var(--ink);
            font: 14px/1.5 'DM Sans', sans-serif;
            display: grid;
            place-items: center;
            position: relative;
            overflow: hidden
        }

        body:before {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, #eff6ff 0%, transparent 46%), radial-gradient(circle at 90% 10%, #dbeafe 0, transparent 25%);
            pointer-events: none
        }

        .login-shell {
            position: relative;
            z-index: 1;
            width: min(430px, calc(100% - 32px))
        }

        .brand {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            margin-bottom: 20px;
            font-size: 18px;
            font-weight: 700;
            color: var(--navy)
        }

        .mark {
            display: grid;
            place-items: center;
            width: 32px;
            height: 32px;
            border-radius: 9px;
            background: var(--blue);
            color: #fff
        }

        .mark svg {
            width: 18px
        }

        .card {
            padding: 32px;
            background: #fff;
            border: 1px solid var(--line);
            border-radius: 14px;
            box-shadow: 0 15px 40px #0f172a0d
        }

        .card h1 {
            margin: 0;
            font-size: 24px;
            letter-spacing: -.04em
        }

        .intro {
            margin: 5px 0 26px;
            color: var(--muted)
        }

        label {
            display: block;
            margin: 16px 0 6px;
            font-size: 12px;
            font-weight: 700;
            color: #334155
        }

        input {
            width: 100%;
            padding: 11px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 7px;
            background: #fff;
            font: inherit;
            outline: 0
        }

        input:focus {
            border-color: #60a5fa;
            box-shadow: 0 0 0 3px #dbeafe
        }

        .remember {
            display: flex;
            align-items: center;
            gap: 8px;
            color: var(--muted);
            font-size: 12px
        }

        .remember input {
            width: auto;
            accent-color: var(--blue)
        }

        button {
            width: 100%;
            margin-top: 22px;
            padding: 11px;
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

        .error {
            margin-bottom: 16px;
            padding: 11px 12px;
            border: 1px solid #fecdd3;
            border-radius: 7px;
            background: var(--rose-bg);
            color: var(--rose);
            font-size: 13px
        }

        .hint {
            margin: 20px 0 0;
            color: #94a3b8;
            text-align: center;
            font-size: 11px;
            font-family: 'JetBrains Mono', monospace
        }

        @media(max-width:480px) {
            .card {
                padding: 24px
            }
        }
    </style>
</head>

<body>
    <main class="login-shell">
        <div class="brand"><span class="mark"><i data-lucide="box"></i></span>Migastl Assets</div>
        <section class="card">
            <h1>Welcome back</h1>
            <p class="intro">Sign in to manage your inventory and asset operations.</p>@if($errors->any())
            <div class="error">{{ $errors->first() }}</div>@endif<form method="POST"
                action="{{ route('login.store') }}">@csrf<label for="email">Email address</label><input id="email"
                    name="email" type="email" value="{{ old('email') }}" placeholder="you@company.com" required
                    autofocus><label for="password">Password</label><input id="password" name="password" type="password"
                    placeholder="Enter your password" required><label class="remember"><input type="checkbox"
                        name="remember" value="1"> Keep me signed in</label><button type="submit"><i
                        data-lucide="arrow-right" style="width:16px;vertical-align:middle"></i> Sign in</button></form>
        </section>
        <p class="hint">SECURE INVENTORY OPERATIONS</p>
    </main>
    <script src="https://unpkg.com/lucide@latest"></script>
    <script>lucide.createIcons();</script>
</body>

</html>