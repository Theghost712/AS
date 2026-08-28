<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Gemini assistant | Migastl</title>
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
            --rose: #be123c;
            --rose-bg: #fff1f2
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
            max-width: 980px;
            margin: auto;
            padding: 30px clamp(20px, 4vw, 48px) 60px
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

        .assistant {
            display: grid;
            grid-template-columns: 1.4fr .8fr;
            gap: 18px;
            margin-top: 20px
        }

        .panel {
            background: #fff;
            border: 1px solid var(--line);
            border-radius: 12px;
            box-shadow: 0 1px 2px #0f172a08
        }

        .panel-head {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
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
            padding: 22px
        }

        label {
            display: block;
            margin-bottom: 7px;
            color: #334155;
            font-size: 12px;
            font-weight: 700
        }

        textarea {
            width: 100%;
            min-height: 180px;
            padding: 13px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            resize: vertical;
            outline: 0;
            font: inherit;
            line-height: 1.5
        }

        textarea:focus {
            border-color: #60a5fa;
            box-shadow: 0 0 0 3px #dbeafe
        }

        .button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            margin-top: 14px;
            padding: 10px 14px;
            border: 0;
            border-radius: 7px;
            background: var(--blue);
            color: #fff;
            font-weight: 700;
            cursor: pointer
        }

        .button:hover {
            background: #1d4ed8
        }

        .button:disabled {
            opacity: .6;
            cursor: wait
        }

        .response {
            min-height: 180px;
            padding: 15px;
            border-radius: 8px;
            background: #f8fafc;
            color: #334155;
            white-space: pre-wrap;
            line-height: 1.6
        }

        .status {
            min-height: 21px;
            margin: 14px 0 7px;
            color: var(--muted);
            font-size: 12px;
            font-weight: 600
        }

        .status.error {
            color: var(--rose)
        }

        .tips {
            padding: 20px 22px
        }

        .tips h3 {
            margin: 0 0 14px;
            font-size: 14px
        }

        .tips p {
            margin: 11px 0;
            color: var(--muted);
            font-size: 12px
        }

        .tip {
            display: flex;
            gap: 9px;
            align-items: flex-start
        }

        .tip svg {
            width: 15px;
            flex: none;
            margin-top: 2px;
            color: var(--blue)
        }

        @media(max-width:850px) {
            .assistant {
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

            .topbar p {
                display: none
            }

            .page {
                padding: 20px 14px
            }

            .panel-head,
            .panel-body,
            .tips {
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
                    class="active" href="{{ url('/test') }}"><i data-lucide="sparkles"></i> Gemini assistant</a></nav>
        </aside>
        <main class="content">
            <header class="topbar">
                <div>
                    <h1>Gemini assistant</h1>
                    <p>Ask questions about your inventory workflow.</p>
                </div><i data-lucide="sparkles" style="color:#2563eb"></i>
            </header>
            <div class="page"><a class="back" href="{{ route('dashboard') }}"><i data-lucide="arrow-left"></i> Back to
                    overview</a>
                <div class="assistant">
                    <section class="panel">
                        <div class="panel-head">
                            <div>
                                <h2>Ask Gemini</h2>
                                <p>Get a concise answer from your AI assistant.</p>
                            </div><i data-lucide="message-circle" style="color:#94a3b8"></i>
                        </div>
                        <div class="panel-body">
                            <form id="gemini-form"><label for="prompt">Your prompt</label><textarea id="prompt" required
                                    placeholder="e.g. Summarize best practices for tracking issued laptops..."></textarea><button
                                    id="submit" class="button" type="submit"><i data-lucide="send"></i> Send
                                    prompt</button></form>
                            <div id="status" class="status" role="status"></div>
                            <div id="response" class="response">Your response will appear here.</div>
                        </div>
                    </section>
                    <aside class="panel tips">
                        <h3>Useful prompts</h3>
                        <div class="tip"><i data-lucide="lightbulb"></i>
                            <p>Ask for an inventory handover checklist.</p>
                        </div>
                        <div class="tip"><i data-lucide="lightbulb"></i>
                            <p>Explain how to audit asset movements.</p>
                        </div>
                        <div class="tip"><i data-lucide="lightbulb"></i>
                            <p>Draft a monthly stock report summary.</p>
                        </div>
                    </aside>
                </div>
            </div>
        </main>
    </div>
    <script>lucide.createIcons(); const form = document.querySelector('#gemini-form'), prompt = document.querySelector('#prompt'), submit = document.querySelector('#submit'), status = document.querySelector('#status'), response = document.querySelector('#response'); form.addEventListener('submit', async event => { event.preventDefault(); submit.disabled = true; status.className = 'status'; status.textContent = 'Generating response...'; response.textContent = ''; try { const result = await fetch('{{ route('gemini.generate') }}', { method: 'POST', headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' }, body: JSON.stringify({ prompt: prompt.value }) }); const data = await result.json(); if (!result.ok) throw new Error(data.message || 'The request failed.'); status.textContent = 'Response ready'; response.textContent = data.text } catch (error) { status.className = 'status error'; status.textContent = error.message; response.textContent = '' } finally { submit.disabled = false } });</script>
</body>

</html>