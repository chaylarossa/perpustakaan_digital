@extends('layouts.app')

@section('title', 'Welcome to Digital Library')

@push('styles')
<style>
    /* Override main container untuk welcome page */
    main.flex-grow {
        padding: 0 !important;
    }
    main.flex-grow > div {
        max-width: none !important;
        padding: 0 !important;
        margin: 0 !important;
    }
    
    .bg-pattern {
        background-image: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.2'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
    }
    .line-clamp-2 {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;  
        overflow: hidden;
    }
    .book-card {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .book-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
    }
    .category-card {
        transition: all 0.3s ease;
    }
    .category-card:hover {
        transform: translateY(-3px);
    }
    .stats-item {
        position: relative;
    }
    .stats-item:not(:last-child)::after {
        content: '';
        position: absolute;
        right: 0;
        top: 20%;
        height: 60%;
        width: 1px;
        background-color: rgba(209, 213, 219, 0.5);
    }
</style>
@endpush

@section('content')
    <!-- Hero Section -->
    <section class="bg-primary-700 relative overflow-hidden">
        <div class="absolute inset-0 opacity-10 bg-pattern"></div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 md:py-28 relative z-10">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
                <div>
                    <span class="bg-primary-600 text-primary-50 px-4 py-1 rounded-full text-sm font-medium inline-block mb-6">Digital Library System</span>
                    <h1 class="text-4xl md:text-5xl font-bold text-white mb-6 leading-tight">Discover a World of Knowledge at Your Fingertips</h1>
                    <p class="text-lg md:text-xl text-primary-50 mb-8">Explore our vast collection of books, journals, and digital resources. Find your next great read or research material with ease.</p>
                    
                    <!-- Quick Search -->
                    <div class="bg-white bg-opacity-20 backdrop-filter backdrop-blur-sm p-2 rounded-lg mb-8">
                        <form action="{{ route('books.index') }}" method="GET" class="flex items-center">
                            <input type="text" name="search" placeholder="Search by title, author, or ISBN..." 
                                   class="form-input w-full border-0 focus:ring-primary-500 bg-transparent text-white placeholder-primary-200"
                                   autocomplete="off">
                            <button type="submit" class="ml-2 bg-white text-primary-700 p-2 rounded-md flex-shrink-0">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                </svg>
                            </button>
                        </form>
                    </div>
                    
                    <div class="flex flex-wrap gap-4">
                        <a href="{{ route('books.index') }}" class="btn bg-white text-primary-700 hover:bg-primary-50 px-6 py-3 rounded-md font-medium inline-flex items-center transition-colors">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" viewBox="0 0 20 20" fill="currentColor">
                                <path d="M9 4.804A7.968 7.968 0 005.5 4c-1.255 0-2.443.29-3.5.804v10A7.969 7.969 0 015.5 14c1.669 0 3.218.51 4.5 1.385A7.962 7.962 0 0114.5 14c1.255 0 2.443.29 3.5.804v-10A7.968 7.968 0 0014.5 4c-1.255 0-2.443.29-3.5.804V12a1 1 0 11-2 0V4.804z" />
                            </svg>
                            Browse Collection
                        </a>
                        <a href="{{ route('login') }}" class="btn border-2 border-white text-white hover:bg-primary-600 px-6 py-3 rounded-md font-medium inline-flex items-center transition-colors">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M3 3a1 1 0 011 1v12a1 1 0 11-2 0V4a1 1 0 011-1zm7.707 3.293a1 1 0 010 1.414L9.414 9H17a1 1 0 110 2H9.414l1.293 1.293a1 1 0 01-1.414 1.414l-3-3a1 1 0 010-1.414l3-3a1 1 0 011.414 0z" clip-rule="evenodd" />
                            </svg>
                            {{ Auth::check() ? 'Go to Dashboard' : 'Login' }}
                        </a>
                    </div>
                    
                    <div class="mt-10 flex items-center">
                        <div class="flex -space-x-2">
                            <img src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=100&q=80" class="w-8 h-8 rounded-full border-2 border-white" alt="User">
                            <img src="https://images.unsplash.com/photo-1539571696357-5a69c17a67c6?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=100&q=80" class="w-8 h-8 rounded-full border-2 border-white" alt="User">
                            <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=100&q=80" class="w-8 h-8 rounded-full border-2 border-white" alt="User">
                        </div>
                        <div class="ml-3 text-primary-50">
                            <span class="font-medium">Join</span> our growing community of readers
                        </div>
                    </div>
                </div>
                <div class="hidden md:block relative">
                    <div class="absolute -top-4 -right-4 w-20 h-20 bg-yellow-400 rounded-full opacity-50"></div>
                    <div class="absolute -bottom-4 -left-4 w-24 h-24 bg-primary-500 rounded-full opacity-50"></div>
                    <img src="https://images.unsplash.com/photo-1507842217343-583bb7270b66?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=1170&q=80" alt="Library Books" class="rounded-lg shadow-xl relative z-10">
                </div>
            </div>
        </div>
    </section>

    <!-- Library Stats -->
    <section class="bg-white py-10 border-b border-gray-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="stats-item text-center px-4">
                    <div class="text-4xl font-bold text-primary-600 mb-2">{{ number_format($stats['totalBooks']) }}</div>
                    <p class="text-gray-600">Total Books</p>
                </div>
                <div class="stats-item text-center px-4">
                    <div class="text-4xl font-bold text-green-600 mb-2">{{ number_format($stats['availableBooks']) }}</div>
                    <p class="text-gray-600">Available for Borrowing</p>
                </div>
                <div class="stats-item text-center px-4">
                    <div class="text-4xl font-bold text-yellow-600 mb-2">{{ number_format($stats['totalCategories']) }}</div>
                    <p class="text-gray-600">Categories</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Featured Books -->
    <section class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-gray-900 mb-4">Featured Books</h2>
                <p class="text-lg text-gray-600 max-w-3xl mx-auto">Explore our latest additions and most popular reads from our collection</p>
            </div>
            
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                @forelse ($featuredBooks as $book)
                <div class="book-card bg-white rounded-lg shadow-md overflow-hidden flex flex-col">
                    <!-- Fixed aspect ratio image container -->
                    <a href="{{ route('books.show', $book) }}" class="block relative" style="padding-bottom: 133.33%;">
                        <div class="absolute inset-0 bg-gray-200 overflow-hidden">
                            @if ($book->cover_image)
                                <img src="{{ asset('storage/' . $book->cover_image) }}" alt="{{ $book->title }}" class="w-full h-full object-cover">
                            @else
                                <div class="flex items-center justify-center h-full bg-gray-100 text-gray-400">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-20 w-20" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4zm2 6a1 1 0 011-1h6a1 1 0 110 2H7a1 1 0 01-1-1zm1 3a1 1 0 100 2h6a1 1 0 100-2H7z" clip-rule="evenodd" />
                                    </svg>
                                </div>
                            @endif
                            @if ($book->stock <= 0)
                                <div class="absolute top-2 right-2">
                                    <span class="bg-red-500 text-white text-xs px-2 py-1 rounded-md">Out of Stock</span>
                                </div>
                            @endif
                        </div>
                    </a>
                    <div class="p-5 flex flex-col flex-grow">
                        <span class="inline-block px-2.5 py-0.5 rounded-full text-xs font-medium bg-primary-100 text-primary-800 truncate max-w-fit">{{ optional($book->category)->name ?? 'Uncategorized' }}</span>
                        <a href="{{ route('books.show', $book) }}">
                            <h3 class="mt-3 text-lg font-semibold text-gray-900 hover:text-primary-600 line-clamp-2">{{ $book->title }}</h3>
                        </a>
                        <p class="mt-1 text-sm text-gray-600 truncate">{{ $book->author }}</p>
                        <div class="mt-4 flex items-center">
                            <div class="text-yellow-400 flex">
                                @for ($i = 0; $i < 5; $i++)
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 {{ $i < 4 ? 'text-yellow-400' : 'text-gray-300' }}" viewBox="0 0 20 20" fill="currentColor">
                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118l-2.8-2.034c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                    </svg>
                                @endfor
                            </div>
                        </div>
                        <div class="mt-4 pt-4 border-t border-gray-100 flex items-center justify-between">
                            <span class="text-sm font-medium {{ $book->stock > 0 ? 'text-green-600' : 'text-red-600' }}">
                                {{ $book->stock > 0 ? 'Available' : 'Not Available' }}
                            </span>
                            <a href="{{ route('books.show', $book) }}" class="text-primary-600 hover:text-primary-800 font-medium text-sm inline-flex items-center">
                                View Details
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 ml-1" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M12.293 5.293a1 1 0 011.414 0l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-2.293-2.293a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>
                @empty
                <div class="col-span-4 text-center py-8">
                    <p class="text-gray-500">No featured books available at the moment.</p>
                </div>
                @endforelse
            </div>
            
            <div class="mt-12 text-center">
                <a href="{{ route('books.index') }}" class="inline-flex items-center px-6 py-3 border border-transparent text-base font-medium rounded-md shadow-sm text-white bg-primary-600 hover:bg-primary-700 transition-colors">
                    View All Books
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 ml-2" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M10.293 5.293a1 1 0 011.414 0l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414-1.414L12.586 11H5a1 1 0 110-2h7.586l-2.293-2.293a1 1 0 010-1.414z" clip-rule="evenodd" />
                    </svg>
                </a>
            </div>
        </div>
    </section>

    <!-- Categories Section -->
    <section class="py-16 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-gray-900 mb-4">Browse by Category</h2>
                <p class="text-lg text-gray-600 max-w-3xl mx-auto">Discover books organized by popular categories</p>
            </div>
            
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-6">
                @foreach ($popularCategories as $category)
                <a href="{{ route('books.index', ['category' => $category->id]) }}" 
                   class="category-card bg-white p-6 rounded-lg shadow-sm hover:shadow-md transition-all text-center group">
                    <div class="w-16 h-16 mx-auto mb-4 bg-primary-100 rounded-full flex items-center justify-center group-hover:bg-primary-200 transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-primary-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                        </svg>
                    </div>
                    <h3 class="font-semibold text-gray-900 text-lg mb-1">{{ $category->name }}</h3>
                    <p class="text-sm text-gray-600">{{ $category->books_count }} {{ $category->books_count === 1 ? 'book' : 'books' }}</p>
                    <div class="mt-3 text-primary-600 font-medium text-sm opacity-0 group-hover:opacity-100 transition-opacity">
                        Browse Category
                    </div>
                </a>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Recently Added -->
    <section class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center mb-12">
                <div>
                    <h2 class="text-3xl font-bold text-gray-900 mb-2">Recently Added</h2>
                    <p class="text-lg text-gray-600">The latest additions to our library collection</p>
                </div>
                <a href="{{ route('books.index', ['order_by' => 'created_at', 'direction' => 'desc']) }}" class="hidden md:inline-flex items-center text-primary-600 hover:text-primary-800 font-medium">
                    View All Recent
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 ml-1" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M10.293 5.293a1 1 0 011.414 0l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414-1.414L12.586 11H5a1 1 0 110-2h7.586l-2.293-2.293a1 1 0 010-1.414z" clip-rule="evenodd" />
                    </svg>
                </a>
            </div>
            
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                @foreach ($recentBooks as $book)
                <div class="book-card flex bg-white rounded-lg border border-gray-200 overflow-hidden h-full shadow-sm hover:shadow-md transition-shadow">
                    <div class="w-1/3 bg-gray-100 flex-shrink-0">
                        @if ($book->cover_image)
                            <img src="{{ asset('storage/' . $book->cover_image) }}" alt="{{ $book->title }}" class="h-full w-full object-cover">
                        @else
                            <div class="flex items-center justify-center h-full text-gray-400">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4zm2 6a1 1 0 011-1h6a1 1 0 110 2H7a1 1 0 01-1-1zm1 3a1 1 0 100 2h6a1 1 0 100-2H7z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        @endif
                    </div>
                    <div class="w-2/3 p-4 flex flex-col">
                        <span class="inline-block px-2.5 py-0.5 rounded-full text-xs font-medium bg-primary-100 text-primary-800 truncate max-w-fit mb-2">{{ optional($book->category)->name ?? 'Uncategorized' }}</span>
                        <a href="{{ route('books.show', $book) }}">
                            <h3 class="text-base font-semibold text-gray-900 hover:text-primary-600 line-clamp-2 mb-1">{{ $book->title }}</h3>
                        </a>
                        <p class="text-sm text-gray-600 truncate mb-2">{{ $book->author }}</p>
                        <div class="mt-auto pt-2">
                            <a href="{{ route('books.show', $book) }}" class="text-primary-600 hover:text-primary-800 text-sm font-medium inline-flex items-center">
                                View Details →
                            </a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            
            <div class="mt-8 text-center md:hidden">
                <a href="{{ route('books.index', ['order_by' => 'created_at', 'direction' => 'desc']) }}" class="inline-flex items-center text-primary-600 hover:text-primary-800 font-medium">
                    View All Recent
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 ml-1" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M10.293 5.293a1 1 0 011.414 0l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414-1.414L12.586 11H5a1 1 0 110-2h7.586l-2.293-2.293a1 1 0 010-1.414z" clip-rule="evenodd" />
                    </svg>
                </a>
            </div>
        </div>
    </section>

    <!-- Call to Action -->
    <section class="py-16 bg-primary-700 text-white relative overflow-hidden">
        <div class="absolute inset-0 opacity-10 bg-pattern"></div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="flex flex-col md:flex-row md:justify-between items-center">
                <div class="mb-8 md:mb-0 text-center md:text-left">
                    <h2 class="text-3xl font-bold mb-4">Ready to start reading?</h2>
                    <p class="text-lg text-primary-100 max-w-2xl">Join our library today and get access to thousands of books across multiple categories.</p>
                </div>
                <div class="flex flex-wrap gap-4">
                    <a href="{{ route('register') }}" class="btn bg-white text-primary-700 hover:bg-primary-50 px-6 py-3 rounded-md font-medium inline-flex items-center transition-colors">
                        Create Account
                    </a>
                    <a href="{{ route('books.index') }}" class="btn border-2 border-white text-white hover:bg-primary-600 px-6 py-3 rounded-md font-medium inline-flex items-center transition-colors">
                        Browse Books
                    </a>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Why Choose Us -->
    <section class="py-16 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-gray-900 mb-4">Why Choose Our Digital Library</h2>
                <p class="text-lg text-gray-600 max-w-3xl mx-auto">Experience the benefits of our modern digital library system</p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="bg-white p-8 rounded-lg shadow-sm text-center">
                    <div class="w-16 h-16 mx-auto mb-6 bg-primary-100 rounded-full flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-primary-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">24/7 Access</h3>
                    <p class="text-gray-600">Access our library anytime, anywhere. No more worrying about opening hours.</p>
                </div>
                
                <div class="bg-white p-8 rounded-lg shadow-sm text-center">
                    <div class="w-16 h-16 mx-auto mb-6 bg-green-100 rounded-full flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Easy Borrowing</h3>
                    <p class="text-gray-600">Simple checkout process. Just a few clicks and the book is yours to borrow.</p>
                </div>
                
                <div class="bg-white p-8 rounded-lg shadow-sm text-center">
                    <div class="w-16 h-16 mx-auto mb-6 bg-yellow-100 rounded-full flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-yellow-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Curated Collections</h3>
                    <p class="text-gray-600">Our librarians carefully select and organize books for the best reading experience.</p>
                </div>
            </div>
        </div>
    </section>
@endsection

@section('footer')
    <!-- Footer -->
    <footer class="bg-gradient-to-r from-primary-800 via-primary-900 to-primary-800 text-white">
        <div class="py-12 px-4 sm:px-6 lg:px-8">
            <div class="max-w-7xl mx-auto">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- About Section -->
                <div class="md:col-span-1">
                    <div class="flex items-center mb-4">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-primary-300" viewBox="0 0 20 20" fill="currentColor">
                            <path d="M9 4.804A1 1 0 0 0 7.998 4H5.997a2 2 0 0 0-2 2v12c0 1.105.895 2 2 2h8.001a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2h-2.002a1 1 0 0 0-1.001.804L10 7H8L9 4.804z"/>
                        </svg>
                        <h3 class="ml-2 text-2xl font-bold">Pustaloka</h3>
                    </div>
                    <p class="text-primary-200 text-sm">
                        Perpustakaan digital modern yang menyediakan akses mudah ke ribuan koleksi buku untuk semua kalangan.
                    </p>
                </div>

                <!-- Contact Info -->
                <div>
                    <h4 class="text-lg font-semibold mb-4">Contact Us</h4>
                    <ul class="space-y-3">
                        <li class="flex items-start">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-primary-300 mr-2 mt-0.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            <span class="text-primary-200 text-sm">Jl. Pendidikan No. 123<br>Jakarta Timur, DKI Jakarta 13220<br>Indonesia</span>
                        </li>
                        <li class="flex items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-primary-300 mr-2 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                            <a href="mailto:info@pustaloka.com" class="text-primary-200 hover:text-white text-sm">info@pustaloka.com</a>
                        </li>
                        <li class="flex items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-primary-300 mr-2 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                            </svg>
                            <a href="tel:+6285810621329" class="text-primary-200 hover:text-white text-sm">+62 858-1062-1329</a>
                        </li>
                        <li class="flex items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-primary-300 mr-2 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" />
                            </svg>
                            <a href="https://wa.me/6285810621329" class="text-primary-200 hover:text-white text-sm">+62 858-1062-1329 (SMS/WhatsApp)</a>
                        </li>
                    </ul>
                </div>

                <!-- Opening Hours -->
                <div>
                    <h4 class="text-lg font-semibold mb-4">Opening Hours</h4>
                    <ul class="space-y-2 text-sm text-primary-200">
                        <li class="flex justify-between">
                            <span>Senin - Jumat</span>
                            <span class="font-medium text-white">08:00 - 17:00</span>
                        </li>
                        <li class="flex justify-between">
                            <span>Sabtu</span>
                            <span class="font-medium text-white">08:00 - 15:00</span>
                        </li>
                        <li class="flex justify-between">
                            <span>Minggu & Libur</span>
                            <span class="font-medium text-red-300">Tutup</span>
                        </li>
                    </ul>
                </div>
            </div>
            
            <!-- Bottom Footer -->
            <div class="border-t border-primary-700 mt-8 pt-8 text-center">
                <p class="text-primary-300 text-sm">
                    &copy; {{ date('Y') }} Pustaloka - Perpustakaan Digital. All rights reserved.
                </p>
            </div>
            </div>
        </div>
    </footer>
@endsection
