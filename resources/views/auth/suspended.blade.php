<!DOCTYPE html>
<html lang="fr" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Compte Suspendu - Damane Cash</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center px-4">

    <div class="max-w-md w-full bg-white shadow-2xl rounded-2xl overflow-hidden ">
        <div class="p-8 text-center">
            <div class="text-2xl font-bold mb-6">
                <span class="text-indigo-900">Damane</span><span class="text-yellow-500">Cash</span>
            </div>

            <div class="inline-flex items-center justify-center w-20 h-20 bg-red-100 text-red-600 rounded-full mb-6">
                <i class="fas fa-user-lock text-3xl"></i>
            </div>
            
            <h2 class="text-2xl font-bold text-gray-800 mb-2">Compte suspendu pour sécurité</h2>
            <p class="text-gray-600 text-sm leading-relaxed mb-6">
                Bonjour, <br>
                L'accès à votre compte associé à l'e-mail : <br>
                <span class="font-bold text-indigo-900">{{ session('blocked_email') }}</span> a été restreint. <br>
                Veuillez contacter l'administration via le formulaire ci-dessous pour demander une révision de votre compte.
            </p>

            <form action="{{ route('tickets.store') }}" method="POST" class="space-y-4 text-left">
                @csrf
                <input type="hidden" name="email" value="{{ session('blocked_email') }}">
                <input type="hidden" name="subject" value="Compte Bloqué">
                
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2 text-left">Détails de la contestation :</label>
                    <textarea name="message" required
                        class="w-full border border-gray-300 rounded-xl p-3 text-sm focus:ring-2 focus:ring-indigo-500 focus:outline-none" 
                        rows="4" 
                        placeholder="Expliquez-nous la raison de votre contestation..."></textarea>
                </div>

                <button type="submit" class="w-full bg-indigo-900 text-white font-bold py-3 rounded-xl hover:bg-indigo-800 transition duration-300 shadow-lg">
                    Envoyer la demande de révision
                </button>
            </form>

            <div class="mt-6 border-t pt-4">
                <a href="{{ route('login') }}" class="text-sm text-gray-500 hover:text-indigo-900 underline">
                    <i class="fas fa-arrow-left mr-1"></i> Retour à la page de connexion
                </a>
            </div>
        </div>
    </div>

</body>
</html>