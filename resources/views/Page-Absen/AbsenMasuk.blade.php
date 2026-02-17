<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Presensi Masuk - PT Charilda</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @keyframes fadeUp {
            from {
                opacity: 0;
                transform: translateY(30px) scale(0.97);
            }

            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        .animate-fade-up {
            animation: fadeUp 0.6s ease-out forwards;
        }
    </style>
</head>

<body
    class="min-h-screen bg-gradient-to-br from-blue-700 via-indigo-800 to-slate-900 flex items-center justify-center p-4">

    <div class="w-full max-w-md animate-fade-up">

        <a href="{{ route('beranda') }}"
            class="inline-flex items-center gap-2 mb-6 px-4 py-2 rounded-xl bg-white/10 backdrop-blur-md text-white text-sm font-semibold hover:bg-white/20 transition shadow-lg">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
            </svg>
            <span>Kembali ke Beranda</span>
        </a>

        <div class="bg-white/90 backdrop-blur-xl rounded-3xl shadow-2xl overflow-hidden">
            <div class="bg-gradient-to-r from-blue-600 to-indigo-700 px-6 py-6 text-center text-white">
                <h2 class="text-xl font-extrabold uppercase tracking-wider">Presensi Masuk</h2>
                <p class="text-blue-100 text-sm mt-1" id="current-date-text"></p>
            </div>

            <div class="p-8">
                @if(session('success'))
                    <div class="p-4 bg-green-100 border-l-4 border-green-500 text-green-800 rounded-lg animate-fade-up">
                        {{ session('success') }}
                    </div>
                @endif

                @if(session('error'))
                    <div class="p-4 bg-red-100 border-l-4 border-red-500 text-red-800 rounded-lg animate-fade-up">
                        {{ session('error') }}
                    </div>
                @endif


                <div class="flex items-center gap-3 mb-6">
                    <div
                        class="w-12 h-12 rounded-full bg-blue-500 flex items-center justify-center text-white font-bold">
                        {{ strtoupper(auth()->user()->name[0]) }}
                    </div>
                    <div>
                        <p class="text-white font-semibold">{{ auth()->user()->name }}</p>
                        <p class="text-blue-200 text-sm">{{ auth()->user()->email }}</p>
                    </div>
                </div>


                <form action="{{ route('absen.masuk.store') }}" method="POST" class="space-y-5">
                    @csrf

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="text-sm font-semibold text-gray-700 block mb-1">Tanggal</label>
                            <input type="date" name="tanggal" id="tanggal" value="{{ now()->format('Y-m-d') }}" readonly
                                class="w-full px-3 py-3 rounded-xl border border-gray-300 bg-gray-100 text-gray-700 cursor-not-allowed">
                        </div>
                        <div>
                            <label class="text-sm font-semibold text-gray-700 block mb-1">Jam Masuk</label>
                            <input type="time" name="jam_masuk" id="jam_masuk" value="{{ now()->format('H:i') }}"
                                readonly
                                class="w-full px-3 py-3 rounded-xl border border-gray-300 bg-gray-100 text-gray-700 cursor-not-allowed">
                        </div>
                    </div>

                    <div>
                        <label class="text-sm font-semibold text-gray-700 block mb-1">Catatan</label>
                        <textarea name="catatan" id="catatan" rows="3" placeholder="Contoh: WFO atau tugas luar"
                            class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-blue-500 outline-none bg-white text-gray-800 text-sm shadow-sm resize-none transition-all"></textarea>
                    </div>

                    <button class="w-full bg-gradient-to-r from-blue-600 to-indigo-700
              text-white py-4 rounded-2xl font-extrabold text-lg
              hover:from-blue-700 hover:to-indigo-800
              shadow-lg hover:shadow-xl transition-all duration-300
              active:scale-95">
                        Kirim Absensi
                    </button>

                </form>
            </div>
        </div>

        <p class="text-center text-white/50 text-xs mt-6">© 2026 PT Charilda • Presence System</p>
    </div>

    <script>
        document.getElementById('current-date-text').innerText = new Date().toLocaleDateString('id-ID', { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' });
        window.onload = function () {
            const sekarang = new Date();
            const tahun = sekarang.getFullYear();
            const bulan = String(sekarang.getMonth() + 1).padStart(2, '0');
            const hari = String(sekarang.getDate()).padStart(2, '0');
            const jam = String(sekarang.getHours()).padStart(2, '0');
            const menit = String(sekarang.getMinutes()).padStart(2, '0');
            document.getElementById('tanggal').value = `${tahun}-${bulan}-${hari}`;
            document.getElementById('jam_masuk').value = `${jam}:${menit}`;
        };
    </script>

</body>

</html>