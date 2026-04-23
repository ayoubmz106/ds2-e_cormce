<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-gray-800">
            👋 Bonjour, {{ Auth::user()->name }} !
        </h2>
    </x-slot>

    <div class="py-8 max-w-6xl mx-auto px-4">

        {{-- Stats Cards --}}
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-10">
            <div class="bg-gradient-to-br from-purple-500 to-purple-600 rounded-2xl p-6 text-white shadow-lg">
                <div class="text-3xl mb-2">🛒</div>
                <p class="text-purple-100 text-sm">Commandes</p>
                <p class="text-3xl font-bold mt-1">{{ Auth::user()->orders->count() }}</p>
            </div>
            <div class="bg-gradient-to-br from-pink-500 to-pink-600 rounded-2xl p-6 text-white shadow-lg">
                <div class="text-3xl mb-2">⭐</div>
                <p class="text-pink-100 text-sm">Avis donnés</p>
                <p class="text-3xl font-bold mt-1">{{ Auth::user()->reviews->count() }}</p>
            </div>
            <div class="bg-gradient-to-br from-red-400 to-red-500 rounded-2xl p-6 text-white shadow-lg">
                <div class="text-3xl mb-2">❤️</div>
                <p class="text-red-100 text-sm">Wishlist</p>
                <p class="text-3xl font-bold mt-1">{{ Auth::user()->wishlists()->count() }}</p>
            </div>
            <div class="bg-gradient-to-br from-green-500 to-green-600 rounded-2xl p-6 text-white shadow-lg">
                <div class="text-3xl mb-2">💰</div>
                <p class="text-green-100 text-sm">Total dépensé</p>
                <p class="text-3xl font-bold mt-1">
                    {{ number_format(Auth::user()->orders->sum('total_price'), 0) }} DT
                </p>
            </div>
        </div>

        {{-- Notifications --}}
        @php $notifications = Auth::user()->unreadNotifications->take(3); @endphp
        @if($notifications->count() > 0)
            <div class="bg-white rounded-2xl shadow-sm p-6 mb-8">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="font-bold text-lg text-gray-800">🔔 Notifications non lues</h3>
                    <form action="{{ route('notifications.read') }}" method="POST">
                        @csrf
                        <button type="submit" class="text-sm text-purple-600 hover:underline">
                            Tout marquer lu
                        </button>
                    </form>
                </div>
                <div class="space-y-3">
                    @foreach($notifications as $notif)
                        <div class="flex items-start gap-3 p-3 bg-purple-50 border border-purple-100 rounded-xl">
                            <span class="text-xl">🔔</span>
                            <div>
                                <p class="text-sm text-gray-700 font-medium">{{ $notif->data['message'] }}</p>
                                <p class="text-xs text-gray-400 mt-1">{{ $notif->created_at->diffForHumans() }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        {{-- Actions rapides CLIENT --}}
        <div class="bg-white rounded-2xl shadow-sm p-6 mb-8">
            <h3 class="font-bold text-lg text-gray-800 mb-4">⚡ Actions rapides</h3>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <a href="{{ route('catalog.index') }}"
                   class="flex flex-col items-center gap-2 p-4 bg-blue-50 rounded-xl hover:bg-blue-100 transition group">
                    <span class="text-3xl group-hover:scale-110 transition">🛍️</span>
                    <span class="text-sm font-medium text-blue-700">Catalogue</span>
                </a>
                <a href="{{ route('wishlist.index') }}"
                   class="flex flex-col items-center gap-2 p-4 bg-red-50 rounded-xl hover:bg-red-100 transition group">
                    <span class="text-3xl group-hover:scale-110 transition">❤️</span>
                    <span class="text-sm font-medium text-red-700">Ma wishlist</span>
                </a>
                <a href="{{ route('cart.index') }}"
                   class="flex flex-col items-center gap-2 p-4 bg-pink-50 rounded-xl hover:bg-pink-100 transition group">
                    <span class="text-3xl group-hover:scale-110 transition">🛒</span>
                    <span class="text-sm font-medium text-pink-700">Mon panier</span>
                </a>
                <a href="{{ route('orders.index') }}"
                   class="flex flex-col items-center gap-2 p-4 bg-green-50 rounded-xl hover:bg-green-100 transition group">
                    <span class="text-3xl group-hover:scale-110 transition">📦</span>
                    <span class="text-sm font-medium text-green-700">Mes commandes</span>
                </a>
            </div>
        </div>

        {{-- Dernières commandes --}}
        <div class="bg-white rounded-2xl shadow-sm p-6">
            <div class="flex justify-between items-center mb-4">
                <h3 class="font-bold text-lg text-gray-800">🛒 Dernières commandes</h3>
                <a href="{{ route('orders.index') }}" class="text-blue-600 text-sm hover:underline">Voir tout →</a>
            </div>
            @php $orders = Auth::user()->orders()->latest()->take(3)->get(); @endphp
            @if($orders->isEmpty())
                <p class="text-gray-400 text-center py-6">Aucune commande pour l'instant.</p>
            @else
                <div class="space-y-3">
                    @foreach($orders as $order)
                        @php
                            $colors = ['en_attente' => 'bg-yellow-100 text-yellow-700', 'validee' => 'bg-green-100 text-green-700', 'annulee' => 'bg-red-100 text-red-700'];
                            $labels = ['en_attente' => '⏳ En attente', 'validee' => '✅ Validée', 'annulee' => '❌ Annulée'];
                        @endphp
                        <div class="flex items-center justify-between p-3 border border-gray-100 rounded-xl hover:bg-gray-50 transition">
                            <div>
                                <p class="font-medium text-gray-800">Commande #{{ $order->id }}</p>
                                <p class="text-xs text-gray-400">{{ $order->created_at->format('d/m/Y') }}</p>
                            </div>
                            <div class="flex items-center gap-3">
                                <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $colors[$order->status] }}">
                                    {{ $labels[$order->status] }}
                                </span>
                                <span class="font-bold text-blue-600">{{ number_format($order->total_price, 2) }} DT</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

    </div>
</x-app-layout>