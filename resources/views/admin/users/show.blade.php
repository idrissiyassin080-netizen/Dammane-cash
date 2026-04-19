@extends('layouts.admin')

@section('header', 'Détails de l\'utilisateur : ' . $user->name)

@section('content')
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 text-left" dir="ltr">
    <div class="bg-white p-6 rounded-lg shadow-sm">
        <h3 class="text-lg font-bold mb-4 border-b pb-2">Informations Personnelles</h3>
        <p><strong>E-mail :</strong> {{ $user->email }}</p>
        <p><strong>Téléphone :</strong> {{ $user->phone }}</p>
        <p><strong>Statut :</strong> 
            <span class="{{ $user->status === 'active' ? 'text-green-600' : 'text-red-600' }}">
                {{ $user->status === 'active' ? 'Actif' : 'Bloqué' }}
            </span>
        </p>
    </div>

    <div class="bg-white p-6 rounded-lg shadow-sm">
        <h3 class="text-lg font-bold mb-4 border-b pb-2">Solde Actuel</h3>
        <div class="text-3xl font-bold text-blue-600">
            {{ number_format($user->wallet->balance ?? 0, 2) }} MAD
        </div>
    </div>
</div>

<div class="mt-8 bg-white rounded-lg shadow-sm overflow-hidden text-left" dir="ltr">
    <div class="p-4 bg-gray-50 font-bold border-b">Dernières Opérations Financières</div>
    <table class="w-full text-left">
        <thead class="bg-gray-100">
            <tr>
                <th class="p-4 text-gray-600">ID</th>
                <th class="p-4 text-gray-600">Type</th>
                <th class="p-4 text-gray-600">Montant</th>
                <th class="p-4 text-gray-600">Date</th>
                <th class="p-4 text-gray-600">Bénéficiaire</th>
            </tr>
        </thead>
        <tbody>
            @foreach($transactions as $transaction)
            <tr class="border-b hover:bg-gray-50 transition">
                <td class="p-4 font-mono text-gray-400">#{{ $transaction->id }}</td>
                <td class="p-4">
                    <span class="px-2 py-1 rounded-full text-xs {{ $transaction->type === 'transfer' ? 'bg-blue-100 text-blue-700' : 'bg-green-100 text-green-700' }}">
                        {{ $transaction->type }}
                    </span>
                </td>
                <td class="p-4 font-bold text-gray-900">{{ number_format($transaction->amount, 2) }} MAD</td>
                <td class="p-4 text-gray-500 text-sm">{{ $transaction->created_at->format('d-m-Y H:i') }}</td>
                <td class="p-4 text-gray-600">
                     {{ $transaction->receiver->name ?? 'N/A' }}
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection