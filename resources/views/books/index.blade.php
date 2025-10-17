@extends('layouts.app')

@section('title', 'Book Catalog')

@section('header')
    <div class="flex justify-between items-center">
        <h1 class="text-2xl font-semibold text-gray-900">Book Catalog</h1>
        @auth
            @if(auth()->user()->isAdmin() || auth()->user()->isLibrarian())
                <a href="{{ route('admin.books.create') }}" class="btn btn-primary flex items-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-1" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M10 5a1 1 0 011 1v3h3a1 1 0 110 2h-3v3a1 1 0 11-2 0v-3H6a1 1 0 110-2h3V6a1 1 0 011-1z" clip-rule="evenodd" />
                    </svg>
                    Add New Book
                </a>
            @endif
        @endauth
    </div>
@endsection

@push('styles')
<style>
    /* Improved Book Recommendation Section */
    .book-recommendation-section {
        background: linear-gradient(135deg, #fdf4ff 0%, #fae8ff 20%, #f3e8ff 40%, #e9d5ff 60%, #ddd6fe 80%, #e0e7ff 100%);
        position: relative;
        overflow: hidden;
    }
    
    .book-recommendation-section::before {
        content: '';
        position: absolute;
        top: -30%;
        right: -10%;
        width: 400px;
        height: 400px;
        background: radial-gradient(circle, rgba(168, 85, 247, 0.1) 0%, transparent 70%);
        animation: float 12s ease-in-out infinite;
        border-radius: 50%;
    }
    
    .book-recommendation-section::after {
        content: '';
        position: absolute;
        bottom: -20%;
        left: -10%;
        width: 350px;
        height: 350px;
        background: radial-gradient(circle, rgba(139, 92, 246, 0.08) 0%, transparent 70%);
        animation: float 15s ease-in-out infinite reverse;
        border-radius: 50%;
    }
    
    @keyframes float {
        0%, 100% { 
            transform: translateY(0) translateX(0) scale(1);
        }
        50% { 
            transform: translateY(-30px) translateX(30px) scale(1.1);
        }
    }
    
    /* Smooth scrolling for recommendation cards */
    .recommendation-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
        gap: 1.5rem;
        align-items: stretch;
    }
    
    .recommendation-grid > * {
        display: flex;
        flex-direction: column;
        height: 100%;
    }
    
    @media (max-width: 640px) {
        .recommendation-grid {
            grid-template-columns: repeat(2, 1fr);
            gap: 1rem;
        }
    }
    
    @media (min-width: 641px) and (max-width: 1023px) {
        .recommendation-grid {
            grid-template-columns: repeat(3, 1fr);
            gap: 1.25rem;
        }
    }
    
    @media (min-width: 1024px) {
        .recommendation-grid {
            grid-template-columns: repeat(4, 1fr);
        }
    }
    
    /* Enhanced book card hover effects */
    .book-card-hover {
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        transform-origin: center;
    }
    
    .book-card-hover:hover {
        transform: translateY(-12px) scale(1.03);
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2);
    }
    
    .book-card-inner {
        transition: all 0.3s ease;
    }
    
    .book-card-hover:hover .book-card-inner {
        box-shadow: 0 8px 20px rgba(168, 85, 247, 0.3);
    }
    
    /* Improved search section */
    .search-section {
        background: linear-gradient(to right, #ffffff 0%, #f8fafc 100%);
        border: 1px solid #e5e7eb;
    }
    
    .search-input-wrapper {
        position: relative;
        transition: all 0.3s ease;
    }
    
    .search-input-wrapper:focus-within {
        transform: scale(1.01);
    }
    
    /* Book catalog card improvements */
    .catalog-book-card {
        background: white;
        border-radius: 1rem;
        box-shadow: 0 4px 16px rgba(0, 0, 0, 0.08);
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        overflow: hidden;
    }
    
    .catalog-book-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 12px 32px rgba(0, 0, 0, 0.12);
    }
    
    .catalog-book-card:hover .book-cover-wrapper {
        transform: scale(1.05);
    }
    
    .book-cover-wrapper {
        transition: transform 0.4s ease;
        overflow: hidden;
    }
    
    /* Badge improvements */
    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.375rem;
        padding: 0.375rem 0.75rem;
        border-radius: 9999px;
        font-size: 0.75rem;
        font-weight: 600;
        transition: all 0.2s ease;
    }
    
    .status-badge-available {
        background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%);
        color: #065f46;
    }
    
    .status-badge-borrowed {
        background: linear-gradient(135deg, #fee2e2 0%, #fecaca 100%);
        color: #991b1b;
    }
    
    /* Animated gradient text */
    .gradient-text {
        background: linear-gradient(135deg, #7c3aed 0%, #a855f7 50%, #ec4899 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        font-weight: 800;
        letter-spacing: -0.02em;
    }
    
    /* Scroll fade effect */
    .scroll-fade {
        mask-image: linear-gradient(to right, transparent, black 2%, black 98%, transparent);
        -webkit-mask-image: linear-gradient(to right, transparent, black 2%, black 98%, transparent);
    }
</style>
@endpush

@section('content')
    <!-- Enhanced Search Section -->
    <div class="search-section rounded-2xl shadow-lg p-5 mb-8 max-w-3xl">
        <form action="{{ route('books.index') }}" method="GET" class="flex items-center gap-3">
            <div class="flex-1 search-input-wrapper">
                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-indigo-400" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd" />
                    </svg>
                </div>
                <input type="text" name="search" id="search" value="{{ request('search') }}" 
                    class="form-input pl-12 pr-4 block w-full rounded-xl border-gray-200 focus:ring-2 focus:ring-indigo-500 focus:border-transparent py-3 transition-all duration-300" 
                    placeholder="Search by title, author or ISBN">
            </div>
            <button type="submit" class="btn btn-primary px-8 py-3 rounded-xl shadow-md hover:shadow-lg transition-all duration-300">
                Search
            </button>
        </form>
    </div>

    <!-- Redesigned Book Recommendation Section -->
    <div class="book-recommendation-section rounded-3xl shadow-xl p-8 mb-10 relative border border-purple-200">
        <div class="relative z-10">
            <!-- Header -->
            <div class="flex items-center mb-8">
                <h2 class="text-3xl font-bold flex items-center gap-3">
                    <div class="bg-gradient-to-br from-purple-500 to-pink-600 rounded-2xl p-3 shadow-lg">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7 text-white" viewBox="0 0 20 20" fill="currentColor">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                        </svg>
                    </div>
                    <span class="gradient-text">Recommended for You</span>
                </h2>
            </div>
            
            <!-- Books Grid -->
            <div class="recommendation-grid">
                @foreach($recommendedBooks as $book)
                <div class="book-card-hover">
                    <a href="{{ route('books.show', $book->id) }}" class="block h-full">
                        <div class="book-card-inner bg-white rounded-2xl overflow-hidden shadow-lg border border-gray-100 h-full flex flex-col">
                            <!-- Book Cover -->
                            <div class="aspect-[3/4] bg-gradient-to-br from-gray-50 to-gray-100 flex items-center justify-center overflow-hidden">
                                @if($book->cover_image)
                                    <img src="{{ asset('storage/' . $book->cover_image) }}" 
                                         alt="{{ $book->title }}" 
                                         class="object-cover w-full h-full">
                                @else
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 text-gray-300" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4zm2 6a1 1 0 011-1h6a1 1 0 110 2H7a1 1 0 01-1-1zm1 3a1 1 0 100 2h6a1 1 0 100-2H7z" clip-rule="evenodd" />
                                    </svg>
                                @endif
                            </div>
                            <!-- Book Info -->
                            <div class="p-4 flex-1 flex flex-col">
                                <h3 class="font-bold text-gray-900 text-sm leading-tight line-clamp-2 mb-1.5 hover:text-purple-600 transition-colors flex-1 min-h-[2.5rem]">
                                    {{ $book->title }}
                                </h3>
                                <p class="text-xs text-gray-600 truncate mb-3">{{ $book->author }}</p>
                                <div class="mt-auto">
                                    <span class="inline-block px-2.5 py-1 rounded-lg text-xs font-semibold bg-gradient-to-r from-purple-50 to-pink-50 text-purple-700 border border-purple-200">
                                        {{ $book->category->name ?? 'Uncategorized' }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Results Count -->
    <div class="mb-6 flex items-center justify-between">
        <div class="text-gray-600 font-medium">
            Found <span class="text-indigo-600 font-bold">{{ $books->total() }}</span> {{ Str::plural('book', $books->total()) }}
            @if(request('search'))
                <span class="text-gray-500">matching "<span class="text-gray-800 font-semibold">{{ request('search') }}</span>"</span>
            @endif
        </div>
    </div>

    <!-- Books Grid -->
    @if($books->isEmpty())
        <div class="bg-gradient-to-br from-yellow-50 to-orange-50 border-2 border-yellow-200 text-yellow-800 p-12 rounded-2xl text-center">
            <div class="bg-yellow-100 rounded-full w-20 h-20 flex items-center justify-center mx-auto mb-4">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-yellow-500" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                </svg>
            </div>
            <h3 class="text-xl font-bold mb-2">No Books Found</h3>
            <p class="text-gray-600">Try adjusting your search or filter criteria to find what you're looking for.</p>
        </div>
    @else
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-6">
            @foreach($books as $book)
                <div class="catalog-book-card">
                    <a href="{{ route('books.show', $book->id) }}" class="block">
                        <div class="book-cover-wrapper aspect-[3/4] w-full bg-gradient-to-br from-gray-50 to-gray-100 flex items-center justify-center">
                            @if($book->cover_image)
                                <img src="{{ asset('storage/' . $book->cover_image) }}" 
                                     alt="{{ $book->title }}" 
                                     class="object-cover w-full h-full">
                            @else
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-20 w-20 text-gray-300" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4zm2 6a1 1 0 011-1h6a1 1 0 110 2H7a1 1 0 01-1-1zm1 3a1 1 0 100 2h6a1 1 0 100-2H7z" clip-rule="evenodd" />
                                </svg>
                            @endif
                        </div>
                    </a>
                    
                    <div class="p-4">
                        <a href="{{ route('books.show', $book->id) }}">
                            <h3 class="text-sm font-bold text-gray-900 hover:text-indigo-600 line-clamp-2 mb-2 leading-tight transition-colors">
                                {{ $book->title }}
                            </h3>
                        </a>
                        <p class="text-xs text-gray-600 mb-3 truncate">{{ $book->author }}</p>
                        
                        <div class="space-y-2">
                            <span class="inline-block px-2.5 py-1 rounded-lg text-xs font-semibold bg-indigo-50 text-indigo-700">
                                {{ $book->category->name ?? 'Uncategorized' }}
                            </span>
                            
                            <div class="flex items-center justify-center">
                                @if($book->availableCopies > 0)
                                    <span class="status-badge status-badge-available">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="currentColor">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                        </svg>
                                        Available
                                    </span>
                                @else
                                    <span class="status-badge status-badge-borrowed">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="currentColor">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                                        </svg>
                                        Borrowed
                                    </span>
                                @endif
                            </div>
                        </div>
                        
                        <a href="{{ route('books.show', $book->id) }}" 
                           class="mt-4 block w-full text-center px-4 py-2 rounded-lg bg-indigo-600 text-white text-xs font-semibold shadow-md hover:bg-indigo-700 hover:shadow-lg transition-all duration-300">
                            View Details
                        </a>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="mt-12 flex justify-center">
            {{ $books->links() }}
        </div>
    @endif
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Smooth scroll reveal animation for book cards
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };
        
        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry, index) => {
                if (entry.isIntersecting) {
                    setTimeout(() => {
                        entry.target.style.opacity = '1';
                        entry.target.style.transform = 'translateY(0)';
                    }, index * 50);
                    observer.unobserve(entry.target);
                }
            });
        }, observerOptions);
        
        document.querySelectorAll('.catalog-book-card').forEach(card => {
            card.style.opacity = '0';
            card.style.transform = 'translateY(20px)';
            card.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
            observer.observe(card);
        });
    });
</script>
@endpush