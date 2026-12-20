<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MemberDashboardController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\LoanController;
use App\Http\Controllers\LateLoanController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\MemberLoanController;
use App\Http\Controllers\MemberRequestController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\MemberProfileController;

// Page d'accueil
Route::get('/', function () {
    return view('welcome');
});

// Authentification
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {

    // Espace adhérent
    Route::middleware('role:member')->group(function () {

        Route::get('/mon-espace', [MemberDashboardController::class, 'index'])
            ->name('member.dashboard');

        // Catalogue des livres
        Route::get('/catalogue', [BookController::class, 'catalog'])
            ->name('member.catalog');

        // Notifications
        Route::get('/mes-notifications', [NotificationController::class, 'index'])
            ->name('notifications.index');

        Route::patch('/notifications/{id}/lire', [NotificationController::class, 'markAsRead'])
            ->name('notifications.read');

        Route::patch('/notifications/lire-tout', [NotificationController::class, 'markAllAsRead'])
            ->name('notifications.readAll');
            Route::post('/mes-demandes-emprunt', [MemberLoanController::class, 'store'])
            ->name('member.loans.store');
            Route::get('/mes-demandes', [MemberRequestController::class, 'index'])
            ->name('member.requests');
            Route::get('/catalogue/{book}', [BookController::class, 'showCatalog'])
    ->name('member.books.show');
    Route::get('/mes-favoris', [FavoriteController::class, 'index'])
    ->name('member.favorites');

Route::post('/mes-favoris', [FavoriteController::class, 'store'])
    ->name('member.favorites.store');

Route::delete('/mes-favoris/{favorite}', [FavoriteController::class, 'destroy'])
    ->name('member.favorites.destroy');
    // Profil de l'adhérent
Route::get('/mon-profil', [MemberProfileController::class, 'edit'])
    ->name('member.profile.edit');

Route::patch('/mon-profil', [MemberProfileController::class, 'update'])
    ->name('member.profile.update');
    Route::patch('/mon-profil/mot-de-passe', [MemberProfileController::class, 'updatePassword'])
    ->name('member.profile.password');
    });

    // Espace administrateur et bibliothécaire
    Route::middleware('role:admin,librarian')->group(function () {

        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');

        Route::resource('books', BookController::class);

        Route::resource('loans', LoanController::class);

        Route::get('/emprunts-en-retard', [LateLoanController::class, 'index'])
            ->name('loans.late');
            Route::post('/emprunts/{loan}/accepter', [LoanController::class, 'acceptRequest'])
    ->name('loans.accept');

Route::delete('/emprunts/{loan}/refuser', [LoanController::class, 'rejectRequest'])
    ->name('loans.reject');
    });

   // Espace administrateur uniquement
Route::middleware('role:admin')->group(function () {

    Route::resource('categories', CategoryController::class);

    Route::resource('members', MemberController::class);

    // Gestion des comptes bibliothécaires
   Route::resource('librarians', UserController::class)
    ->parameters(['librarians' => 'librarian'])
    ->except(['show']);
});
});
