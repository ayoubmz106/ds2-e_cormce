<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ShopLaravel — E-Commerce</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .gradient-bg { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
        .float { animation: float 3s ease-in-out infinite; }
        @keyframes float { 0%,100% { transform: translateY(0); } 50% { transform: translateY(-10px); } }
    </style>
</head>
<body class="bg-gray-50">

{{-- NAVBAR --}}
<nav class="bg-white/80 backdrop-blur sticky top-0 z-50 border-b border-gray-100">
    <div class="max-w-7xl mx-auto px-4 py-4 flex justify-between items-center">
        <span class="text-2xl font-black bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent">
            🛍️ ShopLaravel
        </span>
        <div class="flex gap-3">
            <a href="{{ route('login') }}"
               class="text-gray-600 hover:text-blue-600 font-medium px-4 py-2 rounded-full transition">
                Connexion
            </a>
            <a href="{{ route('register') }}"
               class="bg-gradient-to-r from-blue-600 to-purple-600 text-white px-5 py-2 rounded-full font-semibold hover:opacity-90 transition shadow">
                S'inscrire gratuitement
            </a>
        </div>
    </div>
</nav>

{{-- HERO --}}
<section class="gradient-bg text-white py-24 px-4">
    <div class="max-w-4xl mx-auto text-center">
        <div class="text-8xl float mb-6">🛍️</div>
        <h1 class="text-5xl md:text-6xl font-black mb-6 leading-tight">
            La marketplace<br>
            <span class="text-yellow-300">made in Laravel</span>
        </h1>
        <p class="text-xl text-purple-100 mb-10 max-w-2xl mx-auto">
            Achetez, vendez, et gérez vos produits facilement sur notre plateforme e-commerce moderne.
        </p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="{{ route('catalog.index') }}"
               class="bg-white text-purple-600 px-8 py-4 rounded-full font-bold text-lg hover:bg-purple-50 transition shadow-lg">
                🛍️ Voir le catalogue
            </a>
            <a href="{{ route('register') }}"
               class="bg-yellow-400 text-gray-900 px-8 py-4 rounded-full font-bold text-lg hover:bg-yellow-300 transition shadow-lg">
                🚀 Commencer maintenant
            </a>
        </div>
    </div>
</section>

{{-- FEATURES --}}
<section class="py-20 px-4">
    <div class="max-w-6xl mx-auto">
        <h2 class="text-3xl font-bold text-center text-gray-800 mb-12">Pourquoi choisir ShopLaravel ?</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="bg-white rounded-2xl p-8 shadow-sm text-center hover:shadow-md transition">
                <div class="text-5xl mb-4">🔐</div>
                <h3 class="font-bold text-xl text-gray-800 mb-2">100% Sécurisé</h3>
                <p class="text-gray-500">Authentification robuste, protection CSRF et XSS incluses.</p>
            </div>
            <div class="bg-white rounded-2xl p-8 shadow-sm text-center hover:shadow-md transition">
                <div class="text-5xl mb-4">⚡</div>
                <h3 class="font-bold text-xl text-gray-800 mb-2">Ultra Rapide</h3>
                <p class="text-gray-500">Construit avec Laravel 12 et optimisé pour la performance.</p>
            </div>
            <div class="bg-white rounded-2xl p-8 shadow-sm text-center hover:shadow-md transition">
                <div class="text-5xl mb-4">📱</div>
                <h3 class="font-bold text-xl text-gray-800 mb-2">Responsive</h3>
                <p class="text-gray-500">Interface moderne et adaptée à tous les écrans.</p>
            </div>
        </div>
    </div>
</section>

{{-- CTA --}}
<section class="gradient-bg text-white py-16 px-4 text-center">
    <h2 class="text-3xl font-bold mb-4">Prêt à commencer ?</h2>
    <p class="text-purple-100 mb-8">Rejoignez notre communauté et commencez à vendre dès aujourd'hui.</p>
    <a href="{{ route('register') }}"
       class="bg-white text-purple-600 px-8 py-4 rounded-full font-bold text-lg hover:bg-purple-50 transition shadow-lg inline-block">
        Créer mon compte gratuitement 🚀
    </a>
</section>

{{-- FOOTER --}}
<footer class="bg-white border-t py-8 text-center text-gray-400 text-sm">
    © 2026 ShopLaravel — Projet DS2 · Programmation Web 2 · Laravel
</footer>

</body>
</html>