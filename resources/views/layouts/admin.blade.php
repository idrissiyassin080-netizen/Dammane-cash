<!DOCTYPE html>
<html lang="fr" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daman Link - Table de Bord Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100 font-sans">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <div class="min-h-screen flex">
        <aside class="w-64 bg-indigo-900 text-white hidden lg:flex flex-col shadow-xl">
    <div class="p-6 text-2xl font-bold border-b border-indigo-800 text-center">
        Damane<span class="text-yellow-400">Cash</span>
    </div>
    
    <nav class="flex-1 mt-6 px-4 space-y-2">
        <a href="{{ route('admin.dashboard') }}" 
           class="flex items-center p-3 rounded-lg hover:bg-indigo-800 transition {{ request()->routeIs('admin.dashboard') ? 'bg-indigo-800' : '' }}">
            <i class="fas fa-tachometer-alt mr-3"></i>
            Tableau de Bord
        </a>

        <a href="{{ route('admin.users.index') }}" 
           class="flex items-center p-3 rounded-lg hover:bg-indigo-800 transition {{ request()->routeIs('admin.users.index') ? 'bg-indigo-800' : '' }}">
            <i class="fas fa-users mr-3"></i> 
            Gestion des Utilisateurs
        </a>

        <a href="{{ route('admin.transactions.index') }}" 
           class="flex items-center p-3 rounded-lg hover:bg-indigo-800 transition {{ request()->routeIs('admin.transactions.index') ? 'bg-indigo-800' : '' }}">
            <i class="fas fa-exchange-alt mr-3"></i> 
            Opérations Financières
        </a>

        <a href="{{ route('admin.deposit.index') }}" 
           class="flex items-center p-3 rounded-lg hover:bg-indigo-800 transition {{ request()->routeIs('admin.deposit.index') ? 'bg-indigo-800' : '' }}">
            <i class="fas fa-plus-circle mr-3"></i>
            <span class="font-medium">Dépôt d'Argent</span>
        </a>

        <a href="{{ route('admin.bills.reports') }}" 
           class="flex items-center p-3 rounded-lg hover:bg-indigo-800 transition {{ request()->routeIs('admin.bills.reports') ? 'bg-indigo-800' : '' }}">
            <i class="fas fa-file-invoice-dollar mr-3"></i> 
            Rapports de Factures
        </a>

        <a href="{{ route('admin.tickets.index') }}" 
           class="flex items-center p-3 rounded-lg hover:bg-indigo-800 transition {{ request()->routeIs('admin.tickets.index') ? 'bg-indigo-800' : '' }}">
            <span class="mr-3">🎫</span>
            <span>Tickets de Support</span>
        </a>
    </nav>
        </aside>    

        <main class="flex-1">
            <header class="bg-white shadow-sm py-4 px-8 flex justify-between items-center">
                <h2 class="text-xl font-semibold text-gray-800">
                    @yield('header', 'Tableau de Bord')
                </h2>
                <div class="flex items-center">
                    <span class="mr-4 text-gray-600 font-medium">{{ Auth::user()->name }}</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="bg-red-600 hover:bg-red-700 text-white text-sm font-medium py-2 px-4 rounded-lg transition-colors duration-200 shadow-sm">
                            Déconnexion
                        </button>
                    </form>
                </div>
            </header>

            <div class="p-8">
                @if(session('success'))
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                        {{ session('success') }}
                    </div>
                @endif

                @yield('content')
            </div>
        </main>
    </div>

</body>
</html>