@extends('layouts.app')

@section('title', 'Request Book Borrowing')

@section('header')
    <div class="flex flex-col">
        <h1 class="text-2xl font-semibold text-gray-900">Request Book Borrowing</h1>
        <div class="flex items-center mt-1 text-sm text-gray-500">
            <a href="{{ route('books.index') }}" class="hover:text-primary-600">Book Catalog</a>
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mx-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
            </svg>
            <a href="{{ route('books.show', $book->id) }}" class="hover:text-primary-600">{{ $book->title }}</a>
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mx-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
            </svg>
            <span>Borrow Request</span>
        </div>
    </div>
@endsection

@section('content')
    <!-- Member Status Notification -->
    @if(auth()->user()->isMember())
        <div class="bg-green-50 border border-green-200 rounded-lg p-4 mb-6">
            <div class="flex">
                <div class="flex-shrink-0">
                    <svg class="h-5 w-5 text-green-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                    </svg>
                </div>
                <div class="ml-3">
                    <h3 class="text-sm font-medium text-green-800">
                        You are an Approved Member
                    </h3>
                    <div class="mt-2 text-sm text-green-700">
                        <p>Your Member ID: <span class="font-mono font-bold">{{ auth()->user()->member_id }}</span></p>
                        <p class="mt-1">You can now submit book borrowing requests. Please fill out the form below.</p>
                    </div>
                </div>
            </div>
        </div>
    @else
        <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6">
            <div class="flex">
                <div class="flex-shrink-0">
                    <svg class="h-5 w-5 text-blue-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                    </svg>
                </div>
                <div class="ml-3">
                    <h3 class="text-sm font-medium text-blue-800">
                        Becoming a Member
                    </h3>
                    <div class="mt-2 text-sm text-blue-700">
                        <p>By submitting this borrowing request, you will automatically become a library member and receive a Member ID.</p>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <div class="bg-white rounded-lg shadow overflow-hidden">
        <!-- Book Information -->
        <div class="bg-gradient-to-r from-primary-600 to-primary-700 px-6 py-4">
            <h2 class="text-lg font-semibold text-white">Book Information</h2>
        </div>
        
        <div class="p-6 border-b border-gray-200">
            <div class="flex gap-4">
                <div class="flex-shrink-0">
                    @if($book->cover_image)
                        <img src="{{ asset('storage/' . $book->cover_image) }}" alt="{{ $book->title }}" class="w-24 h-32 object-cover rounded-md shadow">
                    @else
                        <div class="w-24 h-32 bg-gray-200 rounded-md shadow flex items-center justify-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-gray-400" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4zm2 6a1 1 0 011-1h6a1 1 0 110 2H7a1 1 0 01-1-1zm1 3a1 1 0 100 2h6a1 1 0 100-2H7z" clip-rule="evenodd" />
                            </svg>
                        </div>
                    @endif
                </div>
                <div class="flex-1">
                    <h3 class="text-xl font-bold text-gray-900">{{ $book->title }}</h3>
                    <p class="text-sm text-gray-600 mt-1">by {{ $book->author }}</p>
                    <div class="mt-3 grid grid-cols-2 gap-2 text-sm">
                        <div>
                            <span class="text-gray-500">ISBN:</span>
                            <span class="font-medium text-gray-900">{{ $book->isbn }}</span>
                        </div>
                        <div>
                            <span class="text-gray-500">Publisher:</span>
                            <span class="font-medium text-gray-900">{{ $book->publisher }}</span>
                        </div>
                        <div>
                            <span class="text-gray-500">Category:</span>
                            <span class="font-medium text-gray-900">{{ $book->category->name }}</span>
                        </div>
                        <div>
                            <span class="text-gray-500">Year:</span>
                            <span class="font-medium text-gray-900">{{ $book->publication_year }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Borrowing Form -->
        <form action="{{ route('books.borrow.submit', $book->id) }}" method="POST" id="borrowingForm">
            @csrf
            
            <div class="p-6 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Borrowing Details</h3>
                
                <div class="space-y-4">
                    <!-- Borrowing Schedule -->
                    <div class="bg-gradient-to-r from-primary-50 to-blue-50 border border-primary-200 rounded-lg p-4">
                        <h4 class="text-sm font-semibold text-gray-900 mb-3 flex items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2 text-primary-600" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd" />
                            </svg>
                            Jadwal Peminjaman
                        </h4>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <!-- Start Date -->
                            <div>
                                <label for="borrow_date" class="block text-sm font-medium text-gray-700 mb-1">
                                    Tanggal Mulai Pinjam <span class="text-red-500">*</span>
                                </label>
                                <input type="date" name="borrow_date" id="borrow_date" 
                                       value="{{ old('borrow_date', date('Y-m-d')) }}"
                                       min="{{ date('Y-m-d') }}"
                                       max="{{ date('Y-m-d', strtotime('+30 days')) }}"
                                       class="form-input mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500" 
                                       required
                                       onchange="updateDueDate()">
                                <p class="mt-1 text-xs text-gray-500">Pilih tanggal Anda ingin mulai meminjam</p>
                                @error('borrow_date')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                            
                            <!-- Due Date -->
                            <div>
                                <label for="due_date" class="block text-sm font-medium text-gray-700 mb-1">
                                    Tanggal Harus Kembali <span class="text-red-500">*</span>
                                </label>
                                <input type="date" name="due_date" id="due_date" 
                                       value="{{ old('due_date', date('Y-m-d', strtotime('+14 days'))) }}"
                                       min="{{ date('Y-m-d', strtotime('+1 day')) }}"
                                       max="{{ date('Y-m-d', strtotime('+60 days')) }}"
                                       class="form-input mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500" 
                                       required>
                                <p class="mt-1 text-xs text-gray-500">Maksimal 60 hari dari tanggal mulai</p>
                                @error('due_date')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                        
                        <!-- Duration Info -->
                        <div id="durationInfo" class="mt-3 p-3 bg-white rounded-lg border border-gray-200">
                            <p class="text-sm text-gray-700">
                                <span class="font-semibold">Durasi Peminjaman:</span> 
                                <span id="durationDays" class="text-primary-600 font-bold">14</span> hari
                            </p>
                        </div>
                    </div>
                    
                    <div>
                        <label for="notes" class="form-label">Notes (Optional)</label>
                        <textarea name="notes" id="notes" rows="3" class="form-input mt-1 block w-full" placeholder="Any special requests or notes for the librarian...">{{ old('notes') }}</textarea>
                        @error('notes')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                        <p class="text-sm text-blue-800">
                            <strong>💡 Info:</strong> Anda dapat memilih tanggal mulai dan tanggal pengembalian sesuai kebutuhan Anda. Durasi peminjaman maksimal 60 hari.
                        </p>
                        <p class="text-sm text-blue-800 mt-1">
                            <strong>Your Member ID:</strong> <span class="font-mono">{{ auth()->user()->member_id ?? 'Will be assigned' }}</span>
                        </p>
                    </div>
                </div>
            </div>

            <!-- Terms and Conditions -->
            <div class="p-6 bg-gray-50">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Syarat dan Ketentuan Peminjaman Buku</h3>
                
                <div class="bg-white border border-gray-200 rounded-lg p-4 mb-4 max-h-64 overflow-y-auto">
                    <ol class="list-decimal list-inside space-y-3 text-sm text-gray-700">
                        <li><strong>Masa Peminjaman:</strong> Buku dapat dipinjam selama 14 hari sejak tanggal persetujuan pustakawan.</li>
                        <li><strong>Perpanjangan:</strong> Peminjaman dapat diperpanjang maksimal 1 kali untuk periode 7 hari tambahan, dengan syarat tidak ada anggota lain yang memesan buku tersebut.</li>
                        <li><strong>Keterlambatan:</strong> Denda keterlambatan sebesar Rp 1.000 per hari akan dikenakan untuk setiap hari keterlambatan pengembalian buku.</li>
                        <li><strong>Kerusakan Buku:</strong> Peminjam bertanggung jawab penuh atas kondisi buku yang dipinjam. Kerusakan atau kehilangan buku akan dikenakan denda sesuai harga buku atau penggantian dengan buku yang sama.</li>
                        <li><strong>Peminjaman Ganda:</strong> Setiap anggota maksimal dapat meminjam 3 buku dalam waktu bersamaan.</li>
                        <li><strong>Verifikasi Member ID:</strong> Anggota wajib menunjukkan Member ID kepada pustakawan saat pengambilan dan pengembalian buku.</li>
                        <li><strong>Pemblokiran Akun:</strong> Keterlambatan lebih dari 30 hari atau kerusakan buku yang tidak diselesaikan akan mengakibatkan pemblokiran akun peminjaman.</li>
                        <li><strong>Kebersihan:</strong> Buku harus dijaga kebersihannya dan tidak boleh dicoret, dilipat, atau dirusak dengan cara apapun.</li>
                        <li><strong>Ketersediaan Buku:</strong> Pustakawan akan mengecek ketersediaan buku sebelum menyetujui permintaan peminjaman. Jika buku tidak tersedia, pustakawan akan memberikan catatan dan saran buku alternatif.</li>
                        <li><strong>Persetujuan Peminjaman:</strong> Semua permintaan peminjaman harus disetujui oleh pustakawan terlebih dahulu sebelum buku dapat diambil.</li>
                    </ol>
                </div>

                <!-- Agreement Checkbox -->
                <div class="flex items-start">
                    <div class="flex items-center h-5">
                        <input id="agree_terms" name="agree_terms" type="checkbox" value="1" required 
                               class="focus:ring-primary-500 h-4 w-4 text-primary-600 border-gray-300 rounded">
                    </div>
                    <div class="ml-3 text-sm">
                        <label for="agree_terms" class="font-medium text-gray-700">
                            Saya telah membaca dan menyetujui syarat dan ketentuan peminjaman buku di atas <span class="text-red-600">*</span>
                        </label>
                        <p class="text-gray-500 mt-1">Dengan mencentang kotak ini, saya menyatakan bahwa saya akan mematuhi semua peraturan yang berlaku.</p>
                    </div>
                </div>
                
                @error('agree_terms')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Action Buttons -->
            <div class="px-6 py-4 bg-gray-50 border-t border-gray-200 flex justify-end gap-3">
                <a href="{{ route('books.show', $book->id) }}" class="btn btn-secondary">
                    Cancel
                </a>
                <button type="submit" class="btn btn-primary" id="submitBtn" disabled>
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2 inline-block" viewBox="0 0 20 20" fill="currentColor">
                        <path d="M8 9a3 3 0 100-6 3 3 0 000 6zM8 11a6 6 0 016 6H2a6 6 0 016-6z" />
                    </svg>
                    Submit Borrowing Request
                </button>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Enable submit button only when checkbox is checked
        const agreeCheckbox = document.getElementById('agree_terms');
        const submitBtn = document.getElementById('submitBtn');
        const borrowingForm = document.getElementById('borrowingForm');
        const borrowDateInput = document.getElementById('borrow_date');
        const dueDateInput = document.getElementById('due_date');
        
        if (agreeCheckbox && submitBtn) {
            agreeCheckbox.addEventListener('change', function() {
                submitBtn.disabled = !this.checked;
            });
        }
        
        // Calculate and display duration
        function calculateDuration() {
            if (borrowDateInput && dueDateInput) {
                const borrowDate = new Date(borrowDateInput.value);
                const dueDate = new Date(dueDateInput.value);
                
                if (borrowDate && dueDate && dueDate > borrowDate) {
                    const diffTime = Math.abs(dueDate - borrowDate);
                    const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
                    
                    document.getElementById('durationDays').textContent = diffDays;
                    
                    // Warning if duration is too long
                    const durationInfo = document.getElementById('durationInfo');
                    if (diffDays > 30) {
                        durationInfo.classList.add('border-yellow-300', 'bg-yellow-50');
                        durationInfo.classList.remove('border-gray-200', 'bg-white');
                        durationInfo.innerHTML = `
                            <p class="text-sm text-yellow-800">
                                <span class="font-semibold">⚠️ Durasi Peminjaman:</span> 
                                <span class="text-yellow-900 font-bold">${diffDays}</span> hari
                                <br><span class="text-xs">Durasi cukup panjang. Pastikan Anda dapat mengembalikan tepat waktu untuk menghindari denda.</span>
                            </p>
                        `;
                    } else {
                        durationInfo.classList.remove('border-yellow-300', 'bg-yellow-50');
                        durationInfo.classList.add('border-gray-200', 'bg-white');
                        durationInfo.innerHTML = `
                            <p class="text-sm text-gray-700">
                                <span class="font-semibold">Durasi Peminjaman:</span> 
                                <span id="durationDays" class="text-primary-600 font-bold">${diffDays}</span> hari
                            </p>
                        `;
                    }
                }
            }
        }
        
        // Update due date min value when borrow date changes
        window.updateDueDate = function() {
            if (borrowDateInput && dueDateInput) {
                const borrowDate = new Date(borrowDateInput.value);
                const nextDay = new Date(borrowDate);
                nextDay.setDate(nextDay.getDate() + 1);
                
                const maxDate = new Date(borrowDate);
                maxDate.setDate(maxDate.getDate() + 60);
                
                // Update min and max for due date
                dueDateInput.min = nextDay.toISOString().split('T')[0];
                dueDateInput.max = maxDate.toISOString().split('T')[0];
                
                // If current due date is before new min, update it
                const currentDueDate = new Date(dueDateInput.value);
                if (currentDueDate < nextDay) {
                    const suggestedDueDate = new Date(borrowDate);
                    suggestedDueDate.setDate(suggestedDueDate.getDate() + 14);
                    dueDateInput.value = suggestedDueDate.toISOString().split('T')[0];
                }
                
                calculateDuration();
            }
        };
        
        // Listen to date changes
        if (borrowDateInput) {
            borrowDateInput.addEventListener('change', updateDueDate);
        }
        
        if (dueDateInput) {
            dueDateInput.addEventListener('change', calculateDuration);
        }
        
        // Initial calculation
        calculateDuration();
        
        // Form submission confirmation
        if (borrowingForm) {
            borrowingForm.addEventListener('submit', function(e) {
                if (!agreeCheckbox.checked) {
                    e.preventDefault();
                    alert('Anda harus menyetujui syarat dan ketentuan terlebih dahulu.');
                    return false;
                }
                
                // Validate dates
                const borrowDate = new Date(borrowDateInput.value);
                const dueDate = new Date(dueDateInput.value);
                const today = new Date();
                today.setHours(0, 0, 0, 0);
                
                if (borrowDate < today) {
                    e.preventDefault();
                    alert('Tanggal mulai pinjam tidak boleh kurang dari hari ini.');
                    return false;
                }
                
                if (dueDate <= borrowDate) {
                    e.preventDefault();
                    alert('Tanggal pengembalian harus setelah tanggal mulai pinjam.');
                    return false;
                }
                
                const diffTime = Math.abs(dueDate - borrowDate);
                const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
                
                if (diffDays > 60) {
                    e.preventDefault();
                    alert('Durasi peminjaman maksimal 60 hari.');
                    return false;
                }
                
                const confirmMessage = `Apakah Anda yakin ingin mengajukan permintaan peminjaman buku ini?\n\nTanggal Pinjam: ${borrowDateInput.value}\nTanggal Kembali: ${dueDateInput.value}\nDurasi: ${diffDays} hari`;
                
                if (!confirm(confirmMessage)) {
                    e.preventDefault();
                    return false;
                }
            });
        }
    });
</script>
@endpush
