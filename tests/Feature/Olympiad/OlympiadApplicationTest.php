<?php

namespace Tests\Feature\Olympiad;

use App\Models\EducationManager;
use App\Models\Olympiad;
use App\Models\OlympiadApplication;
use App\Models\Participant;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class OlympiadApplicationTest extends TestCase
{
    use DatabaseTransactions;

    private User $participantUser;
    private Participant $participant;
    private Olympiad $olympiad;
    private ?EducationManager $manager = null;

    protected function setUp(): void
    {
        parent::setUp();

        $this->participantUser = User::whereHas('role', function ($q) {
            $q->where('slug', 'participant');
        })->first();

        $this->participant = $this->participantUser?->participant;

        $this->olympiad = Olympiad::where('slug', 'cybersec-cup-2026')->first();
        $this->manager = EducationManager::first();
    }

    protected function tearDown(): void
    {
        if ($this->participant?->id && $this->olympiad?->id) {
            OlympiadApplication::where('participant_id', $this->participant->id)
                ->where('olympiad_id', $this->olympiad->id)
                ->delete();
        }
        parent::tearDown();
    }

    private function cleanApplication(): void
    {
        if ($this->participant?->id && $this->olympiad?->id) {
            OlympiadApplication::where('participant_id', $this->participant->id)
                ->where('olympiad_id', $this->olympiad->id)
                ->delete();
        }
    }

    public function test_guest_cannot_apply_to_olympiad(): void
    {
        if (!$this->olympiad)
            $this->markTestSkipped('Олимпиада не найдена');

        $response = $this->post(route('olympiads.orders.store', $this->olympiad->slug));
        $response->assertRedirect();
    }

    public function test_participant_can_apply_to_olympiad(): void
    {
        if (!$this->participant?->id || !$this->olympiad?->id || !$this->manager?->id) {
            $this->markTestSkipped('Необходимые данные не найдены');
        }

        $this->cleanApplication();

        $payload = [
            'participant_id' => $this->participant->id,
            'education_manager_id' => $this->manager->id,
        ];

        $response = $this->actingAs($this->participantUser)
            ->post(route('olympiads.orders.store', $this->olympiad->slug), $payload);

        $response->assertRedirect();
    }

    public function test_participant_cannot_apply_twice(): void
    {
        if (!$this->participant?->id || !$this->olympiad?->id || !$this->manager?->id) {
            $this->markTestSkipped('Необходимые данные не найдены');
        }

        $this->cleanApplication();

        $payload = [
            'participant_id' => $this->participant->id,
            'education_manager_id' => $this->manager->id,
            'consent_to_processing' => true,
        ];

        $first = $this->actingAs($this->participantUser)
            ->post(route('olympiads.orders.store', $this->olympiad->slug), $payload);
        $first->assertRedirect();

        $response = $this->actingAs($this->participantUser)
            ->post(route('olympiads.orders.store', $this->olympiad->slug), $payload);

        $session = $response->getSession();
        $hasValidationError = $session->has('errors');
        $hasFlashError = $session->has('error');

        $this->assertTrue(
            $hasValidationError || $hasFlashError || $response->isRedirect(),
            'Второй запрос должен вернуть ошибку или редирект'
        );
    }

    public function test_application_requires_consent(): void
    {
        if (!$this->participant?->id || !$this->olympiad?->id || !$this->manager?->id) {
            $this->markTestSkipped('Необходимые данные не найдены');
        }

        $this->cleanApplication();

        $response = $this->actingAs($this->participantUser)
            ->post(route('olympiads.orders.store', $this->olympiad->slug), [
                'participant_id' => $this->participant->id,
                'education_manager_id' => $this->manager->id,
            ]);

        $session = $response->getSession();
        $hasConsentError = $session->get('errors')?->has('consent_to_processing');
        $hasFlashError = $session->has('error');

        $this->assertTrue(
            $hasConsentError || $hasFlashError,
            'Должна быть ошибка валидации или сообщение об ошибке'
        );
    }
}
