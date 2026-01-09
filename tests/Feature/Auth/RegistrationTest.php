<?php

namespace Tests\Feature\Auth;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Volt\Volt;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_screen_can_be_rendered(): void
    {
        $response = $this->get('/register');

        $response->assertStatus(200);
    }

    public function test_new_users_can_register_and_are_redirected_to_login(): void
    {
        $response = Volt::test('auth.register')
            ->set('name', 'Test User')
            ->set('email', 'test@example.com')
            ->set('password', 'password')
            ->set('password_confirmation', 'password')
            ->set('role', 'pengunjung')
            ->call('register');

        $response
            ->assertHasNoErrors()
            ->assertRedirect(route('login', absolute: false));

        $this->assertGuest();
    }

    public function test_admin_registration_is_limited_to_three_accounts(): void
    {
        // create three existing admins
        \App\Models\User::factory()->count(3)->create(['role' => 'admin']);

        $response = Volt::test('auth.register')
            ->set('name', 'New Admin')
            ->set('email', 'newadmin@example.com')
            ->set('password', 'password')
            ->set('password_confirmation', 'password')
            ->set('role', 'admin')
            ->call('register');

        $response->assertHasErrors(['role']);

        // If less than 3, registering as admin should succeed
        \App\Models\User::where('role','admin')->delete();
        \App\Models\User::factory()->count(2)->create(['role' => 'admin']);

        $response2 = Volt::test('auth.register')
            ->set('name', 'New Admin2')
            ->set('email', 'newadmin2@example.com')
            ->set('password', 'password')
            ->set('password_confirmation', 'password')
            ->set('role', 'admin')
            ->call('register');

        $response2->assertHasNoErrors()->assertRedirect(route('login', absolute: false));
    }
}
