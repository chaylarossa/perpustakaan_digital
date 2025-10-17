@extends('layouts.app')

@section('title', 'Dashboard')

@section('header')
<div class="flex items-center justify-between mb-6">
    <div class="flex items-center gap-4">
        <div class="flex-shrink-0">
            @if(Auth::user()->profile_picture)
                <img src="{{ asset('storage/' . Auth::user()->profile_picture) }}" class="h-12 w-12 rounded-full border-2 border-blue-300" alt="{{ Auth::user()->name }}">
            @else
                <div class="h-12 w-12 rounded-full bg-blue-500 flex items-center justify-center text-white font-bold text-lg border-2 border-blue-300">
                    {{ strtoupper(substr(Auth::user()->name,0,2)) }}
                </div>
            @endif
        </div>
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Hi, {{ Auth::user()->name }}</h1>
            <p class="text-sm text-gray-500 mt-1">Selamat datang di Perpustakaan Digital!</p>
        </div>
    </div>
    <div class="flex items-center gap-4">
        </a>
        <a href="{{ route('books.index') }}" class="flex items-center gap-2 px-4 py-2 bg-gradient-to-r from-blue-500 to-blue-600 text-white rounded-lg shadow hover:scale-105 transition-transform">
            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" />
            </svg>
            Browse Books
        </a>
    </div>
</div>
@endsection

@section('content')
<div class="space-y-6">
    <!-- User Profile Card -->
    <div class="bg-white shadow rounded-lg p-6">
        <div class="flex items-center space-x-6">
            <div class="flex-shrink-0 h-24 w-24">
                <img class="h-24 w-24 rounded-full" src="https://ui-avatars.com/api/?name={{ Auth::user()->name }}&background=3073ff&color=fff" alt="{{ Auth::user()->name }}">
            </div>
            <div>
                <h2 class="text-2xl font-bold text-gray-900">{{ Auth::user()->name }}</h2>
                <p class="text-gray-600">{{ Auth::user()->email }}</p>
                <div class="mt-2 flex items-center">
                    <span class="px-3 py-1 text-xs font-medium rounded-full bg-green-100 text-green-800">Library Member</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="bg-gradient-to-r from-primary-500 to-primary-600 shadow rounded-lg p-6 text-white">
            <h3 class="text-lg font-semibold mb-2">Browse Book Catalog</h3>
            <p class="text-white opacity-90 mb-4">Discover thousands of books in our collection</p>
            <a href="{{ route('books.index') }}" class="inline-flex items-center px-4 py-2 bg-white text-primary-600 rounded-md font-medium hover:bg-primary-50 transition">
                Browse Now
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 ml-2" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M10.293 3.293a1 1 0 011.414 0l6 6a1 1 0 010 1.414l-6 6a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-4.293-4.293a1 1 0 010-1.414z" clip-rule="evenodd" />
                </svg>
            </a>
        </div>

        <div class="bg-gradient-to-r from-green-500 to-green-600 shadow rounded-lg p-6 text-white">
            <h3 class="text-lg font-semibold mb-2">My Borrowing History</h3>
            <p class="text-white opacity-90 mb-4">View your complete borrowing history</p>
            <a href="{{ route('user.borrowings') }}" class="inline-flex items-center px-4 py-2 bg-white text-green-600 rounded-md font-medium hover:bg-green-50 transition">
                View History
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 ml-2" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M10.293 3.293a1 1 0 011.414 0l6 6a1 1 0 010 1.414l-6 6a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-4.293-4.293a1 1 0 010-1.414z" clip-rule="evenodd" />
                </svg>
            </a>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        @php
            $stats = [
                ['label' => 'Active Requests', 'value' => $activeBorrowings->count(), 'icon' => 'M12 6.253v13...', 'color' => 'from-primary-100 to-blue-100', 'text' => 'text-primary-600'],
                ['label' => 'Total Returned', 'value' => $returnedBorrowings, 'icon' => 'M9 5H7a2 2 0...', 'color' => 'from-green-100 to-green-300', 'text' => 'text-green-600'],
                ['label' => 'Overdue Books', 'value' => $overdueBorrowings, 'icon' => 'M12 8v4l3 3...', 'color' => 'from-red-100 to-red-300', 'text' => 'text-red-600'],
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

    <!-- Current Borrowings -->
    <div class="bg-white shadow rounded-xl p-6 mt-8">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-xl font-bold text-gray-900">Current Borrowings & Requests</h2>
            <a href="{{ route('user.borrowings') }}" class="text-primary-600 hover:text-primary-900 text-sm font-medium">
                View All →
            </a>
        </div>
        <div class="space-y-4">
            @forelse ($activeBorrowings as $borrowing)
            <div class="flex items-center gap-4">
                <div class="h-12 w-10 flex-shrink-0">
                    @if ($borrowing->book->cover_image)
                        <img class="h-12 w-10 object-cover rounded-sm" src="{{ asset('storage/' . $borrowing->book->cover_image) }}" alt="{{ $borrowing->book->title }}">
                    @else
                        <div class="h-12 w-10 rounded-sm bg-gray-200 flex items-center justify-center">
                            <svg class="h-6 w-6 text-gray-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                            </svg>
                        </div>
                    @endif
                </div>
                <div class="flex-1">
                    <div class="font-semibold text-gray-900">{{ $borrowing->book->title }}</div>
                    <div class="text-sm text-gray-600">{{ $borrowing->book->author }}</div>
                    <div class="flex gap-2 mt-1">
                        <span class="text-xs text-gray-500">Borrowed: {{ $borrowing->borrow_date->format('d M Y') }}</span>
                        <span class="text-xs text-gray-500">Due: {{ $borrowing->due_date->format('d M Y') }}</span>
                    </div>
                    <div class="mt-1">
                        @if ($borrowing->isOverdue())
                            <span class="px-2 py-0.5 rounded-full text-xs font-semibold bg-red-100 text-red-800">Overdue</span>
                            <span class="ml-2 text-xs text-red-500">Fine: Rp {{ number_format($borrowing->calculateFine(), 0, ',', '.') }}</span>
                        @else
                            <span class="px-2 py-0.5 rounded-full text-xs font-semibold bg-green-100 text-green-800">Active</span>
                        @endif
                    </div>
                </div>
                <div class="text-right">
                    <a href="{{ route('user.borrowings') }}" class="text-primary-600 hover:text-primary-900 text-xs font-medium">Detail</a>
                </div>
            </div>
            @empty
            <div class="text-center py-12">
                <svg class="mx-auto h-12 w-12 text-gray-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                </svg>
                <h3 class="mt-2 text-sm font-medium text-gray-900">No active borrowings</h3>
                <p class="mt-1 text-sm text-gray-500">Start by browsing our book catalog.</p>
                <div class="mt-6">
                    <a href="{{ route('books.index') }}" class="btn btn-primary inline-flex items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" clip-rule="evenodd" />
                        </svg>
                        Browse Books
                    </a>
                </div>
            </div>
            @endforelse
        </div>
    </div>
</div>
@endsection
