@extends('layouts.admin')

@section('header', 'Gestion des Utilisateurs')

@section('content')
<div class="bg-white rounded-lg shadow-sm overflow-hidden">
    <table class="w-full text-left border-collapse">
        <thead class="bg-gray-50 border-b">
            <tr>
                <th class="px-6 py-4 text-sm font-semibold text-gray-600">Nom</th>
                <th class="px-6 py-4 text-sm font-semibold text-gray-600">E-mail</th>
                <th class="px-6 py-4 text-sm font-semibold text-gray-600">Téléphone</th>
                <th class="px-6 py-4 text-sm font-semibold text-gray-600">Date d'inscription</th>
                <th class="px-6 py-4 text-sm font-semibold text-gray-600">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @foreach($users as $user)
            <tr class="hover:bg-gray-50 transition">
                <td class="px-6 py-4 text-sm text-gray-800">{{ $user->name }}</td>
                <td class="px-6 py-4 text-sm text-gray-500">{{ $user->email }}</td>
                <td class="px-6 py-4 text-sm text-gray-500">{{ $user->phone }}</td>
                <td class="px-6 py-4 text-sm text-gray-500">{{ $user->created_at->format('d/m/Y') }}</td>
                <td class="px-6 py-4 flex items-center gap-3">
                    <a href="{{ route('admin.users.edit', $user->id) }}" class="p-2 text-blue-600 bg-blue-50 hover:bg-blue-600 hover:text-white rounded-lg transition-all duration-200 shadow-sm" title="Modifier">
                        <i class="fas fa-edit"></i> 
                    </a>

                    <form action="{{ route('admin.users.block', $user->id) }}" method="POST" class="inline">
                        @csrf
                        @method('PATCH')
                        @if($user->status === 'active')
                            <button type="submit" 
                                    class="flex items-center gap-1 px-3 py-1.5 text-xs font-semibold text-orange-600 bg-orange-50 hover:bg-orange-600 hover:text-white rounded-lg transition-all duration-200 shadow-sm">
                                <i class="fas fa-ban mr-1"></i>
                                Bloquer
                            </button>
                        @else
                            <button type="submit" 
                                    class="flex items-center gap-1 px-3 py-1.5 text-xs font-semibold text-emerald-600 bg-emerald-50 hover:bg-emerald-600 hover:text-white rounded-lg transition-all duration-200 shadow-sm">
                                <i class="fas fa-check-circle mr-1"></i>
                                Activer
                            </button>
                        @endif
                    </form>

                    <a href="{{ route('admin.users.show', $user->id) }}" class="p-2 bg-yellow-100 text-yellow-600 hover:bg-yellow-500 hover:text-white rounded-lg transition-all duration-200 shadow-sm" title="Voir détails">
                        <i class="fas fa-eye"></i> 
                    </a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    <div class="p-4 border-t">
        {{ $users->links() }}
    </div>
</div>
@endsection