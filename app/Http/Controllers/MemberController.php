<?php
namespace App\Http\Controllers;

use App\Models\Member;
use Illuminate\Http\Request;

class MemberController extends Controller
{
    public function index()
    {
        $members = Member::all();

        return view('members.index', compact('members'));
    }

    public function create()
    {
        return view('members.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:members,email',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'registration_date' => 'required|date',
        ]);

        Member::create($request->only([
            'first_name',
            'last_name',
            'email',
            'phone',
            'address',
            'registration_date',
        ]));

        return redirect()->route('members.index')
            ->with('success', 'Adhérent ajouté avec succès.');
    }

    public function edit(Member $member)
    {
        return view('members.edit', compact('member'));
    }

    public function update(Request $request, Member $member)
    {
        $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:members,email,' . $member->id,
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'registration_date' => 'required|date',
        ]);

        $member->update($request->only([
            'first_name',
            'last_name',
            'email',
            'phone',
            'address',
            'registration_date',
        ]));

        return redirect()->route('members.index')
            ->with('success', 'Adhérent modifié avec succès.');
    }

    public function destroy(Member $member)
    {
        $member->delete();

        return redirect()->route('members.index')
            ->with('success', 'Adhérent supprimé avec succès.');
    }
}
