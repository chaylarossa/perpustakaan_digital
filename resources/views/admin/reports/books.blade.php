@extends('layouts.app')

@section('title', 'Books Report')

@section('header')
    <div class="flex flex-col">
        <h1 class="text-2xl font-semibold text-gray-900">Books Report</h1>
        <div class="flex items-center mt-1 text-sm text-gray-500">
            @if(Auth::user()->isAdmin())
                <a href="{{ route('admin.dashboard') }}" class="hover:text-primary-600">Admin Dashboard</a>
            @else
                <a href="{{ route('librarian.dashboard') }}" class="hover:text-primary-600">Librarian Dashboard</a>
            @endif
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mx-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
            </svg>
            @if(Auth::user()->isAdmin())
                <a href="{{ route('admin.reports') }}" class="hover:text-primary-600">Reports</a>
            @else
                <a href="{{ route('librarian.reports') }}" class="hover:text-primary-600">Reports</a>
            @endif
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mx-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
            </svg>
            <span>Books Report</span>
        </div>
    </div>
@endsection

@section('content')
    <div class="bg-white rounded-lg shadow mb-6">
        <div class="p-6">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between">
                <div class="flex-1 no-print">
                    <h3 class="text-lg font-medium leading-6 text-gray-900">Books Statistics</h3>
                    <p class="mt-1 max-w-2xl text-sm text-gray-500">
                        Detailed information about all the books in the library.
                    </p>
                </div>
                <div class="mt-4 md:mt-0 flex gap-3">
                    <!-- Download Buttons -->
                    <button onclick="downloadReport('pdf')" class="btn bg-red-600 hover:bg-red-700 text-white flex items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                        </svg>
                        Download PDF
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="bg-white shadow rounded-lg overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Book Title</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Author</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Category</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Published</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Stock</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total Borrowed</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Currently Borrowed</th>
                        <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($books as $book)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0 h-10 w-10 no-print">
                                        @if($book->cover_image)
                                            <img class="h-10 w-10 rounded object-cover" src="{{ asset('storage/' . $book->cover_image) }}" alt="{{ $book->title }}">
                                        @else
                                            <div class="h-10 w-10 rounded bg-gray-200 flex items-center justify-center">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                                </svg>
                                            </div>
                                        @endif
                                    </div>
                                    <div class="ml-4">
                                        <a href="{{ route('books.show', $book->id) }}" class="text-sm font-medium text-gray-900 hover:text-primary-600">{{ $book->title }}</a>
                                        <div class="text-xs text-gray-500">ISBN: {{ $book->isbn }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $book->author }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-primary-100 text-primary-800">
                                    {{ $book->category->name }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $book->publication_year }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                @if($book->stock > 0)
                                    <span class="font-medium text-green-600">{{ $book->stock }}</span>
                                @else
                                    <span class="font-medium text-red-600">{{ $book->stock }}</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $book->total_borrowed }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $book->active_borrowings }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <div class="flex justify-end space-x-2">
                                    <a href="{{ route('admin.books.edit', $book->id) }}" class="text-primary-600 hover:text-primary-900">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                            <path d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z" />
                                        </svg>
                                    </a>
                                    <a href="{{ route('books.show', $book->id) }}" class="text-blue-600 hover:text-blue-900">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                            <path d="M10 12a2 2 0 100-4 2 2 0 000 4z" />
                                            <path fill-rule="evenodd" d="M.458 10C1.732 5.943 5.522 3 10 3s8.268 2.943 9.542 7c-1.274 4.057-5.064 7-9.542 7S1.732 14.057.458 10zM14 10a4 4 0 11-8 0 4 4 0 018 0z" clip-rule="evenodd" />
                                        </svg>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection

@push('scripts')
<script>
function downloadReport(format) {
    @if(Auth::user()->isAdmin())
        const prefix = 'admin';
    @else
        const prefix = 'librarian';
    @endif
    
    if (format === 'excel' || format === 'csv') {
        // CSV download (can be opened in Excel)
        const url = '/' + prefix + '/reports/export/books';
        console.log('Downloading from:', url);
        window.location.href = url;
    } else if (format === 'pdf') {
        // Use browser print to PDF
        window.print();
    }
}

// Add print styles
const style = document.createElement('style');
style.textContent = `
    @media print {
        /* Hide navigation, non-essential elements, footer, and breadcrumb */
        nav, .no-print, header, .btn, footer {
            display: none !important;
        }
        
        /* Hide boxes/containers */
        .bg-white.rounded-lg.shadow {
            background: none !important;
            box-shadow: none !important;
            border: none !important;
            padding: 0 !important;
            margin: 0 !important;
        }
        
        /* Remove all spacing */
        body {
            margin: 0 !important;
            padding: 0 !important;
        }
        
        /* Ensure table prints well without page breaks */
        table {
            page-break-inside: auto;
            margin: 0 !important;
            padding: 0 !important;
        }
        
        thead {
            display: table-header-group;
        }
        
        tr {
            page-break-inside: avoid;
            page-break-after: auto;
        }
        
        /* Prevent unnecessary page breaks */
        @page {
            margin: 10mm;
        }
        
        /* Add title for print */
        body::before {
            content: "Books Report - Library Management System";
            display: block;
            font-size: 18px;
            font-weight: bold;
            margin: 0;
            padding: 10px 0 5px 0;
            text-align: center;
        }
    }
`;
document.head.appendChild(style);
</script>
@endpush
