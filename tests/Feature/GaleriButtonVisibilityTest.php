<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GaleriButtonVisibilityTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_sees_tambah_foto_button()
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin)->get(route('galeri.index'));
        $response->assertStatus(200);
        $response->assertSee('+ Tambah Foto');
    }

    public function test_non_admin_does_not_see_tambah_foto_button()
    {
        $user = User::factory()->create(['role' => 'user']);

        $response = $this->actingAs($user)->get(route('galeri.index'));
        $response->assertStatus(200);
        $response->assertDontSee('+ Tambah Foto');
        $response->assertSee('Anda perlu');
    }

    public function test_guest_sees_login_prompt_instead_of_button()
    {
        $response = $this->get(route('galeri.index'));
        $response->assertStatus(200);
        $response->assertSee('Login untuk menambah foto');
    }
}
