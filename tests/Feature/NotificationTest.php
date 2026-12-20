
<?php

use App\Models\User;
use App\Models\Notification;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->member = User::factory()->create([
        'role' => 'member',
    ]);

    $this->otherMember = User::factory()->create([
        'role' => 'member',
    ]);

    $this->notification = Notification::create([
        'user_id' => $this->member->id,
        'title' => 'Rappel de retour',
        'message' => 'Merci de retourner votre livre.',
        'type' => 'info',
        'is_read' => false,
    ]);
});

test('un adherent peut consulter ses notifications', function () {
    $response = $this->actingAs($this->member)
        ->get('/mes-notifications');

    $response->assertOk();
    $response->assertSee('Rappel de retour');
});

test('un adherent peut marquer une notification comme lue', function () {
    $response = $this->actingAs($this->member)
        ->patch("/notifications/{$this->notification->id}/lire");

    $response->assertRedirect();

    expect($this->notification->fresh()->is_read)->toBeTrue();
});

test('un adherent peut marquer toutes ses notifications comme lues', function () {
    Notification::create([
        'user_id' => $this->member->id,
        'title' => 'Deuxième notification',
        'message' => 'Deuxième message.',
        'type' => 'info',
        'is_read' => false,
    ]);

    $response = $this->actingAs($this->member)
        ->patch('/notifications/lire-tout');

    $response->assertRedirect();

    expect(
        $this->member->notifications()
            ->where('is_read', false)
            ->count()
    )->toBe(0);
});

test('un adherent ne peut pas lire la notification d un autre adherent', function () {
    $response = $this->actingAs($this->otherMember)
        ->patch("/notifications/{$this->notification->id}/lire");

    $response->assertNotFound();

    expect($this->notification->fresh()->is_read)->toBeFalse();
});

test('un visiteur non connecte ne peut pas consulter les notifications', function () {
    $response = $this->get('/mes-notifications');

    $response->assertRedirect('/login');
});
