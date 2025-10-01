@extends('layouts.app')

@section('title', 'Dashboard Reports')

@section('header')
    <div class="flex flex-col">
        <h1 class="text-2xl font-semibold text-gray-900">Library Reports Dashboard</h1>
        <div class="flex items-center mt-1 text-sm text-gray-500">
            <a href="{{ route('admin.dashboard') }}" class="hover:text-primary-600">Admin Dashboard</a>
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mx-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
            </svg>
            <span>Reports</span>
        </div>
    </div>
@endsection

@section('content')
    <!-- Overview Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5 mb-5">
        <!-- Total Books -->
        <div class="bg-white rounded-lg shadow p-5 border-t-4 border-primary-600">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-primary-100 text-primary-600">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-gray-500 text-sm">Total Books</p>
                    <p class="text-2xl font-semibold text-gray-800">{{ $statistics['total_books'] }}</p>
                </div>
            </div>
        </div>

        <!-- Total Members -->
        <div class="bg-white rounded-lg shadow p-5 border-t-4 border-green-600">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-green-100 text-green-600">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-gray-500 text-sm">Total Members</p>
                    <p class="text-2xl font-semibold text-gray-800">{{ $statistics['total_users'] }}</p>
                </div>
            </div>
        </div>

        <!-- Total Borrowings -->
        <div class="bg-white rounded-lg shadow p-5 border-t-4 border-amber-600">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-amber-100 text-amber-600">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-gray-500 text-sm">Total Borrowings</p>
                    <p class="text-2xl font-semibold text-gray-800">{{ $statistics['total_borrowings'] }}</p>
                </div>
            </div>
        </div>

        <!-- Current Borrowings -->
        <div class="bg-white rounded-lg shadow p-5 border-t-4 border-indigo-600">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-indigo-100 text-indigo-600">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-gray-500 text-sm">Current Borrowings</p>
                    <p class="text-2xl font-semibold text-gray-800">{{ $statistics['active_borrowings'] }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Reports Area -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
        <!-- Left Column -->
        <div class="lg:col-span-2 space-y-5">
            <!-- Most Borrowed Books -->
            <div class="bg-white rounded-lg shadow">
                <div class="px-6 py-4 border-b border-gray-200 font-medium flex items-center justify-between">
                    <h3>Most Borrowed Books</h3>
                    <a href="{{ route('admin.reports.books') }}" class="text-primary-600 text-sm hover:underline">View All</a>
                </div>
                <div class="overflow-hidden">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Title</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Author</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Category</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Borrow Count</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($mostBorrowedBooks as $book)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                        <a href="{{ route('books.show', $book->id) }}" class="hover:text-primary-600">{{ $book->title }}</a>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $book->author }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $book->category->name }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $book->borrow_count }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-4 text-center text-sm text-gray-500">No borrowings recorded yet.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Recent Borrowings -->
            <div class="bg-white rounded-lg shadow">
                <div class="px-6 py-4 border-b border-gray-200 font-medium flex items-center justify-between">
                    <h3>Recent Borrowings</h3>
                    <a href="{{ route('admin.reports.borrowings') }}" class="text-primary-600 text-sm hover:underline">View All</a>
                </div>
                <div class="overflow-hidden">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Book</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Member</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Borrowed On</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($recentBorrowings as $borrowing)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                        <a href="{{ route('books.show', $borrowing->book->id) }}" class="hover:text-primary-600">{{ $borrowing->book->title }}</a>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $borrowing->user->name }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $borrowing->borrow_date->format('M d, Y') }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap"></td>
                                        @if($borrowing->return_date)
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                                Returned
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                                Active
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-4 text-center text-sm text-gray-500">No borrowings recorded yet.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Right Column -->
        <div class="space-y-5">
            <!-- Most Active Members -->
            <div class="bg-white rounded-lg shadow">
                <div class="px-6 py-4 border-b border-gray-200 font-medium flex items-center justify-between">
                    <h3>Most Active Members</h3>
                    <a href="{{ route('admin.reports.users') }}" class="text-primary-600 text-sm hover:underline">View All</a>
                </div>
                <div class="p-4">
                    @forelse($mostActiveUsers as $user)
                        <div class="flex items-center justify-between py-2 border-b border-gray-200 last:border-b-0">
                            <div class="flex items-center">
                                <div class="flex-shrink-0 h-8 w-8 rounded-full bg-primary-100 flex items-center justify-center">
                                    <span class="text-primary-700 font-medium text-sm">{{ substr($user->name, 0, 1) }}</span>
                                </div>
                                <div class="ml-3">
                                    <p class="text-sm font-medium text-gray-900">{{ $user->name }}</p>
                                    <p class="text-xs text-gray-500">{{ $user->email }}</p>
                                </div>
                            </div>
                            <div class="text-sm text-gray-500">
                                <span class="font-semibold">{{ $user->borrow_count }}</span> books
                            </div>
                        </div>
                    @empty
                        <div class="py-4 text-center text-sm text-gray-500">No active users yet.</div>
                    @endforelse
                </div>
            </div>

            <!-- Books by Category -->
            <div class="bg-white rounded-lg shadow">
                <div class="px-6 py-4 border-b border-gray-200 font-medium">
                    <h3>Books by Category</h3>
                </div>
                <div class="p-4">
                    @forelse($booksByCategory as $category)
                        <div class="mb-4 last:mb-0">
                            <div class="flex justify-between text-sm font-medium text-gray-700 mb-1">
                                <span>{{ $category->name }}</span>
                                <span>{{ $category->book_count }}</span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-2">
                                <div class="bg-primary-600 h-2 rounded-full" style="width: {{ ($category->book_count / $statistics['total_books']) * 100 }}%"></div>
                            </div>
                        </div>
                    @empty
                        <div class="py-4 text-center text-sm text-gray-500">No books categorized yet.</div>
                    @endforelse
                </div>
            </div>

            <!-- Quick Stats -->
            <div class="bg-white rounded-lg shadow">
                <div class="px-6 py-4 border-b border-gray-200 font-medium">
                    <h3>Quick Stats</h3>
                </div>
                <div class="p-4">
                    <div class="flex items-start justify-between py-2 border-b border-gray-200">
                        <div class="text-sm text-gray-500">Books out of stock</div>
                        <div class="text-sm font-medium text-red-600">{{ $outOfStockBooks }}</div>
                    </div>
                    <div class="flex items-start justify-between py-2 border-b border-gray-200">
                        <div class="text-sm text-gray-500">Average borrowings per book</div>
                        <div class="text-sm font-medium text-gray-800">
                            @if($statistics['total_books'] > 0)
                                {{ round($statistics['total_borrowings'] / $statistics['total_books'], 2) }}
                            @else
                                0
                            @endif
                        </div>
                    </div>
                    <div class="flex items-start justify-between py-2 border-b border-gray-200">
                        <div class="text-sm text-gray-500">Average borrowings per user</div>
                        <div class="text-sm font-medium text-gray-800">
                            @if($statistics['total_users'] > 0)
                                {{ round($statistics['total_borrowings'] / $statistics['total_users'], 2) }}
                            @else
                                0
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex space-x-3">
                <a href="{{ route('admin.reports.books') }}" class="w-1/3 bg-white rounded-lg shadow p-4 text-center hover:bg-gray-50 transition duration-150">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mx-auto text-primary-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                    </svg>
                    <span class="block text-sm text-gray-500 mt-1">Books Report</span>
                </a>
                <a href="{{ route('admin.reports.users') }}" class="w-1/3 bg-white rounded-lg shadow p-4 text-center hover:bg-gray-50 transition duration-150">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mx-auto text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                    </svg>
                    <span class="block text-sm text-gray-500 mt-1">Users Report</span>
                </a>
                <a href="{{ route('admin.reports.borrowings') }}" class="w-1/3 bg-white rounded-lg shadow p-4 text-center hover:bg-gray-50 transition duration-150">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mx-auto text-amber-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
                    </svg>
                    <span class="block text-sm text-gray-500 mt-1">Borrowings Report</span>
                </a>
            </div>
        </div>
    </div>
@endsection
