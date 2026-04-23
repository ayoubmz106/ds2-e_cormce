@forelse($products as $product)
    @php
        $inWishlist = auth()->check() ? auth()->user()->wishlists()->where('product_id', $product->id)->exists() : false;
    @endphp
    <div class="card-hover bg-white rounded-2xl shadow-sm overflow-hidden">
        <a href="{{ route('catalog.show', $product) }}">
            @if($product->image)
                <img src="{{ asset('storage/' . $product->image) }}" class="w-full h-48 object-cover">
            @else
                <div class="w-full h-48 bg-gradient-to-br from-blue-50 to-purple-100 flex items-center justify-center text-6xl">📦</div>
            @endif
        </a>
        <div class="p-5">
            <div class="flex justify-between items-start">
                <span class="bg-purple-100 text-purple-700 text-xs font-semibold px-2 py-1 rounded-full">
                    {{ $product->category->name }}
                </span>
                @auth
                    @if(!Auth::user()->is_admin)
                        <form action="{{ route('wishlist.toggle') }}" method="POST" class="wishlist-form">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                            <button type="submit" class="wishlist-btn text-xl hover:scale-110 transition-transform"
                                    data-product="{{ $product->id }}">
                                {{ $inWishlist ? '❤️' : '🤍' }}
                            </button>
                        </form>
                    @endif
                @endauth
            </div>
            <a href="{{ route('catalog.show', $product) }}">
                <h3 class="font-bold text-gray-800 mt-2 text-lg hover:text-purple-600 transition">{{ $product->title }}</h3>
            </a>
            <p class="text-gray-500 text-sm mt-1 line-clamp-2">{{ $product->description }}</p>
            @php $avg = $product->reviews->avg('rating') ?? 0; @endphp
            <div class="flex items-center gap-1 mt-2">
                @for($i = 1; $i <= 5; $i++)
                    <span class="{{ $i <= round($avg) ? 'text-yellow-400' : 'text-gray-200' }} text-sm">★</span>
                @endfor
                <span class="text-gray-400 text-xs">({{ $product->reviews->count() }})</span>
            </div>
            <div class="flex items-center justify-between mt-4">
                <p class="text-2xl font-bold text-blue-600">{{ number_format($product->price, 2) }} DT</p>
                @auth
                    @if(!Auth::user()->is_admin)
                        <form action="{{ route('cart.add') }}" method="POST">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                            <input type="hidden" name="quantity" value="1">
                            <button type="submit"
                                    class="bg-gradient-to-r from-blue-600 to-purple-600 text-white px-4 py-2 rounded-xl text-sm font-semibold hover:opacity-90 transition">
                                🛒 Ajouter
                            </button>
                        </form>
                    @endif
                @else
                    <a href="{{ route('login') }}"
                       class="bg-gradient-to-r from-blue-600 to-purple-600 text-white px-4 py-2 rounded-xl text-sm font-semibold hover:opacity-90 transition">
                        🔐 Acheter
                    </a>
                @endauth
            </div>
        </div>
    </div>
@empty
    <div class="col-span-3 text-center py-20">
        <div class="text-6xl mb-4">😕</div>
        <p class="text-gray-400 text-lg">Aucun produit trouvé.</p>
    </div>
@endforelse