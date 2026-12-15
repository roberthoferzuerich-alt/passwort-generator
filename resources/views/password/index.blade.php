<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#0f766e">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-title" content="Passwörter">
    <title>🔐 Passwort-Helfer (Heimnetz)</title>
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
            --success: #15803d;
            --success-bg: #dcfce7;
            --num-color: #1d4ed8;
            --sym-color: #047857;
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            padding: 20px 14px 40px;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            background: linear-gradient(160deg, #eef6f5 0%, #f8fafc 100%);
            color: var(--text);
            min-height: 100vh;
        }

        .container {
            max-width: 680px;
            margin: 0 auto;
        }

        .header {
            text-align: center;
            margin-bottom: 22px;
        }

        .lan-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: #e6fffa;
            color: var(--primary);
            border: 1px solid #99f6e4;
            border-radius: 999px;
            padding: 5px 14px;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 10px;
        }

        h1 {
            margin: 0 0 6px;
            font-size: 28px;
            font-weight: 800;
            color: #0f172a;
        }

        .subtitle {
            margin: 0;
            font-size: 16px;
            color: var(--muted);
            line-height: 1.45;
        }

        .card {
            background: var(--card);
            border-radius: 22px;
            padding: 22px;
            box-shadow: 0 12px 32px rgba(15, 23, 42, 0.07);
            border: 1px solid var(--border);
            margin-bottom: 18px;
        }

        .section-label {
            font-size: 14px;
            font-weight: 700;
            color: var(--muted);
            text-transform: uppercase;
            letter-spacing: 0.04em;
            margin: 0 0 12px;
        }

        /* 3 große Schnellwahl-Karten */
        .presets {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 10px;
            margin-bottom: 22px;
        }

        @media (max-width: 600px) {
            .presets {
                grid-template-columns: 1fr;
            }
        }

        .preset-btn {
            text-align: left;
            background: #f8fafc;
            border: 2px solid var(--border);
            border-radius: 16px;
            padding: 14px;
            cursor: pointer;
            transition: all 0.18s ease;
            font-family: inherit;
        }

        .preset-btn:hover {
            border-color: #5eead4;
            background: #f0fdfa;
        }

        .preset-btn.active {
            border-color: var(--primary);
            background: var(--primary-soft);
            box-shadow: 0 4px 14px rgba(15, 118, 110, 0.14);
        }

        .preset-title {
            font-size: 16px;
            font-weight: 800;
            color: #0f172a;
            margin-bottom: 4px;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .preset-desc {
            font-size: 13px;
            color: var(--muted);
            line-height: 1.35;
        }

        /* Großes Passwort-Feld */
        .password-box {
            background: #f8fafc;
            border: 2px solid #cbd5e1;
            border-radius: 18px;
            padding: 22px 18px;
            text-align: center;
            margin-bottom: 14px;
            position: relative;
        }

        .password-display {
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, "Courier New", monospace;
            font-size: clamp(22px, 4.5vw, 32px);
            font-weight: 700;
            letter-spacing: 0.04em;
            word-break: break-all;
            line-height: 1.4;
            user-select: all;
            min-height: 44px;
        }

        .ch-letter { color: #0f172a; }
        .ch-number { color: var(--num-color); }
        .ch-symbol { color: var(--sym-color); }

        .legend-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 8px;
            margin-top: 14px;
            padding-top: 12px;
            border-top: 1px dashed #cbd5e1;
            font-size: 13px;
            color: var(--muted);
        }

        .strength-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: var(--success-bg);
            color: var(--success);
            font-weight: 700;
            padding: 4px 12px;
            border-radius: 999px;
            font-size: 13.5px;
        }

        .color-legend {
            display: inline-flex;
            gap: 10px;
            font-size: 12.5px;
        }

        /* Große Haupt-Buttons */
        .actions {
            display: grid;
            grid-template-columns: 1.4fr 1fr;
            gap: 12px;
            margin-bottom: 10px;
        }

        @media (max-width: 520px) {
            .actions {
                grid-template-columns: 1fr;
            }
        }

        .btn-primary {
            background: var(--primary);
            color: #ffffff;
            border: none;
            border-radius: 16px;
            padding: 16px 20px;
            font-size: 18px;
            font-weight: 800;
            cursor: pointer;
            transition: background 0.15s ease, transform 0.1s ease;
            box-shadow: 0 6px 16px rgba(15, 118, 110, 0.24);
        }

        .btn-primary:hover { background: var(--primary-hover); }
        .btn-primary:active { transform: scale(0.98); }

        .btn-secondary {
            background: #ffffff;
            color: #0f172a;
            border: 2px solid #cbd5e1;
            border-radius: 16px;
            padding: 16px 18px;
            font-size: 17px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.15s ease;
        }

        .btn-secondary:hover {
            background: #f1f5f9;
            border-color: #94a3b8;
        }

        .copy-toast {
            display: none;
            background: var(--success-bg);
            color: var(--success);
            border: 1px solid #86efac;
            border-radius: 14px;
            padding: 12px 16px;
            text-align: center;
            font-size: 15px;
            font-weight: 700;
            margin-top: 10px;
        }

        .copy-toast.show { display: block; }

        /* Einfache Anpassung */
        .slider-row {
            margin: 8px 0 18px;
        }

        .slider-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 16px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .slider-val {
            background: var(--primary-soft);
            color: var(--primary);
            padding: 3px 12px;
            border-radius: 999px;
            font-size: 15px;
        }

        input[type="range"] {
            width: 100%;
            height: 10px;
            accent-color: var(--primary);
            cursor: pointer;
        }

        .toggle-list {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .toggle-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            background: #f8fafc;
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 12px 16px;
            cursor: pointer;
        }

        .toggle-item strong {
            display: block;
            font-size: 15.5px;
            color: #0f172a;
        }

        .toggle-item small {
            display: block;
            font-size: 13px;
            color: var(--muted);
            margin-top: 2px;
        }

        .toggle-item input[type="checkbox"] {
            width: 24px;
            height: 24px;
            accent-color: var(--primary);
            cursor: pointer;
            flex-shrink: 0;
        }

        .privacy-note {
            text-align: center;
            font-size: 13.5px;
            color: var(--muted);
            margin: 10px 0 18px;
            line-height: 1.5;
        }

        /* Zugeklappter Technik-Bereich für Robert */
        details.dev-box {
            background: #ffffff;
            border: 1px solid var(--border);
            border-radius: 18px;
            padding: 14px 18px;
            font-size: 14px;
        }

        details.dev-box summary {
            cursor: pointer;
            font-weight: 700;
            color: var(--muted);
            list-style: none;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        details.dev-box pre {
            background: #0f172a;
            color: #e2e8f0;
            padding: 12px 14px;
            border-radius: 12px;
            overflow-x: auto;
            font-size: 12.5px;
            line-height: 1.45;
        }
    </style>
</head>
<body>
    <div class="container">
        <nav style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:10px;background:#fff;border:1px solid var(--border);border-radius:18px;padding:10px 14px;margin-bottom:18px;box-shadow:0 6px 18px rgba(15,23,42,0.05);">
            <div style="display:flex;gap:8px;flex-wrap:wrap;">
                <a href="{{ route('vault.index') }}" style="text-decoration:none;padding:9px 14px;border-radius:12px;font-size:15px;font-weight:700;color:var(--primary);background:var(--primary-soft);border:1px solid #99f6e4;">🔐 Meine Zugänge (Tresor)</a>
                <a href="{{ route('password.index') }}" style="text-decoration:none;padding:9px 14px;border-radius:12px;font-size:15px;font-weight:700;color:#fff;background:var(--primary);">🎲 Passwort-Helfer</a>
            </div>
            <div style="font-size:13.5px;font-weight:700;color:var(--muted);display:flex;align-items:center;gap:12px;">
                <a href="{{ route('guide') }}" style="color:var(--muted);text-decoration:none;">📖 Anleitung</a>
                <a href="{{ route('about') }}" style="color:var(--muted);text-decoration:none;">ℹ️ Über mich</a>
                @auth
                    <span>👤 {{ auth()->user()->name }}</span>
                @else
                    <a href="{{ route('login') }}" style="color:var(--primary);text-decoration:none;">🔓 Anmelden</a>
                @endauth
            </div>
        </nav>

        <header class="header">
            <div class="lan-badge">🏠 Sicher im eigenen Heimnetz · Keine Cloud</div>
            <h1>🔐 Passwort-Helfer</h1>
            <p class="subtitle">Wähle einfach eine Stufe aus und tippe auf <strong>Kopieren</strong>.</p>
        </header>

        <main class="card">
            <p class="section-label">1. Wofür brauchst du das Passwort?</p>
            <div class="presets">
                <button type="button" class="preset-btn active" data-preset="merkbar" onclick="selectPreset('merkbar')">
                    <div class="preset-title">🟢 Einfach &amp; Merkbar</div>
                    <div class="preset-desc">Deutsche Wörter mit Zahl – leicht abzutippen.</div>
                </button>
                <button type="button" class="preset-btn" data-preset="standard" onclick="selectPreset('standard')">
                    <div class="preset-title">🔵 Shops &amp; Konten</div>
                    <div class="preset-desc">16 Zeichen, gut lesbar ohne 0/O und 1/l.</div>
                </button>
                <button type="button" class="preset-btn" data-preset="bank" onclick="selectPreset('bank')">
                    <div class="preset-title">🟣 Bank &amp; E-Mail</div>
                    <div class="preset-desc">Extra stark (20 Zeichen mit Sonderzeichen).</div>
                </button>
            </div>

            <p class="section-label">2. Dein neues Passwort</p>
            <div class="password-box">
                <div id="password-display" class="password-display">{{ $initialPassword['value'] }}</div>
                <div class="legend-row">
                    <span id="strength-pill" class="strength-pill">{{ $initialPassword['strength_label'] }}</span>
                    <span class="color-legend">
                        <span><strong class="ch-letter">Aa</strong> Buchstaben</span>
                        <span><strong class="ch-number">28</strong> Zahlen</span>
                        <span><strong class="ch-symbol">!?</strong> Zeichen</span>
                    </span>
                </div>
            </div>

            <div class="actions">
                <button type="button" id="copy-btn" class="btn-primary" onclick="copyPassword()">
                    📋 Passwort kopieren
                </button>
                <button type="button" class="btn-secondary" onclick="generateNow()">
                    🔄 Neues Passwort
                </button>
            </div>

            <div id="copy-toast" class="copy-toast">
                ✅ Kopiert! Du kannst das Passwort jetzt einfach im Shop oder Formular einfügen.
            </div>
        </main>

        <section class="card">
            <p class="section-label">Feineinstellung (optional)</p>

            <div id="length-control" class="slider-row" style="display: none;">
                <div class="slider-header">
                    <span>Länge des Passworts</span>
                    <span id="length-value" class="slider-val">16 Zeichen</span>
                </div>
                <input type="range" id="length-slider" min="8" max="32" value="16" oninput="onSliderChange(this.value)">
            </div>

            <div id="words-control" class="slider-row">
                <div class="slider-header">
                    <span>Anzahl Wörter</span>
                    <span id="words-value" class="slider-val">3 Wörter</span>
                </div>
                <input type="range" id="words-slider" min="2" max="5" value="3" oninput="onWordsChange(this.value)">
            </div>

            <div class="toggle-list">
                <label class="toggle-item">
                    <span>
                        <strong>Zahlen einfügen (2–9)</strong>
                        <small>Macht das Passwort deutlich sicherer</small>
                    </span>
                    <input type="checkbox" id="opt-numbers" checked onchange="generateNow()">
                </label>

                <label class="toggle-item">
                    <span>
                        <strong>Sonderzeichen einfügen (! ? #)</strong>
                        <small>Viele Online-Shops verlangen mindestens ein Sonderzeichen</small>
                    </span>
                    <input type="checkbox" id="opt-symbols" checked onchange="generateNow()">
                </label>

                <label class="toggle-item" id="ambiguous-row" style="display: none;">
                    <span>
                        <strong>Verwechselbare Zeichen weglassen</strong>
                        <small>Kein 0/O und kein 1/l/I – viel leichter ablesbar</small>
                    </span>
                    <input type="checkbox" id="opt-ambiguous" checked onchange="generateNow()">
                </label>
            </div>
        </section>

        <p class="privacy-note">
            🔒 <strong>Datenschutz-Versprechen:</strong> Kein Passwort wird hier gespeichert oder verschickt.<br>
            Alles bleibt sicher in deinem eigenen WLAN.
        </p>

        <details class="dev-box">
            <summary>
                <span>⚙️ Für Robert &amp; Technik (REST-API im Heimnetz)</span>
                <span>▾</span>
            </summary>
            <div style="margin-top: 12px;">
                <p style="margin: 0 0 8px; color: var(--muted);">
                    Lokaler API-Endpunkt (nur für private LAN-IPs, aktuelle Client-IP: <code>{{ $clientIp }}</code>):
                </p>
                <pre id="api-example">curl "{{ $baseUrl }}/api/v1/password?preset=merkbar"</pre>
                <p style="margin: 10px 0 6px; font-weight: 700;">Letzte JSON-Antwort:</p>
                <pre id="api-json-preview">{}</pre>
            </div>
        </details>
    </div>

    <script>
        let currentPreset = 'merkbar';
        let currentMode = 'passphrase';
        let currentPassword = @json($initialPassword['value']);

        function renderColoredPassword(pw) {
            const el = document.getElementById('password-display');
            el.innerHTML = '';
            for (const ch of pw) {
                const span = document.createElement('span');
                if (/[0-9]/.test(ch)) {
                    span.className = 'ch-number';
                } else if (/[A-Za-z]/.test(ch)) {
                    span.className = 'ch-letter';
                } else {
                    span.className = 'ch-symbol';
                }
                span.textContent = ch;
                el.appendChild(span);
            }
        }

        function updateControlsVisibility() {
            const isPhrase = currentMode === 'passphrase';
            document.getElementById('words-control').style.display = isPhrase ? 'block' : 'none';
            document.getElementById('length-control').style.display = isPhrase ? 'none' : 'block';
            document.getElementById('ambiguous-row').style.display = isPhrase ? 'none' : 'flex';
        }

        function selectPreset(preset) {
            currentPreset = preset;
            document.querySelectorAll('.preset-btn').forEach(btn => {
                btn.classList.toggle('active', btn.dataset.preset === preset);
            });

            if (preset === 'merkbar') {
                currentMode = 'passphrase';
                document.getElementById('words-slider').value = 3;
                document.getElementById('words-value').textContent = '3 Wörter';
                document.getElementById('opt-numbers').checked = true;
                document.getElementById('opt-symbols').checked = true;
            } else if (preset === 'standard') {
                currentMode = 'random';
                document.getElementById('length-slider').value = 16;
                document.getElementById('length-value').textContent = '16 Zeichen';
                document.getElementById('opt-numbers').checked = true;
                document.getElementById('opt-symbols').checked = false;
                document.getElementById('opt-ambiguous').checked = true;
            } else if (preset === 'bank') {
                currentMode = 'random';
                document.getElementById('length-slider').value = 20;
                document.getElementById('length-value').textContent = '20 Zeichen';
                document.getElementById('opt-numbers').checked = true;
                document.getElementById('opt-symbols').checked = true;
                document.getElementById('opt-ambiguous').checked = true;
            }

            updateControlsVisibility();
            generateNow();
        }

        function onSliderChange(val) {
            document.getElementById('length-value').textContent = `${val} Zeichen`;
            generateNow();
        }

        function onWordsChange(val) {
            document.getElementById('words-value').textContent = `${val} Wörter`;
            generateNow();
        }

        async function generateNow() {
            const params = new URLSearchParams({
                mode: currentMode,
                length: document.getElementById('length-slider').value,
                words: document.getElementById('words-slider').value,
                upper: '1',
                lower: '1',
                numbers: document.getElementById('opt-numbers').checked ? '1' : '0',
                symbols: document.getElementById('opt-symbols').checked ? '1' : '0',
                exclude_ambiguous: document.getElementById('opt-ambiguous').checked ? '1' : '0',
                count: '1'
            });

            const url = `/api/v1/password?${params.toString()}`;
            document.getElementById('api-example').textContent = `curl "${window.location.origin}${url}"`;

            try {
                const res = await fetch(url, { headers: { 'Accept': 'application/json' } });
                if (!res.ok) return;
                const data = await res.json();
                if (data.passwords && data.passwords.length > 0) {
                    const item = data.passwords[0];
                    currentPassword = item.value;
                    renderColoredPassword(item.value);
                    document.getElementById('strength-pill').textContent = item.strength_label;
                    document.getElementById('api-json-preview').textContent = JSON.stringify(data, null, 2);
                }
            } catch (e) {
                console.error(e);
            }
        }

        async function copyPassword() {
            try {
                if (navigator.clipboard && window.isSecureContext) {
                    await navigator.clipboard.writeText(currentPassword);
                } else {
                    const ta = document.createElement('textarea');
                    ta.value = currentPassword;
                    ta.style.position = 'fixed';
                    ta.style.opacity = '0';
                    document.body.appendChild(ta);
                    ta.select();
                    document.execCommand('copy');
                    ta.remove();
                }

                const toast = document.getElementById('copy-toast');
                const btn = document.getElementById('copy-btn');
                toast.classList.add('show');
                btn.textContent = '✅ Kopiert!';
                setTimeout(() => {
                    btn.textContent = '📋 Passwort kopieren';
                }, 2200);
                setTimeout(() => {
                    toast.classList.remove('show');
                }, 4500);
            } catch (e) {
                alert('Bitte das Passwort direkt markieren und kopieren.');
            }
        }

        // Initial farbig rendern
        renderColoredPassword(currentPassword);
        updateControlsVisibility();
    </script>
</body>
</html>
