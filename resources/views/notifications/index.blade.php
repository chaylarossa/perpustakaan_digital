@extends('layouts.app')

@section('title', 'Notifications')

@section('header')
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-semibold text-gray-900">Notifikasi</h1>
            <p class="mt-1 text-sm text-gray-500">Semua notifikasi peminjaman buku Anda</p>
        </div>
        @if(auth()->user()->unreadNotificationsCount() > 0)
            <form method="POST" action="{{ route('notifications.read-all') }}">
                @csrf
                <button type="submit" class="btn btn-secondary">
                    Tandai Semua Dibaca
                </button>
            </form>
        @endif
    </div>
@endsection

@section('content')
    <div class="max-w-4xl mx-auto">
        @if($notifications->count() > 0)
            <div class="space-y-3">
                @foreach($notifications as $notification)
                    <div class="bg-white shadow rounded-lg border {{ $notification->is_read ? 'border-gray-200' : 'border-blue-400 bg-blue-50' }}">
                        <div class="p-5">
                            <div class="flex items-start justify-between">
                                <div class="flex-1">
                                    <div class="flex items-center gap-3 mb-2">
                                        <!-- Icon based on type -->
                                        @if($notification->type === 'borrowing_approved')
                                            <div class="flex-shrink-0 h-10 w-10 rounded-full bg-green-100 flex items-center justify-center">
                                                <svg class="h-6 w-6 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                                </svg>
                                            </div>
                                        @elseif($notification->type === 'borrowing_rejected')
                                            <div class="flex-shrink-0 h-10 w-10 rounded-full bg-red-100 flex items-center justify-center">
                                                <svg class="h-6 w-6 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                                </svg>
                                            </div>
                                        @elseif($notification->type === 'member_id_approved')
                                            <div class="flex-shrink-0 h-10 w-10 rounded-full bg-green-100 flex items-center justify-center">
                                                <svg class="h-6 w-6 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2" />
                                                </svg>
                                            </div>
                                        @elseif($notification->type === 'member_id_rejected')
                                            <div class="flex-shrink-0 h-10 w-10 rounded-full bg-red-100 flex items-center justify-center">
                                                <svg class="h-6 w-6 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                </svg>
                                            </div>
                                        @else
                                            <div class="flex-shrink-0 h-10 w-10 rounded-full bg-blue-100 flex items-center justify-center">
                                                <svg class="h-6 w-6 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                </svg>
                                            </div>
                                        @endif
                                        
                                        <div class="flex-1">
                                            <h3 class="text-lg font-semibold {{ $notification->is_read ? 'text-gray-900' : 'text-blue-900' }}">
                                                {{ $notification->title }}
                                            </h3>
                                            <p class="text-xs text-gray-500 mt-0.5">
                                                {{ $notification->created_at->diffForHumans() }}
                                            </p>
                                        </div>
                                        
                                        @if(!$notification->is_read)
                                            <span class="px-2 py-1 text-xs font-semibold rounded-full bg-blue-600 text-white">
                                                Baru
                                            </span>
                                        @endif
                                    </div>
                                    
                                    <p class="text-sm text-gray-700 mt-2 ml-13">
                                        {{ $notification->message }}
                                    </p>
                                    
                                    @if($notification->borrowing)
                                        <div class="mt-3 ml-13 p-3 bg-gray-50 rounded border border-gray-200">
                                            <p class="text-sm font-medium text-gray-900">
                                                Buku: {{ $notification->borrowing->book->title }}
                                            </p>
                                            <p class="text-xs text-gray-600 mt-1">
                                                Status: 
                                                <span class="font-semibold capitalize {{ $notification->borrowing->status === 'approved' ? 'text-green-600' : ($notification->borrowing->status === 'rejected' ? 'text-red-600' : 'text-yellow-600') }}">
                                                    {{ $notification->borrowing->status }}
                                                </span>
                                            </p>
                                        </div>
                                    @endif
                                </div>
                            </div>
                            
                            <div class="mt-4 ml-13 flex gap-3">
                                @if(!$notification->is_read)
                                    <form method="POST" action="{{ route('notifications.read', $notification->id) }}">
                                        @csrf
                                        <button type="submit" class="text-sm text-blue-600 hover:text-blue-800 font-medium">
                                            Tandai Dibaca
                                        </button>
                                    </form>
                                @endif
                                
                                @if($notification->type === 'member_id_approved')
                                    <a href="{{ route('user.borrowings') }}" class="text-sm text-green-600 hover:text-green-800 font-medium">
                                        Mulai Pinjam Buku →
                                    </a>
                                @elseif($notification->type === 'member_id_rejected')
                                    <a href="{{ route('member-id.request') }}" class="text-sm text-red-600 hover:text-red-800 font-medium">
                                        Ajukan Ulang →
                                    </a>
                                @elseif($notification->borrowing && $notification->type === 'borrowing_approved')
                                    <a href="{{ route('user.borrowings') }}" class="text-sm text-green-600 hover:text-green-800 font-medium">
                                        Lihat Detail →
                                    </a>
                                @elseif($notification->borrowing)
                                    <a href="{{ route('user.borrowings') }}" class="text-sm text-gray-600 hover:text-gray-800 font-medium">
                                        Lihat Detail →
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            
            <div class="mt-6">
                {{ $notifications->links() }}
            </div>
        @else
            <div class="bg-white shadow rounded-lg p-12 text-center">
                <svg class="mx-auto h-16 w-16 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                </svg>
                <h3 class="mt-4 text-lg font-medium text-gray-900">Tidak ada notifikasi</h3>
                <p class="mt-2 text-sm text-gray-500">Semua notifikasi peminjaman buku Anda akan muncul di sini</p>
            </div>
        @endif
    </div>
@endsection
