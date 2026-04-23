<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Commande #{{ $order->id }}</title>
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
        <a href="{{ route('orders.index') }}" class="text-gray-600 hover:text-blue-600 font-medium">← Mes commandes</a>
    </div>
</nav>

<div class="max-w-3xl mx-auto px-4 py-10">
    <div class="bg-white rounded-2xl shadow-sm p-8">
        <div class="flex justify-between items-start mb-8">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Commande #{{ $order->id }}</h1>
                <p class="text-gray-400 text-sm mt-1">{{ $order->created_at->format('d/m/Y à H:i') }}</p>
            </div>
            @php
                $colors = ['en_attente' => 'bg-yellow-100 text-yellow-700', 'validee' => 'bg-green-100 text-green-700', 'annulee' => 'bg-red-100 text-red-700'];
                $labels = ['en_attente' => '⏳ En attente', 'validee' => '✅ Validée', 'annulee' => '❌ Annulée'];
            @endphp
            <span class="px-4 py-2 rounded-full text-sm font-semibold {{ $colors[$order->status] }}">
                {{ $labels[$order->status] }}
            </span>
        </div>

        <div class="space-y-4">
            @foreach($order->items as $item)
                <div class="flex gap-4 items-center border border-gray-100 rounded-xl p-4">
                    <div class="w-16 h-16 rounded-xl overflow-hidden flex-shrink-0">
                        @if($item->product->image)
                            <img src="{{ asset('storage/' . $item->product->image) }}" class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full bg-gradient-to-br from-blue-100 to-purple-100 flex items-center justify-center text-2xl">📦</div>
                        @endif
                    </div>
                    <div class="flex-1">
                        <p class="font-semibold text-gray-800">{{ $item->product->title }}</p>
                        <p class="text-gray-400 text-sm">Quantité : {{ $item->quantity }}</p>
                    </div>
                    <p class="font-bold text-blue-600">{{ number_format($item->price * $item->quantity, 2) }} DT</p>
                </div>
            @endforeach
        </div>

        <div class="border-t mt-6 pt-6 flex justify-between items-center">
            <span class="font-bold text-gray-800 text-lg">Total</span>
            <span class="font-bold text-blue-600 text-2xl">{{ number_format($order->total_price, 2) }} DT</span>
        </div>
    </div>
</div>

</body>
</html>