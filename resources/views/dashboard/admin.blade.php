@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('header')
<div class="flex items-center justify-between mb-6">
    <div>
        <h1 class="text-3xl font-bold text-gray-900">Admin Dashboard</h1>
        <p class="text-sm text-gray-500 mt-1">Selamat datang, {{ auth()->user()->name }}!</p>
    </div>
    <div class="flex items-center gap-4">
        <!-- Notifikasi Icon -->
        <a href="{{ route('notifications.index') }}" class="relative" title="Notifikasi">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
            </svg>
            @if(auth()->user()->unreadNotificationsCount() > 0)
                <span class="absolute -top-2 -right-2 bg-red-500 text-white text-xs font-bold rounded-full px-2 py-0.5 shadow">
                    {{ auth()->user()->unreadNotificationsCount() }}
                </span>
            @endif
        </a>
        <!-- Avatar Admin -->
        <div class="flex items-center gap-2">
            @if(auth()->user()->profile_picture)
                <img src="{{ asset('storage/' . auth()->user()->profile_picture) }}" class="h-10 w-10 rounded-full border-2 border-blue-300" alt="{{ auth()->user()->name }}">
            @else
                <div class="h-10 w-10 rounded-full bg-blue-500 flex items-center justify-center text-white font-bold text-lg border-2 border-blue-300">
                    {{ strtoupper(substr(auth()->user()->name,0,2)) }}
                </div>
            @endif
            <span class="font-semibold text-gray-800">{{ auth()->user()->name }}</span>
        </div>
    </div>
</div>
@endsection

@section('content')
<div class="space-y-6">
    <!-- Quick Access -->
    <div class="mb-6 flex gap-4">
        <a href="{{ route('admin.member-id.requests') }}" class="flex items-center gap-2 px-4 py-2 bg-gradient-to-r from-blue-500 to-blue-600 text-white rounded-lg shadow hover:scale-105 transition-transform">
            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
            </svg>
            Member ID Requests
        </a>
        <a href="{{ route('exports.borrowings') }}" class="flex items-center gap-2 px-4 py-2 bg-gradient-to-r from-green-400 to-green-600 text-white rounded-lg shadow hover:scale-105 transition-transform">
            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v16h16V4H4zm4 4h8v8H8V8z" />
            </svg>
            Export Borrowings
        </a>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        @php
            $stats = [
                ['label' => 'Total Books', 'value' => $totalBooks, 'icon' => 'M12 6.253v13...', 'color' => 'from-primary-100 to-blue-100', 'text' => 'text-primary-600'],
                ['label' => 'Total Members', 'value' => $totalMembers, 'icon' => 'M16 7a4 4 0 11-8 0...', 'color' => 'from-green-100 to-green-300', 'text' => 'text-green-600'],
                ['label' => 'Active Borrowings', 'value' => $activeBorrowings, 'icon' => 'M9 5H7a2 2 0...', 'color' => 'from-blue-100 to-blue-300', 'text' => 'text-blue-600'],
                ['label' => 'Overdue Books', 'value' => 7, 'icon' => 'M12 8v4l3 3...', 'color' => 'from-red-100 to-red-300', 'text' => 'text-red-600'],
            ];
        @endphp
        @foreach($stats as $stat)
        <div class="bg-gradient-to-br {{ $stat['color'] }} shadow-lg rounded-xl p-6 hover:scale-105 transition-transform">
            <div class="flex items-center">
                <div class="p-4 rounded-full bg-white shadow text-2xl {{ $stat['text'] }}">
                    <!-- SVG icon -->
                </div>
                <div class="ml-5">
                    <p class="text-gray-600 font-medium">{{ $stat['label'] }}</p>
                    <h3 class="text-3xl font-bold text-gray-900">{{ $stat['value'] }}</h3>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <!-- Recent Activities -->
    <div class="bg-white shadow rounded-xl p-6 mt-8">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-xl font-bold text-gray-900">Recent Activities</h2>
            <a href="#" class="text-sm font-medium text-primary-600 hover:text-primary-900">View all</a>
        </div>
        <div class="space-y-4">
            @foreach($recentActivities as $activity)
            <div class="flex items-center gap-4">
                <div class="flex-shrink-0">
                    @if($activity->user->profile_picture)
                        <img src="{{ asset('storage/' . $activity->user->profile_picture) }}" class="h-10 w-10 rounded-full border-2 border-blue-300" alt="{{ $activity->user->name }}">
                    @else
                        <div class="h-10 w-10 rounded-full bg-blue-500 flex items-center justify-center text-white font-bold text-lg border-2 border-blue-300">
                            {{ strtoupper(substr($activity->user->name,0,2)) }}
                        </div>
                    @endif
                </div>
                <div class="flex-1">
                    <div class="flex items-center gap-2">
                        <span class="px-2 py-0.5 rounded-full text-xs font-semibold {{ $activity->type === 'borrowed' ? 'bg-green-100 text-green-800' : ($activity->type === 'returned' ? 'bg-blue-100 text-blue-800' : 'bg-red-100 text-red-800') }}">
                            {{ ucfirst($activity->type) }}
                        </span>
                        <span class="text-xs text-gray-500">{{ $activity->created_at->diffForHumans() }}</span>
                    </div>
                    <div class="font-semibold text-gray-900">{{ $activity->user->name }}</div>
                    <div class="text-sm text-gray-600">{{ $activity->book->title }}</div>
                </div>
                <div class="text-right">
                    <span class="text-xs text-gray-500">{{ $activity->created_at->format('d M Y, H:i') }}</span>
                </div>
            </div>
            @endforeach
            @if($recentActivities->isEmpty())
            <div class="text-center text-gray-400 py-8">
                <svg class="mx-auto h-12 w-12" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                </svg>
                <div class="mt-2">Belum ada aktivitas terbaru.</div>
            </div>
            @endif
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Books by Category -->
        <div class="bg-white shadow rounded-lg p-6">
            <h2 class="text-xl font-bold text-gray-900 mb-4">Books by Category</h2>
            <div class="space-y-4">
                <div class="flex items-center">
                    <div class="w-1/3">
                        <span class="text-sm font-medium text-gray-900">Fiction</span>
                    </div>
                    <div class="w-2/3">
                        <div class="flex items-center">
                            <div class="flex-1 bg-gray-200 rounded-full h-2.5">
                                <div class="bg-primary-600 h-2.5 rounded-full" style="width: 70%"></div>
                            </div>
                            <span class="ml-4 text-sm font-medium text-gray-900">70%</span>
                        </div>
                    </div>
                </div>
                <div class="flex items-center">
                    <div class="w-1/3">
                        <span class="text-sm font-medium text-gray-900">Science</span>
                    </div>
                    <div class="w-2/3">
                        <div class="flex items-center">
                            <div class="flex-1 bg-gray-200 rounded-full h-2.5">
                                <div class="bg-primary-600 h-2.5 rounded-full" style="width: 45%"></div>
                            </div>
                            <span class="ml-4 text-sm font-medium text-gray-900">45%</span>
                        </div>
                    </div>
                </div>
                <div class="flex items-center">
                    <div class="w-1/3">
                        <span class="text-sm font-medium text-gray-900">Biography</span>
                    </div>
                    <div class="w-2/3">
                        <div class="flex items-center">
                            <div class="flex-1 bg-gray-200 rounded-full h-2.5">
                                <div class="bg-primary-600 h-2.5 rounded-full" style="width: 30%"></div>
                            </div>
                            <span class="ml-4 text-sm font-medium text-gray-900">30%</span>
                        </div>
                    </div>
                </div>
                <div class="flex items-center">
                    <div class="w-1/3">
                        <span class="text-sm font-medium text-gray-900">Fantasy</span>
                    </div>
                    <div class="w-2/3">
                        <div class="flex items-center">
                            <div class="flex-1 bg-gray-200 rounded-full h-2.5">
                                <div class="bg-primary-600 h-2.5 rounded-full" style="width: 25%"></div>
                            </div>
                            <span class="ml-4 text-sm font-medium text-gray-900">25%</span>
                        </div>
                    </div>
                </div>
                <div class="flex items-center">
                    <div class="w-1/3">
                        <span class="text-sm font-medium text-gray-900">Others</span>
                    </div>
                    <div class="w-2/3">
                        <div class="flex items-center">
                            <div class="flex-1 bg-gray-200 rounded-full h-2.5">
                                <div class="bg-primary-600 h-2.5 rounded-full" style="width: 20%"></div>
                            </div>
                            <span class="ml-4 text-sm font-medium text-gray-900">20%</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Quick Actions -->
        <div class="bg-white shadow rounded-lg p-6">
            <h2 class="text-xl font-bold text-gray-900 mb-4">Quick Actions</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <a href="{{ route('admin.books.create') }}" class="flex items-center p-4 bg-primary-50 hover:bg-primary-100 rounded-lg transition">
                    <svg class="h-6 w-6 text-primary-600 mr-3" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                    </svg>
                    <div>
                        <p class="text-sm font-medium text-gray-900">Add Book</p>
                        <p class="text-xs text-gray-500">Add new book to catalog</p>
                    </div>
                </a>

                <a href="{{ route('admin.users.create') }}" class="flex items-center p-4 bg-green-50 hover:bg-green-100 rounded-lg transition">
                    <svg class="h-6 w-6 text-green-600 mr-3" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
                    </svg>
                    <div>
                        <p class="text-sm font-medium text-gray-900">Add Member</p>
                        <p class="text-xs text-gray-500">Register new member</p>
                    </div>
                </a>

                <a href="{{ route('admin.borrowings.index') }}" class="flex items-center p-4 bg-blue-50 hover:bg-blue-100 rounded-lg transition">
                    <svg class="h-6 w-6 text-blue-600 mr-3" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
                    </svg>
                    <div>
                        <p class="text-sm font-medium text-gray-900">Manage Borrowings</p>
                        <p class="text-xs text-gray-500">View all borrowing transactions</p>
                    </div>
                </a>

                <a href="{{ route('books.index') }}" class="flex items-center p-4 bg-purple-50 hover:bg-purple-100 rounded-lg transition">
                    <svg class="h-6 w-6 text-purple-600 mr-3" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                    </svg>
                    <div>
                        <p class="text-sm font-medium text-gray-900">Browse Book Catalog</p>
                        <p class="text-xs text-gray-500">View all available books</p>
                    </div>
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
