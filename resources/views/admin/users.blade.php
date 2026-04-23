<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Utilisateurs — Admin</title>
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
            <a href="{{ route('admin.users') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl bg-blue-600 text-white text-sm">👥 Utilisateurs</a>
            <a href="{{ route('admin.products') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-gray-300 hover:bg-gray-700 text-sm transition">📦 Produits</a>
            <a href="{{ route('admin.orders') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-gray-300 hover:bg-gray-700 text-sm transition">🧾 Commandes</a>
        </nav>
        <div class="p-4 border-t border-gray-700">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="flex items-center gap-3 w-full px-4 py-3 rounded-xl text-red-400 hover:bg-gray-700 text-sm transition">🚪 Déconnexion</button>
            </form>
        </div>
    </aside>

    <main class="flex-1 p-8">
        <h2 class="text-2xl font-bold mb-6">👥 Tous les clients</h2>

        @if(session('success'))
            <div class="bg-green-500/20 text-green-400 p-3 rounded-xl mb-4">✅ {{ session('success') }}</div>
        @endif

        <div class="bg-gray-800 rounded-2xl overflow-hidden">
            <table class="w-full text-sm">
                <thead class="bg-gray-700 text-gray-300">
                    <tr>
                        <th class="px-4 py-3 text-left">#</th>
                        <th class="px-4 py-3 text-left">Nom</th>
                        <th class="px-4 py-3 text-left">Email</th>
                        <th class="px-4 py-3 text-left">Produits</th>
                        <th class="px-4 py-3 text-left">Commandes</th>
                        <th class="px-4 py-3 text-left">Inscrit le</th>
                        <th class="px-4 py-3 text-left">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-700">
                    @foreach($users as $user)
                        <tr class="hover:bg-gray-700/50 transition">
                            <td class="px-4 py-3 text-gray-400">{{ $user->id }}</td>
                            <td class="px-4 py-3 font-medium">{{ $user->name }}</td>
                            <td class="px-4 py-3 text-gray-400">{{ $user->email }}</td>
                            <td class="px-4 py-3">
                                <span class="bg-purple-500/20 text-purple-400 px-2 py-1 rounded-full text-xs">
                                    {{ $user->products->count() }} produits
                                </span>
                            </td>
                            <td class="px-4 py-3">
                                <span class="bg-blue-500/20 text-blue-400 px-2 py-1 rounded-full text-xs">
                                    {{ $user->orders->count() }} commandes
                                </span>
                            </td>
                            <td class="px-4 py-3 text-gray-400">{{ $user->created_at->format('d/m/Y') }}</td>
                            <td class="px-4 py-3">
                                <form action="{{ route('admin.users.delete', $user) }}" method="POST"
                                      onsubmit="return confirm('Supprimer cet utilisateur ?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="bg-red-500/20 text-red-400 px-3 py-1 rounded-lg text-xs hover:bg-red-500/40 transition">
                                        🗑️ Supprimer
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $users->links() }}</div>
    </main>
</div>
</body>
</html>