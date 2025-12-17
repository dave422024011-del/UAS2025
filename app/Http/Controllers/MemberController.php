<?php

namespace App\Http\Controllers;

use App\Models\Member;
use Illuminate\Http\Request;

class MemberController extends Controller
{
    /**
     * TAMPILKAN DAFTAR MEMBER (INDEX)
     */
    public function index(Request $request)
    {
        // 1. Logika Pencarian
        $query = Member::query();
        if ($request->has('search')) {
            $search = $request->search;
            $query->where('name', 'LIKE', "%{$search}%")
                  ->orWhere('email', 'LIKE', "%{$search}%")
                  ->orWhere('phone', 'LIKE', "%{$search}%");
        }

        // 2. Data Tabel (10 per halaman)
        $members = $query->latest()->paginate(10);

        // 3. Data Statistik
        $totalMembers = Member::count();
        $newMembersThisMonth = Member::whereMonth('created_at', now()->month)
                                     ->whereYear('created_at', now()->year)
                                     ->count();
        $topSpender = Member::orderBy('points', 'desc')->first();

        return view('members.index', compact('members', 'totalMembers', 'newMembersThisMonth', 'topSpender'));
    }

    /**
     * FORM TAMBAH MEMBER (CREATE)
     * Bagian ini yang tadi error karena hilang/belum ada
     */
    public function create()
    {
        return view('members.create');
    }

    /**
     * SIMPAN MEMBER BARU (STORE)
     */
    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            'name'   => 'required|min:3',
            'phone'  => 'required|numeric',
            'status' => 'required',
            // email opsional, jadi tidak wajib
        ]);

        // Simpan ke database
        Member::create($request->all());

        // Kembali ke halaman index dengan pesan sukses
        return redirect()->route('members.index')->with('success', 'Member berhasil ditambahkan!');
    }

    /**
     * FORM EDIT MEMBER (EDIT)
     */
    public function edit(string $id)
    {
        $member = Member::findOrFail($id);
        return view('members.edit', compact('member'));
    }

    /**
     * UPDATE MEMBER (UPDATE)
     */
    public function update(Request $request, string $id)
    {
        // Validasi
        $request->validate([
            'name'   => 'required|min:3',
            'phone'  => 'required|numeric',
            'status' => 'required',
        ]);

        // Cari dan update
        $member = Member::findOrFail($id);
        $member->update($request->all());

        return redirect()->route('members.index')->with('success', 'Data member berhasil diperbarui!');
    }

    /**
     * HAPUS MEMBER (DESTROY)
     */
    public function destroy(string $id)
    {
        $member = Member::findOrFail($id);
        $member->delete();

        return redirect()->route('members.index')->with('success', 'Member berhasil dihapus!');
    }
}