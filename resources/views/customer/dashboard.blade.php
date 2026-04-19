@extends('layouts.customer')

@section('content')
<div class="max-w-5xl mx-auto">
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        
        <div class="md:col-span-2 bg-gradient-to-r from-indigo-900 to-indigo-700 text-white p-8 rounded-3xl shadow-2xl relative overflow-hidden">
            <div class="relative z-10">
                <p class="text-indigo-200 text-lg mb-2">Solde disponible</p>
                <h2 class="text-5xl font-black mb-6 tracking-tight">
                    {{ number_format($user->wallet->balance, 2) }} <span class="text-xl text-yellow-400">MAD</span>
                </h2>
                <div class="flex space-x-4">
                    <a href="{{ route('customer.transfer.index') }}" class="bg-yellow-500 hover:bg-yellow-400 text-indigo-900 px-6 py-2 rounded-full font-bold transition flex items-center">
                        <i class="fas fa-plus-circle mr-2"></i> Envoyer de l'argent
                    </a>
                </div>
            </div>
            <div class="absolute top-[-20%] right-[-10%] w-64 h-64 bg-white/10 rounded-full blur-3xl"></div>
        </div>

        <div class="bg-white p-6 rounded-3xl shadow-sm border border-gray-100 flex flex-col justify-center items-center text-center">
            <div class="w-16 h-16 bg-yellow-100 text-yellow-600 rounded-full flex items-center justify-center text-2xl mb-4">
                <i class="fas fa-user-shield"></i>
            </div>
            <h3 class="font-bold text-gray-800">{{ $user->name }}</h3>
            <p class="text-gray-500 text-sm">{{ $user->phone }}</p>
            <span class="mt-2 px-3 py-1 bg-green-100 text-green-700 text-xs font-bold rounded-full uppercase">Compte Actif</span>
            <div class="mt-4 w-full">
                <a href="{{ route('customer.profile.edit') }}" 
                   class="flex items-center justify-center px-4 py-3 text-gray-500 hover:text-indigo-600 transition-colors duration-200 {{ request()->routeIs('customer.profile.edit') ? 'bg-indigo-50 text-indigo-600 border-l-4 border-yellow-400' : '' }}">
                    <i class="fas fa-user-edit mr-3 text-lg"></i>
                    <span class="font-medium text-sm">Paramètres du compte</span>
                </a>
            </div>
        </div>
        
    </div>

    <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="p-6 border-b border-gray-50 flex justify-between items-center">
            <h3 class="text-xl font-bold text-gray-800">Dernières opérations</h3>
            <a href="{{ route('customer.transactions.index') }}" class="text-indigo-600 hover:underline text-sm font-semibold">Voir tout</a>
        </div>
        
        <div class="divide-y divide-gray-50">
            @forelse($transactions as $tx)
                <div class="p-6 flex items-center justify-between hover:bg-gray-50 transition">
                    <div class="flex items-center">
                        <div class="w-12 h-12 {{ $tx->sender_id == auth()->id() ? 'bg-red-100 text-red-600' : 'bg-green-100 text-green-600' }} rounded-2xl flex items-center justify-center text-lg mr-4">
                            <i class="fas {{ $tx->sender_id == auth()->id() ? 'fa-arrow-up' : 'fa-arrow-down' }}"></i>
                        </div>
                        <div>
                            <p class="font-bold text-gray-800">{{ $tx->description }}</p>
                            <p class="text-gray-400 text-xs">{{ $tx->created_at->format('d M Y, H:i') }}</p>
                        </div>
                    </div>
                    <div class="text-right">
                        <p class="font-black text-lg {{ $tx->sender_id == auth()->id() ? 'text-red-600' : 'text-green-600' }}">
                            {{ $tx->sender_id == auth()->id() ? '-' : '+' }}{{ number_format($tx->amount, 2) }}
                        </p>
                        <p class="text-[10px] text-gray-400 uppercase tracking-widest">{{ $tx->reference }}</p>
                    </div>
                </div>
            @empty
                <div class="p-10 text-center text-gray-400">
                    <i class="fas fa-receipt text-4xl mb-3 block"></i>
                    Aucune opération enregistrée pour le moment.
                </div>
            @endforelse
        </div>
        
    </div>
</div>
@endsection