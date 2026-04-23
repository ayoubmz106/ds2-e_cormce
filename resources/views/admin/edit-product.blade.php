<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier Produit — Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style> body { font-family: 'Inter', sans-serif; } </style>
</head>
<body class="bg-gray-900 text-white min-h-screen">
<div class="flex min-h-screen">
    <aside class="w-64 bg-gray-800 flex-shrink-0 flex flex-col">
        <div class="p-6 border-b border-gray-700">
            <h1 class="text-xl font-black bg-gradient-to-r from-blue-400 to-purple-400 bg-clip-text text-transparent">👑 Admin Panel</h1>
        </div>
        <nav class="flex-1 p-4 space-y-1">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-gray-300 hover:bg-gray-700 text-sm transition">📊 Dashboard</a>
            <a href="{{ route('admin.users') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-gray-300 hover:bg-gray-700 text-sm transition">👥 Utilisateurs</a>
            <a href="{{ route('admin.products') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl bg-blue-600 text-white text-sm">📦 Produits</a>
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
        <div class="max-w-2xl">
            <h2 class="text-2xl font-bold mb-6">✏️ Modifier le produit</h2>

            @if(session('success'))
                <div class="bg-green-500/20 text-green-400 p-3 rounded-xl mb-4">✅ {{ session('success') }}</div>
            @endif

            <div class="bg-gray-800 rounded-2xl p-8 border border-gray-700">
                <form method="POST" action="{{ route('admin.products.update', $product) }}" enctype="multipart/form-data">
                    @csrf
                    @method('PATCH')

                    <div class="mb-4">
                        <label class="text-sm text-gray-300 block mb-1">Titre</label>
                        <input type="text" name="title" value="{{ $product->title }}" required
                               class="w-full bg-gray-700 border border-gray-600 text-white rounded-xl p-3 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>

                    <div class="mb-4">
                        <label class="text-sm text-gray-300 block mb-1">Description</label>
                        <textarea name="description" rows="4" required
                                  class="w-full bg-gray-700 border border-gray-600 text-white rounded-xl p-3 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">{{ $product->description }}</textarea>
                    </div>

                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="text-sm text-gray-300 block mb-1">Prix (DT)</label>
                            <input type="number" name="price" value="{{ $product->price }}" step="0.01" required
                                   class="w-full bg-gray-700 border border-gray-600 text-white rounded-xl p-3 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                        <div>
                            <label class="text-sm text-gray-300 block mb-1">Catégorie</label>
                            <select name="category_id" required
                                    class="w-full bg-gray-700 border border-gray-600 text-white rounded-xl p-3 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}" {{ $product->category_id == $cat->id ? 'selected' : '' }}>
                                        {{ $cat->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="mb-6">
                        <label class="text-sm text-gray-300 block mb-2">Image actuelle</label>
                        @if($product->image)
                            <img src="{{ asset('storage/' . $product->image) }}" class="w-24 h-24 object-cover rounded-xl mb-2">
                        @endif
                        <input type="file" name="image" accept="image/*" class="text-sm text-gray-300">
                    </div>

                    <div class="flex gap-3">
                        <button type="submit"
                                class="flex-1 bg-green-600 hover:bg-green-700 text-white py-3 rounded-xl font-medium transition">
                            💾 Sauvegarder
                        </button>
                        <a href="{{ route('admin.products') }}"
                           class="flex-1 text-center bg-gray-700 hover:bg-gray-600 text-white py-3 rounded-xl font-medium transition">
                            Annuler
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </main>
</div>
</body>
</html>