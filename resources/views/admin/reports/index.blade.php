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
        <div class="block bg-white rounded-lg shadow-md hover:shadow-lg transition-shadow duration-200 overflow-hidden border-t-4 border-primary-600">
            <div class="p-6">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-primary-100 text-primary-600">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                        </svg>
                    </div>
                    <div class="ml-4 flex-1">
                        <h3 class="text-lg font-semibold text-gray-900">Books Report</h3>
                        <p class="text-sm text-gray-500 mt-1">View detailed book statistics</p>
                    </div>
                </div>
                <div class="mt-4 flex items-center justify-between gap-2">
                    <a href="{{ Auth::user()->isAdmin() ? route('admin.reports.books') : route('librarian.reports.books') }}" class="flex-1 flex items-center justify-center px-4 py-2 bg-primary-600 text-white text-sm font-medium rounded-lg hover:bg-primary-700 transition-colors">
                        <span>View Report</span>
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 ml-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                    </a>
                    <a href="{{ Auth::user()->isAdmin() ? route('admin.reports.export.books') : route('librarian.reports.export.books') }}" class="flex items-center justify-center px-4 py-2 bg-green-600 text-white text-sm font-medium rounded-lg hover:bg-green-700 transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                    </a>
                </div>
            </div>
        </div>

        <!-- Users Report Button -->
        <div class="block bg-white rounded-lg shadow-md hover:shadow-lg transition-shadow duration-200 overflow-hidden border-t-4 border-green-600">
            <div class="p-6">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-green-100 text-green-600">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                    </div>
                    <div class="ml-4 flex-1">
                        <h3 class="text-lg font-semibold text-gray-900">Users Report</h3>
                        <p class="text-sm text-gray-500 mt-1">View member activity reports</p>
                    </div>
                </div>
                <div class="mt-4 flex items-center justify-between gap-2">
                    <a href="{{ Auth::user()->isAdmin() ? route('admin.reports.users') : route('librarian.reports.users') }}" class="flex-1 flex items-center justify-center px-4 py-2 bg-green-600 text-white text-sm font-medium rounded-lg hover:bg-green-700 transition-colors">
                        <span>View Report</span>
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 ml-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                    </a>
                    <a href="{{ Auth::user()->isAdmin() ? route('admin.reports.export.users') : route('librarian.reports.export.users') }}" class="flex items-center justify-center px-4 py-2 bg-emerald-600 text-white text-sm font-medium rounded-lg hover:bg-emerald-700 transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                    </a>
                </div>
            </div>
        </div>

        <!-- Borrowings Report Button -->
        <div class="block bg-white rounded-lg shadow-md hover:shadow-lg transition-shadow duration-200 overflow-hidden border-t-4 border-amber-600">
            <div class="p-6">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-amber-100 text-amber-600">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
                        </svg>
                    </div>
                    <div class="ml-4 flex-1">
                        <h3 class="text-lg font-semibold text-gray-900">Borrowings Report</h3>
                        <p class="text-sm text-gray-500 mt-1">View borrowing history & stats</p>
                    </div>
                </div>
                <div class="mt-4 flex items-center justify-between gap-2">
                    <a href="{{ Auth::user()->isAdmin() ? route('admin.reports.borrowings') : route('librarian.reports.borrowings') }}" class="flex-1 flex items-center justify-center px-4 py-2 bg-amber-600 text-white text-sm font-medium rounded-lg hover:bg-amber-700 transition-colors">
                        <span>View Report</span>
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 ml-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                    </a>
                    <button onclick="openBorrowingsExcelModal()" class="flex items-center justify-center px-4 py-2 bg-orange-600 text-white text-sm font-medium rounded-lg hover:bg-orange-700 transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                    </button>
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

    <!-- Modal for Borrowings Excel Export -->
    <div id="borrowingsExcelModal" class="fixed z-50 inset-0 overflow-y-auto hidden" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <!-- Background overlay -->
            <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true" onclick="closeBorrowingsExcelModal()"></div>

            <!-- Center modal -->
            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

            <!-- Modal panel -->
            <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                    <div class="sm:flex sm:items-start">
                        <div class="mx-auto flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-orange-100 sm:mx-0 sm:h-10 sm:w-10">
                            <svg class="h-6 w-6 text-orange-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                        </div>
                        <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left w-full">
                            <h3 class="text-lg leading-6 font-medium text-gray-900" id="modal-title">
                                Download Borrowings Excel Report
                            </h3>
                            <div class="mt-4">
                                <p class="text-sm text-gray-500 mb-4">
                                    Select the month and year for the borrowings report you want to download.
                                </p>
                                
                                <div class="grid grid-cols-2 gap-4">
                                    <!-- Month Selection -->
                                    <div>
                                        <label for="excelMonth" class="block text-sm font-medium text-gray-700 mb-2">Month</label>
                                        <select id="excelMonth" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500">
                                            <option value="">Select Month</option>
                                            <option value="1">January</option>
                                            <option value="2">February</option>
                                            <option value="3">March</option>
                                            <option value="4">April</option>
                                            <option value="5">May</option>
                                            <option value="6">June</option>
                                            <option value="7">July</option>
                                            <option value="8">August</option>
                                            <option value="9">September</option>
                                            <option value="10">October</option>
                                            <option value="11">November</option>
                                            <option value="12">December</option>
                                        </select>
                                    </div>

                                    <!-- Year Selection -->
                                    <div>
                                        <label for="excelYear" class="block text-sm font-medium text-gray-700 mb-2">Year</label>
                                        <select id="excelYear" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500">
                                            <option value="">Select Year</option>
                                            @for($year = date('Y'); $year >= 2020; $year--)
                                                <option value="{{ $year }}">{{ $year }}</option>
                                            @endfor
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                    <button type="button" onclick="downloadBorrowingsExcel()" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-orange-600 text-base font-medium text-white hover:bg-orange-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-orange-500 sm:ml-3 sm:w-auto sm:text-sm">
                        Download Excel
                    </button>
                    <button type="button" onclick="closeBorrowingsExcelModal()" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">
                        Cancel
                    </button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    // Set default month and year when modal is opened
    function openBorrowingsExcelModal() {
        const modal = document.getElementById('borrowingsExcelModal');
        const monthSelect = document.getElementById('excelMonth');
        const yearSelect = document.getElementById('excelYear');
        
        // Set current month and year as default
        const now = new Date();
        monthSelect.value = now.getMonth() + 1; // JavaScript months are 0-indexed
        yearSelect.value = now.getFullYear();
        
        modal.classList.remove('hidden');
    }

    function closeBorrowingsExcelModal() {
        const modal = document.getElementById('borrowingsExcelModal');
        modal.classList.add('hidden');
    }

    function downloadBorrowingsExcel() {
        const month = document.getElementById('excelMonth').value;
        const year = document.getElementById('excelYear').value;

        if (!month || !year) {
            alert('Please select both month and year');
            return;
        }

        // Redirect to export route
        window.location.href = "{{ route('admin.reports.export.borrowings.excel') }}" + "?month=" + month + "&year=" + year;
        
        // Close modal after initiating download
        setTimeout(() => {
            closeBorrowingsExcelModal();
        }, 500);
    }

    // Close modal when pressing Escape key
    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape') {
            closeBorrowingsExcelModal();
        }
    });
</script>
@endpush
