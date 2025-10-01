@extends('layouts.app')

@section('title', 'Edit Book')

@section('header')
    <div class="flex flex-col">
        <h1 class="text-2xl font-semibold text-gray-900">Edit Book</h1>
        <div class="flex items-center mt-1 text-sm text-gray-500">
            <a href="{{ route('books.index') }}" class="hover:text-primary-600">Book Catalog</a>
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mx-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
            </svg>
            <a href="{{ route('books.show', $book->id) }}" class="hover:text-primary-600">{{ $book->title }}</a>
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mx-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
            </svg>
            <span>Edit</span>
        </div>
    </div>
@endsection

@section('content')
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <form action="{{ route('books.update', $book->id) }}" method="POST" enctype="multipart/form-data" class="p-6 md:p-8">
            @csrf
            @method('PUT')
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Left Column -->
                <div class="space-y-6">
                    <!-- Title -->
                    <div>
                        <label for="title" class="form-label">Title <span class="text-red-500">*</span></label>
                        <input type="text" name="title" id="title" value="{{ old('title', $book->title) }}" class="form-input mt-1 block w-full" required>
                        @error('title')
                            <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                        @enderror
                    </div>
                    
                    <!-- Author -->
                    <div>
                        <label for="author" class="form-label">Author <span class="text-red-500">*</span></label>
                        <input type="text" name="author" id="author" value="{{ old('author', $book->author) }}" class="form-input mt-1 block w-full" required>
                        @error('author')
                            <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                        @enderror
                    </div>
                    
                    <!-- Category -->
                    <div>
                        <label for="category_id" class="form-label">Category <span class="text-red-500">*</span></label>
                        <select name="category_id" id="category_id" class="form-input mt-1 block w-full" required>
                            <option value="">Select a category</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ old('category_id', $book->category_id) == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                        @enderror
                    </div>
                    
                    <!-- ISBN -->
                    <div>
                        <label for="isbn" class="form-label">ISBN <span class="text-red-500">*</span></label>
                        <input type="text" name="isbn" id="isbn" value="{{ old('isbn', $book->isbn) }}" class="form-input mt-1 block w-full" required>
                        @error('isbn')
                            <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                        @enderror
                    </div>
                    
                    <!-- Publication Year -->
                    <div>
                        <label for="publication_year" class="form-label">Publication Year <span class="text-red-500">*</span></label>
                        <input type="number" name="publication_year" id="publication_year" value="{{ old('publication_year', $book->publication_year) }}" min="1800" max="{{ date('Y') }}" class="form-input mt-1 block w-full" required>
                        @error('publication_year')
                            <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                        @enderror
                    </div>
                    
                    <!-- Stock -->
                    <div>
                        <label for="stock" class="form-label">Stock <span class="text-red-500">*</span></label>
                        <input type="number" name="stock" id="stock" value="{{ old('stock', $book->stock) }}" min="0" class="form-input mt-1 block w-full" required>
                        @error('stock')
                            <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
                
                <!-- Right Column -->
                <div class="space-y-6">
                    <!-- Cover Image -->
                    <div>
                        <label for="cover_image" class="form-label">Cover Image</label>
                        <div class="mt-1 flex items-center">
                            <div class="w-32 h-44 bg-gray-100 flex items-center justify-center rounded border-2 border-dashed border-gray-300">
                                @if($book->cover_image)
                                    <img id="cover-preview" src="{{ asset('storage/' . $book->cover_image) }}" class="w-full h-full object-cover rounded" alt="Cover preview">
                                    <svg id="placeholder-icon" xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-gray-400 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                @else
                                    <img id="cover-preview" class="w-full h-full object-cover hidden rounded" alt="Cover preview">
                                    <svg id="placeholder-icon" xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                @endif
                            </div>
                            <div class="ml-5">
                                <input type="file" name="cover_image" id="cover_image" class="hidden" accept="image/*" onchange="showPreview(event)">
                                <label for="cover_image" class="btn btn-secondary cursor-pointer">
                                    Change Image
                                </label>
                                <p class="text-xs text-gray-500 mt-2">Max 2MB. JPG, PNG, or GIF.</p>
                            </div>
                        </div>
                        @error('cover_image')
                            <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                        @enderror
                    </div>
                    
                    <!-- Publisher -->
                    <div>
                        <label for="publisher" class="form-label">Publisher</label>
                        <input type="text" name="publisher" id="publisher" value="{{ old('publisher', $book->publisher) }}" class="form-input mt-1 block w-full">
                        @error('publisher')
                            <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                        @enderror
                    </div>
                    
                    <!-- Language -->
                    <div>
                        <label for="language" class="form-label">Language</label>
                        <input type="text" name="language" id="language" value="{{ old('language', $book->language) }}" class="form-input mt-1 block w-full">
                        @error('language')
                            <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                        @enderror
                    </div>
                    
                    <!-- Pages -->
                    <div>
                        <label for="pages" class="form-label">Number of Pages</label>
                        <input type="number" name="pages" id="pages" value="{{ old('pages', $book->pages) }}" min="1" class="form-input mt-1 block w-full">
                        @error('pages')
                            <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                        @enderror
                    </div>
                    
                    <!-- Description -->
                    <div>
                        <label for="description" class="form-label">Description</label>
                        <textarea name="description" id="description" rows="4" class="form-input mt-1 block w-full">{{ old('description', $book->description) }}</textarea>
                        @error('description')
                            <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </div>
            
            <!-- Form Buttons -->
            <div class="mt-8 pt-5 border-t border-gray-200 flex items-center justify-end space-x-3">
                <a href="{{ route('books.show', $book->id) }}" class="btn btn-secondary">
                    Cancel
                </a>
                <button type="submit" class="btn btn-primary">
                    Update Book
                </button>
            </div>
        </form>
    </div>
    
    <script>
        function showPreview(event) {
            const file = event.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('cover-preview').src = e.target.result;
                    document.getElementById('cover-preview').classList.remove('hidden');
                    document.getElementById('placeholder-icon').classList.add('hidden');
                }
                reader.readAsDataURL(file);
            }
        }
    </script>
@endsection
