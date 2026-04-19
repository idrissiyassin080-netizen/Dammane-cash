@extends('layouts.admin')

@section('header', 'Registre Unifié des Opérations Financières')

@section('content')
<div class="bg-white rounded-lg shadow-sm overflow-hidden text-left" dir="ltr">
    <table class="w-full text-left">
        <thead class="bg-gray-50 border-b">
            <tr>
                <th class="px-6 py-4 text-sm text-gray-600">Référence</th>
                <th class="px-6 py-4 text-sm text-gray-600">Type</th>
                <th class="px-6 py-4 text-sm text-gray-600">Montant</th>
                <th class="px-6 py-4 text-sm text-gray-600">Statut</th>
                <th class="px-6 py-4 text-sm text-gray-600">Date</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @foreach($transactions as $transaction)
            <tr>
                <td class="px-6 py-4 text-sm font-mono text-blue-600">{{ $transaction->reference ?? 'TRX-'.$transaction->id }}</td>
                <td class="px-6 py-4 text-sm text-gray-800">
                    <span class="px-2 py-1 bg-gray-100 rounded text-xs">{{ $transaction->type }}</span>
                </td>
                <td class="px-6 py-4 text-sm font-bold text-gray-900">MAD {{ number_format($transaction->amount, 2) }}</td>
                <td class="px-6 py-4 text-sm">
                    <span class="text-green-600 font-medium italic">Terminé</span>
                </td>
                <td class="px-6 py-4 text-sm text-gray-500">{{ $transaction->created_at->format('d/m/Y H:i') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    {{-- أضف هذا الجزء هنا لظهور أزرار التنقل --}}
    <div class="mt-4 p-4 border-t border-gray-100">
        {{ $transactions->links() }}
    </div>
</div>
@endsection