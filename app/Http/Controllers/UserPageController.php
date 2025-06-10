<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserPageController extends Controller
{
    public function history()
    {
        // Ambil ID user yang sedang login
        $userId = Auth::id();

        // Ambil semua data peminjaman milik user tersebut
        // Pisahkan antara yang masih dipinjam dan yang sudah kembali
        $activeLoans = \App\Models\BookLoan::where('user_id', $userId)
                            ->where('status', 'DIPINJAM')
                            ->with('book') // Ambil juga data bukunya
                            ->latest('borrowed_at')
                            ->get();

        $finishedLoans = \App\Models\BookLoan::where('user_id', $userId)
                            ->where('status', 'DIKEMBALIKAN')
                            ->with('book')
                            ->latest('returned_at')
                            ->paginate(5); // Kita pakai pagination untuk riwayat lama

        // Kirim kedua data tersebut ke view
        return view('user.history', compact('activeLoans', 'finishedLoans'));
    }
}