<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login — ShopLaravel</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style> body { font-family: 'Inter', sans-serif; } </style>
</head>
<body class="bg-gray-900 min-h-screen flex items-center justify-center p-4">

<div class="w-full max-w-md">

    <div class="text-center mb-8">
        <div class="text-6xl mb-4">👑</div>
        <h1 class="text-3xl font-black text-white">Admin Panel</h1>
        <p class="text-gray-400 mt-2">Accès réservé aux administrateurs</p>
    </div>

    <div class="bg-gray-800 rounded-2xl shadow-2xl p-8 border border-gray-700">

        @if(session('error'))
            <div class="bg-red-500/20 text-red-400 p-3 rounded-xl mb-6 text-sm">
                ❌ {{ session('error') }}
            </div>
        @endif

        <form method="POST" action="{{ route('admin.login.post') }}">
            @csrf

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-300 mb-2">Email Admin</label>
                <input type="email" name="email" required autofocus
                       class="w-full bg-gray-700 border border-gray-600 text-white rounded-xl p-3 text-sm focus:outline-none focus:ring-2 focus:ring-yellow-400 transition"
                       placeholder="admin@shop.com">
                @error('email') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-300 mb-2">Mot de passe</label>
                <input type="password" name="password" required
                       class="w-full bg-gray-700 border border-gray-600 text-white rounded-xl p-3 text-sm focus:outline-none focus:ring-2 focus:ring-yellow-400 transition"
                       placeholder="••••••••">
                @error('password') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <button type="submit"
                    class="w-full bg-yellow-400 hover:bg-yellow-500 text-gray-900 py-3 rounded-xl font-bold transition text-base">
                👑 Accéder au panel
            </button>
        </form>

        <div class="mt-6 text-center">
            <a href="{{ route('catalog.index') }}"
               class="text-gray-400 hover:text-white text-sm transition">
                ← Retour au site
            </a>
        </div>
    </div>
</div>

</body>
</html>