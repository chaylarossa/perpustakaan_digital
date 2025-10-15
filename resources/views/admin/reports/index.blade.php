@extends('layouts.app')

@section('title', 'Dashboard Reports')

@section('header')
    <div class="flex flex-col">
        <h1 class="text-2xl font-semibold text-gray-900">Library Reports Dashboard</h1>
        <div class="flex items-center mt-1 text-sm text-gray-500">
            @if(Auth::user()->isAdmin())
                <a href="{{ route('admin.dashboard') }}" class="hover:text-primary-600">Admin Dashboard</a>
            @else
                <a href="{{ route('librarian.dashboard') }}" class="hover:text-primary-600">Librarian Dashboard</a>
            @endif
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mx-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
            </svg>
            <span>Reports</span>
        </div>
    </div>
@endsection

@section('content')
    <!-- Report Navigation Buttons -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
        <!-- Books Report Button -->
        <a href="{{ Auth::user()->isAdmin() ? route('admin.reports.books') : route('librarian.reports.books') }}" class="block bg-white rounded-lg shadow-md hover:shadow-lg transition-shadow duration-200 overflow-hidden border-t-4 border-primary-600">
            <div class="p-6">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-primary-100 text-primary-600">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                        </svg>
                    </div>
                    <div class="ml-4">
                        <h3 class="text-lg font-semibold text-gray-900">Books Report</h3>
                        <p class="text-sm text-gray-500 mt-1">View detailed book statistics</p>
                    </div>
                </div>
                <div class="mt-4 flex items-center text-primary-600 text-sm font-medium">
                    <span>View Report</span>
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 ml-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                </div>
            </div>
        </a>

        <!-- Users Report Button -->
        <a href="{{ Auth::user()->isAdmin() ? route('admin.reports.users') : route('librarian.reports.users') }}" class="block bg-white rounded-lg shadow-md hover:shadow-lg transition-shadow duration-200 overflow-hidden border-t-4 border-green-600">
            <div class="p-6">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-green-100 text-green-600">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                    </div>
                    <div class="ml-4">
                        <h3 class="text-lg font-semibold text-gray-900">Users Report</h3>
                        <p class="text-sm text-gray-500 mt-1">View member activity reports</p>
                    </div>
                </div>
                <div class="mt-4 flex items-center text-green-600 text-sm font-medium">
                    <span>View Report</span>
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 ml-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                </div>
            </div>
        </a>

        <!-- Borrowings Report Button -->
        <a href="{{ Auth::user()->isAdmin() ? route('admin.reports.borrowings') : route('librarian.reports.borrowings') }}" class="block bg-white rounded-lg shadow-md hover:shadow-lg transition-shadow duration-200 overflow-hidden border-t-4 border-amber-600">
            <div class="p-6">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-amber-100 text-amber-600">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
                        </svg>
                    </div>
                    <div class="ml-4">
                        <h3 class="text-lg font-semibold text-gray-900">Borrowings Report</h3>
                        <p class="text-sm text-gray-500 mt-1">View borrowing history & stats</p>
                    </div>
                </div>
                <div class="mt-4 flex items-center text-amber-600 text-sm font-medium">
                    <span>View Report</span>
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 ml-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                </div>
            </div>
        </a>
    </div>

    <!-- Main Reports Area -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
        <!-- Left Column -->
        <div class="lg:col-span-2 space-y-5">
            <!-- Most Borrowed Books -->
            <div class="bg-white rounded-lg shadow">
                <div class="px-6 py-4 border-b border-gray-200 font-medium flex items-center justify-between">
                    <h3>Most Borrowed Books</h3>
                    @if(Auth::user()->isAdmin())
                        <a href="{{ route('admin.reports.books') }}" class="text-primary-600 text-sm hover:underline">View All</a>
                    @else
                        <a href="{{ route('librarian.reports.books') }}" class="text-primary-600 text-sm hover:underline">View All</a>
                    @endif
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

            <!-- Monthly Borrowing History (January - December) -->
            <div class="bg-white rounded-lg shadow">
                <div class="px-6 py-4 border-b border-gray-200 font-medium">
                    <h3>Borrowing History {{ now()->year }}</h3>
                    <p class="text-sm text-gray-500 font-normal mt-1">Monthly borrowing statistics from January to December</p>
                </div>
                <div class="p-6">
                    <!-- Debug Info -->
                    @if(!isset($monthlyBorrowings))
                        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                            Variable $monthlyBorrowings not set!
                        </div>
                    @elseif(count($monthlyBorrowings) == 0)
                        <div class="bg-yellow-100 border border-yellow-400 text-yellow-700 px-4 py-3 rounded mb-4">
                            $monthlyBorrowings is empty!
                        </div>
                    @endif

                    @if(isset($monthlyBorrowings) && count($monthlyBorrowings) > 0)
                        <!-- Bar Chart Visualization -->
                        <div class="space-y-3">
                            @php
                                $maxCount = collect($monthlyBorrowings)->max('count') ?: 1;
                            @endphp
                            @foreach($monthlyBorrowings as $data)
                                <div>
                                    <div class="flex items-center justify-between mb-1">
                                        <span class="text-sm font-medium text-gray-700 w-24">{{ $data['month'] }}</span>
                                        <span class="text-sm font-semibold text-primary-600">{{ $data['count'] }} borrowings</span>
                                    </div>
                                    <div class="w-full bg-gray-200 rounded-full h-4">
                                        <div class="bg-gradient-to-r from-primary-500 to-primary-600 h-4 rounded-full transition-all duration-500 flex items-center justify-end pr-2" 
                                             style="width: {{ $maxCount > 0 ? ($data['count'] / $maxCount * 100) : 0 }}%">
                                            @if($data['count'] > 0)
                                                <span class="text-xs text-white font-medium">{{ $data['count'] }}</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <!-- Summary Statistics -->
                        <div class="mt-6 grid grid-cols-3 gap-4 pt-4 border-t border-gray-200">
                            <div class="text-center">
                                <div class="text-2xl font-bold text-gray-900">{{ collect($monthlyBorrowings)->sum('count') }}</div>
                                <div class="text-xs text-gray-500 mt-1">Total This Year</div>
                            </div>
                            <div class="text-center">
                                <div class="text-2xl font-bold text-green-600">{{ collect($monthlyBorrowings)->max('count') }}</div>
                                <div class="text-xs text-gray-500 mt-1">Peak Month</div>
                            </div>
                            <div class="text-center">
                                <div class="text-2xl font-bold text-blue-600">{{ number_format(collect($monthlyBorrowings)->avg('count'), 1) }}</div>
                                <div class="text-xs text-gray-500 mt-1">Monthly Average</div>
                            </div>
                        </div>
                    @else
                        <div class="text-center py-8 text-gray-500">
                            <p>No borrowing data available for {{ now()->year }}</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Recent Borrowings -->
            <div class="bg-white rounded-lg shadow">
                <div class="px-6 py-4 border-b border-gray-200 font-medium flex items-center justify-between">
                    <h3>Recent Borrowings</h3>
                    @if(Auth::user()->isAdmin())
                        <a href="{{ route('admin.reports.borrowings') }}" class="text-primary-600 text-sm hover:underline">View All</a>
                    @else
                        <a href="{{ route('librarian.reports.borrowings') }}" class="text-primary-600 text-sm hover:underline">View All</a>
                    @endif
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
                    @if(Auth::user()->isAdmin())
                        <a href="{{ route('admin.reports.users') }}" class="text-primary-600 text-sm hover:underline">View All</a>
                    @else
                        <a href="{{ route('librarian.reports.users') }}" class="text-primary-600 text-sm hover:underline">View All</a>
                    @endif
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
        </div>
    </div>
@endsection
