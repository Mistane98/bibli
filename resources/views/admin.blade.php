<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Bienvenue</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center h-screen">
    <div class="bg-white p-10 rounded-2xl shadow-lg text-center">
        <h1 class="text-4xl font-bold text-blue-600 mb-4">Bienvenue, Admin !</h1>
        <p class="text-gray-700 text-lg">Vous êtes connecté et avez accès à cette page réservée aux administrateurs.</p>
        <a href="{{ url('/') }}" class="mt-6 inline-block px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
            Retour à l'accueil
        </a>
    </div>
</body>
</html>
