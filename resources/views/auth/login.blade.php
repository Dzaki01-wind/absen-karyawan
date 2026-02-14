<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Tailwind CDN -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Custom animation -->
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
        .animate-fade-scale {
            animation: fadeScale 0.6s ease-out forwards;
        }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center bg-gradient-to-br from-blue-600 via-blue-700 to-indigo-900">

<div class="w-full max-w-sm bg-white/95 backdrop-blur-lg rounded-2xl shadow-2xl p-8 animate-fade-scale">

    <!-- Title -->
    <h2 class="text-3xl font-bold text-center text-blue-800 mb-6">
        Login
    </h2>

    <!-- Error -->
    @if(session('error'))
        <div class="mb-4 text-sm text-red-600 bg-red-100 px-4 py-2 rounded-lg text-center">
            {{ session('error') }}
        </div>
    @endif

    <!-- Form -->
    <form method="POST" action="/login" class="space-y-4">
        @csrf

        <!-- Email -->
        <div>
            <input
                type="email"
                name="email"
                placeholder="Email"
                required
                class="w-full px-4 py-3 rounded-xl border border-blue-300
                       focus:outline-none focus:ring-2 focus:ring-blue-500
                       transition duration-300"
            >
        </div>

        <!-- Password -->
        <div>
            <input
                type="password"
                name="password"
                placeholder="Password"
                required
                class="w-full px-4 py-3 rounded-xl border border-blue-300
                       focus:outline-none focus:ring-2 focus:ring-blue-500
                       transition duration-300"
            >
        </div>

        <!-- Button -->
        <button
            type="submit"
            class="w-full py-3 rounded-xl bg-blue-600 text-white font-semibold
                   hover:bg-blue-700 hover:-translate-y-0.5
                   active:scale-95 transition-all duration-300 shadow-lg"
        >
            Login
        </button>
    </form>

    <!-- Register -->
    <p class="text-center text-sm text-gray-600 mt-6">
        Belum punya akun?
        <a href="/register" class="text-blue-600 font-semibold hover:underline">
            Register
        </a>
    </p>

</div>

</body>
</html>
