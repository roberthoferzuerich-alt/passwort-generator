<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#0f766e">
    <title>🔐 Anmelden – Passwort-Tresor</title>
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
            padding: 24px 14px;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Arial, sans-serif;
            background: linear-gradient(160deg, #eef6f5 0%, #f8fafc 100%);
            color: var(--text);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .wrap { width: 100%; max-width: 440px; }
        .card {
            background: var(--card);
            border-radius: 22px;
            padding: 28px 24px;
            box-shadow: 0 14px 36px rgba(15, 23, 42, 0.08);
            border: 1px solid var(--border);
        }
        .badge {
            display: inline-block;
            background: #e6fffa;
            color: var(--primary);
            border: 1px solid #99f6e4;
            border-radius: 999px;
            padding: 4px 12px;
            font-size: 12.5px;
            font-weight: 700;
            margin-bottom: 10px;
        }
        h1 { margin: 0 0 6px; font-size: 26px; color: #0f172a; }
        p.sub { margin: 0 0 20px; color: var(--muted); font-size: 15px; line-height: 1.45; }
        .quick-users {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
            margin-bottom: 16px;
        }
        .user-chip {
            background: #f8fafc;
            border: 2px solid var(--border);
            border-radius: 999px;
            padding: 8px 16px;
            font-size: 15px;
            font-weight: 700;
            color: #0f172a;
            cursor: pointer;
            transition: all 0.15s;
        }
        .user-chip:hover, .user-chip.active {
            border-color: var(--primary);
            background: var(--primary-soft);
            color: var(--primary);
        }
        label {
            display: block;
            font-size: 14.5px;
            font-weight: 700;
            margin-bottom: 6px;
            color: #0f172a;
        }
        .field { margin-bottom: 16px; }
        .pw-wrap { position: relative; }
        input[type="text"], input[type="password"] {
            width: 100%;
            padding: 13px 14px;
            font-size: 16px;
            border-radius: 14px;
            border: 2px solid #cbd5e1;
            outline: none;
            font-family: inherit;
        }
        input:focus { border-color: var(--primary); }
        .eye-btn {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            background: transparent;
            border: none;
            font-size: 20px;
            cursor: pointer;
            padding: 4px 6px;
        }
        .btn {
            width: 100%;
            background: var(--primary);
            color: #fff;
            border: none;
            border-radius: 16px;
            padding: 15px;
            font-size: 17px;
            font-weight: 800;
            cursor: pointer;
            box-shadow: 0 6px 16px rgba(15, 118, 110, 0.24);
        }
        .btn:hover { background: var(--primary-hover); }
        .error {
            background: #fef2f2;
            color: #b91c1c;
            border: 1px solid #fecaca;
            border-radius: 12px;
            padding: 10px 14px;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 16px;
        }
        .status {
            background: #dcfce7;
            color: #15803d;
            border: 1px solid #86efac;
            border-radius: 12px;
            padding: 10px 14px;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 16px;
        }
        .back-link {
            display: block;
            text-align: center;
            margin-top: 16px;
            color: var(--primary);
            font-weight: 700;
            text-decoration: none;
            font-size: 15px;
        }
    </style>
</head>
<body>
    <div class="wrap">
        <div class="card">
            <div style="text-align:center;">
                <span class="badge">🏠 Nur im eigenen Heimnetz</span>
                <h1>🔐 Passwort-Tresor</h1>
                <p class="sub">Wähle deinen Namen und gib dein Tresor-Passwort ein.</p>
            </div>

            @if(session('status'))
                <div class="status">{{ session('status') }}</div>
            @endif

            @if($errors->any())
                <div class="error">{{ $errors->first() }}</div>
            @endif

            @if(!empty($userNames))
                <div class="quick-users">
                    @foreach($userNames as $uName)
                        <button type="button" class="user-chip" onclick="pickUser('{{ $uName }}', this)">
                            👤 {{ $uName }}
                        </button>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('login.submit') }}">
                @csrf
                <div class="field">
                    <label for="login">Dein Name oder E-Mail</label>
                    <input type="text" id="login" name="login" value="{{ old('login') }}" placeholder="z. B. Annemarie oder Robert" required autocomplete="username">
                </div>

                <div class="field">
                    <label for="password">Dein Tresor-Passwort</label>
                    <div class="pw-wrap">
                        <input type="password" id="password" name="password" placeholder="Passwort eingeben..." required autocomplete="current-password" style="padding-right: 46px;">
                        <button type="button" class="eye-btn" onclick="toggleLoginPw()" title="Passwort anzeigen">👁️</button>
                    </div>
                </div>

                <button type="submit" class="btn">🔓 Tresor öffnen</button>
            </form>

            <a href="{{ route('password.index') }}" class="back-link">🎲 Zum Passwort-Helfer (ohne Anmeldung)</a>
        </div>
    </div>

    <script>
        function pickUser(name, btn) {
            document.getElementById('login').value = name;
            document.querySelectorAll('.user-chip').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            document.getElementById('password').focus();
        }
        function toggleLoginPw() {
            const inp = document.getElementById('password');
            inp.type = inp.type === 'password' ? 'text' : 'password';
        }
    </script>
</body>
</html>
