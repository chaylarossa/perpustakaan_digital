@extends('layouts.app')

@section('title', 'Home')

@section('content')
    <!-- Hero Section -->
    <section class="bg-primary-700">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 md:py-24">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
                <div>
                    <h1 class="text-4xl md:text-5xl font-bold text-white mb-6 leading-tight">Discover a World of Knowledge at Your Fingertips</h1>
                    <p class="text-lg md:text-xl text-primary-50 mb-8">Explore our vast collection of books, journals, and digital resources. Find your next great read or research material with ease.</p>
                    <div class="flex flex-wrap gap-4">
                        <a href="#" class="btn bg-white text-primary-700 hover:bg-primary-50">Browse Collection</a>
                        <a href="#" class="btn border-2 border-white text-white hover:bg-primary-600">Learn More</a>
                    </div>
                </div>
                <div class="hidden md:block">
                    <img src="https://images.unsplash.com/photo-1507842217343-583bb7270b66?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=1170&q=80" alt="Library Books" class="rounded-lg shadow-xl">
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
                <!-- Book Card 1 -->
                <div class="card transition-all duration-300 hover:shadow-lg">
                    <div class="aspect-w-2 aspect-h-3 w-full overflow-hidden rounded-t-lg bg-gray-200">
                        <img src="https://images.unsplash.com/photo-1543002588-bfa74002ed7e?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=687&q=80" alt="Book Cover" class="h-full w-full object-cover object-center">
                    </div>
                    <div class="p-4">
                        <span class="text-sm text-primary-600 font-medium">Fiction</span>
                        <h3 class="mt-2 text-lg font-bold text-gray-900">The Great Gatsby</h3>
                        <p class="mt-1 text-gray-600">F. Scott Fitzgerald</p>
                        <div class="mt-4 flex items-center justify-between">
                            <span class="text-sm font-medium text-green-600">Available</span>
                            <a href="#" class="text-primary-600 hover:text-primary-800 font-medium text-sm">View Details</a>
                        </div>
                    </div>
                </div>
                
                <!-- Book Card 2 -->
                <div class="card transition-all duration-300 hover:shadow-lg">
                    <div class="aspect-w-2 aspect-h-3 w-full overflow-hidden rounded-t-lg bg-gray-200">
                        <img src="https://images.unsplash.com/photo-1544947950-fa07a98d237f?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=687&q=80" alt="Book Cover" class="h-full w-full object-cover object-center">
                    </div>
                    <div class="p-4">
                        <span class="text-sm text-primary-600 font-medium">Science</span>
                        <h3 class="mt-2 text-lg font-bold text-gray-900">A Brief History of Time</h3>
                        <p class="mt-1 text-gray-600">Stephen Hawking</p>
                        <div class="mt-4 flex items-center justify-between">
                            <span class="text-sm font-medium text-green-600">Available</span>
                            <a href="#" class="text-primary-600 hover:text-primary-800 font-medium text-sm">View Details</a>
                        </div>
                    </div>
                </div>
                
                <!-- Book Card 3 -->
                <div class="card transition-all duration-300 hover:shadow-lg">
                    <div class="aspect-w-2 aspect-h-3 w-full overflow-hidden rounded-t-lg bg-gray-200">
                        <img src="https://images.unsplash.com/photo-1589829085413-56de8ae18c73?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=687&q=80" alt="Book Cover" class="h-full w-full object-cover object-center">
                    </div>
                    <div class="p-4">
                        <span class="text-sm text-primary-600 font-medium">Biography</span>
                        <h3 class="mt-2 text-lg font-bold text-gray-900">Becoming</h3>
                        <p class="mt-1 text-gray-600">Michelle Obama</p>
                        <div class="mt-4 flex items-center justify-between">
                            <span class="text-sm font-medium text-green-600">Available</span>
                            <a href="#" class="text-primary-600 hover:text-primary-800 font-medium text-sm">View Details</a>
                        </div>
                    </div>
                </div>
                
                <!-- Book Card 4 -->
                <div class="card transition-all duration-300 hover:shadow-lg">
                    <div class="aspect-w-2 aspect-h-3 w-full overflow-hidden rounded-t-lg bg-gray-200">
                        <img src="https://images.unsplash.com/photo-1541963463532-d68292c34b19?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=688&q=80" alt="Book Cover" class="h-full w-full object-cover object-center">
                    </div>
                    <div class="p-4">
                        <span class="text-sm text-primary-600 font-medium">Fantasy</span>
                        <h3 class="mt-2 text-lg font-bold text-gray-900">Harry Potter</h3>
                        <p class="mt-1 text-gray-600">J.K. Rowling</p>
                        <div class="mt-4 flex items-center justify-between">
                            <span class="text-sm font-medium text-green-600">Available</span>
                            <a href="#" class="text-primary-600 hover:text-primary-800 font-medium text-sm">View Details</a>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="text-center mt-12">
                <a href="#" class="btn btn-primary">View All Books</a>
            </div>
        </div>
    </section>
    
    <!-- Features -->
    <section class="py-16 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-gray-900 mb-4">Our Library Features</h2>
                <p class="text-lg text-gray-600 max-w-3xl mx-auto">Discover the many benefits and features our digital library has to offer</p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Feature 1 -->
                <div class="bg-white p-6 rounded-lg shadow-md">
                    <div class="w-12 h-12 bg-primary-100 rounded-lg text-primary-600 flex items-center justify-center mb-4">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-2">Extensive Collection</h3>
                    <p class="text-gray-600">Access thousands of books across multiple genres and categories, from classics to contemporary bestsellers.</p>
                </div>
                
                <!-- Feature 2 -->
                <div class="bg-white p-6 rounded-lg shadow-md">
                    <div class="w-12 h-12 bg-primary-100 rounded-lg text-primary-600 flex items-center justify-center mb-4">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-2">Easy Borrowing</h3>
                    <p class="text-gray-600">Simple and efficient borrowing system with clear due dates and automatic reminders.</p>
                </div>
                
                <!-- Feature 3 -->
                <div class="bg-white p-6 rounded-lg shadow-md">
                    <div class="w-12 h-12 bg-primary-100 rounded-lg text-primary-600 flex items-center justify-center mb-4">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-2">Advanced Search</h3>
                    <p class="text-gray-600">Find exactly what you're looking for with our powerful search and filter system.</p>
                </div>
            </div>
        </div>
    </section>
    
    <!-- CTA -->
    <section class="py-16 bg-primary-600">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-3xl font-bold text-white mb-6">Ready to start reading?</h2>
            <p class="text-lg text-primary-50 mb-8 max-w-3xl mx-auto">Join thousands of readers who have discovered their next favorite book through our digital library.</p>
            <div class="flex flex-wrap justify-center gap-4">
                <a href="{{ route('register') }}" class="btn bg-white text-primary-700 hover:bg-primary-50">Sign Up Now</a>
                <a href="{{ route('login') }}" class="btn border-2 border-white text-white hover:bg-primary-700">Log In</a>
            </div>
        </div>
    </section>
@endsection
