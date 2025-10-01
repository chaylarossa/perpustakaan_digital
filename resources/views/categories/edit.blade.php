@extends('layouts.app')

@section('title', 'Edit Category')

@section('header')
    <div class="flex flex-col">
        <h1 class="text-2xl font-semibold text-gray-900">Edit Category</h1>
        <div class="flex items-center mt-1 text-sm text-gray-500">
            <a href="{{ route('admin.categories.index') }}" class="hover:text-primary-600">Categories</a>
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mx-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
            </svg>
            <a href="{{ route('admin.categories.show', $category->id) }}" class="hover:text-primary-600">{{ $category->name }}</a>
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mx-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
            </svg>
            <span>Edit</span>
        </div>
    </div>
@endsection

@section('content')
    <div class="bg-white shadow overflow-hidden sm:rounded-lg">
        <div class="p-6 sm:p-8">
            <form method="POST" action="{{ route('admin.categories.update', $category->id) }}">
                @csrf
                @method('PUT')
                
                <div class="space-y-6">
                    <!-- Name -->
                    <div>
                        <label for="name" class="form-label">Category Name <span class="text-red-500">*</span></label>
                        <input type="text" name="name" id="name" class="form-input mt-1 block w-full" value="{{ old('name', $category->name) }}" required>
                        @error('name')
                            <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                        @enderror
                    </div>
                    
                    <!-- Description -->
                    <div>
                        <label for="description" class="form-label">Description</label>
                        <textarea name="description" id="description" rows="4" class="form-input mt-1 block w-full">{{ old('description', $category->description) }}</textarea>
                        @error('description')
                            <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
                
                <div class="mt-8 pt-5 border-t border-gray-200 flex items-center justify-end space-x-3">
                    <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">
                        Cancel
                    </a>
                    <button type="submit" class="btn btn-primary">
                        Update Category
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
