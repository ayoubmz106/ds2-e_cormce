<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>❤️ Ma Wishlist — ShopLaravel</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style> body { font-family: 'Inter', sans-serif; } </style>
</head>
<body class="bg-gray-50">

<nav class="bg-white shadow-sm sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4 py-4 flex justify-between items-center">
        <a href="{{ route('catalog.index') }}"
           class="text-2xl font-bold bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent">
            🛍️ ShopLaravel
        </a>
        <div class="flex items-center gap-4">
            <a href="{{ route('cart.index') }}" class="relative text-gray-600 hover:text-blue-600 text-xl">
                🛒
                @php $cartCount = count(session('cart', [])); @endphp
                @if($cartCount > 0)
                    <span class="absolute -top-2 -right-2 bg-red-500 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center">
                        {{ $cartCount }}
                    </span>
                @endif
            </a>
            <a href="{{ route('dashboard') }}"
               class="bg-gradient-to-r from-blue-600 to-purple-600 text-white px-4 py-2 rounded-full text-sm font-medium hover:opacity-90 transition">
                👤 {{ Auth::user()->name }}
            </a>
        </div>
    </div>
</nav>

<div class="max-w-6xl mx-auto px-4 py-10">
    <h1 class="text-3xl font-bold text-gray-800 mb-8">❤️ Ma Wishlist</h1>

    @if(session('success'))
        <div class="bg-green-100 text-green-700 p-3 rounded-xl mb-6">✅ {{ session('success') }}</div>
    @endif

    @if($wishlists->isEmpty())
        <div class="text-center py-20 bg-white rounded-2xl shadow-sm">
            <div class="text-6xl mb-4">💔</div>
            <p class="text-gray-400 text-lg">Votre wishlist est vide.</p>
            <a href="{{ route('catalog.index') }}"
               class="inline-block mt-4 bg-gradient-to-r from-blue-600 to-purple-600 text-white px-6 py-2 rounded-xl font-medium hover:opacity-90 transition">
                Découvrir des produits
            </a>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
            @foreach($wishlists as $wishlist)
                @php $product = $wishlist->product; @endphp
                <div class="bg-white rounded-2xl shadow-sm overflow-hidden">
                    <a href="{{ route('catalog.show', $product) }}">
                        @if($product->image)
                            <img src="{{ asset('storage/' . $product->image) }}" class="w-full h-48 object-cover">
                        @else
                            <div class="w-full h-48 bg-gradient-to-br from-blue-50 to-purple-100 flex items-center justify-center text-6xl">📦</div>
                        @endif
                    </a>
                    <div class="p-5">
                        <span class="bg-purple-100 text-purple-700 text-xs font-semibold px-2 py-1 rounded-full">
                            {{ $product->category->name }}
                        </span>
                        <h3 class="font-bold text-gray-800 mt-2 text-lg">{{ $product->title }}</h3>
                        <p class="text-2xl font-bold text-blue-600 mt-2">{{ number_format($product->price, 2) }} DT</p>

                        <div class="flex gap-2 mt-4">
                            <form action="{{ route('cart.add') }}" method="POST" class="flex-1">
                                @csrf
                                <input type="hidden" name="product_id" value="{{ $product->id }}">
                                <input type="hidden" name="quantity" value="1">
                                <button type="submit"
                                        class="w-full bg-gradient-to-r from-blue-600 to-purple-600 text-white py-2 rounded-xl text-sm font-semibold hover:opacity-90 transition">
                                    🛒 Ajouter au panier
                                </button>
                            </form>
                            <form action="{{ route('wishlist.toggle') }}" method="POST">
                                @csrf
                                <input type="hidden" name="product_id" value="{{ $product->id }}">
                                <button type="submit"
                                        class="bg-red-100 text-red-500 px-3 py-2 rounded-xl hover:bg-red-200 transition">
                                    🗑️
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>

</body>
</html>