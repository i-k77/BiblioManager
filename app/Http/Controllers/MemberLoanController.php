<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Loan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class MemberLoanController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'book_id' => 'required|exists:books,id',
        ]);

        $user = Auth::user();
        $member = $user->member;

        if (!$member) {
            abort(403, 'Aucune fiche adhérent associée à ce compte.');
        }

        DB::transaction(function () use ($request, $member) {

            $book = Book::whereKey($request->book_id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($book->quantity < 1) {
                throw ValidationException::withMessages([
                    'book_id' => 'Ce livre n’est plus disponible.',
                ]);
            }

            $existingLoan = Loan::where('member_id', $member->id)
                ->where('book_id', $book->id)
                ->whereIn('status', ['pending', 'borrowed'])
                ->exists();

            if ($existingLoan) {
                throw ValidationException::withMessages([
                    'book_id' => 'Tu as déjà une demande en attente ou un emprunt actif pour ce livre.',
                ]);
            }

            Loan::create([
                'book_id' => $book->id,
                'member_id' => $member->id,
                'loan_date' => now()->toDateString(),
                'due_date' => now()->addDays(14)->toDateString(),
                'status' => 'pending',
            ]);
        });

        return redirect()
            ->route('member.catalog')
            ->with('success', 'Ta demande d’emprunt a été envoyée avec succès. Elle est en attente de validation.');
    }
}
