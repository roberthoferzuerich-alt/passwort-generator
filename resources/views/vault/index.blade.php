<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#0f766e">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-title" content="Passwort-Tresor">
    <title>🔐 Meine Zugänge – Passwort-Tresor</title>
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
            --warn-bg: #fef3c7;
            --warn-text: #92400e;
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
        .container { max-width: 820px; margin: 0 auto; }

        /* Top Navigation */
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
        .nav-tabs { display: flex; gap: 8px; flex-wrap: wrap; }
        .nav-tab {
            text-decoration: none;
            padding: 9px 14px;
            border-radius: 12px;
            font-size: 15px;
            font-weight: 700;
            color: var(--muted);
            background: #f8fafc;
            border: 1px solid transparent;
        }
        .nav-tab.active {
            background: var(--primary);
            color: #fff;
        }
        .user-bar {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 14px;
            font-weight: 700;
            color: #0f172a;
        }
        .logout-btn {
            background: #f1f5f9;
            color: #334155;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            padding: 7px 12px;
            font-size: 13.5px;
            font-weight: 700;
            cursor: pointer;
        }
        .menu-wrap { position: relative; }
        .menu-btn {
            background: #f8fafc;
            color: #0f172a;
            border: 1.5px solid #cbd5e1;
            border-radius: 12px;
            padding: 8px 13px;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
        .menu-btn:hover { background: var(--primary-soft); border-color: var(--primary); color: var(--primary); }
        .menu-dropdown {
            display: none;
            position: absolute;
            right: 0;
            top: calc(100% + 8px);
            min-width: 265px;
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 16px;
            box-shadow: 0 16px 36px rgba(15, 23, 42, 0.14);
            padding: 8px;
            z-index: 90;
        }
        .menu-dropdown.open { display: block; }
        .menu-item {
            display: flex;
            align-items: center;
            gap: 10px;
            width: 100%;
            text-align: left;
            background: transparent;
            border: none;
            border-radius: 10px;
            padding: 10px 12px;
            font-size: 14.5px;
            font-weight: 700;
            color: #0f172a;
            text-decoration: none;
            cursor: pointer;
            font-family: inherit;
        }
        .menu-item:hover { background: var(--primary-soft); color: var(--primary); }
        .menu-item.danger { color: #b91c1c; }
        .menu-item.danger:hover { background: #fef2f2; color: #b91c1c; }
        .menu-sep { height: 1px; background: var(--border); margin: 6px 4px; }

        .status-banner {
            background: var(--success-bg);
            color: var(--success);
            border: 1px solid #86efac;
            border-radius: 14px;
            padding: 12px 16px;
            font-size: 15px;
            font-weight: 700;
            margin-bottom: 16px;
        }
        .due-banner {
            background: var(--warn-bg);
            color: var(--warn-text);
            border: 1px solid #fcd34d;
            border-radius: 14px;
            padding: 12px 16px;
            font-size: 14.5px;
            font-weight: 700;
            margin-bottom: 16px;
        }
        .error-banner {
            background: #fef2f2;
            color: #b91c1c;
            border: 1px solid #fecaca;
            border-radius: 14px;
            padding: 12px 16px;
            font-size: 14.5px;
            font-weight: 700;
            margin-bottom: 16px;
        }

        /* Header Action + Suche */
        .toolbar {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-bottom: 14px;
        }
        .search-input {
            flex: 1;
            min-width: 220px;
            padding: 13px 16px;
            font-size: 16px;
            border-radius: 16px;
            border: 2px solid #cbd5e1;
            background: #fff;
            outline: none;
        }
        .search-input:focus { border-color: var(--primary); }
        .btn-add {
            background: var(--primary);
            color: #fff;
            border: none;
            border-radius: 16px;
            padding: 13px 20px;
            font-size: 16px;
            font-weight: 800;
            cursor: pointer;
            box-shadow: 0 6px 16px rgba(15, 118, 110, 0.22);
        }
        .btn-add:hover { background: var(--primary-hover); }

        /* Kategorie-Chips */
        .chips {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
            margin-bottom: 18px;
        }
        .chip {
            background: #fff;
            border: 1.5px solid var(--border);
            border-radius: 999px;
            padding: 7px 14px;
            font-size: 14px;
            font-weight: 700;
            color: #334155;
            cursor: pointer;
        }
        .chip.active {
            background: var(--primary);
            color: #fff;
            border-color: var(--primary);
        }

        /* Eintrags-Karten */
        .grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 14px;
        }
        .entry-card {
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 20px;
            padding: 18px;
            box-shadow: 0 8px 22px rgba(15, 23, 42, 0.05);
        }
        .entry-card.due {
            border-color: #f59e0b;
            box-shadow: 0 8px 22px rgba(245, 158, 11, 0.12);
        }
        .entry-head {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 10px;
            margin-bottom: 12px;
        }
        .entry-title {
            font-size: 19px;
            font-weight: 800;
            color: #0f172a;
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
        }
        .pill {
            font-size: 12px;
            font-weight: 700;
            padding: 3px 9px;
            border-radius: 999px;
            background: #f1f5f9;
            color: #475569;
        }
        .pill-shared { background: #e0f2fe; color: #0369a1; }
        .pill-due { background: #fef3c7; color: #92400e; }

        .entry-rows {
            display: flex;
            flex-direction: column;
            gap: 9px;
        }
        .info-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 9px 12px;
            flex-wrap: wrap;
        }
        .info-label {
            font-size: 12.5px;
            font-weight: 700;
            color: var(--muted);
            min-width: 90px;
        }
        .info-val {
            flex: 1;
            font-size: 15.5px;
            font-weight: 700;
            color: #0f172a;
            word-break: break-all;
            font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace;
        }
        .info-val.normal-font {
            font-family: inherit;
        }
        .mini-btn {
            background: #fff;
            border: 1.5px solid #cbd5e1;
            border-radius: 10px;
            padding: 6px 11px;
            font-size: 13.5px;
            font-weight: 700;
            color: #0f172a;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }
        .mini-btn:hover { background: #f0fdfa; border-color: var(--primary); color: var(--primary); }
        .mini-btn-primary {
            background: var(--primary);
            border-color: var(--primary);
            color: #fff;
        }
        .mini-btn-primary:hover { background: var(--primary-hover); color: #fff; }
        .mini-btn-danger:hover { background: #fef2f2; border-color: #ef4444; color: #b91c1c; }

        .entry-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 8px;
            margin-top: 12px;
            padding-top: 10px;
            border-top: 1px dashed #e2e8f0;
            font-size: 13px;
            color: var(--muted);
        }

        .empty-state {
            text-align: center;
            background: #fff;
            border: 2px dashed #cbd5e1;
            border-radius: 20px;
            padding: 36px 20px;
            color: var(--muted);
        }

        /* Modal */
        .modal-backdrop {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.55);
            z-index: 100;
            align-items: center;
            justify-content: center;
            padding: 14px;
            overflow-y: auto;
        }
        .modal-backdrop.open { display: flex; }
        .modal {
            background: #fff;
            border-radius: 22px;
            width: 100%;
            max-width: 540px;
            padding: 24px;
            box-shadow: 0 20px 50px rgba(15, 23, 42, 0.25);
            max-height: 92vh;
            overflow-y: auto;
        }
        .modal h2 { margin: 0 0 16px; font-size: 22px; }
        .field { margin-bottom: 14px; }
        .field label { display: block; font-size: 14px; font-weight: 700; margin-bottom: 5px; }
        .field input[type="text"], .field input[type="url"], .field select, .field textarea {
            width: 100%;
            padding: 11px 13px;
            font-size: 15.5px;
            border: 2px solid #cbd5e1;
            border-radius: 12px;
            font-family: inherit;
            outline: none;
        }
        .field input:focus, .field select:focus, .field textarea:focus { border-color: var(--primary); }
        .gen-bar {
            display: flex;
            gap: 6px;
            flex-wrap: wrap;
            margin-bottom: 6px;
        }
        .gen-chip {
            background: var(--primary-soft);
            border: 1.5px solid #99f6e4;
            color: var(--primary);
            border-radius: 10px;
            padding: 5px 10px;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
        }
        .gen-chip:hover { background: var(--primary); color: #fff; }

        .check-row {
            display: flex;
            align-items: center;
            gap: 10px;
            background: #f8fafc;
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 10px 12px;
            margin-bottom: 10px;
            cursor: pointer;
            font-size: 14.5px;
            font-weight: 600;
        }
        .check-row input { width: 20px; height: 20px; accent-color: var(--primary); }

        .modal-actions {
            display: flex;
            gap: 10px;
            justify-content: flex-end;
            margin-top: 18px;
        }

        .toast-floating {
            position: fixed;
            bottom: 22px;
            left: 50%;
            transform: translateX(-50%);
            background: #0f766e;
            color: #fff;
            padding: 12px 22px;
            border-radius: 999px;
            font-size: 15px;
            font-weight: 700;
            box-shadow: 0 10px 25px rgba(15, 23, 42, 0.25);
            display: none;
            z-index: 200;
        }
        .toast-floating.show { display: block; }

        details.account-box {
            margin-top: 24px;
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 18px;
            padding: 14px 18px;
        }
        details.account-box summary {
            cursor: pointer;
            font-weight: 700;
            color: var(--muted);
        }
    </style>
</head>
<body>
    <div class="container">
        <nav class="topbar">
            <div class="nav-tabs">
                <a href="{{ route('vault.index') }}" class="nav-tab active">🔐 Meine Zugänge</a>
                <a href="{{ route('password.index') }}" class="nav-tab">🎲 Passwort-Helfer</a>
            </div>
            <div class="user-bar">
                <span>👤 {{ $user->name }}</span>
                <div class="menu-wrap">
                    <button type="button" class="menu-btn" id="vault-menu-btn" onclick="toggleVaultMenu(event)">
                        ☰ Menü ▾
                    </button>
                    <div id="vault-menu-dropdown" class="menu-dropdown">
                        <a href="{{ route('vault.backup.export') }}" class="menu-item" onclick="closeVaultMenu()">
                            <span>💾</span>
                            <span>Backup herunterladen (.json)</span>
                        </a>
                        <button type="button" class="menu-item" onclick="closeVaultMenu(); openBackupImportModal();">
                            <span>📂</span>
                            <span>Backup wiederherstellen (.json)</span>
                        </button>
                        <button type="button" class="menu-item" onclick="closeVaultMenu(); openAccountPasswordBox();">
                            <span>🔑</span>
                            <span>Anmelde-Passwort ändern</span>
                        </button>
                        <a href="{{ route('guide') }}" class="menu-item" onclick="closeVaultMenu()">
                            <span>📖</span>
                            <span>Benutzeranleitung</span>
                        </a>
                        <a href="{{ route('about') }}" class="menu-item" onclick="closeVaultMenu()">
                            <span>ℹ️</span>
                            <span>Über mich &amp; Info</span>
                        </a>
                        <div class="menu-sep"></div>
                        <form method="POST" action="{{ route('logout') }}" style="margin:0;">
                            @csrf
                            <button type="submit" class="menu-item danger">
                                <span>🚪</span>
                                <span>Abmelden</span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </nav>

        @if(session('status'))
            <div class="status-banner">{{ session('status') }}</div>
        @endif

        @if($errors->any())
            <div class="error-banner">{{ $errors->first() }}</div>
        @endif

        @if($dueCount > 0)
            <div class="due-banner">
                🔔 Erinnerung: {{ $dueCount }} {{ $dueCount === 1 ? 'Zugang möchte' : 'Zugänge möchten' }} mal wieder ein frisches Passwort (orange markiert).
            </div>
        @endif

        <div class="toolbar">
            <input type="text" id="vault-search" class="search-input" placeholder="🔍 Suchen (z. B. Galaxus, Migros, E-Mail...)" oninput="filterEntries()">
            <button type="button" class="btn-add" onclick="openEntryModal()">➕ Neuen Zugang speichern</button>
        </div>

        <div class="chips">
            <button type="button" class="chip active" data-cat="all" onclick="setCat('all', this)">Alle ({{ $entries->count() }})</button>
            <button type="button" class="chip" data-cat="favorites" onclick="setCat('favorites', this)">⭐ Favoriten</button>
            @foreach($categories as $key => $meta)
                <button type="button" class="chip" data-cat="{{ $key }}" onclick="setCat('{{ $key }}', this)">
                    {{ $meta['icon'] }} {{ $meta['label'] }}
                </button>
            @endforeach
        </div>

        @if($entries->isEmpty())
            <div class="empty-state">
                <div style="font-size: 42px; margin-bottom: 10px;">🔐</div>
                <h3 style="margin: 0 0 8px; color: #0f172a;">Noch keine Zugänge gespeichert</h3>
                <p style="margin: 0 0 18px;">Tippe oben auf <strong>„➕ Neuen Zugang speichern“</strong>, um z. B. Galaxus, Migros oder deine E-Mail sicher abzulegen.</p>
                <button type="button" class="btn-add" onclick="openEntryModal()">➕ Ersten Zugang anlegen</button>
            </div>
        @else
            <div class="grid" id="vault-grid">
                @foreach($entries as $entry)
                    @php
                        $cat = $categories[$entry->category] ?? ['label' => 'Sonstiges', 'icon' => '📁'];
                        $openUrl = $entry->normalizedUrl();
                        $daysOld = $entry->daysSincePasswordChange();
                        $isDue = $entry->isRotationDue();
                        $searchBlob = mb_strtolower($entry->title . ' ' . ($entry->url ?? '') . ' ' . ($entry->username ?? '') . ' ' . ($entry->notes ?? ''), 'UTF-8');
                    @endphp
                    <article class="entry-card {{ $isDue ? 'due' : '' }}"
                             data-cat="{{ $entry->category }}"
                             data-fav="{{ $entry->is_favorite ? '1' : '0' }}"
                             data-search="{{ $searchBlob }}">
                        <div class="entry-head">
                            <div class="entry-title">
                                <span>{{ $cat['icon'] }} {{ $entry->title }}</span>
                                @if($entry->is_shared)
                                    <span class="pill pill-shared">👨‍👩‍👧 Gemeinsam</span>
                                @else
                                    <span class="pill">🔒 Privat</span>
                                @endif
                                @if($isDue)
                                    <span class="pill pill-due">🔔 Wechsel empfohlen</span>
                                @endif
                            </div>
                            <form method="POST" action="{{ route('vault.favorite', $entry) }}" style="margin:0;">
                                @csrf
                                <button type="submit" class="mini-btn" title="Favorit umschalten">
                                    {{ $entry->is_favorite ? '⭐' : '☆' }}
                                </button>
                            </form>
                        </div>

                        <div class="entry-rows">
                            @if($openUrl)
                                <div class="info-row">
                                    <span class="info-label">Webseite</span>
                                    <span class="info-val normal-font">{{ $entry->url }}</span>
                                    <a href="{{ $openUrl }}" target="_blank" rel="noopener noreferrer" class="mini-btn mini-btn-primary">🌐 Öffnen</a>
                                </div>
                            @endif

                            @if($entry->username)
                                <div class="info-row">
                                    <span class="info-label">Benutzername</span>
                                    <span class="info-val">{{ $entry->username }}</span>
                                    <button type="button" class="mini-btn" onclick="copyText(@json($entry->username), 'Benutzername kopiert!')">📋 Kopieren</button>
                                </div>
                            @endif

                            <div class="info-row">
                                <span class="info-label">Passwort</span>
                                <span class="info-val" id="pw-val-{{ $entry->id }}" data-hidden="1" data-secret="{{ $entry->password }}">••••••••••••</span>
                                <div style="display:flex;gap:6px;">
                                    <button type="button" class="mini-btn" onclick="toggleReveal({{ $entry->id }}, this)">👁️ Zeigen</button>
                                    <button type="button" class="mini-btn mini-btn-primary" onclick="copyText(@json($entry->password), 'Passwort kopiert!')">📋 Kopieren</button>
                                </div>
                            </div>

                            @if($entry->notes)
                                <div class="info-row">
                                    <span class="info-label">Notiz</span>
                                    <span class="info-val normal-font">{{ $entry->notes }}</span>
                                </div>
                            @endif
                        </div>

                        <div class="entry-footer">
                            <span>
                                {{ $daysOld === 0 ? 'Heute aktualisiert' : "Passwort vor {$daysOld} Tagen geändert" }}
                                @if($entry->reminder_days)
                                    · Erinnerung alle {{ $entry->reminder_days }} Tage
                                @endif
                            </span>
                            <div style="display:flex;gap:8px;">
                                @php
                                    $editPayload = [
                                        'id' => $entry->id,
                                        'title' => $entry->title,
                                        'url' => $entry->url ?? '',
                                        'username' => $entry->username ?? '',
                                        'password' => $entry->password,
                                        'notes' => $entry->notes ?? '',
                                        'category' => $entry->category,
                                        'is_shared' => $entry->is_shared,
                                        'is_favorite' => $entry->is_favorite,
                                        'reminder_days' => $entry->reminder_days ?? '',
                                    ];
                                @endphp
                                <button type="button" class="mini-btn" onclick='openEditModal(@json($editPayload))'>✏️ Bearbeiten</button>
                                <form method="POST" action="{{ route('vault.destroy', $entry) }}" style="margin:0;" onsubmit="return confirm('Zugang „{{ addslashes($entry->title) }}“ wirklich löschen?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="mini-btn mini-btn-danger">🗑️ Löschen</button>
                                </form>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif

        <details id="account-password-box" class="account-box">
            <summary>🔑 Eigenes Anmelde-Passwort für den Tresor ändern</summary>
            <form method="POST" action="{{ route('account.password') }}" style="margin-top: 14px; max-width: 420px;">
                @csrf
                <div class="field">
                    <label for="current_password">Aktuelles Passwort</label>
                    <input type="text" id="current_password" name="current_password" required>
                </div>
                <div class="field">
                    <label for="new_password">Neues Passwort (mind. 8 Zeichen)</label>
                    <input type="text" id="new_password" name="new_password" required minlength="8">
                </div>
                <div class="field">
                    <label for="new_password_confirmation">Neues Passwort wiederholen</label>
                    <input type="text" id="new_password_confirmation" name="new_password_confirmation" required minlength="8">
                </div>
                <button type="submit" class="btn-add" style="padding: 11px 18px; font-size: 15px;">💾 Neues Anmelde-Passwort speichern</button>
            </form>
        </details>
    </div>

    <!-- Modal: Zugang anlegen / bearbeiten -->
    <div id="entry-modal" class="modal-backdrop" onclick="if(event.target===this) closeEntryModal()">
        <div class="modal">
            <h2 id="modal-heading">➕ Neuen Zugang speichern</h2>
            <form id="entry-form" method="POST" action="{{ route('vault.store') }}">
                @csrf
                <input type="hidden" name="_method" id="form-method" value="POST">

                <div class="field">
                    <label for="f-title">Name der Webseite / Firma *</label>
                    <input type="text" id="f-title" name="title" placeholder="z. B. Galaxus, Migros, Bluewin..." required>
                </div>

                <div class="field">
                    <label for="f-url">Internet-Adresse (Link)</label>
                    <input type="text" id="f-url" name="url" placeholder="z. B. www.galaxus.ch">
                </div>

                <div class="field">
                    <label for="f-username">Benutzername oder E-Mail</label>
                    <input type="text" id="f-username" name="username" placeholder="z. B. name@beispiel.ch">
                </div>

                <div class="field">
                    <label for="f-password">Passwort *</label>
                    <div class="gen-bar">
                        <button type="button" class="gen-chip" onclick="fillGeneratedPassword('merkbar')">🟢 Merkbar erzeugen</button>
                        <button type="button" class="gen-chip" onclick="fillGeneratedPassword('standard')">🔵 Sicher (16)</button>
                        <button type="button" class="gen-chip" onclick="fillGeneratedPassword('bank')">🟣 Extra Stark (20)</button>
                    </div>
                    <input type="text" id="f-password" name="password" placeholder="Passwort eingeben oder oben erzeugen..." required>
                </div>

                <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
                    <div class="field">
                        <label for="f-category">Kategorie</label>
                        <select id="f-category" name="category">
                            @foreach($categories as $key => $meta)
                                <option value="{{ $key }}">{{ $meta['icon'] }} {{ $meta['label'] }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="field">
                        <label for="f-reminder">Wechsel-Erinnerung</label>
                        <select id="f-reminder" name="reminder_days">
                            <option value="">Keine Erinnerung</option>
                            <option value="14">Alle 14 Tage</option>
                            <option value="30">Alle 30 Tage</option>
                            <option value="90">Alle 90 Tage</option>
                            <option value="180">Alle 180 Tage</option>
                        </select>
                    </div>
                </div>

                <div class="field">
                    <label for="f-notes">Notizen (z. B. Kundennummer, geheim &amp; verschlüsselt)</label>
                    <textarea id="f-notes" name="notes" rows="2" placeholder="Optional..."></textarea>
                </div>

                <label class="check-row">
                    <input type="checkbox" id="f-shared" name="is_shared" value="1">
                    <span>👨‍👩‍👧 Gemeinsam nutzen (für Robert &amp; Annemarie sichtbar)</span>
                </label>

                <label class="check-row">
                    <input type="checkbox" id="f-favorite" name="is_favorite" value="1">
                    <span>⭐ Als Favorit ganz oben anzeigen</span>
                </label>

                <div class="modal-actions">
                    <button type="button" class="mini-btn" onclick="closeEntryModal()">Abbrechen</button>
                    <button type="submit" class="btn-add" style="padding: 12px 22px;">💾 Speichern</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal: JSON-Backup wiederherstellen -->
    <div id="backup-import-modal" class="modal-backdrop" onclick="if(event.target===this) closeBackupImportModal()">
        <div class="modal" style="max-width: 480px;">
            <h2>📂 Backup wiederherstellen (.json)</h2>
            <p style="margin: 0 0 14px; color: var(--muted); font-size: 14.5px; line-height: 1.5;">
                Wähle eine zuvor auf deiner externen Festplatte gesicherte <strong>.json</strong>-Backup-Datei aus. Bestehende Zugänge mit gleichem Namen &amp; Benutzernamen werden aktualisiert (keine Duplikate), und alle Passwörter werden wieder AES-256-verschlüsselt gespeichert.
            </p>
            <form method="POST" action="{{ route('vault.backup.import') }}" enctype="multipart/form-data">
                @csrf
                <div class="field">
                    <label for="backup_file">Backup-Datei (.json) auswählen *</label>
                    <input type="file" id="backup_file" name="backup_file" accept=".json,application/json" required style="width:100%;padding:10px;border:2px dashed #cbd5e1;border-radius:12px;background:#f8fafc;">
                </div>
                <div class="modal-actions">
                    <button type="button" class="mini-btn" onclick="closeBackupImportModal()">Abbrechen</button>
                    <button type="submit" class="btn-add" style="padding: 12px 20px;">📥 Jetzt wiederherstellen</button>
                </div>
            </form>
        </div>
    </div>

    <div id="floating-toast" class="toast-floating">✅ Kopiert!</div>

    <script>
        let activeCat = 'all';

        function setCat(cat, btn) {
            activeCat = cat;
            document.querySelectorAll('.chip').forEach(c => c.classList.remove('active'));
            btn.classList.add('active');
            filterEntries();
        }

        function filterEntries() {
            const q = (document.getElementById('vault-search').value || '').trim().toLowerCase();
            document.querySelectorAll('#vault-grid .entry-card').forEach(card => {
                const matchText = !q || (card.dataset.search || '').includes(q);
                const matchCat = activeCat === 'all'
                    || (activeCat === 'favorites' && card.dataset.fav === '1')
                    || card.dataset.cat === activeCat;
                card.style.display = (matchText && matchCat) ? '' : 'none';
            });
        }

        function toggleReveal(id, btn) {
            const el = document.getElementById('pw-val-' + id);
            if (!el) return;
            if (el.dataset.hidden === '1') {
                el.textContent = el.dataset.secret;
                el.dataset.hidden = '0';
                btn.textContent = '🙈 Verstecken';
            } else {
                el.textContent = '••••••••••••';
                el.dataset.hidden = '1';
                btn.textContent = '👁️ Zeigen';
            }
        }

        async function copyText(text, msg) {
            try {
                if (navigator.clipboard && window.isSecureContext) {
                    await navigator.clipboard.writeText(text);
                } else {
                    const ta = document.createElement('textarea');
                    ta.value = text;
                    ta.style.position = 'fixed';
                    ta.style.opacity = '0';
                    document.body.appendChild(ta);
                    ta.select();
                    document.execCommand('copy');
                    ta.remove();
                }
                const t = document.getElementById('floating-toast');
                t.textContent = '✅ ' + msg;
                t.classList.add('show');
                setTimeout(() => t.classList.remove('show'), 2500);
            } catch (e) {
                alert('Bitte manuell kopieren.');
            }
        }

        function openEntryModal() {
            document.getElementById('modal-heading').textContent = '➕ Neuen Zugang speichern';
            document.getElementById('entry-form').action = @json(route('vault.store'));
            document.getElementById('form-method').value = 'POST';
            document.getElementById('f-title').value = '';
            document.getElementById('f-url').value = '';
            document.getElementById('f-username').value = '';
            document.getElementById('f-password').value = '';
            document.getElementById('f-category').value = 'einkaufen';
            document.getElementById('f-reminder').value = '';
            document.getElementById('f-notes').value = '';
            document.getElementById('f-shared').checked = true;
            document.getElementById('f-favorite').checked = false;
            document.getElementById('entry-modal').classList.add('open');
            document.getElementById('f-title').focus();
        }

        function openEditModal(entry) {
            document.getElementById('modal-heading').textContent = '✏️ Zugang bearbeiten';
            document.getElementById('entry-form').action = '/tresor/' + entry.id;
            document.getElementById('form-method').value = 'PUT';
            document.getElementById('f-title').value = entry.title || '';
            document.getElementById('f-url').value = entry.url || '';
            document.getElementById('f-username').value = entry.username || '';
            document.getElementById('f-password').value = entry.password || '';
            document.getElementById('f-category').value = entry.category || 'einkaufen';
            document.getElementById('f-reminder').value = entry.reminder_days || '';
            document.getElementById('f-notes').value = entry.notes || '';
            document.getElementById('f-shared').checked = !!entry.is_shared;
            document.getElementById('f-favorite').checked = !!entry.is_favorite;
            document.getElementById('entry-modal').classList.add('open');
        }

        function closeEntryModal() {
            document.getElementById('entry-modal').classList.remove('open');
        }

        function toggleVaultMenu(e) {
            e.stopPropagation();
            document.getElementById('vault-menu-dropdown').classList.toggle('open');
        }
        function closeVaultMenu() {
            document.getElementById('vault-menu-dropdown')?.classList.remove('open');
        }
        document.addEventListener('click', (e) => {
            const dd = document.getElementById('vault-menu-dropdown');
            const btn = document.getElementById('vault-menu-btn');
            if (dd && dd.classList.contains('open') && !dd.contains(e.target) && e.target !== btn) {
                dd.classList.remove('open');
            }
        });

        function openBackupImportModal() {
            document.getElementById('backup-import-modal').classList.add('open');
        }
        function closeBackupImportModal() {
            document.getElementById('backup-import-modal').classList.remove('open');
        }
        function openAccountPasswordBox() {
            const box = document.getElementById('account-password-box');
            if (box) {
                box.open = true;
                box.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
        }

        async function fillGeneratedPassword(preset) {
            try {
                const res = await fetch('/api/v1/password?preset=' + encodeURIComponent(preset), {
                    headers: { 'Accept': 'application/json' }
                });
                if (!res.ok) return;
                const data = await res.json();
                if (data.passwords && data.passwords[0]) {
                    document.getElementById('f-password').value = data.passwords[0].value;
                }
            } catch (e) {
                console.error(e);
            }
        }
    </script>
</body>
</html>
