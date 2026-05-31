<?php

namespace Tests\Feature\Profile;

use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class PasswordTest extends TestCase
{
    use DatabaseTransactions;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::where('email', 'ivanov@gmail.com')->first();
    }

    public function test_password_update_success(): void
    {
        if (!$this->user)
            $this->markTestSkipped('Пользователь не найден');

        $response = $this->actingAs($this->user)->patch(route('profile.update-password'), [
            'current_password' => 'password123',
            'password' => 'NewSecurePass456!',
            'password_confirmation' => 'NewSecurePass456!',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');
        $this->assertTrue(Hash::check('NewSecurePass456!', $this->user->fresh()->password));
    }

    public function test_password_update_fails_with_wrong_current(): void
    {
        if (!$this->user)
            $this->markTestSkipped('Пользователь не найден');

        $response = $this->actingAs($this->user)->patch(route('profile.update-password'), [
            'current_password' => 'WrongPass123!',
            'password' => 'NewSecurePass456!',
            'password_confirmation' => 'NewSecurePass456!',
        ]);

        $response->assertSessionHasErrors('current_password');
    }

    public function test_password_update_fails_on_confirmation_mismatch(): void
    {
        if (!$this->user)
            $this->markTestSkipped('Пользователь не найден');

        $response = $this->actingAs($this->user)->patch(route('profile.update-password'), [
            'current_password' => 'password123',
            'password' => 'NewSecurePass456!',
            'password_confirmation' => 'Mismatch789!',
        ]);

        $response->assertSessionHasErrors('password');
    }

    public function test_password_validates_complexity(): void
    {
        if (!$this->user)
            $this->markTestSkipped('Пользователь не найден');

        $response = $this->actingAs($this->user)->patch(route('profile.update-password'), [
            'current_password' => 'password123',
            'password' => '123',
            'password_confirmation' => '123',
        ]);

        $response->assertSessionHasErrors('password');
    }
}
