<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Produits — Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style> body { font-family: 'Inter', sans-serif; } </style>
</head>
<body class="bg-gray-900 text-white min-h-screen">
<div class="flex min-h-screen">

    <aside class="w-64 bg-gray-800 flex-shrink-0 flex flex-col">
        <div class="p-6 border-b border-gray-700">
            <h1 class="text-xl font-black bg-gradient-to-r from-blue-400 to-purple-400 bg-clip-text text-transparent">
                👑 Admin Panel
            </h1>
        </div>
        <nav class="flex-1 p-4 space-y-1">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-gray-300 hover:bg-gray-700 text-sm transition">📊 Dashboard</a>
            <a href="{{ route('admin.users') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-gray-300 hover:bg-gray-700 text-sm transition">👥 Utilisateurs</a>
            <a href="{{ route('admin.products') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl bg-blue-600 text-white text-sm font-medium">📦 Produits</a>
            <a href="{{ route('admin.orders') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-gray-300 hover:bg-gray-700 text-sm transition">🧾 Commandes</a>
        </nav>
        <div class="p-4 border-t border-gray-700">
            <a href="{{ route('catalog.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-gray-300 hover:bg-gray-700 text-sm transition">🛍️ Voir le site</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="flex items-center gap-3 w-full px-4 py-3 rounded-xl text-red-400 hover:bg-gray-700 text-sm transition">🚪 Déconnexion</button>
            </form>
        </div>
    </aside>

    <main class="flex-1 p-8">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold">📦 Gestion des produits</h2>
            <button onclick="document.getElementById('modal-add').classList.remove('hidden')"
                    class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-xl text-sm font-medium transition">
                ➕ Ajouter un produit
            </button>
        </div>

        @if(session('success'))
            <div class="bg-green-500/20 border border-green-500/30 text-green-400 p-3 rounded-xl mb-6">
                ✅ {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="bg-red-500/20 border border-red-500/30 text-red-400 p-3 rounded-xl mb-6">
                @foreach($errors->all() as $error)
                    <p>❌ {{ $error }}</p>
                @endforeach
            </div>
        @endif

        @if($products->isEmpty())
            <div class="bg-gray-800 rounded-2xl p-16 text-center">
                <div class="text-6xl mb-4">📦</div>
                <p class="text-gray-400 text-lg">Aucun produit pour l'instant</p>
                <button onclick="document.getElementById('modal-add').classList.remove('hidden')"
                        class="mt-4 bg-blue-600 text-white px-6 py-2 rounded-xl text-sm hover:bg-blue-700 transition">
                    Ajouter le premier produit
                </button>
            </div>
        @else
            <div class="bg-gray-800 rounded-2xl overflow-hidden border border-gray-700">
                <table class="w-full text-sm">
                    <thead class="bg-gray-700/50 text-gray-400 uppercase text-xs">
                        <tr>
                            <th class="px-4 py-4 text-left">Image</th>
                            <th class="px-4 py-4 text-left">Titre</th>
                            <th class="px-4 py-4 text-left">Vendeur</th>
                            <th class="px-4 py-4 text-left">Catégorie</th>
                            <th class="px-4 py-4 text-left">Prix</th>
                            <th class="px-4 py-4 text-left">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-700">
                        @foreach($products as $product)
                            <tr class="hover:bg-gray-700/30 transition">
                                <td class="px-4 py-3">
                                    @if($product->image)
                                        <img src="{{ asset('storage/' . $product->image) }}"
                                             class="w-12 h-12 rounded-lg object-cover">
                                    @else
                                        <div class="w-12 h-12 bg-gray-600 rounded-lg flex items-center justify-center text-xl">📦</div>
                                    @endif
                                </td>
                                <td class="px-4 py-3 font-medium text-white">{{ $product->title }}</td>
                                <td class="px-4 py-3 text-gray-400">{{ $product->user->name }}</td>
                                <td class="px-4 py-3">
                                    <span class="bg-purple-500/20 text-purple-400 px-2 py-1 rounded-full text-xs font-medium">
                                        {{ $product->category->name }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-green-400 font-bold">{{ number_format($product->price, 2) }} DT</td>
                                <td class="px-4 py-3">
                                    <div class="flex gap-2">
                                        <a href="{{ route('admin.products.edit', $product) }}"
                                           class="bg-yellow-500/20 text-yellow-400 px-3 py-1.5 rounded-lg text-xs hover:bg-yellow-500/40 transition font-medium">
                                            ✏️ Modifier
                                        </a>
                                        <form action="{{ route('admin.products.delete', $product) }}" method="POST"
                                              onsubmit="return confirm('Supprimer ce produit ?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="bg-red-500/20 text-red-400 px-3 py-1.5 rounded-lg text-xs hover:bg-red-500/40 transition font-medium">
                                                🗑️ Supprimer
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="mt-4">{{ $products->links() }}</div>
        @endif
    </main>
</div>

{{-- MODAL AJOUTER --}}
<div id="modal-add" class="hidden fixed inset-0 bg-black/80 flex items-center justify-center z-50 p-4">
    <div class="bg-gray-800 rounded-2xl p-8 w-full max-w-lg border border-gray-700 shadow-2xl">
        <div class="flex justify-between items-center mb-6">
            <h3 class="text-xl font-bold">➕ Ajouter un produit</h3>
            <button onclick="document.getElementById('modal-add').classList.add('hidden')"
                    class="text-gray-400 hover:text-white text-2xl">✕</button>
        </div>
        <form method="POST" action="{{ route('admin.products.store') }}" enctype="multipart/form-data">
            @csrf
            @if($errors->any())
                <div class="bg-red-500/20 text-red-400 p-3 rounded-xl mb-4 text-sm">
                    @foreach($errors->all() as $error)
                        <p>❌ {{ $error }}</p>
                    @endforeach
                </div>
            @endif
            <div class="mb-4">
                <label class="text-sm text-gray-300 block mb-2">Titre *</label>
                <input type="text" name="title" value="{{ old('title') }}" required
                       class="w-full bg-gray-700 border border-gray-600 text-white rounded-xl p-3 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 transition"
                       placeholder="Nom du produit">
            </div>
            <div class="mb-4">
                <label class="text-sm text-gray-300 block mb-2">Description *</label>
                <textarea name="description" rows="3" required
                          class="w-full bg-gray-700 border border-gray-600 text-white rounded-xl p-3 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 transition"
                          placeholder="Description du produit">{{ old('description') }}</textarea>
            </div>
            <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="text-sm text-gray-300 block mb-2">Prix (DT) *</label>
                    <input type="number" name="price" step="0.01" min="0" value="{{ old('price') }}" required
                           class="w-full bg-gray-700 border border-gray-600 text-white rounded-xl p-3 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 transition"
                           placeholder="0.00">
                </div>
                <div>
                    <label class="text-sm text-gray-300 block mb-2">Catégorie *</label>
                    <select name="category_id" required
                            class="w-full bg-gray-700 border border-gray-600 text-white rounded-xl p-3 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
                        <option value="">-- Choisir --</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>
                                {{ $cat->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="mb-6">
                <label class="text-sm text-gray-300 block mb-2">Image (optionnel)</label>
                <input type="file" name="image" accept="image/*"
                       class="w-full text-sm text-gray-400 bg-gray-700 border border-gray-600 rounded-xl p-3 cursor-pointer">
            </div>
            <div class="flex gap-3">
                <button type="submit"
                        class="flex-1 bg-blue-600 hover:bg-blue-700 text-white py-3 rounded-xl font-semibold transition">
                    💾 Ajouter
                </button>
                <button type="button"
                        onclick="document.getElementById('modal-add').classList.add('hidden')"
                        class="flex-1 bg-gray-700 hover:bg-gray-600 text-white py-3 rounded-xl font-medium transition">
                    Annuler
                </button>
            </div>
        </form>
    </div>
</div>

{{-- Ouvrir modal si erreurs --}}
@if($errors->any())
<script>
    document.getElementById('modal-add').classList.remove('hidden');
</script>
@endif

</body>
</html>