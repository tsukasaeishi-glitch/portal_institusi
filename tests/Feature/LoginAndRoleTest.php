<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LoginAndRoleTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_and_logout_flow(): void
    {
        $user = User::factory()->create([
            'email' => 'admin@kampus.ac.id',
            'password' => bcrypt('password123'),
        ]);

        $response = $this->post('/login', [
            'email' => 'admin@kampus.ac.id',
            'password' => 'password123',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($user);

        $response = $this->post('/logout');
        $response->assertRedirect('/');
        $this->assertGuest();
    }

    public function test_editor_forbidden_on_user_management(): void
    {
        $editor = User::factory()->state(['role' => 'editor'])->create();

        $response = $this->actingAs($editor)->get(route('admin.users.index'));
        $response->assertForbidden();
    }

    public function test_login_rate_limiting(): void
    {
        for ($i = 0; $i < 6; $i++) {
            $response = $this->post('/login', [
                'email' => 'wrong@kampus.ac.id',
                'password' => 'wrong',
            ]);
        }

        $response->assertStatus(429);
    }
}
