<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMemberRequest;
use App\Models\Member;
use Illuminate\Http\Request;

class MemberController extends Controller
{
    public function index()
    {
        $members = Member::paginate(10);
        return view('members.index', compact('members'));
    }

    public function create()
    {
        return view('members.create');
    }

    public function store(StoreMemberRequest $request)
    {
        $validated = $request->validated();
        Member::create($validated);
        return redirect()->route('members.index')->with('success', "Anggota \"{$validated['name']}\" berhasil ditambahkan.");
    }
    public function edit(string $id){
        $member = Member::findOrFail($id);
        return view('members.edit', compact('member'));
    }
    public function update(Request $request, string $id){
        $member = Member::findOrFail($id);
        $validated = $request->validated([
            'name' => 'required|string|max:100',
            'nim' => 'required|string|unique:members,nim,' . $member->id . '|max:20',
            'email' => 'required|email|unique:members,email,' . $member->id . '|max:100',
            'no_telp' => 'required|string|max:15',
            'alamat' => 'required|string',
            'status' => 'required|in:aktif,nonaktif',
        ]);
        $member->update($validated);
        return redirect()->route('members.index')->with('success', "Anggota \"{$validated['name']}\" berhasil diperbarui.");
    }
    public function destroy(string $id){
        $member = Member::findOrFail($id);
        $member->delete();
        return redirect()->route('members.index')->with('success', "Anggota berhasil dihapus.");
    }
    public function show(string $id){
        $member = Member::with(['loans.loanItems.book', 'loans.user'])->findOrFail($id);
        return view('members.show', compact('member'));
    }
}