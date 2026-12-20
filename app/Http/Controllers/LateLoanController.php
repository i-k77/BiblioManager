<?php

namespace App\Http\Controllers;

use App\Models\Loan;

class LateLoanController extends Controller
{
    public function index()
    {
        $lateLoans = Loan::with(['book', 'member'])
            ->where('status', 'borrowed')
            ->whereDate('due_date', '<', now()->toDateString())
            ->orderBy('due_date', 'asc')
            ->get();

        $totalLateLoans = $lateLoans->count();

        $totalLateDays = $lateLoans->sum(function ($loan) {
            return $loan->due_date->diffInDays(now()->startOfDay());
        });

        return view('loans.late', compact(
            'lateLoans',
            'totalLateLoans',
            'totalLateDays'
        ));
    }
}
