<?php

namespace Tests\Feature;

use Tests\TestCase;

class PasswordGeneratorApiTest extends TestCase
{
    public function test_home_page_loads_for_local_network(): void
    {
        $response = $this->withServerVariables(['REMOTE_ADDR' => '192.168.1.50'])
            ->get('/');

        $response->assertStatus(200);
        $response->assertSee('Passwort-Helfer');
        $response->assertSee('Einfach &amp; Merkbar', false);
    }

    public function test_api_generates_passphrase_for_merkbar_preset(): void
    {
        $response = $this->withServerVariables(['REMOTE_ADDR' => '192.168.1.50'])
            ->getJson('/api/v1/password?preset=merkbar');

        $response->assertStatus(200)
            ->assertJsonPath('status', 'ok')
            ->assertJsonPath('mode', 'passphrase')
            ->assertJsonCount(1, 'passwords');

        $pw = $response->json('passwords.0.value');
        $this->assertStringContainsString('-', $pw);
    }

    public function test_api_generates_random_password_excluding_ambiguous_chars(): void
    {
        $response = $this->withServerVariables(['REMOTE_ADDR' => '127.0.0.1'])
            ->getJson('/api/v1/password?mode=random&length=32&exclude_ambiguous=1&count=5');

        $response->assertStatus(200)
            ->assertJsonCount(5, 'passwords');

        foreach ($response->json('passwords') as $item) {
            $this->assertSame(32, strlen($item['value']));
            $this->assertDoesNotMatchRegularExpression('/[0Oo1lI]/', $item['value']);
        }
    }

    public function test_external_public_ip_is_blocked_with_403(): void
    {
        $apiResponse = $this->withServerVariables(['REMOTE_ADDR' => '8.8.8.8'])
            ->getJson('/api/v1/password');
        $apiResponse->assertStatus(403)
            ->assertJsonPath('status', 'forbidden');

        $webResponse = $this->withServerVariables(['REMOTE_ADDR' => '8.8.8.8'])
            ->get('/');
        $webResponse->assertStatus(403);
    }
}
