
<?php

use App\Models\User;
use App\Models\Category;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->admin = User::factory()->create([
        'role' => 'admin',
    ]);

    $this->actingAs($this->admin);
});

test('un administrateur peut ajouter une categorie', function () {
    $response = $this->post(route('categories.store'), [
        'name' => 'Science-fiction',
        'description' => 'Romans de science-fiction',
    ]);

    $response->assertRedirect(route('categories.index'));

    $this->assertDatabaseHas('categories', [
        'name' => 'Science-fiction',
    ]);
});

test('une categorie ne peut pas etre ajoutee sans nom', function () {
    $response = $this->post(route('categories.store'), [
        'name' => '',
        'description' => 'Description test',
    ]);

    $response->assertSessionHasErrors('name');

    $this->assertDatabaseMissing('categories', [
        'description' => 'Description test',
    ]);
});

test('un administrateur peut modifier une categorie', function () {
    $category = Category::create([
        'name' => 'Ancienne categorie',
        'description' => 'Ancienne description',
    ]);

    $response = $this->put(route('categories.update', $category), [
        'name' => 'Nouvelle categorie',
        'description' => 'Nouvelle description',
    ]);

    $response->assertRedirect(route('categories.index'));

    $this->assertDatabaseHas('categories', [
        'id' => $category->id,
        'name' => 'Nouvelle categorie',
    ]);
});

test('un administrateur peut supprimer une categorie', function () {
    $category = Category::create([
        'name' => 'Categorie a supprimer',
        'description' => 'Test',
    ]);

    $response = $this->delete(route('categories.destroy', $category));

    $response->assertRedirect(route('categories.index'));

    $this->assertDatabaseMissing('categories', [
        'id' => $category->id,
    ]);
});

test('un administrateur peut consulter la liste des categories', function () {
    Category::create([
        'name' => 'Litterature',
        'description' => 'Romans et poesie',
    ]);

    $response = $this->get(route('categories.index'));

    $response->assertOk();
    $response->assertSee('Litterature');
});
