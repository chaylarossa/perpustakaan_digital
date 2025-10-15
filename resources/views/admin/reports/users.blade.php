@extends('layouts.app')

@section('title', 'Users Report')

@section('header')
    <div class="flex flex-col">
        <h1 class="text-2xl font-semibold text-gray-900">Users Report</h1>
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
            <span>Users Report</span>
        </div>
    </div>
@endsection

@section('content')
    <div class="bg-white rounded-lg shadow mb-6">
        <div class="p-6">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between">
                <div class="flex-1 no-print">
                    <h3 class="text-lg font-medium leading-6 text-gray-900">User Activity Report</h3>
                    <p class="mt-1 max-w-2xl text-sm text-gray-500">
                        Detailed information about user borrowing activity.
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
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Registered</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total Borrowings</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Current Borrowings</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($users as $user)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0 h-10 w-10 rounded-full bg-primary-100 flex items-center justify-center">
                                        <span class="font-medium text-primary-600">{{ substr($user->name, 0, 1) }}</span>
                                    </div>
                                    <div class="ml-4">
                                        <div class="text-sm font-medium text-gray-900">{{ $user->name }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $user->email }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $user->created_at->format('M d, Y') }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $user->total_borrowed }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $user->active_borrowings }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($user->active_borrowings > 0)
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                        Active Borrower
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                        No Active Borrowings
                                    </span>
                                @endif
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
        const url = '/' + prefix + '/reports/export/users';
        console.log('Downloading from:', url);
        window.location.href = url;
    } else if (format === 'pdf') {
        window.print();
    }
}

// Add print styles
const style = document.createElement('style');
style.textContent = `
    @media print {
        nav, .no-print, header, .btn, footer {
            display: none !important;
        }
        
        /* Hide boxes/containers */
        .bg-white.rounded-lg.shadow, .bg-white.shadow.rounded-lg {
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
        
        body::before {
            content: "Users Activity Report - Library Management System";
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
