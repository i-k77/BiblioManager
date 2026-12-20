<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Auth;

class MemberDashboardController extends Controller
{
    public function index()
    {
        /** @var User $user */
        $user = Auth::user();

        $member = $user->member;

        if (!$member) {
            abort(404, 'Aucune fiche adhérent associée à ce compte.');
        }

        // Historique des emprunts
        $loans = $member->loans()
            ->with('book')
            ->latest()
            ->get();

        // Nombre d'emprunts actifs
        $activeLoans = $loans
            ->where('status', 'borrowed')
            ->count();

        // Nombre d'emprunts retournés
        $returnedLoans = $loans
            ->where('status', 'returned')
            ->count();

        // Nombre d'emprunts en retard
        $lateLoans = $loans
            ->where('status', 'borrowed')
            ->filter(function ($loan) {
                return $loan->due_date->isPast()
                    && !$loan->due_date->isToday();
            })
            ->count();

        // Nombre de notifications non lues
        $unreadNotifications = $user->notifications()
            ->where('is_read', false)
            ->count();

        return view('member.dashboard', compact(
            'member',
            'loans',
            'activeLoans',
            'returnedLoans',
            'lateLoans',
            'unreadNotifications'
        ));
    }
}
