<!DOCTYPE html>
<html lang="fr" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Damane Cash - Mon Portefeuille</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100 font-sans">
    <div class="flex h-screen overflow-hidden">
        
        <aside class="w-64 bg-indigo-900 text-white hidden lg:flex flex-col shadow-xl">
            <div class="p-6 text-2xl font-bold border-b border-indigo-800 text-center">
                Damane<span class="text-yellow-400">Cash</span>
            </div>
            <nav class="flex-1 mt-6 px-4 space-y-2">
                
                <a href="{{ route('customer.dashboard') }}" class="flex items-center p-3 rounded-lg hover:bg-indigo-800 transition {{ request()->routeIs('customer.dashboard') ? 'bg-indigo-800' : '' }}">
                    <i class="fas fa-home mr-3"></i> Accueil
                </a>
                <a href="{{ route('customer.transfer.index') }}" class="flex items-center p-3 rounded-lg hover:bg-indigo-800 transition">
                    <i class="fas fa-paper-plane mr-3"></i> Transfert d'argent
                </a>
                <a href="{{ route('customer.bills.index') }}" class="flex items-center p-3 rounded-lg hover:bg-indigo-800 transition">
                    <i class="fas fa-file-invoice-dollar mr-3"></i> Paiement de factures
                </a>
                <a href="{{ route('customer.transactions.index') }}" class="flex items-center p-3 rounded-lg hover:bg-indigo-800 transition">
                    <i class="fas fa-history mr-3"></i> Historique
                </a>
                <a href="{{ route('customer.notifications.index') }}" id="notifications-link" class="flex items-center justify-between p-3 rounded-lg hover:bg-indigo-800 transition">
                    <div class="flex items-center">
                        <i class="fas fa-bell mr-3"></i> Notifications
                    </div>
                    @if(auth()->user()->unreadNotifications->count() > 0)
                        <span id="notif-badge" class="bg-red-500 text-white text-[10px] font-bold rounded-full px-2 py-0.5 animate-pulse">
                            {{ auth()->user()->unreadNotifications->count() }}
                        </span>
                    @endif
                </a>
                
                <a href="{{ route('customer.tickets.create') }}" class="flex items-center p-3 rounded-lg hover:bg-indigo-800 transition">
                    <i class="fas fa-headset mr-3"></i> Support technique
                </a>
            </nav>
            <div class="p-4 border-t border-indigo-800">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button class="w-full flex items-center p-3 text-red-400 hover:bg-red-900/20 rounded-lg transition">
                        <i class="fas fa-sign-out-alt mr-3"></i> Déconnexion
                    </button>
                </form>
            </div>
        </aside>

        <main class="flex-1 overflow-y-auto bg-gray-50 p-4 md:p-8">
            <div class="lg:hidden flex justify-between items-center mb-6 bg-white p-4 rounded-xl shadow-sm">
                <span class="text-xl font-bold text-indigo-900">DamaneCash</span>
                <i class="fas fa-bars text-2xl text-indigo-900 cursor-pointer"></i>
            </div>
            
            @yield('content')
        </main>
    </div>

    <audio id="notificationSound" src="https://assets.mixkit.co/active_storage/sfx/2869/2869-preview.mp3" preload="auto"></audio>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Vérification des notifications non lues
        @if(auth()->check() && auth()->user()->unreadNotifications->count() > 0)
            
            // Lecture du son
            var sound = document.getElementById("notificationSound");
            sound.play().catch(function(error) {
                console.log("La lecture audio nécessite une interaction préalable : ", error);
            });

            @foreach(auth()->user()->unreadNotifications as $notification)
                const Toast = Swal.mixin({
                    toast: true,
                    position: 'top-end',
                    showConfirmButton: false,
                    timer: 5000,
                    timerProgressBar: true,
                    background: '#1e1b4b',
                    color: '#fff',
                    didOpen: (toast) => {
                        toast.addEventListener('mouseenter', Swal.stopTimer)
                        toast.addEventListener('mouseleave', Swal.resumeTimer)
                    }
                });

                Toast.fire({
                    icon: 'success',
                    iconColor: '#fbbf24',
                    title: '{{ $notification->data["title"] }}',
                    text: '{{ $notification->data["message"] }}'
                });
            @endforeach
        @endif
    });
    
    document.getElementById('notifications-link').addEventListener('click', function(e) {
        const badge = document.getElementById('notif-badge');
        
        if (badge) {
            badge.remove();

            fetch('{{ route("customer.notifications.markAllRead") }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Content-Type': 'application/json'
                }
            }).catch(error => console.error('Erreur lors de la mise à jour des notifications:', error));
        }
    });
</script>
</body>
</html>