<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EditorPolicyTest extends TestCase
{
    use RefreshDatabase;

    public function test_editor_is_forbidden_from_managing_users(): void
    {
        $editor = User::factory()->state(['role' => 'editor'])->create();

        $response = $this->actingAs($editor)->get('/admin/users'); // or whatever route we test, let's test Gate directly or a route if exists

        $this->assertTrue($editor->isEditor());
        $this->assertFalse($editor->can('viewAny', User::class));
    }
}
