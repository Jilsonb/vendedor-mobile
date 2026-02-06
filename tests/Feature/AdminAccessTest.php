<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

class AdminAccessTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function admin_can_access_admin_users_page()
    {
        $admin = User::factory()->create([ 'role' => 'admin' ]);

        $response = $this->actingAs($admin)->get('/admin/usuarios');

        $response->assertStatus(200);
        $response->assertSee('Permissão atualizada', false);
    }

    /** @test */
    public function operator_cannot_access_admin_users_page()
    {
        $operator = User::factory()->create([ 'role' => 'operator' ]);

        $response = $this->actingAs($operator)->get('/admin/usuarios');

        $response->assertStatus(403);
    }
}
