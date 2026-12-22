<?php

namespace Tests\Feature;

use App\Models\UploadSession;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Data real-time Admin Console: hanya admin yang dapat mengambilnya, dan
 * sesi unggah yang sudah kedaluwarsa tidak dihitung sebagai unggahan aktif.
 */
class AdminLiveTest extends TestCase
{
    use RefreshDatabase;

    private function makeAdmin(): User
    {
        return User::factory()->create([
            'role' => 'admin',
            'is_active' => true,
        ]);
    }

    private function makeSession(User $user, string $status, $expiresAt): UploadSession
    {
        return UploadSession::create([
            'user_id' => $user->id,
            'file_name' => 'uji.zip',
            'mime' => 'application/zip',
            'file_size' => 148 * 1024 * 1024,
            'fingerprint' => str_repeat('a', 64),
            'chunk_size' => 5 * 1024 * 1024,
            'total_chunks' => 30,
            'status' => $status,
            'expires_at' => $expiresAt,
        ]);
    }

    public function test_admin_gets_live_summary_without_expired_sessions(): void
    {
        $admin = $this->makeAdmin();
        // Sesi basi sebulan lalu: status masih uploading tetapi kedaluwarsa.
        $this->makeSession($admin, 'uploading', now()->subMonth());
        // Sesi yang benar-benar aktif.
        $this->makeSession($admin, 'uploading', now()->addHours(5));

        $response = $this->actingAs($admin)->getJson('/admin/live');

        $response->assertOk()
            ->assertJsonPath('stats.2.value', '1')
            ->assertJsonStructure(['updated_at', 'stats', 'nodes', 'chart' => ['values', 'tips']]);
    }

    public function test_regular_user_cannot_get_live_summary(): void
    {
        $user = User::factory()->create(['role' => 'user', 'is_active' => true]);

        $this->actingAs($user)->get('/admin/live')->assertRedirect();
    }
}
