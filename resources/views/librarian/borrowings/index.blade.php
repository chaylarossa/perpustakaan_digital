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
    <!-- Info Box -->
    <div class="bg-blue-50 border-l-4 border-blue-400 p-4 mb-6">
        <div class="flex">
            <div class="flex-shrink-0">
                <svg class="h-5 w-5 text-blue-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                </svg>
            </div>
            <div class="ml-3">
                <p class="text-sm text-blue-700">
                    <strong>Alur Peminjaman:</strong> Member request → Pustakawan cek history & approve → Member terima notifikasi → Member pilih metode pengambilan (ambil sendiri / diantar)
                </p>
            </div>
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
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Book</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">History</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($borrowings as $borrowing)
                        <tr class="{{ $borrowing->status === 'pending' ? 'bg-yellow-50' : '' }}">
                            <td class="px-6 py-4">
                                <div class="flex items-start">
                                    <div class="flex-shrink-0 h-10 w-10">
                                        <img class="h-10 w-10 rounded-full" src="https://ui-avatars.com/api/?name={{ urlencode($borrowing->user->name) }}&background=3073ff&color=fff" alt="{{ $borrowing->user->name }}">
                                    </div>
                                    <div class="ml-3">
                                        <div class="text-sm font-medium text-gray-900">{{ $borrowing->user->name }}</div>
                                        <div class="text-xs text-gray-500">{{ $borrowing->user->email }}</div>
                                        @if($borrowing->user->member_id)
                                            <span class="inline-block mt-1 px-2 py-0.5 text-xs font-mono font-semibold rounded bg-blue-100 text-blue-800">
                                                {{ $borrowing->user->member_id }}
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-sm font-medium text-gray-900">{{ $borrowing->book->title }}</div>
                                <div class="text-xs text-gray-500">{{ $borrowing->book->author }}</div>
                                @if($borrowing->status === 'pending')
                                    <div class="mt-1">
                                        <span class="text-xs {{ $borrowing->book->stock > 0 ? 'text-green-600' : 'text-red-600' }}">
                                            Stock: {{ $borrowing->book->stock }}
                                        </span>
                                    </div>
                                @endif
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
                                
                                @if($borrowing->due_date)
                                    <div class="mt-1 text-xs text-gray-500">
                                        Due: {{ \Carbon\Carbon::parse($borrowing->due_date)->format('d M Y') }}
                                    </div>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                @if($borrowing->status === 'pending' && $borrowing->user->lateReturnsCount !== null)
                                    <div class="text-sm">
                                        <span class="font-medium {{ $borrowing->user->lateReturnsCount > 0 ? 'text-red-600' : 'text-green-600' }}">
                                            {{ $borrowing->user->lateReturnsCount }} Late Returns
                                        </span>
                                        @if($borrowing->user->lateReturnsCount > 0)
                                            <div class="mt-1">
                                                <span class="px-2 py-0.5 text-xs font-semibold rounded bg-red-100 text-red-700">
                                                    High Penalty: Rp 5.000/day
                                                </span>
                                            </div>
                                        @else
                                            <div class="mt-1 text-xs text-green-600">
                                                Normal: Rp 1.000/day
                                            </div>
                                        @endif
                                        
                                        @if($borrowing->user->borrowingHistory && $borrowing->user->borrowingHistory->count() > 0)
                                            <button type="button" onclick="toggleHistory({{ $borrowing->id }})" 
                                                    class="mt-2 text-xs text-blue-600 hover:text-blue-800 underline">
                                                View History ({{ $borrowing->user->borrowingHistory->count() }})
                                            </button>
                                        @endif
                                    </div>
                                @else
                                    <span class="text-sm text-gray-400">-</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm">
                                @if($borrowing->status === 'pending')
                                    <div class="flex gap-2">
                                        <button type="button" 
                                                onclick="openApprovalModal({{ $borrowing->id }}, '{{ addslashes($borrowing->book->title) }}', {{ $borrowing->book->stock }}, {{ $borrowing->user->lateReturnsCount ?? 0 }})" 
                                                class="btn btn-sm bg-green-600 hover:bg-green-700 text-white">
                                            Approve
                                        </button>
                                        <button type="button" 
                                                onclick="openRejectionModal({{ $borrowing->id }}, '{{ addslashes($borrowing->book->title) }}')" 
                                                class="btn btn-sm bg-red-600 hover:bg-red-700 text-white">
                                            Reject
                                        </button>
                                    </div>
                                @endif
                            </td>
                        </tr>
                        
                        <!-- Expandable History Row -->
                        @if($borrowing->status === 'pending' && $borrowing->user->borrowingHistory && $borrowing->user->borrowingHistory->count() > 0)
                            <tr id="history-{{ $borrowing->id }}" class="hidden bg-gray-50">
                                <td colspan="5" class="px-6 py-4">
                                    <div class="text-sm font-medium text-gray-700 mb-2">Borrowing History (Last 5):</div>
                                    <div class="overflow-x-auto">
                                        <table class="min-w-full text-xs">
                                            <thead class="bg-gray-100">
                                                <tr>
                                                    <th class="px-3 py-2 text-left font-medium text-gray-600">Book</th>
                                                    <th class="px-3 py-2 text-left font-medium text-gray-600">Borrowed</th>
                                                    <th class="px-3 py-2 text-left font-medium text-gray-600">Due Date</th>
                                                    <th class="px-3 py-2 text-left font-medium text-gray-600">Returned</th>
                                                    <th class="px-3 py-2 text-left font-medium text-gray-600">Status</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($borrowing->user->borrowingHistory as $history)
                                                    @php
                                                        $isLate = $history->return_date && $history->return_date > $history->due_date;
                                                    @endphp
                                                    <tr class="{{ $isLate ? 'bg-red-50' : '' }}">
                                                        <td class="px-3 py-2">{{ $history->book->title }}</td>
                                                        <td class="px-3 py-2">{{ $history->borrow_date?->format('d M Y') }}</td>
                                                        <td class="px-3 py-2">{{ $history->due_date?->format('d M Y') }}</td>
                                                        <td class="px-3 py-2">{{ $history->return_date?->format('d M Y') }}</td>
                                                        <td class="px-3 py-2">
                                                            @if($isLate)
                                                                <span class="text-red-600 font-semibold">LATE</span>
                                                                @if($history->return_date && $history->due_date)
                                                                    <span class="text-red-500">
                                                                        ({{ $history->due_date->diffInDays($history->return_date) }} days)
                                                                    </span>
                                                                @endif
                                                            @else
                                                                <span class="text-green-600">On Time</span>
                                                            @endif
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </td>
                            </tr>
                        @endif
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
                                
                                <!-- Penalty Agreement Warning -->
                                <div class="mt-4 hidden" id="penaltyAgreementWarning">
                                    <div class="bg-red-50 border border-red-200 rounded p-3">
                                        <p class="text-sm font-semibold text-red-800 mb-1">⚠️ Perhatian: Member Pernah Terlambat</p>
                                        <p class="text-xs text-red-600 mb-2">
                                            Member ini pernah terlambat mengembalikan buku sebelumnya. 
                                            Dengan menyetujui peminjaman ini, member akan dikenakan 
                                            <strong>denda Rp 5.000/hari</strong> (bukan Rp 1.000/hari) jika terlambat.
                                        </p>
                                        <p class="text-xs text-red-600">
                                            Member akan diminta menyetujui kebijakan denda baru setelah approval.
                                        </p>
                                    </div>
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
        function toggleHistory(borrowingId) {
            const historyRow = document.getElementById(`history-${borrowingId}`);
            historyRow.classList.toggle('hidden');
        }
        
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

        function openApprovalModal(borrowingId, bookTitle, stock, lateReturnsCount = 0) {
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
            
            // Show penalty warning if member has late returns
            const penaltyWarning = document.getElementById('penaltyAgreementWarning');
            if (lateReturnsCount > 0) {
                penaltyWarning.classList.remove('hidden');
            } else {
                penaltyWarning.classList.add('hidden');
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
