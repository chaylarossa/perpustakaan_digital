@extends('layouts.app')

@section('title', 'Edit User')

@section('header')
    <div class="flex flex-col">
        <h1 class="text-2xl font-semibold text-gray-900">Edit User</h1>
        <div class="flex items-center mt-1 text-sm text-gray-500">
            <a href="{{ route('admin.dashboard') }}" class="hover:text-primary-600">Admin Dashboard</a>
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mx-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
            </svg>
            <a href="{{ route('admin.users.index') }}" class="hover:text-primary-600">Staff Management</a>
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mx-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
            </svg>
            <span>Edit User</span>
        </div>
    </div>
@endsection

@section('content')
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <form action="{{ route('admin.users.update', $user->id) }}" method="POST" class="p-6 md:p-8">
            @csrf
            @method('PUT')
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Name -->
                <div>
                    <label for="name" class="form-label">Name <span class="text-red-500">*</span></label>
                    <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}" class="form-input mt-1 block w-full" required>
                    @error('name')
                        <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                    @enderror
                </div>
                
                <!-- Email -->
                <div>
                    <label for="email" class="form-label">Email <span class="text-red-500">*</span></label>
                    <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}" class="form-input mt-1 block w-full" required>
                    @error('email')
                        <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                    @enderror
                </div>
                
                <!-- Role -->
                <div>
                    <label for="role" class="form-label">Role <span class="text-red-500">*</span></label>
                    <select name="role" id="role" class="form-input mt-1 block w-full" required>
                        <option value="">Select Role</option>
                        <option value="admin" {{ old('role', $user->role) == 'admin' ? 'selected' : '' }}>Admin</option>
                        <option value="librarian" {{ old('role', $user->role) == 'librarian' ? 'selected' : '' }}>Librarian</option>
                        <option value="member" {{ old('role', $user->role) == 'member' ? 'selected' : '' }}>Member</option>
                    </select>
                    @error('role')
                        <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                    @enderror
                </div>
                
                <!-- Member ID (read-only for members) -->
                <div>
                    <label for="member_id" class="form-label">Member ID</label>
                    <input type="text" name="member_id" id="member_id" value="{{ old('member_id', $user->member_id) }}" class="form-input mt-1 block w-full" {{ $user->member_id ? 'readonly' : '' }}>
                    @error('member_id')
                        <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                    @enderror
                    @if($user->member_id)
                        <p class="text-xs text-gray-500 mt-1">Member ID is generated automatically and cannot be changed</p>
                    @endif
                </div>
                
                <!-- Phone Number -->
                <div>
                    <label for="phone_number" class="form-label">Phone Number</label>
                    <input type="text" name="phone_number" id="phone_number" value="{{ old('phone_number', $user->phone_number) }}" class="form-input mt-1 block w-full">
                    @error('phone_number')
                        <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                    @enderror
                </div>
                
                <!-- Password -->
                <div>
                    <label for="password" class="form-label">Password</label>
                    <input type="password" name="password" id="password" class="form-input mt-1 block w-full">
                    <p class="text-xs text-gray-500 mt-1">Leave blank to keep current password</p>
                    @error('password')
                        <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                    @enderror
                </div>
                
                <!-- Password Confirmation -->
                <div>
                    <label for="password_confirmation" class="form-label">Confirm Password</label>
                    <input type="password" name="password_confirmation" id="password_confirmation" class="form-input mt-1 block w-full">
                </div>
                
                <!-- Address -->
                <div class="md:col-span-2">
                    <label for="address" class="form-label">Address</label>
                    <textarea name="address" id="address" rows="3" class="form-input mt-1 block w-full">{{ old('address', $user->address) }}</textarea>
                    @error('address')
                        <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                    @enderror
                </div>
            </div>
            
            <div class="mt-6 flex items-center justify-end space-x-3">
                <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">
                    Cancel
                </a>
                <button type="submit" class="btn btn-primary">
                    Update User
                </button>
            </div>
        </form>
    </div>
@endsection
