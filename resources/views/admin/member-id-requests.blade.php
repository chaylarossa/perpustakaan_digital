@extends('layouts.app')

@section('title', 'Member ID Requests')

@section('header')
    <div class="flex justify-between items-center">
        <div class="flex flex-col">
            <h1 class="text-2xl font-semibold text-gray-900">Permintaan Member ID</h1>
            <p class="mt-1 text-sm text-gray-500">Kelola permintaan Member ID dari pengguna</p>
        </div>
        @if($requests->count() > 0)
        <div class="flex items-center space-x-2 bg-yellow-100 text-yellow-800 px-4 py-2 rounded-lg">
            <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20">
                <path d="M10 2a6 6 0 00-6 6v3.586l-.707.707A1 1 0 004 14h12a1 1 0 00.707-1.707L16 11.586V8a6 6 0 00-6-6zM10 18a3 3 0 01-3-3h6a3 3 0 01-3 3z"/>
            </svg>
            <span class="font-semibold">{{ $requests->count() }} Permintaan Baru</span>
        </div>
        @endif
    </div>
@endsection

@section('content')
    <!-- Info Box - Alur Peminjaman -->
    <div class="bg-blue-50 border-l-4 border-blue-400 p-4 mb-6">
        <div class="flex">
            <div class="flex-shrink-0">
                <svg class="h-5 w-5 text-blue-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                </svg>
            </div>
            <div class="ml-3">
                <p class="text-sm text-blue-700">
                    <strong>LANGKAH 1 - Member ID Approval:</strong> Setelah disetujui, member akan mendapat Member ID (contoh: MEM000001). 
                    Member ID ini WAJIB sebelum bisa request peminjaman buku ke pustakawan.
                </p>
                <p class="text-xs text-blue-600 mt-1">
                    Alur selanjutnya: Member request buku → Pustakawan cek history & approve → Member datang ke perpustakaan untuk mengambil buku
                </p>
            </div>
        </div>
    </div>

    @if($requests->count() > 0)
        <!-- Notification Cards Style -->
        <div class="space-y-4">
            @foreach($requests as $request)
                <div class="bg-white rounded-lg shadow-md hover:shadow-lg transition-shadow duration-200 border-l-4 border-yellow-400">
                    <div class="p-6">
                        <div class="flex items-start justify-between">
                            <!-- Left: User Info -->
                            <div class="flex items-start space-x-4 flex-1">
                                <!-- Avatar -->
                                <div class="flex-shrink-0">
                                    @if($request->profile_picture)
                                        <img class="h-14 w-14 rounded-full border-2 border-yellow-200" 
                                             src="{{ asset('storage/' . $request->profile_picture) }}" 
                                             alt="{{ $request->name }}">
                                    @else
                                        <div class="h-14 w-14 rounded-full bg-gradient-to-br from-blue-500 to-blue-600 flex items-center justify-center text-white font-bold text-xl border-2 border-yellow-200">
                                            {{ substr($request->name, 0, 1) }}
                                        </div>
                                    @endif
                                </div>

                                <!-- User Details -->
                                <div class="flex-1 min-w-0">
                                    <div class="flex items-center space-x-2 mb-2">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                            <svg class="mr-1 h-3 w-3" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"/>
                                            </svg>
                                            Permintaan Member ID
                                        </span>
                                        <span class="text-xs text-gray-500">
                                            {{ $request->member_id_requested_at->diffForHumans() }}
                                        </span>
                                    </div>

                                    <h3 class="text-lg font-semibold text-gray-900 mb-1">
                                        {{ $request->name }}
                                    </h3>

                                    <div class="space-y-1 text-sm text-gray-600">
                                        <div class="flex items-center">
                                            <svg class="h-4 w-4 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                            </svg>
                                            <span>{{ $request->email }}</span>
                                        </div>
                                        
                                        @if($request->phone_number)
                                        <div class="flex items-center">
                                            <svg class="h-4 w-4 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                            </svg>
                                            <span>{{ $request->phone_number }}</span>
                                        </div>
                                        @endif

                                        @if($request->address)
                                        <div class="flex items-start">
                                            <svg class="h-4 w-4 mr-2 mt-0.5 text-gray-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            </svg>
                                            <span class="flex-1">{{ $request->address }}</span>
                                        </div>
                                        @endif
                                    </div>

                                    <div class="mt-3 text-xs text-gray-500 bg-gray-50 rounded px-3 py-2">
                                        📅 Tanggal Request: {{ $request->member_id_requested_at->format('d M Y, H:i') }} WIB
                                    </div>
                                </div>
                            </div>

                            <!-- Right: Action Buttons -->
                            <div class="flex flex-col space-y-2 ml-4">
                                <form action="{{ route('admin.member-id.approve', $request->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" 
                                            class="w-full btn bg-green-600 hover:bg-green-700 text-white shadow-sm hover:shadow-md transition-all duration-200"
                                            onclick="return confirm('Setujui permintaan Member ID dari {{ $request->name }}?')">
                                        <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                        </svg>
                                        Approve
                                    </button>
                                </form>

                                <form action="{{ route('admin.member-id.reject', $request->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" 
                                            class="w-full btn bg-red-600 hover:bg-red-700 text-white shadow-sm hover:shadow-md transition-all duration-200"
                                            onclick="return confirm('Yakin ingin menolak permintaan Member ID dari {{ $request->name }}?\n\nMember akan menerima notifikasi penolakan.')">
                                        <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                        </svg>
                                        Reject
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="bg-white rounded-lg shadow-md p-12 text-center">
            <svg class="mx-auto h-16 w-16 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
            </svg>
            <h3 class="mt-4 text-lg font-medium text-gray-900">Tidak ada permintaan pending</h3>
            <p class="mt-2 text-sm text-gray-500">Semua permintaan Member ID sudah diproses atau belum ada yang mengajukan.</p>
        </div>
    @endif
@endsection