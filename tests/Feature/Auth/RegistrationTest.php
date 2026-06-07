<?php

namespace Tests\Feature\Auth;

use App\Models\University;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_screen_can_be_rendered(): void
    {
        $response = $this->get('/register');

        $response->assertStatus(200);
    }

    public function test_new_users_can_register(): void
    {
        University::create([
            'name' => 'Test University',
            'invite_code' => 'TEST-2026',
        ]);

        $response = $this->post('/register', [
            'name' => 'Test User',
            'invite_code' => 'TEST-2026',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(route('dashboard', absolute: false));
    }
}
