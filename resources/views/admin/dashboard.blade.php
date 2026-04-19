@extends('layouts.admin')

@section('content')
<div class="max-w-7xl mx-auto">
    <div class="mb-8 flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-black text-gray-800 tracking-tight">Tableau de Bord Administratif</h1>
            <p class="text-gray-500 font-medium mt-1 uppercase text-xs tracking-widest">Surveillance du système financier unifié</p>
        </div>
        <div class="bg-white px-4 py-2 rounded-xl shadow-sm border border-gray-100 flex items-center">
            <span class="w-3 h-3 bg-green-500 rounded-full animate-pulse mr-3"></span>
            <span class="text-sm font-bold text-gray-700">Système en ligne (Live)</span>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
        
        <div class="bg-white p-6 rounded-3xl shadow-sm border border-gray-100 flex flex-col">
            <div class="w-12 h-12 bg-indigo-100 text-indigo-600 rounded-2xl flex items-center justify-center text-xl mb-4">
                <i class="fas fa-vault"></i>
            </div>
            <span class="text-gray-400 text-sm font-bold">Liquidité Totale</span>
            <span class="text-2xl font-black text-gray-800 mt-1">{{ number_format($totalBalance, 2) }} <small class="text-xs">MAD</small></span>
        </div>

        <div class="bg-white p-6 rounded-3xl shadow-sm border border-gray-100 flex flex-col">
            <div class="w-12 h-12 bg-blue-100 text-blue-600 rounded-2xl flex items-center justify-center text-xl mb-4">
                <i class="fas fa-users"></i>
            </div>
            <span class="text-gray-400 text-sm font-bold">Utilisateurs Actifs</span>
            <span class="text-2xl font-black text-gray-800 mt-1">{{ $totalUsers }}</span>
        </div>

        <div class="bg-white p-6 rounded-3xl shadow-sm border border-gray-100 flex flex-col">
            <div class="w-12 h-12 bg-green-100 text-green-600 rounded-2xl flex items-center justify-center text-xl mb-4">
                <i class="fas fa-exchange-alt"></i>
            </div>
            <span class="text-gray-400 text-sm font-bold">Total Transactions</span>
            <span class="text-2xl font-black text-gray-800 mt-1">{{ $totalTransactions }}</span>
        </div>

        <div class="bg-white p-6 rounded-3xl shadow-sm border border-gray-100 flex flex-col">
            <div class="w-12 h-12 bg-yellow-100 text-yellow-600 rounded-2xl flex items-center justify-center text-xl mb-4">
                <i class="fas fa-chart-line"></i>
            </div>
            <span class="text-gray-400 text-sm font-bold">Croissance du Système</span>
            <span class="text-2xl font-black text-gray-800 mt-1">+12.5%</span>
        </div>
    </div>

    <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="p-6 border-b border-gray-50 flex justify-between items-center">
            <h3 class="text-xl font-bold text-gray-800">Surveillance des Transactions Récentes</h3>
            <a href="{{ route('admin.export.pdf') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-lg transition duration-300 ease-in-out shadow-sm flex items-center">
                Exporter rapport PDF
            </a>
        </div>
        
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-gray-50 text-gray-400 text-[11px] uppercase tracking-widest font-bold">
                    <tr>
                        <th class="px-6 py-4">Référence</th>
                        <th class="px-6 py-4">Expéditeur</th>
                        <th class="px-6 py-4">Destinataire</th>
                        <th class="px-6 py-4">Type</th>
                        <th class="px-6 py-4">Montant</th>
                        <th class="px-6 py-4">Date</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @foreach($latestTransactions as $tx)
                    <tr class="hover:bg-gray-50/50 transition">
                        <td class="px-6 py-4 font-mono text-xs text-indigo-500 font-bold tracking-tighter uppercase">#{{ $tx->reference }}</td>
                        <td class="px-6 py-4 font-bold text-sm text-gray-700">{{ $tx->sender->name ?? 'Système Externe' }}</td>
                        <td class="px-6 py-4 font-bold text-sm text-gray-700">{{ $tx->receiver->name ?? 'Prestataire' }}</td>
                        <td class="px-6 py-4">
                            <span class="px-2 py-1 bg-gray-100 text-gray-500 rounded text-[10px] font-black uppercase">
                                {{ $tx->type }}
                            </span>
                        </td>
                        <td class="px-6 py-4 font-black text-indigo-900">{{ number_format($tx->amount, 2) }} MAD</td>
                        <td class="px-6 py-4 text-xs text-gray-400">{{ $tx->created_at->format('d/m/Y H:i') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection