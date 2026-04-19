<!DOCTYPE html>
<html lang="fr" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - Damane Cash</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 flex items-center justify-center h-screen">

    <div class="bg-white p-8 rounded-2xl shadow-xl w-full max-w-md border border-gray-100">
        <div class="text-center mb-8">
            <h1 class="text-3xl font-extrabold text-indigo-900">Damane<span class="text-yellow-500">Cash</span></h1>
            <p class="text-gray-500 mt-2">Bienvenue, connectez-vous pour gérer votre portefeuille</p>
        </div>

        <form action="{{ route('login') }}" method="POST" class="space-y-6">
            @csrf
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Adresse E-mail</label>
                <input type="email" name="email" required 
                    class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-indigo-500 focus:outline-none transition"
                    placeholder="exemple@mail.com" value="{{ old('email') }}">
                @error('email') <span class="text-red-500 text-xs mt-1">{!! $message !!}</span> @enderror
            </div>

            <div>
                <div class="flex justify-between items-center mb-1">
                    <label class="block text-sm font-medium text-gray-700">Mot de passe</label>
                </div>
                <input type="password" name="password" required 
                    class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-indigo-500 focus:outline-none transition"
                    placeholder="••••••••">
            </div>

            <button type="submit" 
                class="w-full bg-indigo-900 text-white font-bold py-3 rounded-lg hover:bg-indigo-800 transition duration-300 shadow-lg">
                Se connecter
            </button>
        </form>

        <div class="mt-6 text-center">
            <p class="text-sm text-gray-600">Vous n'avez pas de compte ? 
                <a href="{{ route('register') }}" class="text-indigo-600 font-semibold hover:underline">Créer un compte</a>
            </p>
        </div>
    </div>

</body>
</html>