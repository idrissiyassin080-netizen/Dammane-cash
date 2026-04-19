@extends('layouts.customer')

@section('content')
<div class="max-w-5xl mx-auto">
    <div class="mb-8 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h1 class="text-3xl font-black text-indigo-900">Historique des transactions</h1>
            <p class="text-gray-500 font-medium">Suivez l'historique de vos mouvements financiers avec précision</p>
        </div>
        
        <form action="{{ route('customer.transactions.index') }}" method="GET" class="flex gap-2">
            <select name="type" onchange="this.form.submit()" 
                class="bg-white border border-gray-200 text-gray-700 py-2 px-4 rounded-xl focus:ring-2 focus:ring-indigo-500 outline-none transition cursor-pointer shadow-sm">
                <option value="">Toutes les opérations</option>
                <option value="transfer" {{ request('type') == 'transfer' ? 'selected' : '' }}>Transferts</option>
                <option value="payment" {{ request('type') == 'payment' ? 'selected' : '' }}>Paiements</option>
                <option value="deposit" {{ request('type') == 'deposit' ? 'selected' : '' }}>Dépôts</option>
            </select>
        </form>
    </div>

    <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-gray-50 border-b border-gray-100">
                    <tr>
                        <th class="px-6 py-4 text-sm font-bold text-gray-500 uppercase">Opération</th>
                        <th class="px-6 py-4 text-sm font-bold text-gray-500 uppercase">Date</th>
                        <th class="px-6 py-4 text-sm font-bold text-gray-500 uppercase">Référence</th>
                        <th class="px-6 py-4 text-sm font-bold text-gray-500 uppercase">Montant</th>
                        <th class="px-6 py-4 text-sm font-bold text-gray-500 uppercase">Statut</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($transactions as $tx)
                    <tr class="hover:bg-gray-50/50 transition cursor-default">
                        <td class="px-6 py-4">
                            <div class="flex items-center">
                                <div class="w-10 h-10 {{ $tx->sender_id == auth()->id() ? 'bg-red-50 text-red-500' : 'bg-green-50 text-green-500' }} rounded-xl flex items-center justify-center mr-3 text-sm">
                                    <i class="fas {{ $tx->sender_id == auth()->id() ? 'fa-minus' : 'fa-plus' }}"></i>
                                </div>
                                <div>
                                    <p class="font-bold text-gray-800 text-sm">{{ $tx->description }}</p>
                                    <span class="text-[10px] bg-gray-100 text-gray-500 px-2 py-0.5 rounded uppercase font-bold tracking-tighter">
                                        {{ $tx->type == 'transfer' ? 'Transfert' : ($tx->type == 'payment' ? 'Paiement' : 'Dépôt') }}
                                    </span>
                                </div>
                            </div>
                        </td>

                        <td class="px-6 py-4">
                            <p class="text-sm text-gray-600 font-medium">{{ $tx->created_at->format('d/m/Y') }}</p>
                            <p class="text-[11px] text-gray-400">{{ $tx->created_at->format('H:i') }}</p>
                        </td>

                        <td class="px-6 py-4 font-mono text-xs text-indigo-400 tracking-widest">
                            #{{ $tx->reference }}
                        </td>

                        <td class="px-6 py-4">
                            <span class="text-base font-black {{ $tx->sender_id == auth()->id() ? 'text-red-600' : 'text-green-600' }}">
                                {{ $tx->sender_id == auth()->id() ? '-' : '+' }}{{ number_format($tx->amount, 2) }}
                            </span>
                            <span class="text-[10px] text-gray-400 ml-1">MAD</span>
                        </td>

                        <td class="px-6 py-4">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold {{ $tx->status == 'completed' ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700' }}">
                                <span class="w-1.5 h-1.5 rounded-full bg-current mr-1.5"></span>
                                Complété
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-20 text-center text-gray-400">
                            <div class="flex flex-col items-center">
                                <i class="fas fa-search-dollar text-5xl mb-4 opacity-20"></i>
                                <p class="text-lg font-medium">Aucune opération ne correspond à votre recherche</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="px-6 py-4 bg-gray-50 border-t border-gray-100">
            {{ $transactions->links() }}
        </div>
    </div>
</div>
@endsection