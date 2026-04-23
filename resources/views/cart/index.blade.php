<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon Panier — ShopLaravel</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style> body { font-family: 'Inter', sans-serif; } </style>
</head>
<body class="bg-gray-50">

<nav class="bg-white shadow-sm sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4 py-4 flex justify-between items-center">
        <a href="{{ route('catalog.index') }}" class="text-2xl font-bold bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent">
            🛍️ ShopLaravel
        </a>
        <div class="flex items-center gap-4">
            <a href="{{ route('catalog.index') }}" class="text-gray-600 hover:text-blue-600 font-medium">Catalogue</a>
            <a href="{{ route('orders.index') }}" class="text-gray-600 hover:text-blue-600 font-medium">Mes Commandes</a>
            <a href="{{ route('dashboard') }}" class="bg-gradient-to-r from-blue-600 to-purple-600 text-white px-4 py-2 rounded-full text-sm font-medium">Dashboard</a>
        </div>
    </div>
</nav>

<div class="max-w-5xl mx-auto px-4 py-10">
    <h1 class="text-3xl font-bold text-gray-800 mb-8">🛒 Mon Panier</h1>

    @if(session('success'))
        <div class="bg-green-100 border border-green-300 text-green-700 p-3 rounded-xl mb-6">
            ✅ {{ session('success') }}
        </div>
    @endif

    @if(empty($cart))
        <div class="text-center py-20 bg-white rounded-2xl shadow-sm">
            <div class="text-7xl mb-4">🛒</div>
            <h2 class="text-xl font-semibold text-gray-700">Votre panier est vide</h2>
            <p class="text-gray-400 mt-2">Découvrez nos produits et ajoutez-en !</p>
            <a href="{{ route('catalog.index') }}"
               class="inline-block mt-6 bg-gradient-to-r from-blue-600 to-purple-600 text-white px-6 py-3 rounded-xl font-medium hover:opacity-90 transition">
                Voir le catalogue →
            </a>
        </div>
    @else
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

            {{-- Liste produits --}}
            <div class="lg:col-span-2 space-y-4">
                @foreach($cart as $id => $item)
                    <div class="bg-white rounded-2xl shadow-sm p-4 flex gap-4 items-center">

                        {{-- Image --}}
                        <div class="w-20 h-20 rounded-xl overflow-hidden flex-shrink-0">
                            @if($item['image'])
                                <img src="{{ asset('storage/' . $item['image']) }}"
                                     class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full bg-gradient-to-br from-blue-100 to-purple-100 flex items-center justify-center text-3xl">
                                    📦
                                </div>
                            @endif
                        </div>

                        {{-- Info --}}
                        <div class="flex-1">
                            <h3 class="font-semibold text-gray-800">{{ $item['title'] }}</h3>
                            <p class="text-blue-600 font-bold">{{ number_format($item['price'], 2) }} DT</p>
                        </div>

                        {{-- Quantité --}}
                        <form action="{{ route('cart.update', $id) }}" method="POST" class="flex items-center gap-2">
                            @csrf
                            @method('PATCH')
                            <input type="number" name="quantity" value="{{ $item['quantity'] }}" min="1"
                                   class="w-16 border border-gray-200 rounded-lg p-1 text-center text-sm focus:outline-none focus:ring-2 focus:ring-purple-300">
                            <button type="submit"
                                    class="bg-blue-100 text-blue-600 px-3 py-1 rounded-lg text-sm hover:bg-blue-200 transition">
                                ↺
                            </button>
                        </form>

                        {{-- Sous-total --}}
                        <div class="text-right">
                            <p class="font-bold text-gray-800">{{ number_format($item['price'] * $item['quantity'], 2) }} DT</p>
                        </div>

                        {{-- Supprimer --}}
                        <form action="{{ route('cart.remove', $id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button class="text-red-400 hover:text-red-600 transition text-xl">✕</button>
                        </form>
                    </div>
                @endforeach
            </div>

            {{-- Résumé commande --}}
            <div class="lg:col-span-1">
                <div class="bg-white rounded-2xl shadow-sm p-6 sticky top-24">
                    <h3 class="font-bold text-lg text-gray-800 mb-4">📋 Résumé</h3>

                    <div class="space-y-3 mb-6">
                        @foreach($cart as $item)
                            <div class="flex justify-between text-sm text-gray-600">
                                <span>{{ $item['title'] }} x{{ $item['quantity'] }}</span>
                                <span>{{ number_format($item['price'] * $item['quantity'], 2) }} DT</span>
                            </div>
                        @endforeach
                        <div class="border-t pt-3 flex justify-between font-bold text-gray-800">
                            <span>Total</span>
                            <span class="text-blue-600 text-xl">{{ number_format($total, 2) }} DT</span>
                        </div>
                    </div>

                    <form action="{{ route('orders.store') }}" method="POST">
                        @csrf
                        <button type="submit"
                                class="w-full bg-gradient-to-r from-blue-600 to-purple-600 text-white py-3 rounded-xl font-semibold hover:opacity-90 transition">
                            ✅ Passer la commande
                        </button>
                    </form>

                    <a href="{{ route('catalog.index') }}"
                       class="block text-center text-sm text-gray-400 hover:text-purple-600 mt-4 transition">
                        ← Continuer les achats
                    </a>
                </div>
            </div>
        </div>
    @endif
</div>

</body>
</html>