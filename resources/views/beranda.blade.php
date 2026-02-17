<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beranda Absensi</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @keyframes fadeScale {
            from {
                opacity: 0;
                transform: scale(0.95) translateY(20px);
            }

            to {
                opacity: 1;
                transform: scale(1) translateY(0);
            }
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateX(-20px);
            }

            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .animate-fade-scale {
            animation: fadeScale 0.6s ease-out forwards;
        }

        .animate-slideIn {
            animation: slideIn 0.5s ease-out forwards;
        }
    </style>
</head>

<body class="min-h-screen bg-gradient-to-br from-blue-600 via-blue-700 to-indigo-900 font-sans overflow-y-auto">

    <div class="container mx-auto px-4 py-8 max-w-6xl">

        <!-- Header -->
        <header class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 animate-fade-scale">
            <div class="mb-4 md:mb-0">
                <h1 class="text-3xl md:text-4xl font-bold text-white">Sistem Absensi</h1>
                <p class="text-blue-100 text-sm md:text-base">PT Charilda</p>
            </div>
            <a href="/logout"
                class="bg-white text-blue-700 px-6 py-2.5 rounded-xl font-semibold hover:bg-blue-50 transition-all duration-300 hover:scale-105 hover:shadow-lg">
                Logout
            </a>
        </header>

        <!-- Absensi Hari Ini Card -->
        <div class="bg-white/95 backdrop-blur-md rounded-2xl p-6 md:p-8 mb-6 shadow-2xl animate-fade-scale">
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6">
                <div class="mb-4 md:mb-0">
                    <h2 class="text-2xl font-bold text-gray-800 mb-3">Absensi Hari Ini</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3 text-gray-600">
                        <div class="flex items-center space-x-2">
                            <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z">
                                </path>
                            </svg>
                            <span><strong>Tanggal:</strong> {{ $hariIni?->tanggal ?? now()->format('d M Y') }}</span>
                        </div>
                        <div class="flex items-center space-x-2">
                            <svg class="w-5 h-5 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            <span><strong>Status:</strong>
                                <span class="text-amber-600 font-semibold">
                                    {{ $hariIni?->status ?? 'Belum Absen' }}
                                </span>
                            </span>
                        </div>
                        <div class="flex items-center space-x-2">
                            <svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                            </svg>
                            <span><strong>Jam Masuk:</strong> {{ $hariIni?->jam_masuk ?? '-' }}</span>
                        </div>
                        <div class="flex items-center space-x-2">
                            <svg class="w-5 h-5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M7 16l-4-4m0 0l4-4m-4 4h18"></path>
                            </svg>
                            <span><strong>Jam Pulang:</strong> {{ $hariIni?->jam_keluar ?? '-' }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="flex flex-col sm:flex-row gap-3">
                <a href="{{ route('absen.masuk') }}" class="flex-1">
                    <button
                        class="w-full bg-gradient-to-r from-green-500 to-emerald-600 text-white px-6 py-3 rounded-xl font-semibold hover:from-green-600 hover:to-emerald-700 transition-all duration-300 hover:scale-105 hover:shadow-lg flex items-center justify-center space-x-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1">
                            </path>
                        </svg>
                        <span>Absen Masuk</span>
                    </button>
                </a>

                <a href="{{ route('absen.pulang') }}" class="flex-1">
                    <button
                        class="w-full bg-gradient-to-r from-red-500 to-rose-600 text-white px-6 py-3 rounded-xl font-semibold hover:from-red-600 hover:to-rose-700 transition-all duration-300 hover:scale-105 hover:shadow-lg flex items-center justify-center space-x-2">
                        <span>Absen Pulang</span>
                    </button>
                </a>

            </div>

            <!-- Statistik -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                <div class="bg-white/95 backdrop-blur-md p-6 rounded-2xl shadow-lg animate-slideIn">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-500 text-sm font-medium mb-1">Hadir</p>
                            <h3 class="text-4xl font-bold text-green-600">{{ $hadir }}</h3>
                        </div>
                        <div class="bg-green-100 p-4 rounded-2xl">
                            <!-- icon -->
                        </div>
                    </div>
                </div>

                <div class="bg-white/95 backdrop-blur-md p-6 rounded-2xl shadow-lg animate-slideIn">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-500 text-sm font-medium mb-1">Terlambat</p>
                            <h3 class="text-4xl font-bold text-amber-600">{{ $terlambat }}</h3>
                        </div>
                        <div class="bg-amber-100 p-4 rounded-2xl">
                            <!-- icon -->
                        </div>
                    </div>
                </div>

                <div class="bg-white/95 backdrop-blur-md p-6 rounded-2xl shadow-lg animate-slideIn">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-500 text-sm font-medium mb-1">Izin</p>
                            <h3 class="text-4xl font-bold text-blue-600">{{ $izin }}</h3>
                        </div>
                        <div class="bg-blue-100 p-4 rounded-2xl">
                            <!-- icon -->
                        </div>
                    </div>
                </div>
            </div>

            <!-- Riwayat Absensi -->
            <div class="bg-white/95 backdrop-blur-md rounded-2xl shadow-2xl overflow-hidden animate-fade-scale">
                <div class="p-6 bg-blue-600 rounded-t-2xl">
                    <h2 class="text-2xl font-bold text-white">Riwayat Absensi</h2>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-gray-800">
                        <thead class="bg-gray-100">
                             <tr>
                                <th class="px-6 py-3 text-left text-sm font-semibold uppercase">Tanggal</th>
                                <th class="px-6 py-3 text-center text-sm font-semibold uppercase">Masuk</th>
                                <th class="px-6 py-3 text-center text-sm font-semibold uppercase">Pulang</th>
                                <th class="px-6 py-3 text-center text-sm font-semibold uppercase">Status</th>
                                <th class="px-6 py-3 text-center text-sm font-semibold uppercase">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @foreach($riwayat as $data)
                                <tr class="hover:bg-blue-50 transition-colors">
                                     <td class="px-6 py-4">
                                        {{ \Carbon\Carbon::parse($data->tanggal)->format('d M Y') }}
                                     </td>

                                    <td class="px-6 py-4 text-center text-green-800">
                                        {{ $data->jam_masuk ?? '-' }}
                                    </td>

                                     <td class="px-6 py-4 text-center text-blue-800">
                                         {{ $data->jam_keluar ?? '-' }}
                                     </td>

                                    <td class="px-6 py-4 text-center">
                                        @if($data->status == 'hadir')
                                         <span class="inline-flex px-3 py-1 rounded-full text-sm font-semibold bg-green-100 text-green-800">
                                             Tepat Waktu
                                            </span>
                                            @elseif($data->status == 'terlambat')
                                    <span class="inline-flex px-3 py-1 rounded-full text-sm font-semibold bg-amber-100 text-amber-800">
                                        Terlambat
                                    </span>
                                         @else
                                    <span class="inline-flex px-3 py-1 rounded-full text-sm font-semibold bg-blue-100 text-blue-800">
                                            {{ ucfirst($data->status) }}
                                    </span>
                                @endif
                            </td>

                    <!-- ✅ KOLOM HAPUS -->
                    <td class="px-6 py-4 text-center">
                        <form action="{{ route('absensi.destroy', $data->id) }}"
                            method="POST"
                                onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                    @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="bg-red-500 hover:bg-red-600 text-white px-4 py-1 rounded-lg text-sm shadow transition">
                                            Hapus
                                        </button>
                                     </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
</body>

</html>