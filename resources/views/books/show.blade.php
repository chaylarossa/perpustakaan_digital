@extends('layouts.app')

@section('title', $book->title)

@section('header')
    <div class="flex flex-col">
        <h1 class="text-2xl font-semibold text-gray-900">{{ $book->title }}</h1>
        <div class="flex items-center mt-1 text-sm text-gray-500">
            <a href="{{ route('books.index') }}" class="hover:text-primary-600">Book Catalog</a>
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mx-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
            </svg>
            <span>{{ $book->title }}</span>
        </div>
    </div>
@endsection

@section('content')
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="md:flex">
            <!-- Book Cover -->
            <div class="md:w-1/3 lg:w-1/4 bg-gray-100 p-6">
                <div class="aspect-w-2 aspect-h-3">
                    @if($book->cover_image)
                        <img src="{{ asset('storage/' . $book->cover_image) }}" alt="{{ $book->title }}" class="w-full h-full object-cover rounded-md shadow">
                    @else
                        <div class="w-full h-full bg-gray-200 rounded-md shadow flex items-center justify-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-20 w-20 text-gray-400" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4zm2 6a1 1 0 011-1h6a1 1 0 110 2H7a1 1 0 01-1-1zm1 3a1 1 0 100 2h6a1 1 0 100-2H7z" clip-rule="evenodd" />
                            </svg>
                        </div>
                    @endif
                </div>
                
                <!-- Borrowing Actions -->
                @auth
                    @if(auth()->user()->isAdmin() || auth()->user()->isLibrarian())
                        <div class="mt-6 bg-blue-50 border border-blue-200 rounded-lg p-4">
                            <p class="text-sm text-blue-800 flex items-center">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                                </svg>
                                Only library members can borrow books. This feature is not available for administrators and librarians.
                            </p>
                            @if(auth()->user()->isAdmin())
                                <a href="{{ route('admin.books.edit', $book->id) }}" class="btn btn-primary w-full mt-3 flex items-center justify-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" viewBox="0 0 20 20" fill="currentColor">
                                        <path d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z" />
                                    </svg>
                                    Edit Book Details
                                </a>
                            @endif
                        </div>
                    @else
                        <div class="mt-6">
                            @php
                                $hasUnreturnedBooks = auth()->user()->borrowings()
                                    ->whereIn('status', ['borrowed', 'overdue'])
                                    ->whereNull('return_date')
                                    ->exists();
                            @endphp
                            
                            @if($hasUnreturnedBooks)
                                <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 mb-4">
                                    <div class="flex">
                                        <div class="flex-shrink-0">
                                            <svg class="h-5 w-5 text-yellow-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                                <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                                            </svg>
                                        </div>
                                        <div class="ml-3">
                                            <h3 class="text-sm font-medium text-yellow-800">
                                                Cannot Borrow Books
                                            </h3>
                                            <div class="mt-2 text-sm text-yellow-700">
                                                <p>You have unreturned books. Please return all your borrowed books before requesting new ones.</p>
                                            </div>
                                            <div class="mt-4">
                                                <a href="{{ route('user.borrowings') }}" class="text-sm font-medium text-yellow-800 hover:text-yellow-900 underline">
                                                    View My Borrowings →
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <button disabled class="w-full bg-gray-300 text-gray-500 px-4 py-2 rounded-md cursor-not-allowed flex items-center justify-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M13.477 14.89A6 6 0 015.11 6.524l8.367 8.368zm1.414-1.414L6.524 5.11a6 6 0 018.367 8.367zM18 10a8 8 0 11-16 0 8 8 0 0116 0z" clip-rule="evenodd" />
                                    </svg>
                                    Return Your Books First
                                </button>
                            @elseif($isBeingBorrowed)
                                <form action="{{ route('borrowings.return', $book->borrowings()->where('user_id', auth()->id())->whereNull('return_date')->first()->id) }}" method="POST" class="mt-2">
                                    @csrf
                                    <button type="submit" class="btn btn-secondary w-full flex items-center justify-center">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" viewBox="0 0 20 20" fill="currentColor">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm.707-10.293a1 1 0 00-1.414-1.414l-3 3a1 1 0 000 1.414l3 3a1 1 0 001.414-1.414L9.414 11H13a1 1 0 100-2H9.414l1.293-1.293z" clip-rule="evenodd" />
                                        </svg>
                                        Return This Book
                                    </button>
                                </form>
                            @elseif($book->stock > 0)
                                <a href="{{ route('books.borrow', $book->id) }}" class="btn btn-primary w-full flex items-center justify-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" viewBox="0 0 20 20" fill="currentColor">
                                        <path d="M8 9a3 3 0 100-6 3 3 0 000 6zM8 11a6 6 0 016 6H2a6 6 0 016-6z" />
                                    </svg>
                                    Request to Borrow
                                </a>
                            @else
                                <button disabled class="w-full bg-gray-300 text-gray-500 px-4 py-2 rounded-md cursor-not-allowed flex items-center justify-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM7 9a1 1 0 000 2h6a1 1 0 100-2H7z" clip-rule="evenodd" />
                                    </svg>
                                    Book Not Available
                                </button>
                            @endif
                        </div>
                    @endif
                @else
                    <div class="mt-6">
                        <a href="{{ route('login') }}" class="btn btn-primary w-full flex items-center justify-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd" />
                            </svg>
                            Login to Borrow
                        </a>
                    </div>
                @endauth
            </div>
            
            <!-- Book Details -->
            <div class="md:w-2/3 lg:w-3/4 p-6 md:p-8">
                <div class="mb-4 pb-4 border-b border-gray-200">
                    <div class="flex flex-wrap items-center">
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-primary-100 text-primary-800 mr-2">
                            <a href="{{ route('books.index', ['category' => $book->category->id]) }}">{{ $book->category->name }}</a>
                        </span>
                        
                        @auth
                            @if(auth()->user()->isAdmin() || auth()->user()->isLibrarian())
                                @if($availableCopies > 0)
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800">
                                        Available ({{ $availableCopies }} of {{ $book->stock }})
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-red-100 text-red-800">
                                        All copies borrowed
                                    </span>
                                @endif
                            @else
                                @if($availableCopies > 0)
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800">
                                        Available
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-red-100 text-red-800">
                                        All copies borrowed
                                    </span>
                                @endif
                            @endif
                        @endauth
                    </div>
                </div>
                
                <div class="space-y-4">
                    <div>
                        <h2 class="text-lg font-medium text-gray-900">About This Book</h2>
                        <div class="mt-2 text-gray-600 prose max-w-none">
                            @if($book->description)
                                {{ $book->description }}
                            @else
                                <p><em>No description available.</em></p>
                            @endif
                        </div>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <h3 class="text-gray-500 text-sm font-medium">Author</h3>
                            <p class="mt-1">{{ $book->author }}</p>
                        </div>
                        
                        <div>
                            <h3 class="text-gray-500 text-sm font-medium">ISBN</h3>
                            <p class="mt-1">{{ $book->isbn }}</p>
                        </div>
                        
                        <div>
                            <h3 class="text-gray-500 text-sm font-medium">Publication Year</h3>
                            <p class="mt-1">{{ $book->publication_year }}</p>
                        </div>
                        
                        <div>
                            <h3 class="text-gray-500 text-sm font-medium">Publisher</h3>
                            <p class="mt-1">{{ $book->publisher ?? 'Not specified' }}</p>
                        </div>
                        
                        <div>
                            <h3 class="text-gray-500 text-sm font-medium">Language</h3>
                            <p class="mt-1">{{ $book->language ?? 'Not specified' }}</p>
                        </div>
                        
                        <div>
                            <h3 class="text-gray-500 text-sm font-medium">Pages</h3>
                            <p class="mt-1">{{ $book->pages ? $book->pages . ' pages' : 'Not specified' }}</p>
                        </div>
                    </div>
                </div>
                
                <!-- Admin Actions -->
                @auth
                    @if(auth()->user()->is_admin)
                        <div class="mt-8 pt-6 border-t border-gray-200">
                            <h3 class="text-gray-900 font-medium mb-2">Admin Actions</h3>
                            <div class="flex space-x-4">
                                <form action="{{ route('admin.books.destroy', $book->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this book?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger flex items-center">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-1" viewBox="0 0 20 20" fill="currentColor">
                                            <path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd" />
                                        </svg>
                                        Delete Book
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endif
                @endauth
            </div>
        </div>
    </div>
@endsection
