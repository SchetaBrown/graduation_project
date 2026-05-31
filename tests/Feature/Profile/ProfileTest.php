<?php

namespace Tests\Feature\Profile;

use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class ProfileTest extends TestCase
{
    use DatabaseTransactions;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::where('email', 'ivanov@gmail.com')->first();
    }

    public function test_authenticated_user_can_access_profile(): void
    {
        if (!$this->user)
            $this->markTestSkipped('Пользователь не найден');

        $response = $this->actingAs($this->user)->get(route('profile.index'));

        $response->assertOk();
        $response->assertInertia(
            fn($page) => $page
                ->component('profile/ProfilePage')
                ->has('user')
        );
    }

    public function test_profile_returns_user_data_structure(): void
    {
        if (!$this->user)
            $this->markTestSkipped('Пользователь не найден');

        $response = $this->actingAs($this->user)->get(route('profile.index'));

        $response->assertInertia(
            fn($page) => $page
                ->component('profile/ProfilePage')
                ->has('user')
        );
    }

    public function test_guest_cannot_access_profile(): void
    {
        $response = $this->get(route('profile.index'));
        $response->assertRedirect();
    }
}
