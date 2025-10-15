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
            <div>
                <h3 class="text-sm font-medium opacity-90">Your Member ID</h3>
                <p class="text-3xl font-bold font-mono mt-1">{{ auth()->user()->member_id }}</p>
                <p class="text-sm opacity-90 mt-2">Show this ID to the librarian when borrowing books</p>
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
@endsection
