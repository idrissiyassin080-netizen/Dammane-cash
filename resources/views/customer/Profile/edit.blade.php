@extends('layouts.customer')

@section('content')
<div class="max-w-2xl mx-auto space-y-8 text-left" dir="ltr">
    <div>
        <h1 class="text-3xl font-black text-indigo-900">Paramètres du compte</h1>
        <p class="text-gray-500 font-medium">Mettez à jour vos informations personnelles et sécurisez votre compte</p>
    </div>

    @if(session('success'))
        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded-xl shadow-sm">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white p-8 rounded-3xl shadow-sm border border-gray-100">
        <h3 class="text-lg font-bold text-gray-800 mb-6 flex items-center">
            <i class="fas fa-user-edit mr-2 text-indigo-600"></i> Informations personnelles
        </h3>
        <form action="{{ route('customer.profile.update') }}" method="POST" class="space-y-4">
            @csrf
            @method('PATCH')
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Nom complet</label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}" class="w-full px-4 py-3 bg-gray-50 rounded-2xl border border-gray-200 focus:ring-2 focus:ring-indigo-500 outline-none transition">
            </div>
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Numéro de téléphone</label>
                <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" class="w-full px-4 py-3 bg-gray-50 rounded-2xl border border-gray-200 focus:ring-2 focus:ring-indigo-500 outline-none transition">
            </div>
            <button type="submit" class="bg-indigo-900 text-white px-8 py-3 rounded-2xl font-bold hover:bg-indigo-800 transition">Enregistrer les modifications</button>
        </form>
    </div>

    <div class="bg-white p-8 rounded-3xl shadow-sm border border-gray-100">
        <h3 class="text-lg font-bold text-gray-800 mb-6 flex items-center">
            <i class="fas fa-lock mr-2 text-red-600"></i> Sécurité du compte
        </h3>
        <form action="{{ route('customer.profile.password.update') }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Mot de passe actuel</label>
                <input type="password" name="current_password" class="w-full px-4 py-3 bg-gray-50 rounded-2xl border border-gray-200 focus:ring-2 focus:ring-indigo-500 outline-none transition">
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Nouveau mot de passe</label>
                    <input type="password" name="password" class="w-full px-4 py-3 bg-gray-50 rounded-2xl border border-gray-200 focus:ring-2 focus:ring-indigo-500 outline-none transition">
                </div>
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Confirmer le mot de passe</label>
                    <input type="password" name="password_confirmation" class="w-full px-4 py-3 bg-gray-50 rounded-2xl border border-gray-200 focus:ring-2 focus:ring-indigo-500 outline-none transition">
                </div>
            </div>
            <button type="submit" class="bg-indigo-900 text-white px-8 py-3 rounded-2xl font-bold hover:bg-indigo-800 transition">Mettre à jour le mot de passe</button>
        </form>
    </div>
</div>
@endsection