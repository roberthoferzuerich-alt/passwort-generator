<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#0f766e">
    <title>ℹ️ Über mich – Passwort-Tresor</title>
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
            padding: 24px 14px 48px;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Arial, sans-serif;
            background: linear-gradient(160deg, #eef6f5 0%, #f8fafc 100%);
            color: var(--text);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .wrap { width: 100%; max-width: 560px; }
        .card {
            background: var(--card);
            border-radius: 24px;
            padding: 32px 26px;
            box-shadow: 0 14px 36px rgba(15, 23, 42, 0.08);
            border: 1px solid var(--border);
            text-align: center;
        }
        .badge {
            display: inline-block;
            background: #e6fffa;
            color: var(--primary);
            border: 1px solid #99f6e4;
            border-radius: 999px;
            padding: 5px 14px;
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 18px;
        }
        .avatar {
            width: 136px;
            height: 136px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid #99f6e4;
            box-shadow: 0 10px 24px rgba(15, 118, 110, 0.18);
            margin: 0 auto 18px;
            display: block;
        }
        .label-small {
            font-size: 13px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: var(--muted);
            margin: 0 0 4px;
        }
        h1 {
            margin: 0 0 6px;
            font-size: 28px;
            font-weight: 800;
            color: #0f172a;
        }
        .city {
            font-size: 16px;
            font-weight: 600;
            color: var(--primary);
            margin: 0 0 12px;
        }
        .contact-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: #f8fafc;
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 9px 16px;
            color: #0f172a;
            text-decoration: none;
            font-weight: 600;
            font-size: 15px;
            margin: 4px;
            transition: all 0.15s;
        }
        .contact-link:hover {
            border-color: var(--primary);
            background: var(--primary-soft);
            color: var(--primary);
        }
        .divider {
            height: 1px;
            background: var(--border);
            margin: 26px 0 22px;
        }
        .copilot-box {
            background: var(--primary-soft);
            border: 1px solid #99f6e4;
            border-radius: 18px;
            padding: 18px 20px;
            text-align: left;
        }
        .copilot-title {
            font-size: 17px;
            font-weight: 800;
            color: var(--primary);
            margin: 0 0 6px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .copilot-text {
            margin: 0;
            font-size: 14.5px;
            color: #334155;
            line-height: 1.55;
        }
        .actions {
            display: flex;
            gap: 10px;
            justify-content: center;
            flex-wrap: wrap;
            margin-top: 24px;
        }
        .btn {
            text-decoration: none;
            padding: 12px 18px;
            border-radius: 14px;
            font-size: 15px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
        .btn-primary {
            background: var(--primary);
            color: #fff;
            box-shadow: 0 6px 16px rgba(15, 118, 110, 0.22);
        }
        .btn-primary:hover { background: var(--primary-hover); }
        .btn-secondary {
            background: #f8fafc;
            color: #0f172a;
            border: 1.5px solid #cbd5e1;
        }
        .btn-secondary:hover { background: #f1f5f9; }
    </style>
</head>
<body>
    <div class="wrap">
        <div class="card">
            <span class="badge">🔐 Passwort-Tresor &amp; Helfer · Heimnetz</span>

            @if(file_exists(public_path('images/robert.jpg')))
                <img src="/images/robert.jpg" alt="Robert Hofer" class="avatar">
            @endif

            <p class="label-small">Erstellt von</p>
            <h1>Robert Hofer</h1>
            <p class="city">Zürich 🇨🇭</p>

            <div>
                <a href="mailto:robert.hofer.zuerich@bluewin.ch" class="contact-link">
                    ✉️ robert.hofer.zuerich@bluewin.ch
                </a>
                <a href="https://roberthoferzuerich-alt.github.io/portfolio/" target="_blank" rel="noopener noreferrer" class="contact-link">
                    🌐 Portfolio ansehen
                </a>
            </div>

            <div class="divider"></div>

            <div class="copilot-box">
                <p class="label-small" style="color: var(--primary);">Mit Unterstützung von</p>
                <div class="copilot-title">🚗 Antigravity (Dein KI-Beifahrer)</div>
                <p class="copilot-text">
                    Co-Pilot &amp; Sparringspartner für Architektur, AES-256-Verschlüsselung,
                    lokale Heimnetz-REST-API, JSON-Backup und eine alltagstaugliche Oberfläche
                    für die ganze Familie.
                </p>
            </div>

            <div class="actions">
                <a href="{{ route('vault.index') }}" class="btn btn-primary">🔐 Zu meinen Zugängen</a>
                <a href="{{ route('password.index') }}" class="btn btn-secondary">🎲 Zum Passwort-Helfer</a>
            </div>
        </div>
    </div>
</body>
</html>
