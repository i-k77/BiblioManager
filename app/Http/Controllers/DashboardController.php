<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use App\Models\Member;
use App\Models\Loan;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $totalBooks = Book::sum('quantity');
        $totalTitles = Book::count();
        $totalMembers = Member::count();
        $totalCategories = Category::count();

        $activeLoans = Loan::where('status', 'borrowed')->count();
        $returnedLoans = Loan::where('status', 'returned')->count();

        $lateLoans = Loan::where('status', 'borrowed')
            ->whereDate('due_date', '<', now())
            ->count();

        $recentLoans = Loan::with(['book', 'member'])
            ->latest()
            ->take(5)
            ->get();

        $loanStatistics = Loan::select(
                DB::raw('YEAR(loan_date) as year'),
                DB::raw('MONTH(loan_date) as month'),
                DB::raw('COUNT(*) as total')
            )
            ->where('loan_date', '>=', now()->subMonths(5)->startOfMonth())
            ->groupBy('year', 'month')
            ->orderBy('year')
            ->orderBy('month')
            ->get();

        $chartLabels = [];
        $chartData = [];

        for ($i = 5; $i >= 0; $i--) {
            $date = now()->subMonths($i);

            $chartLabels[] = $date->translatedFormat('M Y');

            $statistic = $loanStatistics->first(function ($item) use ($date) {
                return $item->year == $date->year
                    && $item->month == $date->month;
            });

            $chartData[] = $statistic ? $statistic->total : 0;
        }

        return view('admin.dashboard', compact(
            'totalBooks',
            'totalTitles',
            'totalMembers',
            'totalCategories',
            'activeLoans',
            'returnedLoans',
            'lateLoans',
            'recentLoans',
            'chartLabels',
            'chartData'
        ));
    }
}
