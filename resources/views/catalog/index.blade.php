<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>🛍️ ShopLaravel</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .card-hover { transition: all 0.3s ease; }
        .card-hover:hover { transform: translateY(-5px); }
        .gradient-bg { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
        .search-glow:focus { box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.3); }
    </style>
</head>
<body class="bg-gray-50">

<nav class="bg-white shadow-sm sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4 py-4 flex justify-between items-center">
        <a href="{{ route('catalog.index') }}"
           class="text-2xl font-bold bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent">
            🛍️ ShopLaravel
        </a>
        <div class="flex items-center gap-4">

            @guest
                <a href="{{ route('admin.login') }}"
                   class="bg-yellow-400 hover:bg-yellow-500 text-gray-900 px-3 py-2 rounded-full font-bold text-sm transition">
                    👑 Admin
                </a>
            @endguest
            @auth
                @if(Auth::user()->is_admin)
                    <a href="{{ route('admin.dashboard') }}"
                       class="bg-yellow-400 hover:bg-yellow-500 text-gray-900 px-3 py-2 rounded-full font-bold text-sm transition">
                        👑 Admin
                    </a>
                @else
                    {{-- Mes Produits --}}
                    <a href="{{ route('products.index') }}"
                       class="text-gray-600 hover:text-blue-600 font-medium transition text-sm">
                        📦 Mes Produits
                    </a>

                    {{-- Wishlist --}}
                    <a href="{{ route('wishlist.index') }}"
                       class="relative text-gray-600 hover:text-red-500 font-medium transition text-xl">
                        ❤️
                        @php $wishlistCount = Auth::user()->wishlists()->count(); @endphp
                        @if($wishlistCount > 0)
                            <span class="absolute -top-2 -right-2 bg-red-500 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center">
                                {{ $wishlistCount }}
                            </span>
                        @endif
                    </a>

                    {{-- Panier --}}
                    <a href="{{ route('cart.index') }}"
                       class="relative text-gray-600 hover:text-blue-600 font-medium transition text-xl">
                        🛒
                        @php $cartCount = count(session('cart', [])); @endphp
                        @if($cartCount > 0)
                            <span class="absolute -top-2 -right-2 bg-red-500 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center">
                                {{ $cartCount }}
                            </span>
                        @endif
                    </a>

                    {{-- Notifications --}}
                    <div class="relative" x-data="{ open: false }">
                        <button @click="open = !open" class="relative text-gray-600 hover:text-purple-600 text-xl">
                            🔔
                            @php $notifCount = Auth::user()->unreadNotifications->count(); @endphp
                            @if($notifCount > 0)
                                <span class="absolute -top-2 -right-2 bg-red-500 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center">
                                    {{ $notifCount }}
                                </span>
                            @endif
                        </button>
                        <div x-show="open" @click.away="open = false" x-transition
                             class="absolute right-0 mt-2 w-80 bg-white rounded-xl shadow-lg border border-gray-100 z-50">
                            <div class="p-4 border-b flex justify-between items-center">
                                <p class="font-semibold text-gray-800">🔔 Notifications</p>
                                @if($notifCount > 0)
                                    <form action="{{ route('notifications.read') }}" method="POST">
                                        @csrf
                                        <button type="submit" class="text-xs text-purple-600 hover:underline">Tout marquer lu</button>
                                    </form>
                                @endif
                            </div>
                            <div class="max-h-64 overflow-y-auto">
                                @forelse(Auth::user()->notifications->take(5) as $notif)
                                    <div class="px-4 py-3 {{ $notif->read_at ? 'bg-white' : 'bg-purple-50' }} border-b border-gray-50">
                                        <p class="text-sm text-gray-700">{{ $notif->data['message'] }}</p>
                                        <p class="text-xs text-gray-400 mt-1">{{ $notif->created_at->diffForHumans() }}</p>
                                    </div>
                                @empty
                                    <p class="text-center text-gray-400 text-sm py-6">Aucune notification</p>
                                @endforelse
                            </div>
                        </div>
                    </div>

                    {{-- Menu utilisateur --}}
                    <div class="relative" x-data="{ open: false }">
                        <button @click="open = !open"
                                class="bg-gradient-to-r from-blue-600 to-purple-600 text-white px-4 py-2 rounded-full text-sm font-medium hover:opacity-90 transition flex items-center gap-2">
                            👤 {{ Auth::user()->name }}
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>
                        <div x-show="open" @click.away="open = false" x-transition
                             class="absolute right-0 mt-2 w-48 bg-white rounded-xl shadow-lg border border-gray-100 z-50">
                            <a href="{{ route('dashboard') }}"
                               class="flex items-center gap-2 px-4 py-3 text-sm text-gray-700 hover:bg-gray-50 rounded-t-xl">
                                🏠 Mon espace
                            </a>
                            <a href="{{ route('wishlist.index') }}"
                               class="flex items-center gap-2 px-4 py-3 text-sm text-gray-700 hover:bg-gray-50">
                                ❤️ Ma wishlist
                            </a>
                            <a href="{{ route('orders.index') }}"
                               class="flex items-center gap-2 px-4 py-3 text-sm text-gray-700 hover:bg-gray-50">
                                📦 Mes commandes
                            </a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit"
                                        class="w-full flex items-center gap-2 px-4 py-3 text-sm text-red-600 hover:bg-red-50 rounded-b-xl">
                                    🚪 Se déconnecter
                                </button>
                            </form>
                        </div>
                    </div>
                @endif
            @else
                <a href="{{ route('login') }}" class="text-gray-600 hover:text-blue-600 font-medium transition">Connexion</a>
                <a href="{{ route('register') }}"
                   class="bg-gradient-to-r from-blue-600 to-purple-600 text-white px-4 py-2 rounded-full text-sm font-medium hover:opacity-90 transition">
                    S'inscrire
                </a>
            @endauth
        </div>
    </div>
</nav>

<div class="gradient-bg text-white py-16 px-4">
    <div class="max-w-4xl mx-auto text-center">
        <h1 class="text-4xl md:text-5xl font-bold mb-4">Découvrez nos produits</h1>
        <p class="text-lg text-purple-100 mb-8">Des milliers de produits à portée de main</p>
        <form method="GET" action="{{ route('catalog.index') }}" class="flex gap-2 max-w-2xl mx-auto">
            <input type="hidden" name="category" value="{{ request('category') }}">
            <input type="hidden" name="sort" value="{{ request('sort') }}">
            <input type="text" name="search" value="{{ request('search') }}"
                   placeholder="Rechercher un produit..."
                   class="flex-1 px-5 py-3 rounded-full text-gray-800 search-glow outline-none text-sm font-medium">
            <button type="submit"
                    class="bg-white text-purple-600 px-6 py-3 rounded-full font-semibold hover:bg-purple-50 transition">
                🔍 Rechercher
            </button>
        </form>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 py-10">
    <div class="flex flex-col lg:flex-row gap-8">

        <aside class="lg:w-64 flex-shrink-0">
            <div class="bg-white rounded-2xl shadow-sm p-6 sticky top-24">
                <h3 class="font-bold text-gray-800 text-lg mb-4">🎯 Filtres</h3>
                <form method="GET" action="{{ route('catalog.index') }}">
                    <input type="hidden" name="search" value="{{ request('search') }}">
                    <div class="mb-6">
                        <p class="text-sm font-semibold text-gray-500 uppercase tracking-wide mb-3">Catégorie</p>
                        <div class="space-y-2">
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="radio" name="category" value=""
                                       {{ !request('category') ? 'checked' : '' }} class="text-purple-600">
                                <span class="text-sm text-gray-700">Toutes les catégories</span>
                            </label>
                            @foreach($categories as $cat)
                                <label class="flex items-center gap-2 cursor-pointer">
                                    <input type="radio" name="category" value="{{ $cat->id }}"
                                           {{ request('category') == $cat->id ? 'checked' : '' }} class="text-purple-600">
                                    <span class="text-sm text-gray-700">{{ $cat->name }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                    <div class="mb-6">
                        <p class="text-sm font-semibold text-gray-500 uppercase tracking-wide mb-3">Trier par</p>
                        <select name="sort" class="w-full border border-gray-200 rounded-xl p-2 text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-purple-300">
                            <option value="newest" {{ request('sort') == 'newest' ? 'selected' : '' }}>Plus récent</option>
                            <option value="price_asc" {{ request('sort') == 'price_asc' ? 'selected' : '' }}>Prix croissant</option>
                            <option value="price_desc" {{ request('sort') == 'price_desc' ? 'selected' : '' }}>Prix décroissant</option>
                            <option value="oldest" {{ request('sort') == 'oldest' ? 'selected' : '' }}>Plus ancien</option>
                        </select>
                    </div>
                    <button type="submit"
                            class="w-full bg-gradient-to-r from-blue-600 to-purple-600 text-white py-2 rounded-xl font-medium hover:opacity-90 transition text-sm">
                        Appliquer
                    </button>
                    @if(request('category') || request('search') || request('sort'))
                        <a href="{{ route('catalog.index') }}"
                           class="block text-center text-sm text-gray-400 hover:text-red-500 mt-3 transition">
                            ✕ Réinitialiser
                        </a>
                    @endif
                </form>
            </div>
        </aside>

        <div class="flex-1">
            <div class="flex justify-between items-center mb-6">
                <p class="text-gray-500 text-sm">
                    <span class="font-semibold text-gray-800">{{ $products->total() }}</span> produit(s) trouvé(s)
                    @if(request('search'))
                        pour "<span class="text-purple-600 font-medium">{{ request('search') }}</span>"
                    @endif
                </p>
            </div>

            @if($products->isEmpty())
                <div class="text-center py-20">
                    <div class="text-7xl mb-4">🔍</div>
                    <h3 class="text-xl font-semibold text-gray-700">Aucun produit trouvé</h3>
                    <p class="text-gray-400 mt-2">Essayez d'autres mots-clés ou filtres</p>
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
                    @foreach($products as $product)
                        @php
                            $inWishlist = auth()->check() && !auth()->user()->is_admin
                                ? auth()->user()->wishlists()->where('product_id', $product->id)->exists()
                                : false;
                        @endphp
                        <div class="bg-white rounded-2xl shadow-sm overflow-hidden card-hover relative group">

                            {{-- Bouton Wishlist --}}
                            @auth
                                @if(!Auth::user()->is_admin)
                                    <form action="{{ route('wishlist.toggle') }}" method="POST"
                                          class="wishlist-form absolute top-3 right-3 z-10">
                                        @csrf
                                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                                        <button type="submit"
                                                class="wishlist-btn w-9 h-9 rounded-full bg-white/90 backdrop-blur shadow flex items-center justify-center text-lg hover:scale-110 transition-transform"
                                                data-product="{{ $product->id }}">
                                            {{ $inWishlist ? '❤️' : '🤍' }}
                                        </button>
                                    </form>
                                @endif
                            @endauth

                            <a href="{{ route('catalog.show', $product) }}" class="block">
                                <div class="relative overflow-hidden h-52">
                                    @if($product->image)
                                        <img src="{{ asset('storage/' . $product->image) }}"
                                             class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                                    @else
                                        <div class="w-full h-full bg-gradient-to-br from-blue-50 to-purple-100 flex items-center justify-center text-6xl">
                                            📦
                                        </div>
                                    @endif
                                    <span class="absolute top-3 left-3 bg-white/90 backdrop-blur text-purple-700 text-xs font-semibold px-3 py-1 rounded-full">
                                        {{ $product->category->name }}
                                    </span>
                                </div>
                                <div class="p-4">
                                    <h3 class="font-semibold text-gray-800 text-base group-hover:text-purple-600 transition">
                                        {{ $product->title }}
                                    </h3>
                                    <p class="text-gray-400 text-sm mt-1 line-clamp-2">{{ $product->description }}</p>
                                    <div class="flex justify-between items-center mt-4">
                                        <span class="text-xl font-bold text-blue-600">
                                            {{ number_format($product->price, 2) }} DT
                                        </span>
                                        @if($product->reviews->count() > 0)
                                            <span class="text-yellow-500 text-sm">
                                                ⭐ {{ number_format($product->reviews->avg('rating'), 1) }}
                                                <span class="text-gray-400">({{ $product->reviews->count() }})</span>
                                            </span>
                                        @else
                                            <span class="text-gray-300 text-sm">Pas d'avis</span>
                                        @endif
                                    </div>
                                    <div class="mt-4">
                                        <span class="block w-full text-center bg-gradient-to-r from-blue-600 to-purple-600 text-white py-2 rounded-xl text-sm font-medium group-hover:opacity-90 transition">
                                            Voir le produit →
                                        </span>
                                    </div>
                                </div>
                            </a>
                        </div>
                    @endforeach
                </div>
                <div class="mt-10 flex justify-center">
                    {{ $products->withQueryString()->links() }}
                </div>
            @endif
        </div>
    </div>
</div>

<footer class="bg-white border-t mt-16 py-8 text-center text-gray-400 text-sm">
    © 2026 ShopLaravel — Projet DS2 Laravel
</footer>

{{-- Wishlist AJAX --}}
<script>
document.addEventListener('submit', function(e) {
    if (e.target.classList.contains('wishlist-form')) {
        e.preventDefault();
        const form = e.target;
        const btn = form.querySelector('.wishlist-btn');
        const productId = btn.dataset.product;

        fetch('{{ route("wishlist.toggle") }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Content-Type': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: JSON.stringify({ product_id: productId })
        })
        .then(res => res.json())
        .then(data => {
            btn.textContent = data.in_wishlist ? '❤️' : '🤍';
        });
    }
});
</script>

</body>
</html>