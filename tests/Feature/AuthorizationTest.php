
<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('un visiteur non connecte est redirige vers login', function () {
    $response = $this->get('/categories');

    $response->assertRedirect('/login');
});

test('un adherent ne peut pas acceder a la gestion des livres', function () {
    $user = User::factory()->create([
        'role' => 'member',
    ]);

    $response = $this->actingAs($user)->get('/books');

    $response->assertForbidden();
});

test('un adherent ne peut pas acceder aux categories', function () {
    $user = User::factory()->create([
        'role' => 'member',
    ]);

    $response = $this->actingAs($user)->get('/categories');

    $response->assertForbidden();
});

test('un bibliothecaire ne peut pas gerer les categories', function () {
    $user = User::factory()->create([
        'role' => 'librarian',
    ]);

    $response = $this->actingAs($user)->get('/categories');

    $response->assertForbidden();
});

test('un administrateur est redirige vers le dashboard apres connexion', function () {
    $user = User::factory()->create([
        'role' => 'admin',
        'password' => bcrypt('password'),
    ]);

    $response = $this->post('/login', [
        'email' => $user->email,
        'password' => 'password',
    ]);

    $response->assertRedirect(route('dashboard'));
    $this->assertAuthenticatedAs($user);
});

test('un adherent est redirige vers son espace apres connexion', function () {
    $user = User::factory()->create([
        'role' => 'member',
        'password' => bcrypt('password'),
    ]);

    $response = $this->post('/login', [
        'email' => $user->email,
        'password' => 'password',
    ]);

    $response->assertRedirect(route('member.dashboard'));
    $this->assertAuthenticatedAs($user);
});

test('une connexion avec un mauvais mot de passe est refusee', function () {
    $user = User::factory()->create([
        'role' => 'admin',
    ]);

    $response = $this->post('/login', [
        'email' => $user->email,
        'password' => 'wrong-password',
    ]);

    $response->assertSessionHasErrors('email');
    $this->assertGuest();
});
