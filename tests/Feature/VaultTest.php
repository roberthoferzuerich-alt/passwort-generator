<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\VaultEntry;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class VaultTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login_for_vault(): void
    {
        $response = $this->withServerVariables(['REMOTE_ADDR' => '192.168.1.50'])
            ->get('/tresor');

        $response->assertRedirect('/login');
    }

    public function test_user_can_login_with_first_name_and_store_encrypted_entry(): void
    {
        $annemarie = User::create([
            'name' => 'Annemarie',
            'email' => 'annemarie@heimnetz.local',
            'password' => Hash::make('Sonne-2026!'),
        ]);

        $loginResp = $this->withServerVariables(['REMOTE_ADDR' => '192.168.1.50'])
            ->post('/login', [
                'login' => 'Annemarie',
                'password' => 'Sonne-2026!',
            ]);
        $loginResp->assertRedirect('/tresor');
        $this->assertAuthenticatedAs($annemarie);

        $storeResp = $this->actingAs($annemarie)
            ->withServerVariables(['REMOTE_ADDR' => '192.168.1.50'])
            ->post('/tresor', [
                'title' => 'Galaxus',
                'url' => 'www.galaxus.ch',
                'username' => 'annemarie@example.ch',
                'password' => 'SuperGeheim-42!',
                'notes' => 'Kundennummer 12345',
                'category' => 'einkaufen',
                'is_shared' => '1',
                'reminder_days' => 14,
            ]);

        $storeResp->assertRedirect('/tresor');

        $entry = VaultEntry::firstOrFail();
        $this->assertSame('Galaxus', $entry->title);
        $this->assertSame('SuperGeheim-42!', $entry->password);
        $this->assertSame('Kundennummer 12345', $entry->notes);

        // Sicherheitsprüfung: In der rohen Datenbank darf NICHT der Klartext stehen!
        $rawRow = DB::table('vault_entries')->where('id', $entry->id)->first();
        $this->assertNotSame('SuperGeheim-42!', $rawRow->password);
        $this->assertNotSame('Kundennummer 12345', $rawRow->notes);
    }

    public function test_private_entry_is_hidden_and_protected_from_other_user(): void
    {
        $robert = User::create([
            'name' => 'Robert',
            'email' => 'robert@heimnetz.local',
            'password' => Hash::make('Robert-2026!'),
        ]);
        $annemarie = User::create([
            'name' => 'Annemarie',
            'email' => 'annemarie@heimnetz.local',
            'password' => Hash::make('Sonne-2026!'),
        ]);

        $privateEntry = VaultEntry::create([
            'user_id' => $robert->id,
            'title' => 'Roberts Privatbank',
            'password' => 'SecretBank#99',
            'category' => 'bank',
            'is_shared' => false,
        ]);

        $sharedEntry = VaultEntry::create([
            'user_id' => $robert->id,
            'title' => 'Migros Online',
            'password' => 'Migros-42!',
            'category' => 'einkaufen',
            'is_shared' => true,
        ]);

        $resp = $this->actingAs($annemarie)
            ->withServerVariables(['REMOTE_ADDR' => '192.168.1.50'])
            ->get('/tresor');

        $resp->assertStatus(200);
        $resp->assertSee('Migros Online');
        $resp->assertDontSee('Roberts Privatbank');

        $delResp = $this->actingAs($annemarie)
            ->withServerVariables(['REMOTE_ADDR' => '192.168.1.50'])
            ->delete("/tresor/{$privateEntry->id}");
        $delResp->assertStatus(403);
    }

    public function test_json_backup_export_and_import_restores_entries_without_duplicates(): void
    {
        $robert = User::create([
            'name' => 'Robert',
            'email' => 'robert@heimnetz.local',
            'password' => Hash::make('Robert-2026!'),
        ]);

        VaultEntry::create([
            'user_id' => $robert->id,
            'title' => 'Galaxus',
            'url' => 'https://www.galaxus.ch',
            'username' => 'robert@example.ch',
            'password' => 'Karotte-42-Berg!',
            'notes' => 'Kundennummer 999',
            'category' => 'einkaufen',
            'is_shared' => true,
            'reminder_days' => 30,
        ]);

        // 1. Export prüfen
        $exportResp = $this->actingAs($robert)
            ->withServerVariables(['REMOTE_ADDR' => '192.168.1.50'])
            ->get('/tresor/backup/export');

        $exportResp->assertStatus(200);
        $this->assertStringContainsString('attachment; filename="passwort-tresor-backup_', (string) $exportResp->headers->get('Content-Disposition'));

        $jsonContent = $exportResp->getContent();
        $decoded = json_decode((string) $jsonContent, true);
        $this->assertSame(1, $decoded['count']);
        $this->assertSame('Galaxus', $decoded['entries'][0]['title']);
        $this->assertSame('Karotte-42-Berg!', $decoded['entries'][0]['password']);

        // 2. Datenbank leeren und Backup wiederherstellen
        VaultEntry::query()->delete();
        $this->assertSame(0, VaultEntry::count());

        $upload = UploadedFile::fake()->createWithContent('backup.json', (string) $jsonContent);
        $importResp = $this->actingAs($robert)
            ->withServerVariables(['REMOTE_ADDR' => '192.168.1.50'])
            ->post('/tresor/backup/import', ['backup_file' => $upload]);

        $importResp->assertRedirect('/tresor');
        $this->assertSame(1, VaultEntry::count());
        $restored = VaultEntry::firstOrFail();
        $this->assertSame('Karotte-42-Berg!', $restored->password);

        // 3. Erneuter Import darf kein Duplikat anlegen
        $upload2 = UploadedFile::fake()->createWithContent('backup.json', (string) $jsonContent);
        $this->actingAs($robert)
            ->withServerVariables(['REMOTE_ADDR' => '192.168.1.50'])
            ->post('/tresor/backup/import', ['backup_file' => $upload2])
            ->assertRedirect('/tresor');

        $this->assertSame(1, VaultEntry::count());
    }
}
