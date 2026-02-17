<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Absensi;
use Carbon\Carbon;

class AbsensiController extends Controller
{

    public function store(Request $request)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'jam_masuk' => 'required',
            'catatan' => 'nullable|string'
        ]);

        Absensi::create([
            'user_id' => auth()->id(),
            'nama' => auth()->user()->name,   
            'tanggal' => $request->tanggal,
            'jam_masuk' => $request->jam_masuk,
            'catatan' => $request->catatan,
            'status' => 'hadir'
        ]);

        return redirect()->back()->with('success', 'Absen masuk berhasil!');
    }



    public function pulangStore(Request $request)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'jam_pulang' => 'required',
            'catatan' => 'nullable|string'
        ]);

        $absensi = Absensi::where('user_id', auth()->id())
            ->whereDate('tanggal', $request->tanggal)
            ->first();

        if (!$absensi) {
            return redirect()->back()->with('error', 'Anda belum absen masuk hari ini!');
        }

        $absensi->update([
            'jam_keluar' => $request->jam_pulang,
            'catatan' => $request->catatan
        ]);

        return redirect()->route('beranda')
            ->with('success', 'Absen pulang berhasil!');
    }

    public function destroy($id)
    {
        $absensi = Absensi::findOrFail($id);
        $absensi->delete();

        return redirect()->route('beranda')
            ->with('success', 'Data absensi berhasil dihapus!');
    }
}
