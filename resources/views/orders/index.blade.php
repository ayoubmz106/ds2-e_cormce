<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mes Commandes</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style> body { font-family: 'Inter', sans-serif; } </style>
</head>
<body class="bg-gray-50">

<nav class="bg-white shadow-sm sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4 py-4 flex justify-between items-center">
        <a href="{{ route('catalog.index') }}" class="text-2xl font-bold bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent">
            🛍️ ShopLaravel
        </a>
        <div class="flex gap-4">
            <a href="{{ route('cart.index') }}" class="text-gray-600 hover:text-blue-600 font-medium">🛒 Panier</a>
            <a href="{{ route('dashboard') }}" class="bg-gradient-to-r from-blue-600 to-purple-600 text-white px-4 py-2 rounded-full text-sm font-medium">Dashboard</a>
        </div>
    </div>
</nav>

<div class="max-w-4xl mx-auto px-4 py-10">
    <h1 class="text-3xl font-bold text-gray-800 mb-8">📦 Mes Commandes</h1>

    @if(session('success'))
        <div class="bg-green-100 border border-green-300 text-green-700 p-3 rounded-xl mb-6">
            ✅ {{ session('success') }}
        </div>
    @endif

    @if($orders->isEmpty())
        <div class="text-center py-20 bg-white rounded-2xl shadow-sm">
            <div class="text-7xl mb-4">📦</div>
            <h2 class="text-xl font-semibold text-gray-700">Aucune commande pour l'instant</h2>
            <a href="{{ route('catalog.index') }}"
               class="inline-block mt-6 bg-gradient-to-r from-blue-600 to-purple-600 text-white px-6 py-3 rounded-xl font-medium">
                Commencer mes achats →
            </a>
        </div>
    @else
        <div class="space-y-4">
            @foreach($orders as $order)
                <div class="bg-white rounded-2xl shadow-sm p-6">
                    <div class="flex justify-between items-start">
                        <div>
                            <p class="font-bold text-gray-800 text-lg">Commande #{{ $order->id }}</p>
                            <p class="text-gray-400 text-sm">{{ $order->created_at->format('d/m/Y à H:i') }}</p>
                            <p class="text-gray-600 text-sm mt-1">{{ $order->items->count() }} article(s)</p>
                        </div>
                        <div class="text-right">
                            <p class="text-blue-600 font-bold text-xl">{{ number_format($order->total_price, 2) }} DT</p>
                            @php
                                $colors = [
                                    'en_attente' => 'bg-yellow-100 text-yellow-700',
                                    'validee'    => 'bg-green-100 text-green-700',
                                    'annulee'    => 'bg-red-100 text-red-700',
                                ];
                                $labels = [
                                    'en_attente' => '⏳ En attente',
                                    'validee'    => '✅ Validée',
                                    'annulee'    => '❌ Annulée',
                                ];
                            @endphp
                            <span class="inline-block mt-2 px-3 py-1 rounded-full text-xs font-semibold {{ $colors[$order->status] }}">
                                {{ $labels[$order->status] }}
                            </span>
                        </div>
                    </div>

                    <div class="flex gap-3 mt-4">
                        <a href="{{ route('orders.show', $order) }}"
                           class="bg-blue-50 text-blue-600 px-4 py-2 rounded-xl text-sm font-medium hover:bg-blue-100 transition">
                            Voir détails →
                        </a>
                        @if($order->status === 'en_attente')
                            <form action="{{ route('orders.cancel', $order) }}" method="POST"
                                  onsubmit="return confirm('Annuler cette commande ?')">
                                @csrf
                                @method('PATCH')
                                <button class="bg-red-50 text-red-500 px-4 py-2 rounded-xl text-sm font-medium hover:bg-red-100 transition">
                                    Annuler
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>

</body>
</html>