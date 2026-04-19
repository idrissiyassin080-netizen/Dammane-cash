@extends('layouts.customer')

@section('content')
<div class="max-w-4xl mx-auto">
    {{-- Message de succès --}}
    @if(session('success'))
        <div class="mb-6 bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded-xl shadow-sm animate-fade-in">
            <div class="flex items-center">
                <i class="fas fa-check-circle mr-2"></i>
                <span class="font-bold">{{ session('success') }}</span>
            </div>
        </div>
    @endif

    {{-- Message d'erreur --}}
    @if(session('error') || $errors->any())
        <div class="mb-6 bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded-xl shadow-sm">
            <div class="flex items-center">
                <i class="fas fa-exclamation-triangle mr-2"></i>
                <span class="font-bold">{{ session('error') ?? $errors->first() }}</span>
            </div>
        </div>
    @endif

    <div class="mb-10 text-center">
        <h1 class="text-3xl font-black text-indigo-900">Paiement de factures</h1>
        <p class="text-gray-500 mt-2 font-medium text-lg">Réglez vos factures mensuelles en un clic, où que vous soyez</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-12">
        <button onclick="selectBill('water', 'Eau (Lydec/Amendis)')" 
            class="bill-card bg-white p-8 rounded-3xl border-2 border-transparent hover:border-blue-500 hover:shadow-xl transition-all duration-300 flex flex-col items-center group shadow-sm">
            <div class="w-16 h-16 bg-blue-100 text-blue-600 rounded-2xl flex items-center justify-center text-3xl mb-4 group-hover:scale-110 transition">
                <i class="fas fa-tint"></i>
            </div>
            <span class="font-bold text-gray-800">Facture d'eau</span>
        </button>

        <button onclick="selectBill('electricity', 'Électricité (ONEE)')" 
            class="bill-card bg-white p-8 rounded-3xl border-2 border-transparent hover:border-yellow-500 hover:shadow-xl transition-all duration-300 flex flex-col items-center group shadow-sm">
            <div class="w-16 h-16 bg-yellow-100 text-yellow-600 rounded-2xl flex items-center justify-center text-3xl mb-4 group-hover:scale-110 transition">
                <i class="fas fa-bolt"></i>
            </div>
            <span class="font-bold text-gray-800">Facture d'électricité</span>
        </button>

        <button onclick="selectBill('internet', 'Internet (IAM/Orange/Inwi)')" 
            class="bill-card bg-white p-8 rounded-3xl border-2 border-transparent hover:border-purple-500 hover:shadow-xl transition-all duration-300 flex flex-col items-center group shadow-sm">
            <div class="w-16 h-16 bg-purple-100 text-purple-600 rounded-2xl flex items-center justify-center text-3xl mb-4 group-hover:scale-110 transition">
                <i class="fas fa-wifi"></i>
            </div>
            <span class="font-bold text-gray-800">Internet et Téléphone</span>
        </button>
    </div>

    <div id="payment-section" class="hidden bg-white p-8 rounded-3xl shadow-xl border border-gray-100 transition-all duration-500">
        <div class="flex items-center mb-6 pb-4 border-b">
            <div id="bill-icon" class="w-10 h-10 rounded-full flex items-center justify-center mr-3"></div>
            <h3 class="text-xl font-black text-gray-800">Payer la facture : <span id="bill-label" class="text-indigo-600"></span></h3>
        </div>

        <form action="{{ route('customer.bills.store') }}" method="POST" class="space-y-6">
            @csrf
            <input type="hidden" name="bill_type" id="bill_type_input">

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Référence de la facture</label>
                    <input type="text" name="reference" required 
                        class="w-full px-4 py-4 bg-gray-50 rounded-2xl border border-gray-200 focus:ring-2 focus:ring-indigo-500 outline-none transition"
                       
                        placeholder="Ex: 123456789">
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Montant à payer (MAD)</label>
                    <input type="number" name="amount" step="0.01" required             
                        class="w-full px-4 py-4 bg-gray-50 rounded-2xl border border-gray-200 focus:ring-2 focus:ring-indigo-500 outline-none transition font-bold text-xl"
                        placeholder="0.00">
                </div>
            </div>

            <button type="submit" 
                class="w-full bg-indigo-900 text-white font-black py-5 rounded-2xl hover:bg-indigo-800 transition shadow-lg flex justify-center items-center">
                Confirmer le paiement
                <i class="fas fa-check-circle ml-3"></i>
            </button>
        </form>
    </div>
</div>

<script>
    function selectBill(type, label) {
        // Afficher la section
        document.getElementById('payment-section').classList.remove('hidden');
        
        // Définir les valeurs
        document.getElementById('bill_type_input').value = type;
        document.getElementById('bill-label').innerText = label;
        
        // Changer la couleur de l'icône selon le type
        const iconDiv = document.getElementById('bill-icon');
        iconDiv.className = 'w-10 h-10 rounded-full flex items-center justify-center mr-3 ';
        if(type === 'water') iconDiv.classList.add('bg-blue-100', 'text-blue-600');
        if(type === 'electricity') iconDiv.classList.add('bg-yellow-100', 'text-yellow-600');
        if(type === 'internet') iconDiv.classList.add('bg-purple-100', 'text-purple-600');

        // Faire défiler vers le bas en douceur
        window.scrollTo({ top: document.body.scrollHeight, behavior: 'smooth' });
    }

</script>

@endsection