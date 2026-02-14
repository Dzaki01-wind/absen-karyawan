<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Absensi;

class AbsensiController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
        ]);

        Absensi::create([
            'user_id' => auth()->id(),
            'nama' => $request->nama,
            'tanggal' => $request->tanggal,
            'jam_masuk' => $request->jam_masuk,
            'catatan' => $request->catatan,
        ]);


        return redirect()->back()->with('success', 'Data absensi berhasil disimpan!');
    }
}