@extends('layouts.app')

@section('title', 'Borrowings Report')

@section('header')
    <div class="flex flex-col">
        <h1 class="text-2xl font-semibold text-gray-900">Borrowings Report</h1>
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
            <span>Borrowings Report</span>
        </div>
    </div>
@endsection

@section('content')
    <div class="bg-white rounded-lg shadow mb-6">
        <div class="p-6">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-4">
                <div class="flex-1 no-print">
                    <h3 class="text-lg font-medium leading-6 text-gray-900">Borrowing History</h3>
                    <p class="mt-1 max-w-2xl text-sm text-gray-500">
                        Detailed information about all borrowing transactions.
                    </p>
                </div>
                <div class="mt-4 md:mt-0 flex gap-3">
                    <!-- Download PDF Button -->
                    <button onclick="downloadReport('pdf')" class="btn bg-red-600 hover:bg-red-700 text-white flex items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                        </svg>
                        Download PDF
                    </button>

                    <!-- Download Excel Button -->
                    <button onclick="openExcelModal()" class="btn bg-green-600 hover:bg-green-700 text-white flex items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        Download Excel
                    </button>
                </div>
            </div>

            <!-- Quick Filter Buttons -->
            <div class="mt-4 flex flex-wrap gap-2 no-print">
                @php
                    $reportRoute = Auth::user()->isAdmin() ? 'admin.reports.borrowings' : 'librarian.reports.borrowings';
                    $currentYear = now()->year;
                    $months = [
                        1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
                        5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
                        9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
                    ];
                @endphp
                
                @foreach($months as $monthNum => $monthName)
                    <a href="{{ route($reportRoute, ['from_date' => $currentYear.'-'.str_pad($monthNum, 2, '0', STR_PAD_LEFT).'-01', 'to_date' => date('Y-m-t', strtotime($currentYear.'-'.str_pad($monthNum, 2, '0', STR_PAD_LEFT).'-01'))]) }}" 
                       class="px-4 py-2 text-sm rounded {{ request('from_date') == $currentYear.'-'.str_pad($monthNum, 2, '0', STR_PAD_LEFT).'-01' ? 'bg-primary-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                        {{ $monthName }}
                    </a>
                @endforeach
                
                <a href="{{ route($reportRoute, ['month_filter' => 'this_year']) }}" 
                   class="px-4 py-2 text-sm rounded {{ request('month_filter') == 'this_year' ? 'bg-primary-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                    Tahun Ini
                </a>
                <a href="{{ route($reportRoute) }}" 
                   class="px-4 py-2 text-sm rounded {{ !request()->hasAny(['month_filter', 'from_date', 'to_date', 'status']) ? 'bg-primary-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                    Semua Data
                </a>
            </div>

            <!-- Filter Form -->
            <form method="GET" action="{{ route($reportRoute) }}" class="mt-6 border-t border-gray-200 pt-4 no-print">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div>
                        <label for="status" class="form-label">Status</label>
                        <select name="status" id="status" class="form-input mt-1 block w-full">
                            <option value="">All Status</option>
                            <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Approved</option>
                            <option value="borrowed" {{ request('status') == 'borrowed' ? 'selected' : '' }}>Borrowed</option>
                            <option value="returned" {{ request('status') == 'returned' ? 'selected' : '' }}>Returned</option>
                            <option value="overdue" {{ request('status') == 'overdue' ? 'selected' : '' }}>Overdue</option>
                            <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Rejected</option>
                        </select>
                    </div>
                    
                    <div>
                        <label for="from_date" class="form-label">From Date</label>
                        <input type="date" name="from_date" id="from_date" value="{{ request('from_date') }}" class="form-input mt-1 block w-full">
                    </div>
                    
                    <div>
                        <label for="to_date" class="form-label">To Date</label>
                        <input type="date" name="to_date" id="to_date" value="{{ request('to_date') }}" class="form-input mt-1 block w-full">
                    </div>
                    
                    <div class="flex items-end">
                        <button type="submit" class="btn btn-primary w-full">
                            Filter Results
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Period Info (visible only on print) -->
    <div class="hidden print:block bg-gray-50 rounded-lg p-4 mb-4 text-center">
        @php
            $periodLabel = 'All Data';
            if (request('from_date') && request('to_date')) {
                $fromDate = \Carbon\Carbon::parse(request('from_date'));
                $toDate = \Carbon\Carbon::parse(request('to_date'));
                
                if ($fromDate->format('Y-m') === $toDate->format('Y-m')) {
                    $monthNames = [
                        '01' => 'Januari', '02' => 'Februari', '03' => 'Maret', '04' => 'April',
                        '05' => 'Mei', '06' => 'Juni', '07' => 'Juli', '08' => 'Agustus',
                        '09' => 'September', '10' => 'Oktober', '11' => 'November', '12' => 'Desember'
                    ];
                    $monthNum = $fromDate->format('m');
                    $periodLabel = 'Period: ' . $monthNames[$monthNum] . ' ' . $fromDate->year;
                } else {
                    $periodLabel = 'Period: ' . $fromDate->format('d M Y') . ' - ' . $toDate->format('d M Y');
                }
            } elseif (request('month_filter') == 'this_year') {
                $periodLabel = 'Period: Year ' . now()->year;
            }
        @endphp
        <h3 class="text-lg font-semibold text-gray-900">{{ $periodLabel }}</h3>
        <p class="text-sm text-gray-600">Generated: {{ now()->format('d F Y, H:i:s') }}</p>
    </div>

    <div class="bg-white shadow rounded-lg overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Book</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">User</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Borrow Date</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Return Date</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Duration</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($borrowings as $borrowing)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0 h-10 w-10">
                                        @if($borrowing->book->cover_image)
                                            <img class="h-10 w-10 rounded object-cover" src="{{ asset('storage/' . $borrowing->book->cover_image) }}" alt="{{ $borrowing->book->title }}">
                                        @else
                                            <div class="h-10 w-10 rounded bg-gray-200 flex items-center justify-center">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                                </svg>
                                            </div>
                                        @endif
                                    </div>
                                    <div class="ml-4">
                                        <a href="{{ route('books.show', $borrowing->book->id) }}" class="text-sm font-medium text-gray-900 hover:text-primary-600">{{ $borrowing->book->title }}</a>
                                        <div class="text-xs text-gray-500">by {{ $borrowing->book->author }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-gray-900">{{ $borrowing->user->name }}</div>
                                <div class="text-xs text-gray-500">{{ $borrowing->user->email }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $borrowing->borrow_date->format('M d, Y') }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                {{ $borrowing->return_date ? $borrowing->return_date->format('M d, Y') : '-' }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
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
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                @if($borrowing->return_date)
                                    {{ $borrowing->borrow_date->diffInDays($borrowing->return_date) }} days
                                @else
                                    {{ $borrowing->borrow_date->diffInDays(now()) }} days (ongoing)
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        
        <div class="px-6 py-4 border-t border-gray-200">
            {{ $borrowings->withQueryString()->links() }}
        </div>
    </div>

    <!-- Excel Export Modal -->
    <div id="excelModal" class="fixed z-50 inset-0 overflow-y-auto hidden" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true" onclick="closeExcelModal()"></div>
            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
            <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                    <div class="sm:flex sm:items-start">
                        <div class="mx-auto flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-green-100 sm:mx-0 sm:h-10 sm:w-10">
                            <svg class="h-6 w-6 text-green-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                        </div>
                        <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left flex-1">
                            <h3 class="text-lg leading-6 font-medium text-gray-900" id="modal-title">
                                Unduh Laporan Excel
                            </h3>
                            <div class="mt-4">
                                <p class="text-sm text-gray-500 mb-4">
                                    Pilih bulan dan tahun untuk laporan peminjaman yang ingin diunduh.
                                </p>
                                <form id="excelExportForm">
                                    <div class="grid grid-cols-2 gap-4">
                                        <div>
                                            <label for="export_month" class="block text-sm font-medium text-gray-700 mb-1">Bulan</label>
                                            <select id="export_month" name="month" class="form-input block w-full" required>
                                                <option value="">Pilih Bulan</option>
                                                <option value="1">Januari</option>
                                                <option value="2">Februari</option>
                                                <option value="3">Maret</option>
                                                <option value="4">April</option>
                                                <option value="5">Mei</option>
                                                <option value="6">Juni</option>
                                                <option value="7">Juli</option>
                                                <option value="8">Agustus</option>
                                                <option value="9">September</option>
                                                <option value="10" {{ date('n') == 10 ? 'selected' : '' }}>Oktober</option>
                                                <option value="11">November</option>
                                                <option value="12">Desember</option>
                                            </select>
                                        </div>
                                        <div>
                                            <label for="export_year" class="block text-sm font-medium text-gray-700 mb-1">Tahun</label>
                                            <select id="export_year" name="year" class="form-input block w-full" required>
                                                <option value="">Pilih Tahun</option>
                                                @for($y = date('Y'); $y >= 2020; $y--)
                                                    <option value="{{ $y }}" {{ $y == date('Y') ? 'selected' : '' }}>{{ $y }}</option>
                                                @endfor
                                            </select>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                    <button type="button" onclick="downloadExcel()" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-green-600 text-base font-medium text-white hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 sm:ml-3 sm:w-auto sm:text-sm">
                        <svg class="h-5 w-5 mr-2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                        </svg>
                        Unduh Excel
                    </button>
                    <button type="button" onclick="closeExcelModal()" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">
                        Batal
                    </button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
// Excel Modal Functions
function openExcelModal() {
    document.getElementById('excelModal').classList.remove('hidden');
    // Set current month as default
    const currentMonth = {{ date('n') }};
    const currentYear = {{ date('Y') }};
    document.getElementById('export_month').value = currentMonth;
    document.getElementById('export_year').value = currentYear;
}

function closeExcelModal() {
    document.getElementById('excelModal').classList.add('hidden');
}

function downloadExcel() {
    const month = document.getElementById('export_month').value;
    const year = document.getElementById('export_year').value;
    
    if (!month || !year) {
        alert('Silakan pilih bulan dan tahun terlebih dahulu');
        return;
    }
    
    @if(Auth::user()->isAdmin())
        const prefix = 'admin';
    @else
        const prefix = 'librarian';
    @endif
    
    const url = '/' + prefix + '/reports/export/borrowings-excel?month=' + month + '&year=' + year;
    window.location.href = url;
    
    // Close modal after download
    setTimeout(() => {
        closeExcelModal();
    }, 500);
}

// PDF Download Function
function downloadReport(format) {
    @if(Auth::user()->isAdmin())
        const prefix = 'admin';
    @else
        const prefix = 'librarian';
    @endif
    
    if (format === 'excel' || format === 'csv') {
        // CSV download with filter parameters (can be opened in Excel)
        const url = '/' + prefix + '/reports/export/borrowings' + window.location.search;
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
        /* Hide navigation, buttons, forms, filters, footer, and breadcrumb */
        nav, .no-print, header, .btn, form, .pagination, footer {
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
        
        /* Show period info only on print */
        .print\\:block {
            display: block !important;
            margin: 0 !important;
            padding: 5px 0 !important;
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
            content: "Borrowings Report - Library Management System";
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
