@extends('layouts.app')

@section('content')
<div class="w-full max-w-4xl bg-white p-8 rounded-2xl shadow-lg">
    <h1 class="text-2xl font-bold text-blue-600 mb-6">Daftar Absen Karyawan</h1>

    <table class="w-full table-auto border border-gray-300">
        <thead class="bg-blue-100">
            <tr>
                <th class="border px-4 py-2">No</th>
                <th class="border px-4 py-2">Nama Karyawan</th>
                <th class="border px-4 py-2">Tanggal</th>
                <th class="border px-4 py-2">Waktu Masuk</th>
            </tr>
        </thead>
        <tbody>
            @foreach($absens as $index => $absen)
            <tr class="hover:bg-gray-100">
                <td class="border px-4 py-2 text-center">{{ $index + 1 }}</td>
                <td class="border px-4 py-2">{{ $absen->karyawan->nama }}</td>
                <td class="border px-4 py-2 text-center">{{ $absen->tanggal }}</td>
                <td class="border px-4 py-2 text-center">{{ $absen->waktu_masuk }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
