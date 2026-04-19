@extends('layouts.customer')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="mb-8 flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-black text-indigo-900">Envoyer de l'argent</h1>
            <p class="text-gray-500 mt-1 font-medium">Transférez des fonds à n'importe quel abonné en quelques secondes</p>
        </div>
        <div class="bg-indigo-50 px-4 py-2 rounded-2xl border border-indigo-100">
            <span class="text-xs text-indigo-400 block uppercase font-bold tracking-tighter">Votre solde</span>
            <span class="text-xl font-black text-indigo-900">{{ number_format(auth()->user()->wallet->balance, 2) }} MAD</span>
        </div>
    </div>

    @if(session('success'))
        <div class="mb-6 flex items-center bg-green-50 border-l-4 border-green-500 text-green-800 p-5 rounded-2xl shadow-sm animate-fade-in-down">
            <div class="w-10 h-10 bg-green-100 text-green-600 rounded-full flex items-center justify-center mr-4">
                <i class="fas fa-check-double text-xl"></i>
            </div>
            <div>
                <p class="font-black text-lg">Opération réussie !</p>
                <p class="text-green-700 font-medium">{{ session('success') }}</p>
            </div>
        </div>
    @endif

    @if(session('error'))
        <div class="mb-6 flex items-center bg-red-50 border-l-4 border-red-500 text-red-800 p-5 rounded-2xl shadow-sm">
            <div class="w-10 h-10 bg-red-100 text-red-600 rounded-full flex items-center justify-center mr-4">
                <i class="fas fa-times-circle text-xl"></i>
            </div>
            <div>
                <p class="font-black text-lg">Transfert impossible !</p>
                <p class="text-red-700 font-medium">{{ session('error') }}</p>
            </div>
        </div>
    @endif

    <div class="bg-white p-8 rounded-3xl shadow-sm border border-gray-100">
        <form action="{{ route('customer.transfer.store') }}" method="POST" class="space-y-6">
            @csrf
            
            <div class="mb-6">
                <label class="block text-sm font-bold text-gray-700 mb-2">Choisir un bénéficiaire enregistré (Optionnel)</label>
                <select id="beneficiary_select" onchange="fillPhone(this.value)"
                    class="w-full px-4 py-3 bg-indigo-50 border border-indigo-100 rounded-2xl text-indigo-900 font-bold focus:outline-none transition">
                    <option value="">-- Sélectionnez dans la liste --</option>
                    @foreach(auth()->user()->beneficiaries as $ben)
                        <option value="{{ $ben->details->phone }}">{{ $ben->nickname ?? $ben->details->name }} </option>
                    @endforeach
                </select>
            </div>

            <script>
                function fillPhone(phone) {
                    if(phone) {
                        document.getElementsByName('receiver_phone')[0].value = phone;
                    }
                }
            </script>

            <div>
    <div class="mb-6">
    <label class="block text-sm font-bold text-gray-700 mb-2">Numéro de téléphone du destinataire</label>
    <div class="relative">
        <div class="relative">
            <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-gray-400">
                <i class="fas fa-phone"></i>
            </span>
            <input type="text" id="phone_input" name="receiver_phone" required 
                value="{{ old('receiver_phone') }}"
                class="w-full pl-10 pr-4 py-4 bg-gray-50 rounded-2xl border border-gray-200 focus:ring-2 focus:ring-indigo-500 focus:bg-white focus:outline-none transition duration-200"
                placeholder="06XXXXXXXX">
        </div>

        <div id="user_info_card" class="hidden mt-4 p-4 bg-indigo-50/50 border border-indigo-100 rounded-2xl items-center animate-fade-in flex">
            <div class="w-12 h-12 bg-indigo-600 rounded-xl flex items-center justify-center text-white mr-4 shadow-sm">
                <i class="fas fa-user-check text-xl"></i>
            </div>
            
            <div class="flex-1">
                <p class="text-[10px] text-indigo-400 font-bold uppercase tracking-widest mb-0.5">Client cible :</p>
                <div class="flex flex-col">
                    <span id="display_name" class="font-black text-indigo-900"></span>
                    <span id="display_email" class="text-xs text-gray-500"></span>
                </div>
            </div>

            <div class="text-green-500 ml-auto">
                <i class="fas fa-check-circle text-2xl"></i>
            </div>
        </div>
        <div id="error_display" class="hidden mt-2 text-sm text-red-600 font-medium italic">
        <i class="fas fa-exclamation-circle mr-1"></i> Ce numéro n'est pas enregistré.
    </div>
    </div>
    @error('receiver_phone') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
</div>
                

            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Montant à transférer (MAD)</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-gray-400">
                        <i class="fas fa-money-bill-wave"></i>
                    </span>
                    <input type="number" name="amount" step="0.01" min="1" required
                        class="w-full pl-10 pr-16 py-4 bg-gray-50 rounded-2xl border border-gray-200 focus:ring-2 focus:ring-indigo-500 focus:bg-white focus:outline-none transition duration-200 text-2xl font-black text-indigo-900"
                        placeholder="0.00">
                    <span class="absolute inset-y-0 right-0 pr-4 flex items-center text-gray-400 font-bold">MAD</span>
                </div>
                @error('amount') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Motif du transfert (Optionnel)</label>
                <textarea name="description" rows="2" 
                    class="w-full px-4 py-3 bg-gray-50 rounded-2xl border border-gray-200 focus:ring-2 focus:ring-indigo-500 focus:bg-white focus:outline-none transition"
                    placeholder="Ex: Remboursement, Cadeau..."></textarea>
            </div>

            <button type="submit" 
                class="w-full bg-indigo-900 text-white font-black py-5 rounded-2xl hover:bg-indigo-800 transition duration-300 shadow-xl shadow-indigo-200 flex justify-center items-center group">
                Envoyer les fonds maintenant
                <i class="fas fa-paper-plane ml-3 group-hover:translate-x-[5px] group-hover:translate-y-[-5px] transition"></i>
            </button>
        </form>
    </div>

    <div class="mt-8 bg-yellow-50 p-4 rounded-2xl border border-yellow-100 flex items-start">
        <i class="fas fa-shield-alt text-yellow-600 mt-1 mr-3"></i>
        <p class="text-xs text-yellow-800 leading-relaxed">
            <strong>Conseil de sécurité :</strong> Vérifiez toujours le numéro de téléphone du destinataire avant de confirmer. Les transferts sur Damane Cash sont instantanés et irréversibles.
        </p>
    </div>
</div>

<script>
// دالة لملء الهاتف عند الاختيار من القائمة وتفعيل البحث
function fillPhone(phone) {
    if(phone) {
        let input = document.getElementById('phone_input');
        input.value = phone;
        // نطلق حدث الـ input يدوياً لتفعيل البحث التلقائي
        input.dispatchEvent(new Event('input'));
    }
}

document.getElementById('phone_input').addEventListener('input', function() {
    let phone = this.value;
    let infoCard = document.getElementById('user_info_card');
    let displayName = document.getElementById('display_name');
    let errorDisplay = document.getElementById('error_display');
    let displayEmail = document.getElementById('display_email');

    // تفعيل البحث عند كتابة 10 أرقام
    if (phone.length >= 10) {
        fetch("{{ route('customer.searchUser') }}?phone=" + phone)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    infoCard.classList.remove('hidden');
                    errorDisplay.classList.add('hidden');
                    displayName.innerText = data.name;
                    displayEmail.innerText = data.email;
                } else {
                    infoCard.classList.add('hidden');
                    errorDisplay.classList.remove('hidden');
                }
            })
            .catch(error => console.error('Error:', error));
    } else {
        infoCard.classList.add('hidden');
        errorDisplay.classList.add('hidden');
    }
});
</script>
@endsection
