<!DOCTYPE html>
<html lang="fr" dir="ltr">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Damane Cash - Plateforme de paiement sécurisée</title>

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">

        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style>
            body { font-family: 'Inter', sans-serif; }
            .bg-daman-gradient {
                background: linear-gradient(135deg, #1e1b4b 0%, #312e81 100%);
            }
        </style>
    </head>
    <body class="bg-gray-50 text-gray-900 antialiased min-h-screen flex flex-col">
        
        <nav class="w-full bg-white border-b border-gray-100 sticky top-0 z-50 shadow-sm">
            <div class="max-w-7xl mx-auto px-6 h-20 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-indigo-600 rounded-xl flex items-center justify-center shadow-lg shadow-indigo-200">
                        <span class="text-white font-bold text-xl">D</span>
                    </div>
                    <span class="text-2xl font-bold text-indigo-950 tracking-tight">Damane<span class="text-yellow-400">Cash</span></span>
                </div>

                @if (Route::has('login'))
                    <div class="flex items-center gap-3">
                        <div id="google_translate_element" class="scale-90 shadow-sm rounded-lg border border-gray-50"></div>
                        @auth
                            <a href="{{ url('/dashboard') }}" class="px-6 py-2 bg-indigo-600 text-white rounded-lg font-bold hover:bg-indigo-700 transition">
                                Tableau de bord
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="px-5 py-2 text-gray-600 font-bold hover:text-indigo-600 transition">
                                Connexion
                            </a>

                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="px-6 py-2 bg-[#5145fa] text-white rounded-lg font-bold hover:bg-[#4338CA] transition shadow-md">
                                    Ouvrir un compte gratuit
                                </a>
                            @endif
                        @endauth
                    </div>
                @endif
            </div>
        </nav>

        <main class="flex-grow flex items-center justify-center py-12 px-6">
            <div class="max-w-6xl w-full grid lg:grid-cols-2 gap-12 items-center">
                
                <div class="text-left">
                    <h1 class="text-5xl lg:text-6xl font-black text-indigo-950 leading-tight mb-6">
                        Gérez votre argent en toute <span class="text-indigo-600">sécurité</span> et facilité.
                    </h1>
                    <p class="text-xl text-gray-600 mb-8 leading-relaxed">
                        Bienvenue sur Damane Cash. La plateforme leader pour la gestion de vos factures, le transfert d'argent et la gestion de votre portefeuille électronique en un seul clic.
                    </p>
                    
                    <div class="flex gap-4">
                        <a href="{{ route('register') }}" class="px-8 py-4 bg-indigo-600 text-white rounded-xl font-bold text-lg shadow-xl shadow-indigo-100 hover:-translate-y-1 transition">
                            Commencer maintenant
                        </a>
                        <div class="flex items-center gap-2 px-4 py-2 bg-white rounded-lg border border-gray-100 text-sm font-bold text-gray-500">
                            <span class="w-2 h-2 bg-green-500 rounded-full animate-ping"></span>
                            Actif au Maroc
                        </div>
                    </div>
                </div>

                <div class="relative">
                    <div class="bg-daman-gradient rounded-[2.5rem] p-10 text-white shadow-2xl relative z-10 overflow-hidden">
                        <div class="absolute top-0 right-0 w-64 h-64 bg-white/5 rounded-full -mr-20 -mt-20"></div>
                        
                        <div class="flex justify-between items-start mb-16">
                            <div>
                                <p class="text-indigo-200 text-sm font-bold mb-1">Total des transactions</p>
                                <h2 class="text-4xl font-black italic tracking-tighter">MAD 1,250.00</h2>
                            </div>
                            <div class="bg-white/20 p-3 rounded-xl backdrop-blur-md">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                            </div>
                        </div>

                        <div class="space-y-4">
                            <div class="bg-white/10 p-4 rounded-xl border border-white/10 flex justify-between items-center">
                                <span class="text-sm font-bold">Gestion intelligente des factures</span>
                                <span class="px-3 py-1 bg-green-500/20 text-green-300 text-xs rounded-full">Actif</span>
                            </div>
                        </div>
                    </div>
                    <div class="absolute inset-0 bg-indigo-500/20 blur-[100px] -z-10"></div>
                </div>

            </div>
        </main>

        <footer class="py-8 border-t border-gray-100 text-center">
            <p class="text-gray-400 text-sm font-bold">
                &copy; 2026 Damane Cash Tous droits réservés.
            </p>
        </footer>

    </body>
</html>              