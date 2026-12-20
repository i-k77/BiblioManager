
<?php

use App\Models\User;
use App\Models\Book;
use App\Models\Loan;
use App\Models\Member;
use App\Models\Category;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->admin = User::factory()->create([
        'role' => 'admin',
    ]);

    $category = Category::create([
        'name' => 'Roman',
        'description' => 'Catégorie de test',
    ]);

    $this->book = Book::create([
        'title' => 'Le Petit Prince',
        'author' => 'Antoine de Saint-Exupéry',
        'isbn' => '9782070612758',
        'quantity' => 5,
        'category_id' => $category->id,
    ]);

    $this->member = Member::create([
        'first_name' => 'Sara',
        'last_name' => 'Amrani',
        'email' => 'sara@test.com',
        'registration_date' => '2026-01-01',
    ]);
});

test('un administrateur peut enregistrer un emprunt et le stock diminue', function () {
    $response = $this->actingAs($this->admin)->post(route('loans.store'), [
        'book_id' => $this->book->id,
        'member_id' => $this->member->id,
        'loan_date' => '2026-12-17',
        'due_date' => '2026-12-31',
    ]);

    $response->assertRedirect(route('loans.index'));

    $this->assertDatabaseHas('loans', [
        'book_id' => $this->book->id,
        'member_id' => $this->member->id,
        'status' => 'borrowed',
    ]);

    expect($this->book->fresh()->quantity)->toBe(4);
});

test('un emprunt est refuse si le livre est indisponible', function () {
    $this->book->update(['quantity' => 0]);

    $response = $this->actingAs($this->admin)->post(route('loans.store'), [
        'book_id' => $this->book->id,
        'member_id' => $this->member->id,
        'loan_date' => '2026-12-17',
        'due_date' => '2026-12-31',
    ]);

    $response->assertSessionHasErrors('book_id');

    $this->assertDatabaseCount('loans', 0);
    expect($this->book->fresh()->quantity)->toBe(0);
});

test('un emprunt ne peut pas avoir une date de retour avant la date de pret', function () {
    $response = $this->actingAs($this->admin)->post(route('loans.store'), [
        'book_id' => $this->book->id,
        'member_id' => $this->member->id,
        'loan_date' => '2026-12-20',
        'due_date' => '2026-12-19',
    ]);

    $response->assertSessionHasErrors('due_date');

    $this->assertDatabaseCount('loans', 0);
    expect($this->book->fresh()->quantity)->toBe(5);
});

test('le retour d un livre restaure le stock', function () {
    $this->book->update(['quantity' => 4]);

    $loan = Loan::create([
        'book_id' => $this->book->id,
        'member_id' => $this->member->id,
        'loan_date' => '2026-12-10',
        'due_date' => '2026-12-24',
        'status' => 'borrowed',
    ]);

    $response = $this->actingAs($this->admin)->put(route('loans.update', $loan), [
        'book_id' => $this->book->id,
        'member_id' => $this->member->id,
        'loan_date' => '2026-12-10',
        'due_date' => '2026-12-24',
        'return_date' => '2026-12-17',
        'status' => 'returned',
    ]);

    $response->assertRedirect(route('loans.index'));

    expect($loan->fresh()->status)->toBe('returned');
    expect($this->book->fresh()->quantity)->toBe(5);
});

test('la suppression d un emprunt en cours restaure le stock', function () {
    $this->book->update(['quantity' => 4]);

    $loan = Loan::create([
        'book_id' => $this->book->id,
        'member_id' => $this->member->id,
        'loan_date' => '2026-12-10',
        'due_date' => '2026-12-24',
        'status' => 'borrowed',
    ]);

    $response = $this->actingAs($this->admin)->delete(route('loans.destroy', $loan));

    $response->assertRedirect(route('loans.index'));

    $this->assertDatabaseMissing('loans', [
        'id' => $loan->id,
    ]);

    expect($this->book->fresh()->quantity)->toBe(5);
});

test('la suppression d un emprunt deja retourne ne modifie pas le stock', function () {
    $loan = Loan::create([
        'book_id' => $this->book->id,
        'member_id' => $this->member->id,
        'loan_date' => '2026-12-01',
        'due_date' => '2026-12-15',
        'return_date' => '2026-12-10',
        'status' => 'returned',
    ]);

    $response = $this->actingAs($this->admin)->delete(route('loans.destroy', $loan));

    $response->assertRedirect(route('loans.index'));

    expect($this->book->fresh()->quantity)->toBe(5);
});

test('un administrateur peut accepter une demande et le stock diminue', function () {
    $loan = Loan::create([
        'book_id' => $this->book->id,
        'member_id' => $this->member->id,
        'loan_date' => '2026-12-17',
        'due_date' => '2026-12-31',
        'status' => 'pending',
    ]);

    $response = $this->actingAs($this->admin)
        ->post("/emprunts/{$loan->id}/accepter");

    $response->assertRedirect(route('loans.index'));

    expect($loan->fresh()->status)->toBe('borrowed');
    expect($this->book->fresh()->quantity)->toBe(4);
});

test('un administrateur peut refuser une demande sans modifier le stock', function () {
    $loan = Loan::create([
        'book_id' => $this->book->id,
        'member_id' => $this->member->id,
        'loan_date' => '2026-12-17',
        'due_date' => '2026-12-31',
        'status' => 'pending',
    ]);

    $response = $this->actingAs($this->admin)
        ->delete("/emprunts/{$loan->id}/refuser");

    $response->assertRedirect(route('loans.index'));

    expect($loan->fresh()->status)->toBe('rejected');
    expect($this->book->fresh()->quantity)->toBe(5);
});
