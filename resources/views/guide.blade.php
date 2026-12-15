<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#0f766e">
    <title>📖 Benutzeranleitung – Passwort-Tresor</title>
    <style>
        :root {
            --bg: #f4f7f6;
            --card: #ffffff;
            --text: #1f2937;
            --muted: #64748b;
            --primary: #0f766e;
            --primary-hover: #115e59;
            --primary-soft: #f0fdfa;
            --border: #e2e8f0;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            padding: 16px 14px 50px;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Arial, sans-serif;
            background: linear-gradient(160deg, #eef6f5 0%, #f8fafc 100%);
            color: var(--text);
            min-height: 100vh;
        }
        .container { max-width: 860px; margin: 0 auto; }
        .topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 18px;
            padding: 10px 14px;
            margin-bottom: 18px;
            box-shadow: 0 6px 18px rgba(15, 23, 42, 0.05);
        }
        .actions { display: flex; gap: 8px; flex-wrap: wrap; }
        .btn {
            text-decoration: none;
            padding: 9px 14px;
            border-radius: 12px;
            font-size: 14.5px;
            font-weight: 700;
            border: 1.5px solid #cbd5e1;
            background: #f8fafc;
            color: #0f172a;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-family: inherit;
        }
        .btn:hover { background: var(--primary-soft); border-color: var(--primary); color: var(--primary); }
        .btn-primary {
            background: var(--primary);
            border-color: var(--primary);
            color: #fff;
        }
        .btn-primary:hover { background: var(--primary-hover); color: #fff; }
        .doc-card {
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 22px;
            padding: 28px 30px;
            box-shadow: 0 12px 32px rgba(15, 23, 42, 0.06);
            line-height: 1.68;
            font-size: 15.5px;
        }
        .doc-card h1 {
            margin: 0 0 14px;
            font-size: 28px;
            color: var(--primary);
            border-bottom: 2px solid #99f6e4;
            padding-bottom: 8px;
        }
        .doc-card h2 {
            margin: 26px 0 10px;
            font-size: 20px;
            color: #0f172a;
            border-bottom: 1px solid var(--border);
            padding-bottom: 5px;
        }
        .doc-card h3 {
            margin: 18px 0 8px;
            font-size: 16.5px;
            color: var(--primary);
        }
        .doc-card p { margin: 0 0 12px; }
        .doc-card ul, .doc-card ol { margin: 0 0 14px; padding-left: 24px; }
        .doc-card li { margin-bottom: 6px; }
        .doc-card blockquote {
            margin: 14px 0;
            padding: 12px 16px;
            background: var(--primary-soft);
            border-left: 4px solid var(--primary);
            border-radius: 0 12px 12px 0;
            color: #134e4a;
        }
        .doc-card code {
            font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace;
            background: #f1f5f9;
            color: #0f766e;
            padding: 2px 6px;
            border-radius: 6px;
            font-size: 0.9em;
        }
        .doc-card pre {
            background: #0f172a;
            color: #e2e8f0;
            padding: 14px 16px;
            border-radius: 12px;
            overflow-x: auto;
            font-size: 13.5px;
            line-height: 1.5;
        }
        .doc-card pre code { background: transparent; color: inherit; padding: 0; }
        .doc-card table {
            width: 100%;
            border-collapse: collapse;
            margin: 14px 0 18px;
            font-size: 14.5px;
        }
        .doc-card th, .doc-card td {
            border: 1px solid var(--border);
            padding: 9px 12px;
            text-align: left;
        }
        .doc-card th { background: var(--primary-soft); color: #0f172a; }
        .doc-card hr { border: 0; border-top: 1px solid var(--border); margin: 22px 0; }
        .doc-card a { color: var(--primary); font-weight: 600; }

        .raw-panel {
            display: none;
            margin-top: 16px;
            background: #0f172a;
            color: #e2e8f0;
            border-radius: 16px;
            padding: 18px;
            font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace;
            font-size: 13px;
            line-height: 1.5;
            white-space: pre-wrap;
            overflow-x: auto;
        }
        .raw-panel.open { display: block; }

        @media print {
            body { background: #fff; padding: 0; }
            .topbar, .raw-panel { display: none !important; }
            .doc-card { box-shadow: none; border: none; padding: 0; }
        }
    </style>
</head>
<body>
    <div class="container">
        <nav class="topbar">
            <div class="actions">
                <a href="{{ route('vault.index') }}" class="btn btn-primary">🔐 Zum Tresor</a>
                <a href="{{ route('password.index') }}" class="btn">🎲 Passwort-Helfer</a>
            </div>
            <div class="actions">
                <button type="button" class="btn" onclick="toggleRawView()">📄 Raw Markdown anzeigen</button>
                <a href="{{ route('guide.raw') }}" class="btn" download="BENUTZERANLEITUNG.md">⬇️ .md herunterladen</a>
                <button type="button" class="btn" onclick="window.print()">🖨️ Drucken</button>
            </div>
        </nav>

        <pre id="raw-markdown-panel" class="raw-panel">{{ $rawMarkdown }}</pre>

        <article id="rendered-doc" class="doc-card">
            {!! $renderedHtml !!}
        </article>
    </div>

    <script>
        function toggleRawView() {
            const raw = document.getElementById('raw-markdown-panel');
            const doc = document.getElementById('rendered-doc');
            const showRaw = !raw.classList.contains('open');
            raw.classList.toggle('open', showRaw);
            doc.style.display = showRaw ? 'none' : 'block';
        }
    </script>
</body>
</html>
