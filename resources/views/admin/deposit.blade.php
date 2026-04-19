@extends('layouts.admin')

@section('content')

<div class="max-w-2xl mx-auto py-10 px-4 text-left" dir="ltr">
    {{-- Affichage des erreurs de validation --}}
    @if ($errors->any())
        <div class="mb-6 p-4 bg-red-50 border-l-4 border-red-500 rounded-2xl shadow-sm animate-fade-in">
            <div class="flex items-center">
                <i class="fas fa-exclamation-circle text-red-500 mr-3 text-xl"></i>
                <span class="font-black text-red-800">{{ $errors->first('phone') ?: 'Veuillez vérifier les données saisies' }}</span>
            </div>
        </div>
    @endif

    {{-- Affichage de l'erreur Exception --}}
    @if(session('error'))
        <div class="mb-6 p-4 bg-orange-50 border-l-4 border-orange-500 rounded-2xl shadow-sm animate-fade-in">
            <div class="flex items-center">
                <i class="fas fa-exclamation-triangle text-orange-500 mr-3 text-xl"></i>
                <span class="font-black text-orange-800">{{ session('error') }}</span>
            </div>
        </div>
    @endif

    <div class="bg-white rounded-[2rem] shadow-xl overflow-hidden border border-gray-100">
        <div class="bg-indigo-900 p-8 text-center">
            <div class="w-16 h-16 bg-yellow-400 rounded-2xl flex items-center justify-center mx-auto mb-4 shadow-lg">
                <i class="fas fa-university text-indigo-900 text-2xl"></i>
            </div>
            <h1 class="text-2xl font-black text-white">Dépôt d'argent</h1>
            <p class="text-indigo-200 text-sm mt-2">Rechargez le portefeuille du client instantanément via son numéro de téléphone</p>
        </div>

        <form action="{{ route('admin.deposit.store') }}" method="POST" class="p-8 space-y-6" id="depositForm">
            @csrf
            
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Numéro de téléphone du client</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-gray-400">
                        <i class="fas fa-phone"></i>
                    </span>
                    <input type="text" name="phone" id="phoneInput" required
                        class="w-full pl-11 pr-4 py-4 bg-gray-50 border-2 border-transparent focus:border-indigo-500 focus:bg-white rounded-2xl transition-all outline-none"
                        placeholder="06XXXXXXXX" autocomplete="off">
                </div>

                <div id="userPreview" class="confirmDesposit hidden mt-4 p-4 bg-indigo-50 border border-indigo-100 rounded-2xl items-center animate-fade-in">
                    <div class="w-12 h-12 bg-indigo-600 rounded-xl flex items-center justify-center text-white mr-4 shadow-sm">
                        <i class="fas fa-user-check text-xl"></i>
                    </div>
                    <div class="flex-1">
                        <p class="text-xs text-indigo-400 font-bold uppercase tracking-wider">Client cible :</p>
                        <p id="userName" class="font-black text-indigo-900"></p>
                        <p id="userEmail" class="text-xs text-gray-500"></p>
                    </div>
                    <div class="text-green-500">
                        <i class="fas fa-check-circle text-2xl"></i>
                    </div>
                </div>
            </div>

            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Montant à déposer (MAD)</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-gray-400 font-bold">
                        MAD
                    </span>
                    <input type="number" name="amount" min="10" id='amountInp' required
                        class="w-full pl-16 pr-4 py-4 bg-gray-50 border-2 border-transparent focus:border-indigo-500 focus:bg-white rounded-2xl transition-all outline-none font-bold text-lg"
                        placeholder="0.00">
                </div>
            </div>

            <button type="button" onclick="confirmDeposit()"
                class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-black py-4 rounded-2xl shadow-lg shadow-indigo-200 transition-all transform hover:scale-[1.02] active:scale-95 flex items-center justify-center">
                <i class="fas fa-check-circle mr-2"></i> Confirmer le dépôt
            </button>
        </form>
    </div>
</div>

<script>
    // Script de recherche en direct (Live Search)
    const phoneInput = document.getElementById('phoneInput');
    const preview = document.getElementById('userPreview');
    const nameTxt = document.getElementById('userName');
    const emailTxt = document.getElementById('userEmail');

    phoneInput.addEventListener('input', function() {
        const phone = this.value;
        
        if (phone.length >= 10) {
            fetch(`{{ route('admin.user.search') }}?phone=${phone}`)
                .then(res => res.json())
                .then(data => {
                    if (data.status === 'found') {
                        nameTxt.innerText = data.name;
                        emailTxt.innerText = data.email;
                        preview.classList.remove('hidden');
                        preview.classList.add('flex');
                        document.querySelector('confirmDesposit').classList.remove('desposit-disactive')
                    } else {
                        preview.classList.add('hidden');
                        preview.classList.remove('flex');
                    }
                })
                .catch(err => console.error('Error fetching user:', err));
        } else {
            preview.classList.add('hidden');
            preview.classList.remove('flex');
        }
    });

    // Script de confirmation SweetAlert2
    function confirmDeposit() {
        const name = nameTxt.innerText || "ce client";
        Swal.fire({
            title: 'Confirmer le dépôt',
            html: `Êtes-vous sûr de vouloir déposer le montant sur le compte de :<br><b class="text-indigo-600">${name}</b> ?`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#4338ca',
            cancelButtonColor: '#ef4444',
            confirmButtonText: 'Oui, envoyer maintenant',
            cancelButtonText: 'Annuler',
            reverseButtons: false
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('depositForm').submit();
                phoneInput.value=""
                document.getElementById('amountInp').value = ""
                document.querySelector('.confirmDesposit').classList.add('desposit-disactive')
            }
            
        })
    }
</script>

<style>
    .animate-fade-in {
        animation: fadeIn 0.3s ease-in;
    }
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(-10px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .desposit-disactive{
        display: none
    }
</style>
@endsection