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

@section('content')
    <!-- Search and Filter Section -->
    <div class="bg-white rounded-lg shadow p-6 mb-6">
        <form action="{{ route('books.index') }}" method="GET" class="space-y-4">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Search -->
                <div>
                    <label for="search" class="form-label">Search</label>
                    <div class="mt-1 relative rounded-md shadow-sm">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-400" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd" />
                            </svg>
                        </div>
                        <input type="text" name="search" id="search" value="{{ request('search') }}" class="form-input pl-10 block w-full" placeholder="Search by title, author or ISBN">
                    </div>
                </div>

                <!-- Category Filter -->
                <div>
                    <label for="category" class="form-label">Category</label>
                    <select name="category" id="category" class="form-input block w-full">
                        <option value="">All Categories</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Year Filter -->
                <div>
                    <label for="year" class="form-label">Publication Year</label>
                    <select name="year" id="year" class="form-input block w-full">
                        <option value="">All Years</option>
                        @php
                            $currentYear = date('Y');
                            $startYear = 1900;
                        @endphp
                        @for($year = $currentYear; $year >= $startYear; $year--)
                            <option value="{{ $year }}" {{ request('year') == $year ? 'selected' : '' }}>
                                {{ $year }}
                            </option>
                        @endfor
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Order By -->
                <div>
                    <label for="order_by" class="form-label">Order By</label>
                    <select name="order_by" id="order_by" class="form-input block w-full">
                        <option value="title" {{ request('order_by') == 'title' ? 'selected' : '' }}>Title</option>
                        <option value="author" {{ request('order_by') == 'author' ? 'selected' : '' }}>Author</option>
                        <option value="publication_year" {{ request('order_by') == 'publication_year' ? 'selected' : '' }}>Publication Year</option>
                        <option value="created_at" {{ request('order_by') == 'created_at' ? 'selected' : '' }}>Date Added</option>
                    </select>
                </div>

                <div class="flex items-end">
                    <button type="submit" class="btn btn-primary w-full">
                        Apply Filters
                    </button>
                </div>
            </div>
        </form>
    </div>

    <!-- Results Count -->
    <div class="mb-4 text-gray-600">
        Found {{ $books->total() }} {{ Str::plural('book', $books->total()) }}
        @if(request('search') || request('category') || request('year'))
            matching your filters
        @endif
    </div>

    <!-- Books Grid -->
    @if($books->isEmpty())
        <div class="bg-yellow-50 border border-yellow-200 text-yellow-800 p-6 rounded-lg text-center">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 mx-auto text-yellow-400 mb-4" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
            </svg>
            <h3 class="text-lg font-medium mb-2">No books found</h3>
            <p>Try adjusting your search or filter criteria to find what you're looking for.</p>
        </div>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            @foreach($books as $book)
                <div class="card hover:shadow-lg transition-shadow duration-300 flex flex-col overflow-hidden">
                    <!-- Fixed height image container with aspect ratio -->
                    <a href="{{ route('books.show', $book->id) }}" class="block relative" style="padding-bottom: 133.33%;">
                        <div class="absolute inset-0 bg-gray-100 overflow-hidden">
                            @if($book->cover_image)
                                <img src="{{ asset('storage/' . $book->cover_image) }}" alt="{{ $book->title }}" class="w-full h-full object-cover">
                            @else
                                <div class="flex items-center justify-center h-full bg-gray-100 text-gray-400">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-20 w-20" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4zm2 6a1 1 0 011-1h6a1 1 0 110 2H7a1 1 0 01-1-1zm1 3a1 1 0 100 2h6a1 1 0 100-2H7z" clip-rule="evenodd" />
                                    </svg>
                                </div>
                            @endif
                        </div>
                    </a>
                    
                    <!-- Content area with fixed minimum height -->
                    <div class="p-4 flex flex-col flex-grow">
                        <!-- Title and author -->
                        <div class="mb-3 flex-grow">
                            <a href="{{ route('books.show', $book->id) }}" class="block">
                                <h3 class="text-base font-semibold text-gray-900 hover:text-primary-600 line-clamp-2 mb-2">{{ $book->title }}</h3>
                            </a>
                            <p class="text-sm text-gray-600 truncate">{{ $book->author }}</p>
                        </div>
                        
                        <!-- Category and year -->
                        <div class="flex items-center mb-4">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-primary-100 text-primary-800 truncate max-w-[70%]">
                                {{ $book->category->name }}
                            </span>
                            <span class="ml-2 text-xs text-gray-500">{{ $book->publication_year }}</span>
                        </div>

                        <!-- Actions area -->
                        <div class="pt-3 border-t border-gray-100 flex items-center justify-between">
                            @auth
                                @if(auth()->user()->isAdmin() || auth()->user()->isLibrarian())
                                    @if($book->availableCopies > 0)
                                        <span class="inline-flex items-center text-xs font-medium text-green-600">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" viewBox="0 0 20 20" fill="currentColor">
                                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                            </svg>
                                            {{ $book->availableCopies }}/{{ $book->stock }}
                                        </span>
                                    @else
                                        <span class="inline-flex items-center text-xs font-medium text-red-600">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" viewBox="0 0 20 20" fill="currentColor">
                                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                                            </svg>
                                            Borrowed
                                        </span>
                                    @endif
                                @else
                                    @if($book->availableCopies > 0)
                                        <span class="inline-flex items-center text-xs font-medium text-green-600">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" viewBox="0 0 20 20" fill="currentColor">
                                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                            </svg>
                                            Available
                                        </span>
                                    @else
                                        <span class="inline-flex items-center text-xs font-medium text-red-600">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" viewBox="0 0 20 20" fill="currentColor">
                                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                                            </svg>
                                            Borrowed
                                        </span>
                                    @endif
                                @endif
                            @else
                                <span class="inline-flex items-center text-xs font-medium text-gray-500 truncate">
                                    Login to check
                                </span>
                            @endauth

                            <div class="flex items-center space-x-2">
                                <a href="{{ route('books.show', $book->id) }}" class="text-xs text-primary-600 hover:text-primary-800 font-medium">
                                    Details →
                                </a>
                                
                                @auth
                                    @if(auth()->user()->isAdmin())
                                        <form action="{{ route('admin.books.destroy', $book->id) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this book?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-800" title="Delete">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                                                    <path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd" />
                                                </svg>
                                            </button>
                                        </form>
                                    @endif
                                @endauth
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="mt-8">
            {{ $books->withQueryString()->links() }}
        </div>
    @endif
@endsection
