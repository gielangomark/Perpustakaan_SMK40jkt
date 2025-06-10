<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    /**
     * Menampilkan daftar semua pengguna (siswa).
     */
    public function index()
    {
        // Ambil semua user yang BUKAN admin
        $users = User::where('is_admin', false)->latest()->paginate(10);
        return view('admin.users.index', compact('users'));
    }

    /**
     * Menampilkan profil detail dari satu pengguna.
     */
    public function show(User $user)
    {
        // Ambil data user beserta riwayat peminjamannya
        $user->load(['bookLoans.book']);
        return view('admin.users.show', compact('user'));
    }
}