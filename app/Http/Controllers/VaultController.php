<?php

namespace App\Http\Controllers;

use App\Models\VaultEntry;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class VaultController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $entries = VaultEntry::with('user')
            ->where(function ($q) use ($user) {
                $q->where('user_id', $user->id)
                    ->orWhere('is_shared', true);
            })
            ->orderByDesc('is_favorite')
            ->orderBy('title')
            ->get();

        $dueCount = $entries->filter(fn (VaultEntry $e) => $e->isRotationDue())->count();

        return view('vault.index', [
            'user' => $user,
            'entries' => $entries,
            'categories' => VaultEntry::categories(),
            'dueCount' => $dueCount,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateEntry($request);
        $data['user_id'] = $request->user()->id;
        $data['is_shared'] = $request->boolean('is_shared');
        $data['is_favorite'] = $request->boolean('is_favorite');
        $data['password_changed_at'] = now();

        VaultEntry::create($data);

        return redirect()
            ->route('vault.index')
            ->with('status', '✅ Zugang „' . $data['title'] . '“ sicher verschlüsselt gespeichert!');
    }

    public function update(Request $request, VaultEntry $entry): RedirectResponse
    {
        $this->authorizeAccess($request, $entry);

        $data = $this->validateEntry($request);
        $data['is_shared'] = $request->boolean('is_shared');
        $data['is_favorite'] = $request->boolean('is_favorite');

        if ($entry->password !== $data['password']) {
            $data['password_changed_at'] = now();
        }

        $entry->update($data);

        return redirect()
            ->route('vault.index')
            ->with('status', '✅ Zugang „' . $data['title'] . '“ aktualisiert!');
    }

    public function destroy(Request $request, VaultEntry $entry): RedirectResponse
    {
        $this->authorizeAccess($request, $entry);

        $title = $entry->title;
        $entry->delete();

        return redirect()
            ->route('vault.index')
            ->with('status', '🗑️ Zugang „' . $title . '“ gelöscht.');
    }

    public function toggleFavorite(Request $request, VaultEntry $entry): RedirectResponse
    {
        $this->authorizeAccess($request, $entry);

        $entry->update(['is_favorite' => !$entry->is_favorite]);

        return redirect()->route('vault.index');
    }

    /**
     * Exportiert alle zugänglichen Einträge als formatierte JSON-Backup-Datei
     * zum Sichern auf einer externen Festplatte.
     */
    public function exportBackup(Request $request): Response
    {
        $user = $request->user();
        $entries = VaultEntry::where(function ($q) use ($user) {
            $q->where('user_id', $user->id)
                ->orWhere('is_shared', true);
        })
            ->orderBy('title')
            ->get();

        $payload = [
            'app' => 'Passwort-Tresor (Heimnetz)',
            'format_version' => 1,
            'exported_at' => now()->toIso8601String(),
            'exported_by' => $user->name,
            'count' => $entries->count(),
            'entries' => $entries->map(fn (VaultEntry $e) => [
                'title' => $e->title,
                'url' => $e->url,
                'username' => $e->username,
                'password' => $e->password,
                'notes' => $e->notes,
                'category' => $e->category,
                'is_shared' => $e->is_shared,
                'is_favorite' => $e->is_favorite,
                'reminder_days' => $e->reminder_days,
                'password_changed_at' => $e->password_changed_at?->toIso8601String(),
            ])->values()->all(),
        ];

        $fileName = 'passwort-tresor-backup_' . now()->format('Y-m-d_H-i') . '.json';
        $json = json_encode($payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

        return response($json, 200, [
            'Content-Type' => 'application/json; charset=utf-8',
            'Content-Disposition' => 'attachment; filename="' . $fileName . '"',
            'Cache-Control' => 'no-store, no-cache, must-revalidate',
        ]);
    }

    /**
     * Stellt Zugänge aus einer gesicherten JSON-Backup-Datei wieder her.
     * Bestehende Einträge (gleicher Name + Benutzername) werden aktualisiert statt dupliziert.
     */
    public function importBackup(Request $request): RedirectResponse
    {
        $request->validate([
            'backup_file' => ['required', 'file', 'max:5120'],
        ], [
            'backup_file.required' => 'Bitte wähle eine JSON-Backup-Datei aus.',
        ]);

        $raw = file_get_contents($request->file('backup_file')->getRealPath());
        $decoded = json_decode((string) $raw, true);

        if (!is_array($decoded) || !isset($decoded['entries']) || !is_array($decoded['entries'])) {
            return back()->withErrors([
                'backup_file' => 'Ungültige Backup-Datei: Es wurde keine gültige Passwort-Tresor JSON-Struktur gefunden.',
            ]);
        }

        $user = $request->user();
        $validCategories = array_keys(VaultEntry::categories());
        $created = 0;
        $updated = 0;

        foreach ($decoded['entries'] as $item) {
            if (!is_array($item)) {
                continue;
            }
            $title = trim((string) ($item['title'] ?? ''));
            $password = (string) ($item['password'] ?? '');
            if ($title === '' || $password === '') {
                continue;
            }

            $username = isset($item['username']) ? trim((string) $item['username']) : null;
            $category = in_array($item['category'] ?? '', $validCategories, true)
                ? (string) $item['category']
                : 'sonstiges';

            $changedAt = now();
            if (!empty($item['password_changed_at'])) {
                try {
                    $changedAt = Carbon::parse($item['password_changed_at']);
                } catch (\Throwable) {
                    $changedAt = now();
                }
            }

            $existing = VaultEntry::where(function ($q) use ($user) {
                $q->where('user_id', $user->id)->orWhere('is_shared', true);
            })
                ->where('title', $title)
                ->where('username', $username)
                ->first();

            $attrs = [
                'title' => mb_substr($title, 0, 150),
                'url' => isset($item['url']) && trim((string) $item['url']) !== '' ? mb_substr(trim((string) $item['url']), 0, 500) : null,
                'username' => $username !== '' ? $username : null,
                'password' => $password,
                'notes' => isset($item['notes']) && trim((string) $item['notes']) !== '' ? (string) $item['notes'] : null,
                'category' => $category,
                'is_shared' => (bool) ($item['is_shared'] ?? false),
                'is_favorite' => (bool) ($item['is_favorite'] ?? false),
                'reminder_days' => !empty($item['reminder_days']) ? max(7, min(365, (int) $item['reminder_days'])) : null,
                'password_changed_at' => $changedAt,
            ];

            if ($existing) {
                $existing->update($attrs);
                $updated++;
            } else {
                $attrs['user_id'] = $user->id;
                VaultEntry::create($attrs);
                $created++;
            }
        }

        return redirect()
            ->route('vault.index')
            ->with('status', "✅ Backup wiederhergestellt: {$created} neu angelegt, {$updated} aktualisiert.");
    }

    protected function validateEntry(Request $request): array
    {
        $validCategories = array_keys(VaultEntry::categories());

        return $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'url' => ['nullable', 'string', 'max:500'],
            'username' => ['nullable', 'string', 'max:255'],
            'password' => ['required', 'string', 'max:1000'],
            'notes' => ['nullable', 'string', 'max:2000'],
            'category' => ['required', 'string', 'in:' . implode(',', $validCategories)],
            'reminder_days' => ['nullable', 'integer', 'min:7', 'max:365'],
        ], [
            'title.required' => 'Bitte gib einen Namen ein (z. B. Galaxus oder Migros).',
            'password.required' => 'Bitte gib ein Passwort ein oder klicke auf „Passwort erzeugen“.',
        ]);
    }

    protected function authorizeAccess(Request $request, VaultEntry $entry): void
    {
        $userId = $request->user()->id;
        if ($entry->user_id !== $userId && !$entry->is_shared) {
            abort(403, 'Kein Zugriff auf diesen privaten Eintrag.');
        }
    }
}
