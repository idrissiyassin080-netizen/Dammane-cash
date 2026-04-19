@extends('layouts.admin')

@section('content')
<div class="p-6 bg-gray-50 min-h-screen text-left" dir="ltr">
    <div class="max-w-7xl mx-auto">
        <div class="flex justify-between items-center mb-8">
            <h2 class="text-2xl font-black text-indigo-950">Gestion des Tickets de Support</h2>
            <div class="bg-indigo-100 text-indigo-700 px-4 py-1 rounded-full text-sm font-bold">
                Total Tickets : {{ $tickets->count() }}
            </div>
        </div>

        <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
            <div class="flex gap-2">
                <a href="{{ route('admin.tickets.index') }}" 
                   class="px-4 py-2 rounded-lg text-xs font-bold {{ !request('status') ? 'bg-indigo-600 text-white' : 'bg-white text-gray-600 border' }}">
                    Tous
                </a>
                
                <a href="{{ route('admin.tickets.index', ['status' => 'open']) }}" 
                   class="px-4 py-2 rounded-lg text-xs font-bold {{ request('status') == 'open' ? 'bg-green-600 text-white' : 'bg-white text-gray-600 border hover:bg-green-50' }}">
                    Ouverts 🟢
                </a>

                <a href="{{ route('admin.tickets.index', ['status' => 'closed']) }}" 
                   class="px-4 py-2 rounded-lg text-xs font-bold {{ request('status') == 'closed' ? 'bg-gray-600 text-white' : 'bg-white text-gray-600 border hover:bg-gray-50' }}">
                    Fermés 🔴
                </a>
            </div>

            <p class="text-xs text-gray-500 font-medium">
                Affichage : {{ request('status') == 'open' ? 'Tickets en attente de solution' : (request('status') == 'closed' ? 'Tickets traités' : 'Toutes les demandes') }}
            </p>
        </div>

        <div class="bg-white rounded-2xl shadow-sm overflow-hidden border border-gray-200">
            <table class="w-full text-sm text-left">
                <thead class="bg-gray-100 text-gray-600 border-b border-gray-200">
                    <tr>
                        <th class="px-6 py-4 font-bold">Utilisateur</th>
                        <th class="px-6 py-4 font-bold">Sujet</th>
                        <th class="px-6 py-4 font-bold">Statut</th>
                        <th class="px-6 py-4 font-bold">Date</th>
                        <th class="px-6 py-4 font-bold text-center">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($tickets as $ticket)
                    <tr class="hover:bg-indigo-50/30 transition">
                        <td class="px-6 py-4">
                            @if($ticket->user)
                            {{-- حالة المستخدم المسجل والموجود في قاعدة البيانات --}}
                            <div class="font-bold text-gray-900">{{ $ticket->user->name }}</div>
                            <div class="text-xs text-gray-500">{{ $ticket->user->email }}</div>
                            @else
                            {{-- حالة المستخدم المحظور أو الزائر (user_id is null) --}}
                                <div class="font-bold text-red-600">Utilisateur bloqué</div>
                                <div class="text-xs text-gray-500">{{ $ticket->email }}</div>
                            @endif
                        </td>
                        <td class="px-6 py-4 font-medium text-gray-700">
                            {{ $ticket->subject }}
                        </td>
                        <td class="px-6 py-4">
                            @if($ticket->status == 'open')
                                <span class="px-3 py-1 bg-green-100 text-green-700 rounded-full text-xs font-bold border border-green-200">Ouvert</span>
                            @else
                                <span class="px-3 py-1 bg-gray-100 text-gray-500 rounded-full text-xs font-bold border border-gray-200">Fermé</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-gray-500">
                            {{ $ticket->created_at->format('d/m/Y') }}
                        </td>
                        <td class="px-6 py-4 text-center">
                            @if($ticket->status == 'open')
                                <form action="{{ route('admin.tickets.close', $ticket) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white px-5 py-1.5 rounded-lg text-xs font-bold shadow-md transition">
                                        Fermer et Traiter
                                    </button>
                                </form>
                            @else
                                <span class="text-green-600 font-bold text-xs flex items-center justify-center gap-1">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                    Résolu
                                </span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-12 text-center text-gray-400 font-medium">
                            Aucun ticket de support pour le moment.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
                    {{-- إضافة أزرار التنقل هنا --}}
            <div class="mt-4 p-4 border-t border-gray-100 bg-gray-50/50">
                {{ $tickets->appends(request()->query())->links() }}
            </div>
        </div>
    </div>
</div>
@endsection