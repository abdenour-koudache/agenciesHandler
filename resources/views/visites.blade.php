<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Page Visiteur</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gradient-to-r from-blue-400 to-purple-500 min-h-screen flex items-center justify-center">

    <div class="bg-white p-10 rounded-3xl shadow-xl text-center max-w-lg">
        <h1 class="text-5xl font-bold text-gray-800 mb-6">Bienvenue sur notre plateforme</h1>
        <p class="text-gray-600 mb-8">Découvrez nos services et connectez-vous pour accéder à votre espace.</p>

        <div class="flex justify-center gap-4">
            <a href="/login" class="px-6 py-3 bg-blue-600 text-white rounded-full font-semibold hover:bg-blue-700 transition">Se connecter</a>
            <a href="/register" class="px-6 py-3 bg-green-600 text-white rounded-full font-semibold hover:bg-green-700 transition">Créer un compte</a>
        </div>
    </div>

</body>
</html>
