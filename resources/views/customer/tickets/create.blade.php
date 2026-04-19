@extends('layouts.customer')

@section('content')
<div class="max-w-5xl mx-auto p-4 space-y-8 text-left" dir="ltr">
    
    <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="p-8 bg-indigo-900 text-white flex justify-between items-center">
            <div>
                <h2 class="text-2xl font-black mb-1">Centre d'Assistance</h2>
                <p class="text-indigo-200 text-sm">Envoyez votre demande et nous vous répondrons dès que possible.</p>
            </div>
            <i class="fas fa-headset text-4xl text-white/20"></i>
        </div>

        <form action="{{ route('tickets.store') }}" method="POST" class="p-8 space-y-6">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Sujet du problème</label>
                    <input type="text" name="subject" required class="w-full border border-gray-100 bg-gray-50 rounded-2xl p-4 focus:ring-2 focus:ring-indigo-500 outline-none transition" placeholder="Ex: Retard de transfert">
                </div>
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Département concerné</label>
                    <select class="w-full border border-gray-100 bg-gray-50 rounded-2xl p-4 focus:ring-2 focus:ring-indigo-500 outline-none">
                        <option>Opérations financières</option>
                        <option>Problèmes de compte</option>
                        <option>Suggestions et développement</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Détails du problème</label>
                <textarea name="message" rows="4" required class="w-full border border-gray-100 bg-gray-50 rounded-2xl p-4 focus:ring-2 focus:ring-indigo-500 outline-none transition" placeholder="Expliquez-nous ce qui s'est passé en détail..."></textarea>
            </div>

            <div class="flex items-center justify-between pt-4">
                <a href="{{ route('customer.dashboard') }}" class="text-gray-400 font-bold hover:text-gray-600 transition">Annuler et retour</a>
                <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white px-12 py-4 rounded-2xl font-bold shadow-lg transition transform hover:scale-105">
                    Envoyer le ticket
                </button>
            </div>
        </form>
    </div>

    <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="p-6 border-b border-gray-50 flex justify-between items-center bg-gray-50/50">
            <h3 class="text-lg font-bold text-gray-800">Vos tickets récents</h3>
            <span class="text-xs text-gray-400 font-medium italic">5 dernières demandes</span>
        </div>

        <div class="divide-y divide-gray-100">
            @forelse($recentTickets as $ticket)
                <div class="p-6 flex items-center justify-between hover:bg-gray-50 transition">
                    <div class="flex items-center">
                        <div class="w-10 h-10 rounded-full flex items-center justify-center mr-4 {{ $ticket->status == 'open' ? 'bg-green-100 text-green-600' : 'bg-gray-100 text-gray-400' }}">
                            <i class="fas {{ $ticket->status == 'open' ? 'fa-envelope-open' : 'fa-check-double' }}"></i>
                        </div>
                        <div>
                            <p class="font-bold text-gray-800 text-sm">{{ $ticket->subject }}</p>
                            <p class="text-gray-400 text-[11px]">{{ $ticket->created_at->diffForHumans() }}</p>
                        </div>
                    </div>
                    
                    <div>
                        @if($ticket->status == 'open')
                            <span class="px-3 py-1 bg-green-50 text-green-600 text-[10px] font-black rounded-full uppercase border border-green-100">En cours</span>
                        @else
                            <span class="px-3 py-1 bg-gray-50 text-gray-400 text-[10px] font-black rounded-full uppercase border border-gray-100">Résolu</span>
                        @endif
                    </div>
                </div>
            @empty
                <div class="p-10 text-center text-gray-400">
                    <p class="text-sm">Aucun ticket précédent. Nous sommes toujours là pour vous aider !</p>
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection