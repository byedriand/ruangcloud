<?php

namespace Tests\Feature;

use App\Models\User;
use App\Notifications\VerifyEmailNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class EmailVerificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_register_sends_verification_and_blocks_login_until_verified(): void
    {
        Notification::fake();

        $this->post('/register', [
            'name' => 'Pengguna Uji',
            'email' => 'uji@example.com',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ])->assertRedirect('/login');

        $user = User::where('email', 'uji@example.com')->firstOrFail();
        $this->assertNull($user->email_verified_at);
        Notification::assertSentTo($user, VerifyEmailNotification::class);

        $this->post('/login', ['email' => 'uji@example.com', 'password' => 'rahasia123'])
            ->assertSessionHasErrors('email');
        $this->assertGuest();

        $url = URL::temporarySignedRoute('verification.verify', Carbon::now()->addMinutes(60), [
            'id' => $user->id,
            'hash' => sha1($user->email),
        ]);
        $this->get($url)->assertRedirect('/login');
        $this->assertNotNull($user->fresh()->email_verified_at);

        $this->post('/login', ['email' => 'uji@example.com', 'password' => 'rahasia123'])
            ->assertRedirect('/dashboard');
    }
}
