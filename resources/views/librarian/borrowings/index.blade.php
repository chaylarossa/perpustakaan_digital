@extends('layouts.app')

@section('title', 'Manage Borrowings')

@section('header')
    <div class="flex flex-col">
        <h1 class="text-2xl font-semibold text-gray-900">Manage Borrowings</h1>
        <div class="flex items-center mt-1 text-sm text-gray-500">
            <a href="{{ route('librarian.dashboard') }}" class="hover:text-primary-600">Librarian Dashboard</a>
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mx-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
            </svg>
            <span>Manage Borrowings</span>
        </div>
    </div>
@endsection

@section('content')
    <!-- Member ID Verification Section -->
    <div class="bg-blue-50 border border-blue-200 rounded-lg shadow mb-6">
        <div class="p-6">
            <h3 class="text-lg font-medium text-blue-900 mb-4">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 inline-block mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2" />
                </svg>
                Verify Member ID
            </h3>
            
            <form method="POST" action="{{ route('librarian.member.search') }}">
                @csrf
                <div class="flex gap-4">
                    <div class="flex-1">
                        <input type="text" name="member_id" placeholder="Enter Member ID (e.g., MEM000001)" 
                               class="form-input block w-full" required>
                    </div>
                    <div>
                        <button type="submit" class="btn btn-primary">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 inline-block mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                            Search Member
                        </button>
                    </div>
                </div>
            </form>

            @if(session('member'))
                <div class="mt-6 bg-white rounded-lg border border-blue-300 p-4">
                    <h4 class="font-medium text-gray-900 mb-3">Member Information</h4>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <span class="text-sm text-gray-500">Name:</span>
                            <p class="font-medium">{{ session('member')->name }}</p>
                        </div>
                        <div>
                            <span class="text-sm text-gray-500">Member ID:</span>
                            <p class="font-medium text-blue-600">{{ session('member')->member_id }}</p>
                        </div>
                        <div>
                            <span class="text-sm text-gray-500">Email:</span>
                            <p class="font-medium">{{ session('member')->email }}</p>
                        </div>
                        <div>
                            <span class="text-sm text-gray-500">Phone:</span>
                            <p class="font-medium">{{ session('member')->phone_number ?? '-' }}</p>
                        </div>
                    </div>

                    @if(session('activeBorrowings') && session('activeBorrowings')->count() > 0)
                        <div class="mt-4">
                            <h5 class="font-medium text-red-600 mb-2">Active Borrowings ({{ session('activeBorrowings')->count() }}):</h5>
                            <ul class="list-disc list-inside text-sm text-gray-700">
                                @foreach(session('activeBorrowings') as $borrowing)
                                    <li>
                                        {{ $borrowing->book->title }} - 
                                        <span class="font-medium {{ $borrowing->status === 'overdue' ? 'text-red-600' : 'text-gray-900' }}">
                                            {{ ucfirst($borrowing->status) }}
                                        </span>
                                        @if($borrowing->status === 'overdue')
                                            <span class="text-red-600">(MUST RETURN FIRST)</span>
                                        @endif
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @if(session('pendingRequests') && session('pendingRequests')->count() > 0)
                        <div class="mt-4">
                            <h5 class="font-medium text-yellow-600 mb-2">Pending Requests ({{ session('pendingRequests')->count() }}):</h5>
                            <div class="space-y-2">
                                @foreach(session('pendingRequests') as $request)
                                    <div class="flex items-start justify-between bg-yellow-50 p-3 rounded border border-yellow-200">
                                        <div class="flex-1">
                                            <div class="flex items-center gap-2">
                                                <span class="text-sm font-medium">{{ $request->book->title }}</span>
                                                @if($request->book->stock > 0)
                                                    <span class="px-2 py-0.5 text-xs font-semibold rounded bg-green-100 text-green-700">
                                                        Stock: {{ $request->book->stock }}
                                                    </span>
                                                @else
                                                    <span class="px-2 py-0.5 text-xs font-semibold rounded bg-red-100 text-red-700">
                                                        Out of Stock
                                                    </span>
                                                @endif
                                            </div>
                                            @if($request->user_notes)
                                                <p class="text-xs text-gray-600 mt-1">Notes: {{ $request->user_notes }}</p>
                                            @endif
                                        </div>
                                        <div class="flex gap-2 ml-3">
                                            <button type="button" onclick="openApprovalModal({{ $request->id }}, '{{ $request->book->title }}', {{ $request->book->stock }})" 
                                                    class="btn btn-sm bg-green-600 hover:bg-green-700 text-white">
                                                Check & Approve
                                            </button>
                                            <button type="button" onclick="openRejectionModal({{ $request->id }}, '{{ $request->book->title }}')" 
                                                    class="btn btn-sm bg-red-600 hover:bg-red-700 text-white">
                                                Reject
                                            </button>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @else
                        <p class="mt-4 text-sm text-green-600">✓ No pending requests for this member</p>
                    @endif
                </div>
            @endif
        </div>
    </div>

    <div class="bg-white rounded-lg shadow mb-6">
        <div class="p-6">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Filter Borrowings</h3>
            
            <!-- Filter Form -->
            <form method="GET" action="{{ route('librarian.borrowings') }}">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label for="status" class="form-label">Status</label>
                        <select name="status" id="status" class="form-input mt-1 block w-full">
                            <option value="">All Status</option>
                            <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Approved (Ready to Process)</option>
                            <option value="borrowed" {{ request('status') == 'borrowed' ? 'selected' : '' }}>Borrowed (Active)</option>
                            <option value="overdue" {{ request('status') == 'overdue' ? 'selected' : '' }}>Overdue</option>
                            <option value="returned" {{ request('status') == 'returned' ? 'selected' : '' }}>Returned</option>
                        </select>
                    </div>
                    
                    <div>
                        <label for="search" class="form-label">Search</label>
                        <input type="text" name="search" id="search" value="{{ request('search') }}" placeholder="Member name or book title..." class="form-input mt-1 block w-full">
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

    <div class="bg-white shadow rounded-lg overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Member</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Member ID</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Book</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Due Date</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($borrowings as $borrowing)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0 h-10 w-10">
                                        <img class="h-10 w-10 rounded-full" src="https://ui-avatars.com/api/?name={{ urlencode($borrowing->user->name) }}&background=3073ff&color=fff" alt="{{ $borrowing->user->name }}">
                                    </div>
                                    <div class="ml-4">
                                        <div class="text-sm font-medium text-gray-900">{{ $borrowing->user->name }}</div>
                                        <div class="text-sm text-gray-500">{{ $borrowing->user->email }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($borrowing->user->member_id)
                                    <span class="px-2 py-1 text-xs font-mono font-semibold rounded bg-blue-100 text-blue-800">
                                        {{ $borrowing->user->member_id }}
                                    </span>
                                @else
                                    <span class="text-xs text-gray-400">-</span>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-sm text-gray-900">{{ $borrowing->book->title }}</div>
                                <div class="text-sm text-gray-500">{{ $borrowing->book->author }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($borrowing->status === 'pending')
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">
                                        Pending
                                    </span>
                                @elseif($borrowing->status === 'approved')
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                        Approved
                                    </span>
                                @elseif($borrowing->status === 'borrowed')
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">
                                        Borrowed
                                    </span>
                                @elseif($borrowing->status === 'returned')
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 text-gray-800">
                                        Returned
                                    </span>
                                @elseif($borrowing->status === 'overdue')
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">
                                        Overdue
                                    </span>
                                @else
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">
                                        Rejected
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                @if($borrowing->due_date)
                                    {{ \Carbon\Carbon::parse($borrowing->due_date)->format('d M Y') }}
                                @else
                                    -
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-4 text-center text-sm text-gray-500">
                                No borrowings found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($borrowings->hasPages())
            <div class="bg-white px-4 py-3 border-t border-gray-200 sm:px-6">
                {{ $borrowings->links() }}
            </div>
        @endif
    </div>

    <!-- Extend Loan Modal -->
    <div id="extendModal" class="hidden fixed z-10 inset-0 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true" onclick="closeExtendModal()"></div>
            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
            <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                <form id="extendForm" method="POST">
                    @csrf
                    <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                        <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">
                            Extend Loan Period
                        </h3>
                        <div>
                            <label for="days" class="form-label">Number of Days to Extend</label>
                            <input type="number" name="days" id="days" min="1" max="14" value="7" class="form-input mt-1 block w-full" required>
                            <p class="mt-2 text-sm text-gray-500">Maximum: 14 days</p>
                        </div>
                    </div>
                    <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                        <button type="submit" class="btn btn-primary w-full sm:ml-3 sm:w-auto">
                            Extend Loan
                        </button>
                        <button type="button" onclick="closeExtendModal()" class="btn btn-secondary mt-3 w-full sm:mt-0 sm:w-auto">
                            Cancel
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Approval Modal -->
    <div id="approvalModal" class="hidden fixed z-10 inset-0 overflow-y-auto" role="dialog" aria-modal="true">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" onclick="closeApprovalModal()"></div>
            <span class="hidden sm:inline-block sm:align-middle sm:h-screen">&#8203;</span>
            <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                <form id="approvalForm" method="POST">
                    @csrf
                    <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                        <div class="sm:flex sm:items-start">
                            <div class="mx-auto flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-green-100 sm:mx-0 sm:h-10 sm:w-10">
                                <svg class="h-6 w-6 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                            </div>
                            <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left flex-1">
                                <h3 class="text-lg leading-6 font-medium text-gray-900">
                                    Approve Borrowing Request
                                </h3>
                                <div class="mt-2">
                                    <p class="text-sm text-gray-500">
                                        Book: <strong id="approvalBookTitle"></strong>
                                    </p>
                                    <p class="text-sm mt-1" id="stockStatus"></p>
                                </div>
                                <div class="mt-4" id="approvalNoteSection">
                                    <label for="approval_notes" class="form-label">Notes (Optional)</label>
                                    <textarea name="librarian_notes" id="approval_notes" rows="2" class="form-input mt-1 block w-full" placeholder="Add any notes for the member..."></textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                        <button type="submit" class="btn btn-primary w-full sm:ml-3 sm:w-auto" id="approvalSubmitBtn">
                            Approve Request
                        </button>
                        <button type="button" onclick="closeApprovalModal()" class="btn btn-secondary mt-3 w-full sm:mt-0 sm:w-auto">
                            Cancel
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Rejection Modal -->
    <div id="rejectionModal" class="hidden fixed z-10 inset-0 overflow-y-auto" role="dialog" aria-modal="true">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" onclick="closeRejectionModal()"></div>
            <span class="hidden sm:inline-block sm:align-middle sm:h-screen">&#8203;</span>
            <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                <form id="rejectionForm" method="POST">
                    @csrf
                    <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                        <div class="sm:flex sm:items-start">
                            <div class="mx-auto flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-red-100 sm:mx-0 sm:h-10 sm:w-10">
                                <svg class="h-6 w-6 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </div>
                            <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left flex-1">
                                <h3 class="text-lg leading-6 font-medium text-gray-900">
                                    Reject Borrowing Request
                                </h3>
                                <div class="mt-2">
                                    <p class="text-sm text-gray-500">
                                        Book: <strong id="rejectionBookTitle"></strong>
                                    </p>
                                </div>
                                <div class="mt-4">
                                    <label for="rejection_notes" class="form-label">Reason for Rejection <span class="text-red-600">*</span></label>
                                    <textarea name="librarian_notes" id="rejection_notes" rows="3" class="form-input mt-1 block w-full" placeholder="e.g., Buku tidak tersedia, stok habis. Silakan pilih buku alternatif..." required></textarea>
                                    <p class="mt-1 text-xs text-gray-500">Member akan menerima catatan ini.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                        <button type="submit" class="btn bg-red-600 hover:bg-red-700 text-white w-full sm:ml-3 sm:w-auto">
                            Reject Request
                        </button>
                        <button type="button" onclick="closeRejectionModal()" class="btn btn-secondary mt-3 w-full sm:mt-0 sm:w-auto">
                            Cancel
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function openExtendModal(borrowingId) {
            const modal = document.getElementById('extendModal');
            const form = document.getElementById('extendForm');
            form.action = `/librarian/borrowings/${borrowingId}/extend`;
            modal.classList.remove('hidden');
        }

        function closeExtendModal() {
            const modal = document.getElementById('extendModal');
            modal.classList.add('hidden');
        }

        function openApprovalModal(borrowingId, bookTitle, stock) {
            const modal = document.getElementById('approvalModal');
            const form = document.getElementById('approvalForm');
            form.action = `/librarian/borrowings/${borrowingId}/approve`;
            
            document.getElementById('approvalBookTitle').textContent = bookTitle;
            
            const stockStatus = document.getElementById('stockStatus');
            if (stock > 0) {
                stockStatus.innerHTML = `<span class="text-green-600 font-medium">✓ Stock Available: ${stock} copies</span>`;
                stockStatus.className = 'text-sm mt-1';
            } else {
                stockStatus.innerHTML = '<span class="text-red-600 font-medium">✗ Out of Stock - Request will be auto-rejected</span>';
                stockStatus.className = 'text-sm mt-1';
            }
            
            modal.classList.remove('hidden');
        }

        function closeApprovalModal() {
            document.getElementById('approvalModal').classList.add('hidden');
        }

        function openRejectionModal(borrowingId, bookTitle) {
            const modal = document.getElementById('rejectionModal');
            const form = document.getElementById('rejectionForm');
            form.action = `/librarian/borrowings/${borrowingId}/reject`;
            
            document.getElementById('rejectionBookTitle').textContent = bookTitle;
            
            modal.classList.remove('hidden');
        }

        function closeRejectionModal() {
            document.getElementById('rejectionModal').classList.add('hidden');
        }
    </script>
@endsection
