<nav x-data="{ open: false }" class="bg-white border-b border-gray-100 shadow-sm">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex items-center gap-8">

                {{-- Logo --}}
                <a href="{{ route('catalog.index') }}"
                   class="text-xl font-bold bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent">
                    🛍️ ShopLaravel
                </a>

                {{-- Links --}}
                <div class="hidden md:flex items-center gap-1">
                    <a href="{{ auth()->user()->is_admin ? route('admin.dashboard') : route('dashboard') }}"
                       class="px-3 py-2 rounded-lg text-sm font-medium transition
                       {{ request()->routeIs('dashboard') ? 'bg-blue-50 text-blue-600' : 'text-gray-600 hover:text-blue-600 hover:bg-gray-50' }}">
                        🏠 Dashboard
                    </a>
                    <a href="{{ route('catalog.index') }}"
                       class="px-3 py-2 rounded-lg text-sm font-medium transition
                       {{ request()->routeIs('catalog.*') ? 'bg-blue-50 text-blue-600' : 'text-gray-600 hover:text-blue-600 hover:bg-gray-50' }}">
                        🛍️ Catalogue
                    </a>
                    <a href="{{ route('products.index') }}"
                       class="px-3 py-2 rounded-lg text-sm font-medium transition
                       {{ request()->routeIs('products.*') ? 'bg-blue-50 text-blue-600' : 'text-gray-600 hover:text-blue-600 hover:bg-gray-50' }}">
                        📦 Mes Produits
                    </a>
                    <a href="{{ route('orders.index') }}"
                       class="px-3 py-2 rounded-lg text-sm font-medium transition
                       {{ request()->routeIs('orders.*') ? 'bg-blue-50 text-blue-600' : 'text-gray-600 hover:text-blue-600 hover:bg-gray-50' }}">
                        🧾 Commandes
                    </a>
                    <a href="{{ route('cart.index') }}"
                       class="px-3 py-2 rounded-lg text-sm font-medium transition
                       {{ request()->routeIs('cart.*') ? 'bg-blue-50 text-blue-600' : 'text-gray-600 hover:text-blue-600 hover:bg-gray-50' }}">
                        🛒 Panier
                        @php $cartCount = count(session('cart', [])); @endphp
                        @if($cartCount > 0)
                            <span class="ml-1 bg-red-500 text-white text-xs rounded-full px-2 py-0.5">{{ $cartCount }}</span>
                        @endif
                    </a>
                </div>
            </div>

            {{-- User menu --}}
            <div class="flex items-center gap-3">
                <div class="hidden md:flex items-center gap-3" x-data="{ open: false }" @click.away="open = false">
                    <button @click="open = !open"
                            class="flex items-center gap-2 bg-gradient-to-r from-blue-600 to-purple-600 text-white px-4 py-2 rounded-full text-sm font-medium hover:opacity-90 transition">
                        <span>👤 {{ Auth::user()->name }}</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>

                    <div x-show="open" x-transition
                         class="absolute right-4 top-14 bg-white rounded-2xl shadow-lg border border-gray-100 py-2 w-48 z-50">
                        <a href="{{ route('profile.edit') }}"
                           class="flex items-center gap-2 px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 transition">
                            ⚙️ Mon Profil
                        </a>
                        <hr class="my-1">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit"
                                    class="flex items-center gap-2 w-full px-4 py-2 text-sm text-red-500 hover:bg-red-50 transition">
                                🚪 Déconnexion
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</nav>