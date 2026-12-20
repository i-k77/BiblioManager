<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class MemberRequestController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $member = $user->member;

        if (!$member) {
            abort(404, 'Aucune fiche adhérent associée à ce compte.');
        }

        $requests = $member->loans()
            ->with('book')
            ->whereIn('status', ['pending', 'borrowed', 'rejected'])
            ->latest()
            ->get();

        return view('member.requests', compact('requests'));
    }
}
