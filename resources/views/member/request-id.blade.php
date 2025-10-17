@extends('layouts.app')

@section('title', 'Request Member ID')

@section('header')
    <div class="flex flex-col">
        <h1 class="text-2xl font-semibold text-gray-900">Request Member ID</h1>
        <p class="mt-1 text-sm text-gray-500">Dapatkan Member ID untuk memulai peminjaman buku</p>
    </div>
@endsection

@section('content')
    <div class="max-w-3xl mx-auto">
        <div class="bg-white rounded-lg shadow-md p-6">
            @if($user->member_id_approved)
                <!-- Already Approved -->
                <div class="bg-green-50 border-l-4 border-green-500 p-4 mb-6">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <svg class="h-5 w-5 text-green-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                            </svg>
                        </div>
                        <div class="ml-3">
                            <p class="text-sm font-medium text-green-800">Member ID Anda telah disetujui!</p>
                            <div class="mt-2">
                                <div class="flex items-center gap-2">
                                    <span class="text-sm text-green-700">Member ID:</span>
                                    <span class="px-3 py-1 text-lg font-mono font-bold bg-green-100 text-green-800 rounded">
                                        {{ $user->member_id }}
                                    </span>
                                </div>
                                <p class="text-sm text-green-700 mt-3">
                                    ✓ Anda sekarang dapat meminjam buku dari perpustakaan
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="flex gap-3">
                    <a href="{{ route('books.index') }}" class="btn btn-primary flex-1">
                        <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                        </svg>
                        Mulai Pinjam Buku
                    </a>
                    <a href="{{ route('dashboard') }}" class="btn btn-secondary flex-1">
                        Kembali ke Dashboard
                    </a>
                </div>
                
            @elseif($user->member_id_requested)
                <!-- Pending Approval -->
                <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4 mb-6">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <svg class="h-5 w-5 text-yellow-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd" />
                            </svg>
                        </div>
                        <div class="ml-3">
                            <p class="text-sm font-medium text-yellow-800">Permintaan Member ID Anda sedang diproses</p>
                            <p class="text-sm text-yellow-700 mt-1">
                                Diajukan pada: <strong>{{ $user->member_id_requested_at->format('d M Y, H:i') }}</strong>
                            </p>
                            <p class="text-sm text-yellow-700 mt-2">
                                Silakan menunggu persetujuan dari admin (biasanya 1-2 hari kerja).
                            </p>
                        </div>
                    </div>
                </div>
                
                <a href="{{ route('dashboard') }}" class="btn btn-secondary w-full">
                    Kembali ke Dashboard
                </a>
                
            @else
                <!-- Request Form -->
                <div class="mb-6">
                    <!-- Alur Peminjaman Info Box -->
                    <div class="bg-blue-50 border-l-4 border-blue-400 p-4 mb-6">
                        <div class="flex">
                            <div class="flex-shrink-0">
                                <svg class="h-5 w-5 text-blue-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                                </svg>
                            </div>
                            <div class="ml-3">
                                <h3 class="text-sm font-medium text-blue-800">Alur Peminjaman Buku:</h3>
                                <div class="mt-2 text-sm text-blue-700">
                                    <ol class="list-decimal list-inside space-y-1">
                                        <li><strong>Request Member ID</strong> → Anda mengajukan permintaan (langkah ini)</li>
                                        <li><strong>Admin Approve</strong> → Admin memberikan Member ID (contoh: MEM000001)</li>
                                        <li><strong>Request Peminjaman</strong> → Anda pilih buku dan request ke pustakawan</li>
                                        <li><strong>Pustakawan Approve</strong> → Pustakawan cek history Anda dan approve</li>
                                        <li><strong>Ambil Buku</strong> → Anda datang ke perpustakaan untuk mengambil buku</li>
                                    </ol>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- User Data -->
                    <div class="border-t pt-4">
                        <h3 class="font-semibold text-gray-800 mb-3">Data Anda:</h3>
                        <div class="grid grid-cols-2 gap-4 text-sm">
                            <div>
                                <span class="text-gray-600">Nama:</span>
                                <p class="font-medium">{{ $user->name }}</p>
                            </div>
                            <div>
                                <span class="text-gray-600">Email:</span>
                                <p class="font-medium">{{ $user->email }}</p>
                            </div>
                            <div>
                                <span class="text-gray-600">No. Telepon:</span>
                                <p class="font-medium">{{ $user->phone_number ?? '-' }}</p>
                            </div>
                            <div>
                                <span class="text-gray-600">Alamat:</span>
                                <p class="font-medium">{{ $user->address ?? '-' }}</p>
                            </div>
                        </div>
                        
                        @if(!$user->phone_number || !$user->address)
                            <div class="mt-3 p-3 bg-yellow-50 border border-yellow-200 rounded">
                                <p class="text-xs text-yellow-700">
                                    💡 <strong>Tips:</strong> Lengkapi data no. telepon dan alamat di 
                                    <a href="{{ route('profile.edit') }}" class="underline">halaman profile</a> 
                                    untuk mempermudah proses peminjaman nantinya.
                                </p>
                            </div>
                        @endif
                    </div>
                </div>

                <form action="{{ route('member.id.store') }}" method="POST">
                    @csrf
                    <div class="flex gap-3">
                        <button type="submit" class="btn btn-primary flex-1">
                            <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            Ajukan Member ID
                        </button>
                        <a href="{{ route('dashboard') }}" class="btn btn-secondary flex-1 text-center">
                            Batal
                        </a>
                    </div>
                </form>
            @endif
        </div>
    </div>
@endsection