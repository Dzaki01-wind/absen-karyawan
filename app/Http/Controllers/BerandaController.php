<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Absensi;
use Illuminate\Support\Facades\Auth;

class BerandaController extends Controller
{
    public function index()
    {
        $userId = Auth::id();

        $hadir = Absensi::where('user_id', $userId)
            ->where('status', 'hadir')
            ->count();

        $terlambat = Absensi::where('user_id', $userId)
            ->where('status', 'terlambat')
            ->count();

        $izin = Absensi::where('user_id', $userId)
            ->where('status', 'izin')
            ->count();

        $riwayat = Absensi::where('user_id', $userId)
            ->orderBy('tanggal', 'desc')
            ->take(5)
            ->get();

        return view('beranda', compact('hadir', 'terlambat', 'izin', 'riwayat'));
    }
}
