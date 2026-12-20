<?php

namespace App\Http\Controllers;

use App\Models\Favorite;
use Illuminate\Http\Request;

class FavoriteController extends Controller
{
    // Afficher les favoris de l'adhérent
    public function index(Request $request)
    {
        $member = $request->user()->member;

        if (!$member) {
            abort(403, 'Aucun profil adhérent associé.');
        }

        $favorites = Favorite::with('book.category')
            ->where('member_id', $member->id)
            ->latest()
            ->get();

        return view('member.favorites', compact('favorites'));
    }

    // Ajouter un livre aux favoris
    public function store(Request $request)
    {
        $validated = $request->validate([
            'book_id' => 'required|exists:books,id',
        ]);

        $member = $request->user()->member;

        if (!$member) {
            abort(403, 'Aucun profil adhérent associé.');
        }

        Favorite::firstOrCreate([
            'member_id' => $member->id,
            'book_id' => $validated['book_id'],
        ]);

        return back()->with('success', 'Livre ajouté aux favoris !');
    }

    // Retirer un livre des favoris
    public function destroy(Request $request, Favorite $favorite)
    {
        $member = $request->user()->member;

        if (!$member || (int) $favorite->member_id !== (int) $member->id) {
            abort(403);
        }

        $favorite->delete();

        return back()->with('success', 'Livre retiré des favoris.');
    }
}
