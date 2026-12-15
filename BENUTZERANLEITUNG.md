# 🔐 Passwort-Tresor & Helfer – Benutzeranleitung

> **Sicher, einfach und komplett im eigenen Heimnetz (Raspberry Pi).**  
> Entwickelt von **Robert Hofer (Zürich 🇨🇭)** mit Unterstützung von **Antigravity**.

---

## 📑 Inhaltsverzeichnis

1. [Wofür ist diese App gedacht?](#1-wofür-ist-diese-app-gedacht)
2. [Aufrufen & als App-Icon speichern (Handy, Tablet & PC)](#2-aufrufen--als-app-icon-speichern-handy-tablet--pc)
3. [Anmelden im Passwort-Tresor](#3-anmelden-im-passwort-tresor)
4. [Passwort-Helfer: Neue Passwörter erzeugen](#4-passwort-helfer-neue-passwörter-erzeugen)
5. [Zugänge speichern, suchen & verwenden](#5-zugänge-speichern-suchen--verwenden)
6. [Gemeinsam vs. Privat (Robert & Annemarie)](#6-gemeinsam-vs-privat-robert--annemarie)
7. [Wechsel-Erinnerungen für Online-Shops](#7-wechsel-erinnerungen-für-online-shops)
8. [Backup auf externer Festplatte sichern & wiederherstellen (.json)](#8-backup-auf-externer-festplatte-sichern--wiederherstellen-json)
9. [Eigenes Anmelde-Passwort ändern](#9-eigenes-anmelde-passwort-ändern)
10. [Sicherheit & Datenschutz (Wie sind die Daten geschützt?)](#10-sicherheit--datenschutz-wie-sind-die-daten-geschützt)
11. [Für Robert & Technik: REST-API & Raspberry Pi Betrieb](#11-für-robert--technik-rest-api--raspberry-pi-betrieb)

---

## 1. Wofür ist diese App gedacht?

Schluss mit losen Passwort-Zetteln auf dem Schreibtisch! Der **Passwort-Tresor & Helfer** vereint zwei Werkzeuge an einem sicheren Ort im eigenen WLAN:

- **🎲 Passwort-Helfer:** Erzeugt auf Knopfdruck sichere – und auf Wunsch gut merkbare deutsche – Passwörter.
- **🔐 Passwort-Tresor (Meine Zugänge):** Speichert Internet-Adressen, Benutzernamen, Passwörter und Notizen (z. B. Kundennummern) **AES-256-verschlüsselt** auf dem eigenen Raspberry Pi.

---

## 2. Aufrufen & als App-Icon speichern (Handy, Tablet & PC)

Die App ist **ausschließlich im eigenen Heimnetz (WLAN)** erreichbar:

- **Adresse:** `http://pironman.local:8095` *(oder über die lokale IP des Raspberry Pi, z. B. `http://192.168.1.xxx:8095`)*

### Tipp: Als eigenes Icon auf dem Handy oder Tablet ablegen
- **Android (Chrome / Samsung Internet):** Adresse öffnen → Menü (`⋮` oder `☰`) → **„Zum Startbildschirm hinzufügen“** → Name *„Passwörter“* → **Hinzufügen**.
- **iPhone / iPad (Safari):** Adresse öffnen → Teilen-Symbol (`⬆️`) → **„Zum Home-Bildschirm“** → **Hinzufügen**.

---

## 3. Anmelden im Passwort-Tresor

1. Öffne **`http://pironman.local:8095/login`** (oder tippe oben links auf **„🔐 Meine Zugänge (Tresor)“**).
2. Tippe einfach auf deinen **Namens-Chip** (z. B. **👤 Annemarie** oder **👤 Robert**) – du musst keine E-Mail-Adresse abtippen!
3. Gib dein persönliches Tresor-Passwort ein *(mit dem Auge **👁️** kannst du es kurz prüfen)* und tippe auf **„🔓 Tresor öffnen“**.

---

## 4. Passwort-Helfer: Neue Passwörter erzeugen

Der **Passwort-Helfer** funktioniert auch ohne Anmeldung und bietet drei klare Stufen:

| Stufe | Wofür ideal? | Beispiel |
| :--- | :--- | :--- |
| **🟢 Einfach & Merkbar** | Alltag, Foren, leichtes Abtippen am Handy/Tablet | `Sonne-Karotte-48-Berg!` |
| **🔵 Shops & Konten** | Online-Shops (Galaxus, Migros, Coop, Amazon) – 16 Zeichen **ohne** verwechselbare `0/O` und `1/l` | `kM7pR9wX4vN2qT8h` |
| **🟣 Bank & E-Mail** | Besonders wichtige Konten – 20 Zeichen inkl. Sonderzeichen | `H8#mK2!qR9pW4&vX7zB3` |

### Farbliche Lesehilfe beim Abtippen:
- **Schwarz:** Buchstaben (`Aa`)
- **Blau:** Zahlen (`28`)
- **Grün:** Sonderzeichen (`!?#`)

Tippe auf **„📋 Passwort kopieren“** — es erscheint sofort die grüne Bestätigung **„✅ Kopiert!“**. Danach kannst du es einfach auf der gewünschten Webseite einfügen.

---

## 5. Zugänge speichern, suchen & verwenden

### Neuen Zugang speichern
1. Tippe im Tresor auf den grünen Knopf **„➕ Neuen Zugang speichern“**.
2. Fülle die Felder aus:
   - **Name der Webseite / Firma** *(z. B. Galaxus, Migros, Bluewin)*
   - **Internet-Adresse** *(z. B. `www.galaxus.ch` – `https://` wird automatisch ergänzt)*
   - **Benutzername oder E-Mail**
   - **Passwort:** Entweder ein bestehendes eintippen **oder** direkt über dem Feld auf **🟢 Merkbar**, **🔵 Sicher (16)** oder **🟣 Extra Stark (20)** tippen!
   - **Kategorie** (`🛒 Einkaufen`, `🏦 Bank & Post`, `📧 E-Mail`, `🏥 Gesundheit`, `🏠 Zuhause & Medien`, `📁 Sonstiges`)
   - **Notizen** *(optional, z. B. Kundennummer – wird ebenfalls verschlüsselt!)*
3. Auf **„💾 Speichern“** tippen – fertig!

### Gespeicherten Zugang blitzschnell nutzen
- **Suchen:** Oben ins Suchfeld einfach z. B. `galaxus` oder `arzt` tippen – die Liste filtert sofort live.
- **Filtern:** Nutze die runden Kategorie-Buttons (`⭐ Favoriten`, `🛒 Einkaufen`, `🏦 Bank & Post` usw.).
- **Anwenden:**
  - **🌐 Öffnen:** Öffnet die Webseite direkt in einem neuen Tab.
  - **📋 Kopieren (Benutzername):** Kopiert E-Mail / Benutzername mit einem Klick.
  - **👁️ Zeigen / 📋 Kopieren (Passwort):** Passwörter sind zum Schutz vor Mitlesern standardmäßig als `••••••••••••` verdeckt und lassen sich mit einem Klick kopieren oder kurz einblenden.

---

## 6. Gemeinsam vs. Privat (Robert & Annemarie)

Beim Anlegen oder Bearbeiten jedes Eintrags gibt es das Häkchen **„👨‍👩‍👧 Gemeinsam nutzen“**:

- **Häkchen AN (`👨‍👩‍👧 Gemeinsam`):** Sowohl Robert als auch Annemarie sehen und pflegen diesen Zugang (perfekt für gemeinsame Einkaufsportale wie Galaxus, Migros, Coop, Swisscom oder Netflix).
- **Häkchen AUS (`🔒 Privat`):** Diesen Zugang sieht **ausschließlich** die Person, die ihn angelegt hat. Andere Benutzer erhalten keinen Zugriff.

---

## 7. Wechsel-Erinnerungen für Online-Shops

Auf Wunsch kannst du bei einzelnen Zugängen eine **Wechsel-Erinnerung** einstellen (*Alle 14 Tage*, *30 Tage*, *90 Tage* oder *180 Tage*):
- Sobald der Zeitraum abgelaufen ist, erscheint oben ein freundlicher gelber Hinweis und die betroffene Karte wird orange hervorgehoben (**🔔 Wechsel empfohlen**).
- Tipp: Auf **✏️ Bearbeiten** klicken → mit 1 Klick ein neues Passwort erzeugen → das neue Passwort im Shop speichern → hier auf **💾 Speichern** klicken. Der Zähler startet automatisch wieder bei 0 Tagen!

---

## 8. Backup auf externer Festplatte sichern & wiederherstellen (.json)

Damit deine Zugänge selbst bei einem Defekt der Raspberry-Pi-SD-Karte niemals verloren gehen, solltest du regelmäßig ein Backup auf einer externen Festplatte ablegen:

### Backup erstellen (Export)
1. Oben rechts auf **„☰ Menü ▾“** klicken.
2. **„💾 Backup herunterladen (.json)“** wählen.
3. Die Datei `passwort-tresor-backup_JJJJ-MM-TT_HH-MM.json` wird heruntergeladen → einfach auf deine **externe Festplatte** (oder deinen USB-Stick im Schrank) kopieren!

### Backup wiederherstellen (Import)
1. Oben rechts auf **„☰ Menü ▾“** → **„📂 Backup wiederherstellen (.json)“** wählen.
2. Die gespeicherte `.json`-Datei auswählen und auf **„📥 Jetzt wiederherstellen“** klicken.
3. **Duplikat-Schutz:** Bestehende Einträge mit gleichem Namen & Benutzernamen werden aktualisiert (nicht doppelt angelegt). Alle Passwörter werden beim Import sofort wieder **AES-256-verschlüsselt** in der Datenbank gespeichert.

> ⚠️ **Wichtiger Hinweis:** Die heruntergeladene `.json`-Backup-Datei enthält deine Passwörter im Klartext, damit du sie im Notfall auch ohne laufenden Server lesen kannst. Bewahre die externe Festplatte deshalb sicher auf!

---

## 9. Eigenes Anmelde-Passwort ändern

1. Oben rechts auf **„☰ Menü ▾“** → **„🔑 Anmelde-Passwort ändern“** klicken.
2. Aktuelles Passwort und das neue Wunschpasswort (mind. 8 Zeichen, zweimal zur Sicherheit) eingeben und auf **„💾 Neues Anmelde-Passwort speichern“** klicken.

---

## 10. Sicherheit & Datenschutz (Wie sind die Daten geschützt?)

1. **Keine Cloud:** Alle Daten bleiben zu 100 % auf deinem eigenen Raspberry Pi in der MySQL-Datenbank `passwort_tresor`.
2. **AES-256-Verschlüsselung:** Sowohl alle gespeicherten Passwörter als auch alle Notizen sind in der Datenbank verschlüsselt (Laravel `encrypted`-Cast).
3. **Dreifache Heimnetz-Absicherung:**
   - Keine Port-Weiterleitung für Port `8095` im Router (Internet-Box).
   - Nginx-Sperre (`allow 192.168.0.0/16; deny all;`).
   - Laravel-Middleware `EnsureLocalNetwork` (blockiert jede externe IP sofort mit `403 Forbidden`).

---

## 11. Für Robert & Technik: REST-API & Raspberry Pi Betrieb

### Lokale REST-API (JSON)
Alle Endpunkte sind nur aus dem lokalen Heimnetz erreichbar (`GET` oder `POST`):

```bash
# Merkbare deutsche Passphrase erzeugen
curl "http://pironman.local:8095/api/v1/password?preset=merkbar"

# 3 starke Passwörter mit 20 Zeichen (ohne 0/O und 1/l/I)
curl "http://pironman.local:8095/api/v1/password?mode=random&length=20&symbols=1&exclude_ambiguous=1&count=3"

# Health-Check
curl "http://pironman.local:8095/api/v1/health"
```

### Updates auf dem Raspberry Pi einspielen
```bash
cd /var/www/passwort-generator
sudo git pull origin main
sudo php artisan optimize:clear
sudo -u www-data php artisan optimize
```

> ⚠️ **Achtung:** Niemals `migrate:fresh` ausführen, sobald echte Passwörter gespeichert sind (das löscht alle Tabellen)! Für spätere Updates immer nur `sudo php artisan migrate --force` verwenden.
