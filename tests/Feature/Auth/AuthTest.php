<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use DatabaseTransactions;

    private string $user_email = 'ivanov@gmail.com';
    private string $user_password = 'password123';

    public function test_guest_redirected_to_login_on_protected_route(): void
    {
        $response = $this->get(route('profile.index'));
        $response->assertRedirect();
    }

    public function test_successful_login_flow(): void
    {
        $user = User::where('email', $this->user_email)->first();
        if (!$user)
            $this->markTestSkipped('Тестовый пользователь не найден в БД');

        $response = $this->post(route('login.store'), [
            'email' => $this->user_email,
            'password' => $this->user_password,
        ]);

        $response->assertRedirect();
        $this->assertAuthenticatedAs($user);
    }

    public function test_login_fails_with_wrong_credentials(): void
    {
        $response = $this->post(route('login.store'), [
            'email' => 'fail_test@example.com',
            'password' => 'WrongPassword123!',
        ]);

        $response->assertSessionHasErrors();
        $this->assertGuest();
    }

    public function test_logout_clears_session(): void
    {
        $user = User::where('email', $this->user_email)->first();
        if (!$user)
            $this->markTestSkipped('Тестовый пользователь не найден');

        $this->actingAs($user);

        $response = $this->delete(route('login.destroy'));

        $response->assertRedirect();
        $this->assertGuest();
    }
}
