@extends('layouts.app')

@section('content')
<div class="w-full max-w-md bg-white p-8 rounded-2xl shadow-lg">
    <h1 class="text-2xl font-bold text-blue-600 mb-6">Absen Masuk Karyawan</h1>

    <form action="{{ route('absen.store') }}" method="POST">
        @csrf
        <div class="mb-4">
            <label class="block mb-1 font-semibold">Pilih Karyawan</label>
            <select name="karyawan_id" class="w-full border rounded-lg p-2 focus:outline-none focus:ring-2 focus:ring-blue-400" required>
                <option value="">-- Pilih Karyawan --</option>
                @foreach($karyawans as $karyawan)
                    <option value="{{ $karyawan->id }}">{{ $karyawan->nama }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="w-full bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 rounded-lg transition">Absen Masuk</button>
    </form>
</div>
@endsection
