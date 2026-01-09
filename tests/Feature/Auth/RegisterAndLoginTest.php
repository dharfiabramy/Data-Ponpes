<?php

namespace Tests\Feature\Auth;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Volt\Volt;
use Livewire\Volt\Volt as LivewireVolt;
use Tests\TestCase;

class RegisterAndLoginTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_register_and_login(): void
    {
        $email = 'flowuser@example.test';
        $password = 'password';

        // Register
        $response = Volt::test('auth.register')
            ->set('name', 'Flow User')
            ->set('email', $email)
            ->set('password', $password)
            ->set('password_confirmation', $password)
            ->set('role', 'pengunjung')
            ->call('register');

        $response->assertHasNoErrors()
                 ->assertRedirect(route('login', absolute: false));

        // Login
        $login = LivewireVolt::test('auth.login')
            ->set('email', $email)
            ->set('password', $password)
            ->call('login');

        $login->assertRedirect(route('dashboard', absolute: false));
        $this->assertAuthenticated();
    }
}
