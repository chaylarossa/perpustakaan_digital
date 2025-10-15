@extends('layouts.app')

@section('title', $book->title)

@section('content')
<div class="min-h-screen bg-gradient-to-br from-blue-50 via-indigo-50 to-purple-50 py-12 px-4 sm:px-6 lg:px-8">
    <div class="absolute inset-0 overflow-hidden pointer-events-none">
        <div class="absolute -top-40 -right-40 w-80 h-80 bg-purple-300 rounded-full mix-blend-multiply filter blur-xl opacity-70 animate-blob"></div>
        <div class="absolute -bottom-40 -left-40 w-80 h-80 bg-blue-300 rounded-full mix-blend-multiply filter blur-xl opacity-70 animate-blob animation-delay-2000"></div>
        <div class="absolute top-40 left-40 w-80 h-80 bg-pink-300 rounded-full mix-blend-multiply filter blur-xl opacity-70 animate-blob animation-delay-4000"></div>
    </div>

    <div class="max-w-7xl mx-auto mb-6 relative z-10">
        <div class="flex items-center text-sm text-gray-600">
            <a href="{{ route('books.index') }}" class="hover:text-indigo-600 font-medium transition-colors">Katalog Buku</a>
            <span class="mx-2">/</span>
            <span class="text-indigo-600 font-semibold">{{ Str::limit($book->title, 40) }}</span>
        </div>
    </div>

    @auth
        @if(!auth()->user()->isAdmin() && !auth()->user()->isLibrarian())
            @if(!auth()->user()->member_id_approved || !auth()->user()->member_id)
                <div class="max-w-7xl mx-auto mb-6 relative z-10">
                    <div class="bg-gradient-to-r from-blue-500 to-indigo-600 text-white rounded-2xl shadow-xl p-6 border border-blue-300">
                        <div class="flex items-start">
                            <div class="flex-shrink-0">
                                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                            <div class="ml-4 flex-1">
                                <h3 class="text-lg font-bold mb-2">📋 Member ID Diperlukan</h3>
                                <p class="text-white/90 mb-4">
                                    Untuk dapat meminjam buku, Anda perlu memiliki <strong>Member ID</strong> yang sudah disetujui oleh admin. 
                                    Proses approval biasanya memakan waktu 1-2 hari kerja.
                                </p>
                                <div class="flex flex-wrap gap-3">
                                    <a href="{{ route('member.id.request') }}" class="inline-flex items-center px-5 py-2.5 bg-white text-indigo-700 font-semibold rounded-lg hover:bg-indigo-50 transition shadow-lg">
                                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"></path>
                                        </svg>
                                        Request Member ID Sekarang
                                    </a>
                                    <a href="{{ route('books.index') }}" class="inline-flex items-center px-5 py-2.5 bg-white/10 text-white font-semibold rounded-lg hover:bg-white/20 transition border border-white/30">
                                        Kembali ke Katalog
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        @endif
    @endauth

    <div class="max-w-7xl mx-auto relative z-10">
        <div class="bg-white/80 backdrop-blur-lg rounded-3xl shadow-2xl overflow-hidden border border-white/20">
            <div class="lg:grid lg:grid-cols-5 lg:gap-0">
                <div class="lg:col-span-2 bg-gradient-to-br from-indigo-600 via-purple-600 to-pink-600 p-8 lg:p-12 relative">
                    <div class="absolute top-0 right-0 w-64 h-64 bg-white/10 rounded-full -mr-32 -mt-32"></div>
                    <div class="absolute bottom-0 left-0 w-48 h-48 bg-white/10 rounded-full -ml-24 -mb-24"></div>
                    
                    <div class="relative z-10">
                        <div class="relative group mb-8">
                            <div class="absolute inset-0 bg-gradient-to-r from-pink-500 to-yellow-500 rounded-2xl blur-2xl opacity-30 group-hover:opacity-50 transition-opacity"></div>
                            <div class="relative aspect-[2/3] rounded-2xl overflow-hidden shadow-2xl transform transition-transform duration-500 group-hover:scale-105">
                                @if($book->cover_image)
                                    <img src="{{ asset('storage/' . $book->cover_image) }}" alt="{{ $book->title }}" class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full bg-gradient-to-br from-gray-200 to-gray-300 flex items-center justify-center">
                                        <div class="text-center text-gray-400">
                                            <svg class="w-24 h-24 mx-auto mb-2" fill="currentColor" viewBox="0 0 20 20">
                                                <path d="M9 4.804A7.968 7.968 0 005.5 4c-1.255 0-2.443.29-3.5.804v10A7.969 7.969 0 015.5 14c1.669 0 3.218.51 4.5 1.385A7.962 7.962 0 0114.5 14c1.255 0 2.443.29 3.5.804v-10A7.968 7.968 0 0014.5 4c-1.255 0-2.443.29-3.5.804V12a1 1 0 11-2 0V4.804z" />
                                            </svg>
                                            <p class="text-sm">No Cover</p>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                        
                        <div class="flex flex-wrap gap-3 mb-8">
                            <a href="{{ route('books.index', ['category' => $book->category->id]) }}" class="inline-flex items-center px-4 py-2 rounded-full text-sm font-semibold bg-white/90 backdrop-blur text-indigo-700 hover:bg-white transition-all transform hover:scale-105 shadow-lg">
                                {{ $book->category->name }}
                            </a>
                            
                            @auth
                                @if($availableCopies > 0)
                                    <span class="inline-flex items-center px-4 py-2 rounded-full text-sm font-semibold bg-green-500 text-white shadow-lg">
                                        @if(auth()->user()->isAdmin() || auth()->user()->isLibrarian())
                                            {{ $availableCopies }} dari {{ $book->stock }} Tersedia
                                        @else
                                            Tersedia
                                        @endif
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-4 py-2 rounded-full text-sm font-semibold bg-red-500 text-white shadow-lg">
                                        Tidak Tersedia
                                    </span>
                                @endif
                            @endauth
                        </div>
                        
                        @auth
                            @if(auth()->user()->isAdmin() || auth()->user()->isLibrarian())
                                <div class="bg-white/10 backdrop-blur border border-white/20 rounded-2xl p-6">
                                    <p class="text-white/90 font-medium mb-2">Akses Staff</p>
                                    <p class="text-white/70 text-sm mb-4">Hanya member yang dapat meminjam buku.</p>
                                    <a href="{{ route('admin.books.edit', $book->id) }}" class="w-full inline-flex items-center justify-center px-6 py-3 bg-white text-indigo-700 rounded-xl shadow-lg hover:shadow-xl font-semibold transition-all transform hover:scale-105">
                                        Edit Buku
                                    </a>
                                </div>
                            @else
                                @php
                                    $hasUnreturnedBooks = auth()->user()->borrowings()->whereIn('status', ['borrowed', 'overdue'])->whereNull('return_date')->exists();
                                @endphp
                                
                                @if($hasUnreturnedBooks)
                                    <div class="bg-yellow-500/20 backdrop-blur border border-yellow-300/30 rounded-2xl p-6 mb-4">
                                        <p class="text-white font-semibold mb-2">Tidak Dapat Meminjam</p>
                                        <p class="text-white/90 text-sm mb-4">Anda memiliki buku yang belum dikembalikan.</p>
                                        <a href="{{ route('user.borrowings') }}" class="inline-flex items-center text-white font-medium text-sm hover:underline">
                                            Lihat Peminjaman Saya
                                        </a>
                                    </div>
                                    <button disabled class="w-full bg-white/20 text-white/50 px-6 py-3 rounded-xl cursor-not-allowed font-semibold">
                                        Kembalikan Buku Dulu
                                    </button>
                                @elseif($isBeingBorrowed)
                                    <form action="{{ route('borrowings.return', $book->borrowings()->where('user_id', auth()->id())->whereNull('return_date')->first()->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="w-full inline-flex items-center justify-center px-6 py-3 bg-gradient-to-r from-orange-500 to-orange-600 text-white rounded-xl shadow-lg hover:shadow-xl font-semibold transition-all transform hover:scale-105">
                                            Kembalikan Buku Ini
                                        </button>
                                    </form>
                                @elseif($book->stock > 0)
                                    <a href="{{ route('books.borrow', $book->id) }}" class="w-full inline-flex items-center justify-center px-6 py-3 bg-white text-indigo-700 rounded-xl shadow-lg hover:shadow-xl font-semibold transition-all transform hover:scale-105">
                                        Pinjam Buku
                                    </a>
                                @else
                                    <button disabled class="w-full bg-white/20 text-white/50 px-6 py-3 rounded-xl cursor-not-allowed font-semibold">
                                        Buku Tidak Tersedia
                                    </button>
                                @endif
                            @endif
                        @else
                            <a href="{{ route('login') }}" class="w-full inline-flex items-center justify-center px-6 py-3 bg-white text-indigo-700 rounded-xl shadow-lg hover:shadow-xl font-semibold transition-all transform hover:scale-105">
                                Login untuk Meminjam
                            </a>
                        @endauth
                    </div>
                </div>
                
                <div class="lg:col-span-3 p-8 lg:p-12">
                    <div class="mb-8 pb-8 border-b-2 border-gray-100">
                        <h1 class="text-4xl lg:text-5xl font-extrabold bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-600 bg-clip-text text-transparent mb-4 leading-tight">
                            {{ $book->title }}
                        </h1>
                        <p class="text-xl text-gray-600">
                            oleh <span class="font-bold text-gray-900">{{ $book->author }}</span>
                        </p>
                    </div>
                    
                    @if($book->description)
                        <div class="mb-8 pb-8 border-b-2 border-gray-100">
                            <h2 class="text-2xl font-bold text-gray-900 mb-4">Tentang Buku Ini</h2>
                            <p class="text-gray-700 leading-relaxed text-lg">{{ $book->description }}</p>
                        </div>
                    @endif
                    
                    <div class="mb-8">
                        <h2 class="text-2xl font-bold text-gray-900 mb-6">Informasi Buku</h2>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="group">
                                <div class="bg-gradient-to-br from-blue-50 to-indigo-50 rounded-2xl p-6 h-full border-2 border-blue-100 hover:border-blue-300 transition-all transform hover:scale-105">
                                    <p class="text-sm font-semibold text-blue-600 mb-2 uppercase tracking-wide">ISBN</p>
                                    <p class="text-xl font-bold text-gray-900">{{ $book->isbn }}</p>
                                </div>
                            </div>
                            
                            <div class="group">
                                <div class="bg-gradient-to-br from-purple-50 to-pink-50 rounded-2xl p-6 h-full border-2 border-purple-100 hover:border-purple-300 transition-all transform hover:scale-105">
                                    <p class="text-sm font-semibold text-purple-600 mb-2 uppercase tracking-wide">Publisher</p>
                                    <p class="text-xl font-bold text-gray-900">{{ $book->publisher ?? 'Tidak disebutkan' }}</p>
                                </div>
                            </div>
                            
                            <div class="group">
                                <div class="bg-gradient-to-br from-green-50 to-emerald-50 rounded-2xl p-6 h-full border-2 border-green-100 hover:border-green-300 transition-all transform hover:scale-105">
                                    <p class="text-sm font-semibold text-green-600 mb-2 uppercase tracking-wide">Tahun Terbit</p>
                                    <p class="text-xl font-bold text-gray-900">{{ $book->publication_year }}</p>
                                </div>
                            </div>
                            
                            <div class="group">
                                <div class="bg-gradient-to-br from-yellow-50 to-orange-50 rounded-2xl p-6 h-full border-2 border-yellow-100 hover:border-yellow-300 transition-all transform hover:scale-105">
                                    <p class="text-sm font-semibold text-orange-600 mb-2 uppercase tracking-wide">Bahasa</p>
                                    <p class="text-xl font-bold text-gray-900">{{ $book->language ?? 'Tidak disebutkan' }}</p>
                                </div>
                            </div>
                            
                            <div class="group">
                                <div class="bg-gradient-to-br from-pink-50 to-rose-50 rounded-2xl p-6 h-full border-2 border-pink-100 hover:border-pink-300 transition-all transform hover:scale-105">
                                    <p class="text-sm font-semibold text-pink-600 mb-2 uppercase tracking-wide">Halaman</p>
                                    <p class="text-xl font-bold text-gray-900">{{ $book->pages ? number_format($book->pages) . ' halaman' : 'Tidak disebutkan' }}</p>
                                </div>
                            </div>
                            
                            @auth
                                @if(auth()->user()->isAdmin() || auth()->user()->isLibrarian())
                                    <div class="group">
                                        <div class="bg-gradient-to-br from-indigo-50 to-blue-50 rounded-2xl p-6 h-full border-2 border-indigo-100 hover:border-indigo-300 transition-all transform hover:scale-105">
                                            <p class="text-sm font-semibold text-indigo-600 mb-2 uppercase tracking-wide">Stok</p>
                                            <p class="text-xl font-bold text-gray-900">{{ $availableCopies }} tersedia / {{ $book->stock }} total</p>
                                        </div>
                                    </div>
                                @endif
                            @endauth
                        </div>
                    </div>
                    
                    @auth
                        @if(auth()->user()->is_admin)
                            <div class="pt-8 border-t-2 border-gray-100">
                                <h3 class="text-lg font-bold text-gray-900 mb-4">Aksi Admin</h3>
                                <form action="{{ route('admin.books.destroy', $book->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus buku ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-red-600 to-red-700 text-white rounded-xl hover:from-red-700 hover:to-red-800 transition-all shadow-lg hover:shadow-xl transform hover:scale-105 font-semibold">
                                        Hapus Buku
                                    </button>
                                </form>
                            </div>
                        @endif
                    @endauth
                </div>
            </div>
        </div>
    </div>
</div>

<style>
@keyframes blob {
    0% { transform: translate(0px, 0px) scale(1); }
    33% { transform: translate(30px, -50px) scale(1.1); }
    66% { transform: translate(-20px, 20px) scale(0.9); }
    100% { transform: translate(0px, 0px) scale(1); }
}
.animate-blob {
    animation: blob 7s infinite;
}
.animation-delay-2000 {
    animation-delay: 2s;
}
.animation-delay-4000 {
    animation-delay: 4s;
}
</style>
@endsection
