
<?php

use App\Models\User;
use App\Models\Member;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->admin = User::factory()->create([
        'role' => 'admin',
    ]);

    $this->actingAs($this->admin);
});

test('un administrateur peut ajouter un adherent', function () {
    $response = $this->post(route('members.store'), [
        'first_name' => 'Sara',
        'last_name' => 'Amrani',
        'email' => 'sara.test@example.com',
        'phone' => '0612345678',
        'address' => 'Marrakech',
        'registration_date' => '2026-12-17',
    ]);

    $response->assertRedirect(route('members.index'));

    $this->assertDatabaseHas('members', [
        'first_name' => 'Sara',
        'last_name' => 'Amrani',
        'email' => 'sara.test@example.com',
    ]);
});

test('un adherent ne peut pas etre ajoute sans prenom', function () {
    $response = $this->post(route('members.store'), [
        'first_name' => '',
        'last_name' => 'Amrani',
        'email' => 'test@example.com',
        'registration_date' => '2026-12-17',
    ]);

    $response->assertSessionHasErrors('first_name');

    $this->assertDatabaseMissing('members', [
        'email' => 'test@example.com',
    ]);
});

test('un administrateur peut modifier un adherent', function () {
    $member = Member::create([
        'first_name' => 'Sara',
        'last_name' => 'Amrani',
        'email' => 'sara@example.com',
        'registration_date' => '2026-12-17',
    ]);

    $response = $this->put(route('members.update', $member), [
        'first_name' => 'Imane',
        'last_name' => 'Sadik',
        'email' => 'imane@example.com',
        'phone' => '0612345678',
        'address' => 'Marrakech',
        'registration_date' => '2026-12-17',
    ]);

    $response->assertRedirect(route('members.index'));

    $this->assertDatabaseHas('members', [
        'id' => $member->id,
        'first_name' => 'Imane',
        'last_name' => 'Sadik',
        'email' => 'imane@example.com',
    ]);
});

test('un administrateur peut supprimer un adherent', function () {
    $member = Member::create([
        'first_name' => 'Ali',
        'last_name' => 'Test',
        'email' => 'ali@example.com',
        'registration_date' => '2026-12-17',
    ]);

    $response = $this->delete(route('members.destroy', $member));

    $response->assertRedirect(route('members.index'));

    $this->assertDatabaseMissing('members', [
        'id' => $member->id,
    ]);
});

test('un administrateur peut consulter la liste des adherents', function () {
    Member::create([
        'first_name' => 'Sara',
        'last_name' => 'Amrani',
        'email' => 'sara.list@example.com',
        'registration_date' => '2026-12-17',
    ]);

    $response = $this->get(route('members.index'));

    $response->assertOk();
    $response->assertSee('Sara');
    $response->assertSee('Amrani');
});
