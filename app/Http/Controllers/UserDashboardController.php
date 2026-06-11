<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserDashboardController extends Controller
{
    public function index()
    {
        $userId = auth()->id();
        
        $peminjamanAktifCount = \App\Models\Peminjaman::where('user_id', $userId)
            ->whereIn('status', ['dipinjam', 'pending'])
            ->count();
            
        $riwayatSelesaiCount = \App\Models\Peminjaman::where('user_id', $userId)
            ->where('status', 'kembali')
            ->count();

        return view('dashboard', compact('peminjamanAktifCount', 'riwayatSelesaiCount'));
    }
}
