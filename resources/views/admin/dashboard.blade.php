<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel — ShopLaravel</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style> body { font-family: 'Inter', sans-serif; } </style>
</head>
<body class="bg-gray-900 text-white min-h-screen">

{{-- SIDEBAR --}}
<div class="flex min-h-screen">
    <aside class="w-64 bg-gray-800 flex-shrink-0 flex flex-col">
        <div class="p-6 border-b border-gray-700">
            <h1 class="text-xl font-black bg-gradient-to-r from-blue-400 to-purple-400 bg-clip-text text-transparent">
                👑 Admin Panel
            </h1>
            <p class="text-gray-400 text-xs mt-1">ShopLaravel</p>
        </div>
        <nav class="flex-1 p-4 space-y-1">
            <a href="{{ route('admin.dashboard') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl bg-blue-600 text-white font-medium text-sm">
                📊 Dashboard
            </a>
            <a href="{{ route('admin.users') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl text-gray-300 hover:bg-gray-700 font-medium text-sm transition">
                👥 Utilisateurs
            </a>
            <a href="{{ route('admin.products') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl text-gray-300 hover:bg-gray-700 font-medium text-sm transition">
                📦 Produits
            </a>
            <a href="{{ route('admin.orders') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl text-gray-300 hover:bg-gray-700 font-medium text-sm transition">
                🧾 Commandes
            </a>
        </nav>
        <div class="p-4 border-t border-gray-700">
            <a href="{{ route('catalog.index') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl text-gray-300 hover:bg-gray-700 text-sm transition">
                🛍️ Voir le site
            </a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="flex items-center gap-3 w-full px-4 py-3 rounded-xl text-red-400 hover:bg-gray-700 text-sm transition">
                    🚪 Déconnexion
                </button>
            </form>
        </div>
    </aside>

    {{-- MAIN --}}
    <main class="flex-1 p-8">
        <div class="mb-8">
            <h2 class="text-2xl font-bold">Bonjour, {{ Auth::user()->name }} 👋</h2>
            <p class="text-gray-400 text-sm mt-1">Voici un aperçu de votre boutique</p>
        </div>

        {{-- Stats --}}
        <div class="grid grid-cols-2 md:grid-cols-5 gap-4 mb-8">
            <div class="bg-blue-600 rounded-2xl p-5">
                <p class="text-blue-200 text-xs">Clients</p>
                <p class="text-3xl font-bold mt-1">{{ $stats['users'] }}</p>
                <p class="text-2xl mt-1">👥</p>
            </div>
            <div class="bg-purple-600 rounded-2xl p-5">
                <p class="text-purple-200 text-xs">Produits</p>
                <p class="text-3xl font-bold mt-1">{{ $stats['products'] }}</p>
                <p class="text-2xl mt-1">📦</p>
            </div>
            <div class="bg-pink-600 rounded-2xl p-5">
                <p class="text-pink-200 text-xs">Commandes</p>
                <p class="text-3xl font-bold mt-1">{{ $stats['orders'] }}</p>
                <p class="text-2xl mt-1">🧾</p>
            </div>
            <div class="bg-yellow-500 rounded-2xl p-5">
                <p class="text-yellow-100 text-xs">Avis</p>
                <p class="text-3xl font-bold mt-1">{{ $stats['reviews'] }}</p>
                <p class="text-2xl mt-1">⭐</p>
            </div>
            <div class="bg-green-600 rounded-2xl p-5">
                <p class="text-green-200 text-xs">Revenus</p>
                <p class="text-2xl font-bold mt-1">{{ number_format($stats['revenue'], 0) }} DT</p>
                <p class="text-2xl mt-1">💰</p>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            {{-- Dernières commandes --}}
            <div class="bg-gray-800 rounded-2xl p-6">
                <h3 class="font-bold text-lg mb-4">🧾 Dernières commandes</h3>
                <div class="space-y-3">
                    @foreach($recentOrders as $order)
                        @php
                            $colors = ['en_attente' => 'bg-yellow-500/20 text-yellow-400', 'validee' => 'bg-green-500/20 text-green-400', 'annulee' => 'bg-red-500/20 text-red-400'];
                            $labels = ['en_attente' => '⏳', 'validee' => '✅', 'annulee' => '❌'];
                        @endphp
                        <div class="flex justify-between items-center p-3 bg-gray-700 rounded-xl">
                            <div>
                                <p class="text-sm font-medium">#{{ $order->id }} — {{ $order->user->name }}</p>
                                <p class="text-xs text-gray-400">{{ $order->created_at->format('d/m/Y') }}</p>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="text-xs px-2 py-1 rounded-full {{ $colors[$order->status] }}">
                                    {{ $labels[$order->status] }} {{ $order->status }}
                                </span>
                                <span class="text-green-400 font-bold text-sm">{{ number_format($order->total_price, 2) }} DT</span>
                            </div>
                        </div>
                    @endforeach
                </div>
                <a href="{{ route('admin.orders') }}" class="block text-center text-blue-400 text-sm mt-4 hover:underline">
                    Voir toutes →
                </a>
            </div>

            {{-- Derniers utilisateurs --}}
            <div class="bg-gray-800 rounded-2xl p-6">
                <h3 class="font-bold text-lg mb-4">👥 Derniers clients</h3>
                <div class="space-y-3">
                    @foreach($recentUsers as $user)
                        <div class="flex justify-between items-center p-3 bg-gray-700 rounded-xl">
                            <div>
                                <p class="text-sm font-medium">{{ $user->name }}</p>
                                <p class="text-xs text-gray-400">{{ $user->email }}</p>
                            </div>
                            <span class="text-xs text-gray-400">{{ $user->created_at->diffForHumans() }}</span>
                        </div>
                    @endforeach
                </div>
                <a href="{{ route('admin.users') }}" class="block text-center text-blue-400 text-sm mt-4 hover:underline">
                    Voir tous →
                </a>
            </div>
        </div>
    </main>
</div>

</body>
</html>