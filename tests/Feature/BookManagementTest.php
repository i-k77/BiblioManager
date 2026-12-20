
<?php

use App\Models\User;
use App\Models\Book;
use App\Models\Category;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->admin = User::factory()->create([
        'role' => 'admin',
    ]);

    $this->actingAs($this->admin);

    $this->category = Category::create([
        'name' => 'Informatique',
        'description' => 'Livres informatiques',
    ]);
});

test('un administrateur peut ajouter un livre', function () {
    $response = $this->post(route('books.store'), [
        'title' => 'Laravel pour debutants',
        'author' => 'Jean Dupont',
        'isbn' => '9781234567890',
        'description' => 'Introduction a Laravel',
        'publication_year' => 2025,
        'quantity' => 5,
        'category_id' => $this->category->id,
    ]);

    $response->assertRedirect(route('books.index'));

    $this->assertDatabaseHas('books', [
        'title' => 'Laravel pour debutants',
        'isbn' => '9781234567890',
        'quantity' => 5,
    ]);
});

test('un livre ne peut pas etre ajoute sans titre', function () {
    $response = $this->post(route('books.store'), [
        'title' => '',
        'author' => 'Jean Dupont',
        'isbn' => '9781234567891',
        'quantity' => 5,
        'category_id' => $this->category->id,
    ]);

    $response->assertSessionHasErrors('title');

    $this->assertDatabaseMissing('books', [
        'isbn' => '9781234567891',
    ]);
});

test('un administrateur peut modifier un livre', function () {
    $book = Book::create([
        'title' => 'Ancien titre',
        'author' => 'Jean Dupont',
        'isbn' => '9781234567892',
        'quantity' => 3,
        'category_id' => $this->category->id,
    ]);

    $response = $this->put(route('books.update', $book), [
        'title' => 'Nouveau titre',
        'author' => 'Jean Dupont',
        'isbn' => '9781234567892',
        'quantity' => 8,
        'category_id' => $this->category->id,
    ]);

    $response->assertRedirect(route('books.index'));

    $this->assertDatabaseHas('books', [
        'id' => $book->id,
        'title' => 'Nouveau titre',
        'quantity' => 8,
    ]);
});

test('un administrateur peut supprimer un livre', function () {
    $book = Book::create([
        'title' => 'Livre a supprimer',
        'author' => 'Jean Dupont',
        'isbn' => '9781234567893',
        'quantity' => 2,
        'category_id' => $this->category->id,
    ]);

    $response = $this->delete(route('books.destroy', $book));

    $response->assertRedirect(route('books.index'));

    $this->assertDatabaseMissing('books', [
        'id' => $book->id,
    ]);
});

test('le catalogue affiche les livres disponibles', function () {
    Book::create([
        'title' => 'Livre disponible',
        'author' => 'Auteur A',
        'isbn' => '9781234567894',
        'quantity' => 3,
        'category_id' => $this->category->id,
    ]);

    Book::create([
        'title' => 'Livre indisponible',
        'author' => 'Auteur B',
        'isbn' => '9781234567895',
        'quantity' => 0,
        'category_id' => $this->category->id,
    ]);

    $member = User::factory()->create([
        'role' => 'member',
    ]);

    $response = $this->actingAs($member)->get(route('member.catalog'));

    $response->assertOk();
    $response->assertSee('Livre disponible');
    $response->assertDontSee('Livre indisponible');
});
