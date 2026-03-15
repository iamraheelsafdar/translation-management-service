<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DeleteTranslationTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_delete_translation(): void
    {
        $registerResponse = $this->postJson('/api/auth/register', [
            'name' => 'Delete User',
            'email' => 'delete-user@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $token = $registerResponse->json('response.data.access_token');

        $createResponse = $this->withHeaders([
            'Authorization' => "Bearer {$token}",
        ])->postJson('/api/translations', [
            'key' => 'test.delete.key',
            'locale_code' => 'en',
            'content' => 'Delete me',
            'tags' => ['web'],
        ]);

        $translationId = $createResponse->json('response.data.id');

        $deleteResponse = $this->withHeaders([
            'Authorization' => "Bearer {$token}",
        ])->deleteJson("/api/translations/{$translationId}");

        $deleteResponse->assertOk();
        $deleteResponse->assertJsonPath('response.message', 'Translation deleted successfully.');

        $showResponse = $this->withHeaders([
            'Authorization' => "Bearer {$token}",
        ])->getJson("/api/translations/{$translationId}");

        $showResponse->assertNotFound();
    }
}
