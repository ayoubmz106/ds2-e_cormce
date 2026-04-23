<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Mes Produits
        </h2>
    </x-slot>

    <div class="py-8 max-w-6xl mx-auto px-4">

        @if(session('success'))
            <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
                ✅ {{ session('success') }}
            </div>
        @endif

        <a href="{{ route('products.create') }}"
           class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 mb-6 inline-block">
            + Ajouter un produit
        </a>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-4">
            @forelse($products as $product)
                <div class="bg-white rounded-lg shadow p-4">
                    @if($product->image)
                        <img src="{{ Storage::url($product->image) }}"
                             class="w-full h-48 object-cover rounded mb-3">
                    @else
                        <div class="w-full h-48 bg-gray-200 rounded mb-3 flex items-center justify-center text-4xl">
                            📦
                        </div>
                    @endif

                    <h3 class="font-bold text-lg">{{ $product->title }}</h3>
                    <p class="text-gray-500 text-sm">{{ $product->category->name }}</p>
                    <p class="text-blue-600 font-semibold mt-1">{{ $product->price }} DT</p>
                    <p class="text-gray-600 text-sm mt-2 line-clamp-2">{{ $product->description }}</p>

                    <div class="flex gap-2 mt-4">
                        <a href="{{ route('products.edit', $product) }}"
                           class="bg-yellow-400 text-white px-3 py-1 rounded text-sm hover:bg-yellow-500">
                            ✏️ Modifier
                        </a>
                        <form action="{{ route('products.destroy', $product) }}" method="POST"
                              onsubmit="return confirm('Supprimer ce produit ?')">
                            @csrf
                            @method('DELETE')
                            <button class="bg-red-500 text-white px-3 py-1 rounded text-sm hover:bg-red-600">
                                🗑️ Supprimer
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <p class="text-gray-500 col-span-3 text-center">Aucun produit pour l'instant.</p>
            @endforelse
        </div>
    </div>
</x-app-layout>