<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Tailwind CDN -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Custom animation (sama seperti login) -->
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
        Register
    </h2>

    <!-- Form -->
    <form method="POST" action="/register" class="space-y-4">
        @csrf

        <!-- Name -->
        <div>
            <input
                type="text"
                name="name"
                placeholder="Nama"
                required
                class="w-full px-4 py-3 rounded-xl border border-blue-300
                       focus:outline-none focus:ring-2 focus:ring-blue-500
                       transition duration-300"
            >
        </div>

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
            Register
        </button>
    </form>

    <!-- Login link -->
    <p class="text-center text-sm text-gray-600 mt-6">
        Sudah punya akun?
        <a href="/login" class="text-blue-600 font-semibold hover:underline">
            Login
        </a>
    </p>

</div>
</body>
</html>
