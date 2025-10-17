@extends('layouts.app')

@section('title', 'My Borrowings')

@section('header')
    <h1 class="text-2xl font-semibold text-gray-900">My Borrowings</h1>
@endsection

@section('content')
    <!-- Member ID Card -->
    @if(auth()->user()->role === 'member' && auth()->user()->member_id)
    <div class="bg-gradient-to-r from-blue-500 to-blue-600 rounded-lg shadow-lg mb-6 p-6 text-white">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-4">
                <!-- Notifikasi Icon -->
                <div class="relative">
                    <a href="{{ route('notifications.index') }}" title="Lihat Notifikasi">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-blue-100" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                        </svg>
                        @if(auth()->user()->unreadNotificationsCount() > 0)
                            <span class="absolute -top-1 -right-1 bg-red-500 text-white text-xs font-bold rounded-full px-2 py-0.5 shadow">
                                {{ auth()->user()->unreadNotificationsCount() }}
                            </span>
                        @endif
                    </a>
                </div>
                <div>
                    <h3 class="text-sm font-medium opacity-90">Your Member ID</h3>
                    <p class="text-3xl font-bold font-mono mt-1">{{ auth()->user()->member_id }}</p>
                    <p class="text-sm opacity-90 mt-2">Show this ID to the librarian when borrowing books</p>
                </div>
            </div>
            <div class="text-right">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 opacity-50" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2" />
                </svg>
            </div>
        </div>
    </div>
    @elseif(auth()->user()->role === 'member' && !auth()->user()->member_id)
    <div class="bg-yellow-50 border border-yellow-200 rounded-lg shadow mb-6 p-4">
        <div class="flex items-center">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-yellow-600 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <p class="text-sm text-yellow-800">Your Member ID will be generated when you borrow your first book.</p>
        </div>
    </div>
    @endif

    <div class="space-y-6">
        <!-- Current Borrowings -->
        <div>
            <h2 class="text-lg font-medium text-gray-900 mb-4">Current Borrowings</h2>
            
            @if ($activeBorrowings->isEmpty())
                <div class="bg-white shadow overflow-hidden sm:rounded-lg p-6 text-center text-gray-500">
                    <p>You don't have any active borrowings.</p>
                    <div class="mt-3">
                        <a href="{{ route('books.index') }}" class="btn btn-primary inline-flex items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M10.293 3.293a1 1 0 011.414 0l6 6a1 1 0 010 1.414l-6 6a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-4.293-4.293a1 1 0 010-1.414z" clip-rule="evenodd" />
                            </svg>
                            Browse Books
                        </a>
                    </div>
                </div>
            @else
                <div class="bg-white shadow overflow-hidden sm:rounded-lg">
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Book</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Borrow Date</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Due Date</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                    <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach ($activeBorrowings as $borrowing)
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="flex items-center">
                                                <div class="flex-shrink-0 h-10 w-10">
                                                    @if ($borrowing->book->cover_image)
                                                        <img class="h-10 w-10 object-cover rounded" src="{{ asset('storage/' . $borrowing->book->cover_image) }}" alt="{{ $borrowing->book->title }}">
                                                    @else
                                                        <div class="h-10 w-10 rounded bg-gray-200 flex items-center justify-center text-gray-400">
                                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                                            </svg>
                                                        </div>
                                                    @endif
                                                </div>
                                                <div class="ml-4">
                                                    <a href="{{ route('books.show', $borrowing->book->id) }}" class="text-sm font-medium text-primary-600 hover:text-primary-900">
                                                        {{ $borrowing->book->title }}
                                                    </a>
                                                    <div class="text-sm text-gray-500">
                                                        {{ $borrowing->book->author }}
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            {{ $borrowing->borrow_date->format('M d, Y') }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            @if ($borrowing->isOverdue())
                                                <span class="text-red-600 font-medium">{{ $borrowing->due_date->format('M d, Y') }} (Overdue)</span>
                                                <div class="text-xs text-red-500 mt-1">Fine: Rp {{ number_format($borrowing->calculateFine(), 0, ',', '.') }}</div>
                                            @else
                                                {{ $borrowing->due_date->format('M d, Y') }}
                                                <div class="text-xs text-gray-400 mt-1">{{ $borrowing->due_date->diffForHumans() }}</div>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            @if($borrowing->status === 'pending')
                                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">
                                                    Pending Approval
                                                </span>
                                            @elseif($borrowing->status === 'approved')
                                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                                    Approved
                                                </span>
                                            @else
                                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                                    {{ ucfirst($borrowing->status) }}
                                                </span>
                                            @endif
                                            
                                            @if($borrowing->librarian_notes)
                                                <div class="mt-2 text-xs text-gray-600 bg-blue-50 border border-blue-200 rounded p-2">
                                                    <strong class="text-blue-800">Librarian Note:</strong>
                                                    <p class="mt-1">{{ $borrowing->librarian_notes }}</p>
                                                </div>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                            @if($borrowing->status === 'pending')
                                                <span class="text-gray-500 text-sm">Waiting for approval</span>
                                            @elseif($borrowing->status === 'approved')
                                                <!-- Approved - Need Member Action -->
                                                @if($borrowing->penalty_rate > 1000 && !$borrowing->penalty_agreement_accepted)
                                                    <!-- Need to accept high penalty rate -->
                                                    <button type="button" 
                                                            onclick="openPenaltyAgreementModal({{ $borrowing->id }}, {{ $borrowing->penalty_rate }})"
                                                            class="btn btn-sm bg-red-600 hover:bg-red-700 text-white">
                                                        <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                                                        </svg>
                                                        Setujui Denda Baru
                                                    </button>
                                                @else
                                                    <!-- Ready to pick up -->
                                                    <div class="text-sm text-gray-600">
                                                        <span class="inline-flex items-center px-2 py-1 rounded bg-green-100 text-green-800">
                                                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                                            </svg>
                                                            Siap Diambil
                                                        </span>
                                                        @if($borrowing->book->shelf_number)
                                                            <p class="text-xs text-gray-600 mt-1">📚 Rak: {{ $borrowing->book->shelf_number }}</p>
                                                        @endif
                                                    </div>
                                                @endif
                                            @else
                                                <form action="{{ route('borrowings.return', $borrowing->id) }}" method="POST">
                                                    @csrf
                                                    <button type="submit" class="text-primary-600 hover:text-primary-900 flex items-center justify-end">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-1" viewBox="0 0 20 20" fill="currentColor">
                                                            <path fill-rule="evenodd" d="M5 10a1 1 0 011-1h8a1 1 0 110 2H6a1 1 0 01-1-1z" clip-rule="evenodd" />
                                                        </svg>
                                                        Return Book
                                                    </button>
                                                </form>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif
        </div>
        
        <!-- Borrowing History -->
        <div>
            <h2 class="text-lg font-medium text-gray-900 mb-4">Borrowing History</h2>
            
            @if ($historyBorrowings->isEmpty())
                <div class="bg-white shadow overflow-hidden sm:rounded-lg p-6 text-center text-gray-500">
                    <p>You don't have any borrowing history yet.</p>
                </div>
            @else
                <div class="bg-white shadow overflow-hidden sm:rounded-lg">
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Book</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Borrow Date</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Due Date</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Return Date</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach ($historyBorrowings as $borrowing)
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="flex items-center">
                                                <div class="flex-shrink-0 h-10 w-10">
                                                    @if ($borrowing->book->cover_image)
                                                        <img class="h-10 w-10 object-cover rounded" src="{{ asset('storage/' . $borrowing->book->cover_image) }}" alt="{{ $borrowing->book->title }}">
                                                    @else
                                                        <div class="h-10 w-10 rounded bg-gray-200 flex items-center justify-center text-gray-400">
                                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                                            </svg>
                                                        </div>
                                                    @endif
                                                </div>
                                                <div class="ml-4">
                                                    <a href="{{ route('books.show', $borrowing->book->id) }}" class="text-sm font-medium text-primary-600 hover:text-primary-900">
                                                        {{ $borrowing->book->title }}
                                                    </a>
                                                    <div class="text-sm text-gray-500">
                                                        {{ $borrowing->book->author }}
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            {{ $borrowing->borrow_date->format('M d, Y') }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            {{ $borrowing->due_date->format('M d, Y') }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            {{ $borrowing->return_date ? $borrowing->return_date->format('M d, Y') : '-' }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            @if($borrowing->status === 'rejected')
                                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">
                                                    Rejected
                                                </span>
                                                @if($borrowing->librarian_notes)
                                                    <div class="mt-2 text-xs text-gray-600 bg-red-50 border border-red-200 rounded p-2 max-w-xs">
                                                        <strong class="text-red-800">Librarian Note:</strong>
                                                        <p class="mt-1">{{ $borrowing->librarian_notes }}</p>
                                                    </div>
                                                @endif
                                            @elseif ($borrowing->return_date && $borrowing->return_date->lessThanOrEqualTo($borrowing->due_date))
                                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                                    On Time
                                                </span>
                                            @elseif($borrowing->return_date)
                                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">
                                                    Overdue
                                                </span>
                                            @else
                                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 text-gray-800">
                                                    {{ ucfirst($borrowing->status) }}
                                                </span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    
                    <!-- Pagination -->
                    <div class="bg-white px-4 py-3 border-t border-gray-200 sm:px-6">
                        {{ $historyBorrowings->links() }}
                    </div>
                </div>
            @endif
        </div>
    </div>

    <!-- Penalty Agreement Modal -->
    <div id="penaltyAgreementModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden overflow-y-auto h-full w-full z-50">
        <div class="relative top-20 mx-auto p-5 border w-full max-w-md shadow-lg rounded-md bg-white">
            <div class="mt-3">
                <!-- Header -->
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-medium text-gray-900">⚠️ Perjanjian Denda Baru</h3>
                    <button onclick="closePenaltyAgreementModal()" class="text-gray-400 hover:text-gray-500">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
                
                <!-- Content -->
                <div class="bg-red-50 border border-red-200 rounded-lg p-4 mb-4">
                    <p class="text-sm text-red-800 mb-2">
                        <strong>Informasi Penting:</strong>
                    </p>
                    <p class="text-sm text-gray-700">
                        Anda pernah terlambat mengembalikan buku sebelumnya. Oleh karena itu, <strong class="text-red-700">denda keterlambatan untuk peminjaman ini meningkat</strong>.
                    </p>
                </div>

                <div class="bg-gray-50 rounded-lg p-4 mb-4">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-sm text-gray-600">Denda Normal:</span>
                        <span class="text-sm line-through text-gray-400">Rp 1.000 / hari</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-sm font-semibold text-gray-900">Denda Baru Anda:</span>
                        <span id="penaltyRateDisplay" class="text-lg font-bold text-red-600">Rp 5.000 / hari</span>
                    </div>
                </div>

                <!-- Agreement Checkbox -->
                <form id="penaltyAgreementForm" method="POST">
                    @csrf
                    <div class="mb-4">
                        <label class="flex items-start cursor-pointer">
                            <input type="checkbox" id="penaltyAgreementCheckbox" class="mt-1 h-4 w-4 text-indigo-600 border-gray-300 rounded focus:ring-indigo-500" required>
                            <span class="ml-2 text-sm text-gray-700">
                                Saya memahami dan menyetujui kebijakan denda baru sebesar <strong class="text-red-700">Rp 5.000/hari</strong> untuk setiap keterlambatan pengembalian buku.
                            </span>
                        </label>
                    </div>

                    <!-- Actions -->
                    <div class="flex gap-3">
                        <button type="button" onclick="closePenaltyAgreementModal()" 
                                class="flex-1 px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition">
                            Batal
                        </button>
                        <button type="submit" 
                                class="flex-1 px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition">
                            Setujui & Lanjutkan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Pickup Method Selection Modal -->
    <div id="pickupMethodModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden overflow-y-auto h-full w-full z-50">
        <div class="relative top-20 mx-auto p-5 border w-full max-w-lg shadow-lg rounded-md bg-white">
            <div class="mt-3">
                <!-- Header -->
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-medium text-gray-900">📦 Pilih Metode Pengambilan Buku</h3>
                    <button onclick="closePickupMethodModal()" class="text-gray-400 hover:text-gray-500">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>

                <p id="pickupBookTitle" class="text-sm text-gray-600 mb-4"></p>

                <!-- Options -->
                <div class="space-y-3 mb-6">
                    <!-- Self Pickup -->
                    <div class="border-2 border-gray-200 rounded-lg p-4 hover:border-indigo-500 cursor-pointer transition" 
                         onclick="selectPickupMethod('self-pickup')">
                        <div class="flex items-start">
                            <div class="flex-shrink-0">
                                <div class="w-12 h-12 bg-indigo-100 rounded-lg flex items-center justify-center">
                                    <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    </svg>
                                </div>
                            </div>
                            <div class="ml-4 flex-1">
                                <h4 class="text-base font-semibold text-gray-900">Ambil Sendiri di Perpustakaan</h4>
                                <p class="text-sm text-gray-600 mt-1">Datang langsung ke perpustakaan untuk mengambil buku</p>
                                <p class="text-xs text-green-600 font-semibold mt-2">✓ GRATIS - Tidak ada biaya</p>
                            </div>
                        </div>
                    </div>

                    <!-- Delivery -->
                    <div class="border-2 border-gray-200 rounded-lg p-4 hover:border-purple-500 cursor-pointer transition" 
                         onclick="selectPickupMethod('delivery')">
                        <div class="flex items-start">
                            <div class="flex-shrink-0">
                                <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center">
                                    <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0"></path>
                                    </svg>
                                </div>
                            </div>
                            <div class="ml-4 flex-1">
                                <h4 class="text-base font-semibold text-gray-900">Antar ke Alamat Saya</h4>
                                <p class="text-sm text-gray-600 mt-1">Buku akan diantarkan ke alamat Anda</p>
                                <div class="flex gap-2 mt-2">
                                    <span class="text-xs bg-purple-100 text-purple-800 px-2 py-1 rounded">Regular (2 hari): Rp 15.000</span>
                                    <span class="text-xs bg-pink-100 text-pink-800 px-2 py-1 rounded">Express (1 hari): Rp 30.000</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Library Address Modal (Self Pickup) -->
    <div id="libraryAddressModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden overflow-y-auto h-full w-full z-50">
        <div class="relative top-20 mx-auto p-5 border w-full max-w-md shadow-lg rounded-md bg-white">
            <div class="mt-3">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-medium text-gray-900">📍 Alamat Perpustakaan</h3>
                    <button onclick="closeLibraryAddressModal()" class="text-gray-400 hover:text-gray-500">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>

                <div class="bg-gradient-to-br from-indigo-50 to-purple-50 rounded-lg p-4 mb-4">
                    <div class="text-center mb-3">
                        <svg class="w-16 h-16 mx-auto text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 14v3m4-3v3m4-3v3M3 21h18M3 10h18M3 7l9-4 9 4M4 10h16v11H4V10z"></path>
                        </svg>
                    </div>
                    <h4 class="font-semibold text-gray-900 mb-2">Perpustakaan Pustaloka</h4>
                    <p class="text-sm text-gray-700">
                        Jl. Pendidikan No. 123<br>
                        Jakarta Timur, DKI Jakarta 13220<br>
                        Indonesia
                    </p>
                    <div class="mt-3 pt-3 border-t border-gray-200">
                        <p class="text-xs text-gray-600">
                            <strong>Jam Operasional:</strong><br>
                            Senin - Jumat: 08:00 - 17:00<br>
                            Sabtu: 08:00 - 15:00<br>
                            Minggu & Libur: Tutup
                        </p>
                    </div>
                </div>

                <form id="selfPickupForm" method="POST">
                    @csrf
                    <button type="submit" class="w-full px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition">
                        ✓ Konfirmasi - Saya Akan Ambil Sendiri
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Delivery Form Modal -->
    <div id="deliveryFormModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden overflow-y-auto h-full w-full z-50">
        <div class="relative top-10 mx-auto p-5 border w-full max-w-lg shadow-lg rounded-md bg-white">
            <div class="mt-3">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-medium text-gray-900">🚚 Form Pengantaran Buku</h3>
                    <button onclick="closeDeliveryFormModal()" class="text-gray-400 hover:text-gray-500">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>

                <form id="deliveryRequestForm" method="POST">
                    @csrf
                    
                    <!-- Delivery Address -->
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Alamat Pengantaran</label>
                        <textarea name="delivery_address" rows="3" required
                                  class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500"
                                  placeholder="Masukkan alamat lengkap untuk pengantaran...">{{ auth()->user()->address ?? '' }}</textarea>
                    </div>

                    <!-- Phone Number -->
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Nomor Telepon</label>
                        <input type="text" name="phone_number" required
                               value="{{ auth()->user()->phone ?? '' }}"
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500"
                               placeholder="08xxxxxxxxxx">
                    </div>

                    <!-- Delivery Speed -->
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Kecepatan Pengantaran</label>
                        <div class="space-y-2">
                            <label class="flex items-center p-3 border-2 border-gray-200 rounded-lg cursor-pointer hover:border-purple-500 transition">
                                <input type="radio" name="delivery_speed" value="regular" checked
                                       onchange="updateDeliveryCost()"
                                       class="h-4 w-4 text-purple-600 border-gray-300 focus:ring-purple-500">
                                <div class="ml-3 flex-1">
                                    <span class="font-medium text-gray-900">Regular (2 hari)</span>
                                    <span class="float-right text-purple-600 font-semibold">Rp 15.000</span>
                                </div>
                            </label>
                            <label class="flex items-center p-3 border-2 border-gray-200 rounded-lg cursor-pointer hover:border-pink-500 transition">
                                <input type="radio" name="delivery_speed" value="express"
                                       onchange="updateDeliveryCost()"
                                       class="h-4 w-4 text-pink-600 border-gray-300 focus:ring-pink-500">
                                <div class="ml-3 flex-1">
                                    <span class="font-medium text-gray-900">Express (1 hari)</span>
                                    <span class="float-right text-pink-600 font-semibold">Rp 30.000</span>
                                </div>
                            </label>
                        </div>
                    </div>

                    <!-- Cost Summary -->
                    <div class="bg-gray-50 rounded-lg p-4 mb-4">
                        <div class="flex justify-between items-center">
                            <span class="text-sm text-gray-600">Total Biaya Pengantaran:</span>
                            <span id="deliveryCostDisplay" class="text-xl font-bold text-purple-600">Rp 15.000</span>
                        </div>
                    </div>

                    <!-- Submit -->
                    <div class="flex gap-3">
                        <button type="button" onclick="closeDeliveryFormModal()" 
                                class="flex-1 px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition">
                            Batal
                        </button>
                        <button type="submit" 
                                class="flex-1 px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition">
                            Kirim Permintaan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        let currentBorrowingId = null;
        let currentPenaltyRate = null;

        // Penalty Agreement Modal
        function openPenaltyAgreementModal(borrowingId, penaltyRate) {
            currentBorrowingId = borrowingId;
            currentPenaltyRate = penaltyRate;
            
            document.getElementById('penaltyRateDisplay').textContent = 'Rp ' + penaltyRate.toLocaleString('id-ID') + ' / hari';
            document.getElementById('penaltyAgreementForm').action = `/borrowings/${borrowingId}/accept-penalty`;
            document.getElementById('penaltyAgreementModal').classList.remove('hidden');
        }

        function closePenaltyAgreementModal() {
            document.getElementById('penaltyAgreementModal').classList.add('hidden');
            document.getElementById('penaltyAgreementCheckbox').checked = false;
        }

        // Pickup Method Modal
        function openPickupMethodModal(borrowingId, bookTitle) {
            currentBorrowingId = borrowingId;
            document.getElementById('pickupBookTitle').textContent = 'Buku: ' + bookTitle;
            document.getElementById('pickupMethodModal').classList.remove('hidden');
        }

        function closePickupMethodModal() {
            document.getElementById('pickupMethodModal').classList.add('hidden');
        }

        function selectPickupMethod(method) {
            if (method === 'self-pickup') {
                closePickupMethodModal();
                openLibraryAddressModal();
            } else {
                closePickupMethodModal();
                openDeliveryFormModal();
            }
        }

        // Library Address Modal (Self Pickup)
        function openLibraryAddressModal() {
            document.getElementById('selfPickupForm').action = `/borrowings/${currentBorrowingId}/pickup-method`;
            document.getElementById('libraryAddressModal').classList.remove('hidden');
        }

        function closeLibraryAddressModal() {
            document.getElementById('libraryAddressModal').classList.add('hidden');
        }

        // Delivery Form Modal
        function openDeliveryFormModal() {
            document.getElementById('deliveryRequestForm').action = `/borrowings/${currentBorrowingId}/delivery-request`;
            document.getElementById('deliveryFormModal').classList.remove('hidden');
        }

        function closeDeliveryFormModal() {
            document.getElementById('deliveryFormModal').classList.add('hidden');
        }

        function updateDeliveryCost() {
            const speed = document.querySelector('input[name="delivery_speed"]:checked').value;
            const cost = speed === 'regular' ? 15000 : 30000;
            document.getElementById('deliveryCostDisplay').textContent = 'Rp ' + cost.toLocaleString('id-ID');
        }

        // Handle form submissions
        document.getElementById('penaltyAgreementForm').addEventListener('submit', function(e) {
            e.preventDefault();
            this.submit();
        });

        document.getElementById('selfPickupForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Create hidden input for pickup_method
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = 'pickup_method';
            input.value = 'self-pickup';
            this.appendChild(input);
            
            this.submit();
        });

        document.getElementById('deliveryRequestForm').addEventListener('submit', function(e) {
            e.preventDefault();
            this.submit();
        });
    </script>
@endsection
