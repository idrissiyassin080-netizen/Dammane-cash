@extends('layouts.customer')

@section('content')
<div class="max-w-4xl mx-auto py-8">
    <div class="flex items-center justify-between mb-8">
        <h1 class="text-2xl font-black text-indigo-900">Notifications</h1>
        <form action="{{ route('customer.notifications.markAllRead') }}" method="POST">
            @csrf
            <button class="text-sm font-bold text-indigo-600 hover:text-indigo-800 transition">
                Tout marquer comme lu
            </button>
        </form>
    </div>

    <div class="space-y-4">
        @forelse(auth()->user()->notifications as $notification)
            <div class="p-5 rounded-3xl border {{ $notification->read_at ? 'bg-white border-gray-100' : 'bg-indigo-50 border-indigo-100 shadow-sm' }} flex items-start transition">
                <div class="w-12 h-12 rounded-2xl {{ $notification->read_at ? 'bg-gray-100' : 'bg-indigo-600' }} flex items-center justify-center text-white mr-4 shadow-sm">
                    <i class="{{ $notification->data['icon'] ?? 'fas fa-bell' }}"></i>
                </div>
                <div class="flex-1">
                    <div class="flex justify-between items-center mb-1">
                        <h3 class="font-bold text-indigo-900">{{ $notification->data['title'] ?? 'Notification' }}</h3>
                        <span class="text-[10px] text-gray-400 font-medium">{{ $notification->created_at->diffForHumans() }}</span>
                    </div>
                    <p class="text-sm text-gray-600 leading-relaxed">
                        {{ $notification->data['message'] ?? ''  }}
                    </p>
                </div>
            </div>
        @empty
            <div class="text-center py-20">
                <div class="bg-gray-50 w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-bell-slash text-gray-300 text-3xl"></i>
                </div>
                <p class="text-gray-400 font-bold">Aucune notification pour le moment</p>
            </div>
        @endforelse
    </div>
</div>
@endsection