<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index()
    {
        $librarians = User::where('role', 'librarian')
            ->latest()
            ->get();

        return view('librarians.index', compact('librarians'));
    }

    public function create()
    {
        return view('librarians.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => $validated['password'],
            'role' => 'librarian',
        ]);

        return redirect()->route('librarians.index')
            ->with('success', 'Compte bibliothécaire créé avec succès.');
    }

    public function edit(User $librarian)
    {
        abort_unless($librarian->role === 'librarian', 404);

        return view('librarians.edit', compact('librarian'));
    }

    public function update(Request $request, User $librarian)
    {
        abort_unless($librarian->role === 'librarian', 404);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($librarian->id),
            ],
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        $librarian->name = $validated['name'];
        $librarian->email = $validated['email'];

        if (!empty($validated['password'])) {
            $librarian->password = $validated['password'];
        }

        $librarian->save();

        return redirect()->route('librarians.index')
            ->with('success', 'Compte bibliothécaire modifié avec succès.');
    }

    public function destroy(User $librarian)
    {
        abort_unless($librarian->role === 'librarian', 404);

        $librarian->delete();

        return redirect()->route('librarians.index')
            ->with('success', 'Compte bibliothécaire supprimé avec succès.');
    }
}
