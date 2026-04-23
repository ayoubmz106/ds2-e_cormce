<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $product->title }} — ShopLaravel</title>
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

            {{-- Bouton Admin toujours visible --}}
            <a href="{{ route('admin.login') }}"
               class="bg-yellow-400 hover:bg-yellow-500 text-gray-900 px-3 py-2 rounded-full font-bold text-sm transition flex items-center gap-1">
                👑 Admin
            </a>

            @auth
                @if(!Auth::user()->is_admin)
                    {{-- Client connecté --}}
                    <a href="{{ route('products.index') }}"
                       class="text-gray-600 hover:text-blue-600 font-medium transition text-sm">
                        📦 Mes Produits
                    </a>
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
                    <a href="{{ route('dashboard') }}"
                       class="bg-gradient-to-r from-blue-600 to-purple-600 text-white px-4 py-2 rounded-full text-sm font-medium hover:opacity-90 transition">
                        👤 {{ Auth::user()->name }}
                    </a>
                @endif
            @else
                <a href="{{ route('login') }}"
                   class="text-gray-600 hover:text-blue-600 font-medium transition">
                    Connexion
                </a>
                <a href="{{ route('register') }}"
                   class="bg-gradient-to-r from-blue-600 to-purple-600 text-white px-4 py-2 rounded-full text-sm font-medium hover:opacity-90 transition">
                    S'inscrire
                </a>
            @endauth
        </div>
    </div>
</nav>

<div class="max-w-6xl mx-auto px-4 py-10">

    <div class="text-sm text-gray-400 mb-6">
        <a href="{{ route('catalog.index') }}" class="hover:text-purple-600">Catalogue</a>
        <span class="mx-2">›</span>
        <span class="text-gray-600">{{ $product->title }}</span>
    </div>

    <div class="bg-white rounded-2xl shadow-sm overflow-hidden">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-0">

            <div class="bg-gradient-to-br from-blue-50 to-purple-100 flex items-center justify-center p-8 min-h-80">
                @if($product->image)
                    <img src="{{ asset('storage/' . $product->image) }}"
                         class="max-h-80 object-contain rounded-xl shadow">
                @else
                    <div class="text-9xl">📦</div>
                @endif
            </div>

            <div class="p-8 flex flex-col justify-between">
                <div>
                    <span class="bg-purple-100 text-purple-700 text-xs font-semibold px-3 py-1 rounded-full">
                        {{ $product->category->name }}
                    </span>
                    <h1 class="text-3xl font-bold text-gray-800 mt-3">{{ $product->title }}</h1>
                    <p class="text-gray-400 text-sm mt-1">
                        Vendeur : <span class="text-gray-600 font-medium">{{ $product->user->name }}</span>
                    </p>
                    <div class="flex items-center gap-2 mt-3">
                        @php $avg = $product->reviews->avg('rating') ?? 0; @endphp
                        @for($i = 1; $i <= 5; $i++)
                            <span class="{{ $i <= round($avg) ? 'text-yellow-400' : 'text-gray-200' }} text-xl">★</span>
                        @endfor
                        <span class="text-gray-500 text-sm">({{ $product->reviews->count() }} avis)</span>
                    </div>
                    <p class="text-gray-600 mt-5 leading-relaxed">{{ $product->description }}</p>
                </div>

                <div class="mt-8">
                    <p class="text-4xl font-bold text-blue-600">{{ number_format($product->price, 2) }} DT</p>

                    @auth
                        @if(!Auth::user()->is_admin)
                            <form action="{{ route('cart.add') }}" method="POST" class="mt-4">
                                @csrf
                                <input type="hidden" name="product_id" value="{{ $product->id }}">
                                <div class="flex items-center gap-3 mb-4">
                                    <label class="text-sm text-gray-600 font-medium">Quantité :</label>
                                    <input type="number" name="quantity" value="1" min="1"
                                           class="w-20 border border-gray-200 rounded-xl p-2 text-center text-sm focus:outline-none focus:ring-2 focus:ring-purple-300">
                                </div>
                                <button type="submit"
                                        class="w-full bg-gradient-to-r from-blue-600 to-purple-600 text-white py-3 rounded-xl font-semibold hover:opacity-90 transition text-base">
                                    🛒 Ajouter au panier
                                </button>
                            </form>
                        @endif
                    @else
                        <a href="{{ route('login') }}"
                           class="block w-full text-center bg-gradient-to-r from-blue-600 to-purple-600 text-white py-3 rounded-xl font-semibold mt-4 hover:opacity-90 transition">
                            🔐 Connectez-vous pour acheter
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </div>

    {{-- SECTION AVIS --}}
    <div class="mt-10 bg-white rounded-2xl shadow-sm p-8">
        <h2 class="text-xl font-bold text-gray-800 mb-6">💬 Avis clients ({{ $product->reviews->count() }})</h2>

        @if($product->reviews->isEmpty())
            <p class="text-gray-400 text-center py-8">Aucun avis pour ce produit.</p>
        @else
            <div class="space-y-4">
                @foreach($product->reviews as $review)
                    <div class="border border-gray-100 rounded-xl p-4">
                        <div class="flex justify-between items-start">
                            <div>
                                <p class="font-semibold text-gray-800">{{ $review->user->name }}</p>
                                <div class="flex mt-1">
                                    @for($i = 1; $i <= 5; $i++)
                                        <span class="{{ $i <= $review->rating ? 'text-yellow-400' : 'text-gray-200' }}">★</span>
                                    @endfor
                                </div>
                            </div>
                            <span class="text-gray-400 text-xs">{{ $review->created_at->diffForHumans() }}</span>
                        </div>
                        @if($review->comment)
                            <p class="text-gray-600 mt-2 text-sm">{{ $review->comment }}</p>
                        @endif
                    </div>
                @endforeach
            </div>
        @endif

        {{-- Formulaire avis seulement pour clients --}}
        @auth
            @if(!Auth::user()->is_admin)
                <div class="mt-8 border-t pt-6">
                    <h3 class="font-semibold text-gray-800 mb-4">✍️ Laisser un avis</h3>
                    @if(session('success'))
                        <div class="bg-green-100 text-green-700 p-3 rounded-xl mb-4">✅ {{ session('success') }}</div>
                    @endif
                    @if(session('error'))
                        <div class="bg-red-100 text-red-700 p-3 rounded-xl mb-4">❌ {{ session('error') }}</div>
                    @endif
                    <form action="{{ route('reviews.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                        <div class="mb-4">
                            <label class="text-sm text-gray-600 font-medium block mb-2">Note</label>
                            <div class="flex gap-2">
                                @for($i = 1; $i <= 5; $i++)
                                    <label class="cursor-pointer">
                                        <input type="radio" name="rating" value="{{ $i }}" class="hidden" required>
                                        <span class="text-3xl text-gray-300 hover:text-yellow-400 transition star-btn">★</span>
                                    </label>
                                @endfor
                            </div>
                        </div>
                        <div class="mb-4">
                            <label class="text-sm text-gray-600 font-medium block mb-2">Commentaire</label>
                            <textarea name="comment" rows="3" placeholder="Votre avis..."
                                      class="w-full border border-gray-200 rounded-xl p-3 text-sm focus:outline-none focus:ring-2 focus:ring-purple-300"></textarea>
                        </div>
                        <button type="submit"
                                class="bg-gradient-to-r from-blue-600 to-purple-600 text-white px-6 py-2 rounded-xl font-medium hover:opacity-90 transition">
                            Envoyer l'avis ⭐
                        </button>
                    </form>
                </div>
            @endif
        @else
            <div class="mt-8 border-t pt-6 text-center">
                <p class="text-gray-400 text-sm">
                    <a href="{{ route('login') }}" class="text-purple-600 hover:underline font-medium">Connectez-vous</a>
                    pour laisser un avis
                </p>
            </div>
        @endauth
    </div>

    <div class="mt-6">
        <a href="{{ route('catalog.index') }}" class="text-purple-600 hover:underline text-sm">
            ← Retour au catalogue
        </a>
    </div>
</div>

<script>
    document.querySelectorAll('.star-btn').forEach((star, index) => {
        star.addEventListener('click', () => {
            document.querySelectorAll('.star-btn').forEach((s, i) => {
                s.style.color = i <= index ? '#facc15' : '#d1d5db';
            });
        });
    });
</script>

</body>
</html>