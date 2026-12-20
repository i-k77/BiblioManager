<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use App\Models\Book;
use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class LoanController extends Controller
{
    public function index(Request $request)
    {
        // Demandes en attente de validation
        $pendingLoans = Loan::with(['book', 'member'])
            ->where('status', 'pending')
            ->latest()
            ->get();

        // Liste des emprunts classiques
        $query = Loan::with(['book', 'member'])
            ->where('status', '!=', 'pending');

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->whereHas('book', function ($bookQuery) use ($search) {
                    $bookQuery->where('title', 'like', "%{$search}%");
                })
                ->orWhereHas('member', function ($memberQuery) use ($search) {
                    $memberQuery->where('first_name', 'like', "%{$search}%")
                        ->orWhere('last_name', 'like', "%{$search}%");
                });
            });
        }

        if ($request->status === 'borrowed') {
            $query->where('status', 'borrowed');
        } elseif ($request->status === 'returned') {
            $query->where('status', 'returned');
        } elseif ($request->status === 'late') {
            $query->where('status', 'borrowed')
                ->whereDate('due_date', '<', now()->toDateString());
        }

        $loans = $query->latest()
            ->paginate(10)
            ->withQueryString();

        return view('loans.index', compact('loans', 'pendingLoans'));
    }

    public function acceptRequest(Loan $loan)
    {
        DB::transaction(function () use ($loan) {

            $loan = Loan::whereKey($loan->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($loan->status !== 'pending') {
                throw ValidationException::withMessages([
                    'request' => 'Cette demande a déjà été traitée.',
                ]);
            }

            $book = Book::whereKey($loan->book_id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($book->quantity < 1) {
                throw ValidationException::withMessages([
                    'request' => 'Ce livre n’est plus disponible.',
                ]);
            }

            // Diminuer le stock uniquement à l'acceptation
            $book->decrement('quantity');

            $loan->update([
                'loan_date' => now()->toDateString(),
                'due_date' => now()->addDays(14)->toDateString(),
                'return_date' => null,
                'status' => 'borrowed',
            ]);
        });

        return redirect()->route('loans.index')
            ->with('success', 'Demande acceptée. Le livre a été attribué à l’adhérent.');
    }

   public function rejectRequest(Loan $loan)
{
    if ($loan->status !== 'pending') {
        return redirect()
            ->route('loans.index')
            ->with('success', 'Cette demande a déjà été traitée.');
    }

    $loan->update([
        'status' => 'rejected',
    ]);

    return redirect()
        ->route('loans.index')
        ->with('success', 'La demande a été refusée.');
}

    public function create()
    {
        $books = Book::all();
        $members = Member::all();

        return view('loans.create', compact('books', 'members'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'book_id' => 'required|exists:books,id',
            'member_id' => 'required|exists:members,id',
            'loan_date' => 'required|date',
            'due_date' => 'required|date|after_or_equal:loan_date',
        ]);

        DB::transaction(function () use ($request) {

            $book = Book::whereKey($request->book_id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($book->quantity < 1) {
                throw ValidationException::withMessages([
                    'book_id' => 'Ce livre n’est plus disponible.',
                ]);
            }

            $book->decrement('quantity');

            Loan::create([
                'book_id' => $book->id,
                'member_id' => $request->member_id,
                'loan_date' => $request->loan_date,
                'due_date' => $request->due_date,
                'status' => 'borrowed',
            ]);
        });

        return redirect()->route('loans.index')
            ->with('success', 'Emprunt enregistré avec succès.');
    }

    public function show(Loan $loan)
    {
        return view('loans.show', compact('loan'));
    }

    public function edit(Loan $loan)
    {
        $books = Book::all();
        $members = Member::all();

        return view('loans.edit', compact('loan', 'books', 'members'));
    }

    public function update(Request $request, Loan $loan)
    {
        $request->validate([
            'book_id' => 'required|exists:books,id',
            'member_id' => 'required|exists:members,id',
            'loan_date' => 'required|date',
            'due_date' => 'required|date|after_or_equal:loan_date',
            'return_date' => 'nullable|date|after_or_equal:loan_date',
            'status' => 'required|in:borrowed,returned',
        ]);

        DB::transaction(function () use ($request, $loan) {

            $loan = Loan::whereKey($loan->id)
                ->lockForUpdate()
                ->firstOrFail();

            $oldBookId = $loan->book_id;
            $oldStatus = $loan->status;

            $newBookId = $request->book_id;
            $newStatus = $request->status;

            $bookIds = array_unique([$oldBookId, $newBookId]);
            sort($bookIds);

            $books = Book::whereIn('id', $bookIds)
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            if ($oldStatus === 'borrowed') {
                $books[$oldBookId]->increment('quantity');
            }

            if ($newStatus === 'borrowed') {
                if ($books[$newBookId]->quantity < 1) {
                    throw ValidationException::withMessages([
                        'book_id' => 'Ce livre n’est plus disponible.',
                    ]);
                }

                $books[$newBookId]->decrement('quantity');
            }

            $loan->update([
                'book_id' => $newBookId,
                'member_id' => $request->member_id,
                'loan_date' => $request->loan_date,
                'due_date' => $request->due_date,
                'return_date' => $newStatus === 'returned'
                    ? ($request->return_date ?: now()->toDateString())
                    : null,
                'status' => $newStatus,
            ]);
        });

        return redirect()->route('loans.index')
            ->with('success', 'Emprunt modifié avec succès.');
    }

    public function destroy(Loan $loan)
    {
        DB::transaction(function () use ($loan) {

            $loan = Loan::whereKey($loan->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($loan->status === 'borrowed') {
                $book = Book::whereKey($loan->book_id)
                    ->lockForUpdate()
                    ->firstOrFail();

                $book->increment('quantity');
            }

            $loan->delete();
        });

        return redirect()->route('loans.index')
            ->with('success', 'Emprunt supprimé avec succès.');
    }
}
