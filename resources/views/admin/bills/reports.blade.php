@extends('layouts.admin')

@section('header', 'Rapports des Factures de Services')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6 text-left" dir="ltr">
    <div class="bg-blue-50 p-4 rounded-lg border border-blue-100 text-blue-700">
        <p class="text-sm">Montant Total des Factures</p>
        <p class="text-2xl font-bold">MAD {{ number_format($bills->sum('amount'), 2) }}</p>
    </div>
</div>

<div class="bg-white rounded-lg shadow-sm overflow-hidden text-left" dir="ltr">
    <table class="w-full text-left">
        <thead class="bg-gray-50 border-b">
            <tr>
                <th class="px-6 py-4 text-sm text-gray-600">Utilisateur</th>
                <th class="px-6 py-4 text-sm text-gray-600">Type de Service</th>
                <th class="px-6 py-4 text-sm text-gray-600">Montant</th>
                <th class="px-6 py-4 text-sm text-gray-600">N° Référence</th>
            </tr>
        </thead>
        <tbody>
            @foreach($bills as $bill)
            <tr class="border-b last:border-0 hover:bg-gray-50 transition">
                <td class="px-6 py-4 text-sm text-gray-800 font-medium">{{ $bill->user->name ?? 'Inconnu' }}</td>
                <td class="px-6 py-4 text-sm text-gray-600">{{ $bill->bill_type }}</td>
                <td class="px-6 py-4 text-sm font-bold text-slate-700">MAD {{ number_format($bill->amount, 2) }}</td>
                <td class="px-6 py-4 text-sm font-mono text-indigo-600">{{ $bill->reference }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    {{-- أضف أزرار التنقل هنا بأسفل الجدول --}}
    <div class="mt-4 p-4 border-t border-gray-50 bg-gray-50/50">
        {{ $bills->links() }}
    </div>
</div>
@endsection