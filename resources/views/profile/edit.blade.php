@extends('layouts.app')

@section('title', 'My Profile')

@section('header')
    <h1 class="text-2xl font-semibold text-gray-900">My Profile</h1>
@endsection

@section('content')
    <div class="grid grid-cols-1 {{ auth()->user()->isAdmin() || auth()->user()->isLibrarian() ? '' : 'lg:grid-cols-3' }} gap-6">
        <!-- Profile Information -->
        <div class="{{ auth()->user()->isAdmin() || auth()->user()->isLibrarian() ? '' : 'lg:col-span-2' }}">
            <div class="bg-white shadow overflow-hidden sm:rounded-lg">
                <div class="px-4 py-5 sm:px-6 flex justify-between items-center">
                    <div>
                        <h3 class="text-lg leading-6 font-medium text-gray-900">Profile Information</h3>
                        <p class="mt-1 max-w-2xl text-sm text-gray-500">Your personal details and account information.</p>
                    </div>
                    <button type="button" onclick="toggleEditMode()" class="btn btn-secondary">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-1" viewBox="0 0 20 20" fill="currentColor">
                            <path d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z" />
                        </svg>
                        Edit
                    </button>
                </div>
                
                <!-- View Mode -->
                <div id="view-mode">
                    <dl>
                        <div class="bg-gray-50 px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                            <dt class="text-sm font-medium text-gray-500">Profile Picture</dt>
                            <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">
                                @if(auth()->user()->profile_picture)
                                    <img class="h-20 w-20 rounded-full object-cover" src="{{ asset('storage/' . auth()->user()->profile_picture) }}" alt="Profile">
                                @else
                                    <img class="h-20 w-20 rounded-full" src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}&background=3073ff&color=fff&size=128" alt="Profile">
                                @endif
                            </dd>
                        </div>
                        <div class="bg-white px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                            <dt class="text-sm font-medium text-gray-500">Full name</dt>
                            <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">{{ auth()->user()->name }}</dd>
                        </div>
                        <div class="bg-white px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                            <dt class="text-sm font-medium text-gray-500">Email address</dt>
                            <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">{{ auth()->user()->email }}</dd>
                        </div>
                        @if(auth()->user()->member_id)
                        <div class="bg-gray-50 px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                            <dt class="text-sm font-medium text-gray-500">Member ID</dt>
                            <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">
                                <span class="font-mono font-bold text-primary-600">{{ auth()->user()->member_id }}</span>
                                <p class="text-xs text-gray-500 mt-1">Show this ID to librarian when borrowing books</p>
                            </dd>
                        </div>
                        @endif
                        <div class="bg-white px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                            <dt class="text-sm font-medium text-gray-500">Phone Number</dt>
                            <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">{{ auth()->user()->phone_number ?? '-' }}</dd>
                        </div>
                        <div class="bg-gray-50 px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                            <dt class="text-sm font-medium text-gray-500">Address</dt>
                            <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">{{ auth()->user()->address ?? '-' }}</dd>
                        </div>
                        <div class="bg-gray-50 px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                            <dt class="text-sm font-medium text-gray-500">Account type</dt>
                            <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">
                                @if(auth()->user()->is_admin)
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-purple-100 text-purple-800">
                                        Administrator
                                    </span>
                                @else
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">
                                        Member
                                    </span>
                                @endif
                            </dd>
                        </div>
                        <div class="bg-white px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                            <dt class="text-sm font-medium text-gray-500">Joined on</dt>
                            <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">{{ auth()->user()->created_at->format('F d, Y') }}</dd>
                        </div>
                    </dl>
                </div>
                
                <!-- Edit Mode -->
                <div id="edit-mode" class="hidden">
                    <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data" class="p-6 space-y-6">
                        @csrf
                        @method('PUT')
                        
                        <!-- Profile Picture -->
                        <div>
                            <label class="form-label">Profile Picture</label>
                            <div class="mt-2 flex items-center space-x-6">
                                <div class="flex-shrink-0">
                                    @if(auth()->user()->profile_picture)
                                        <img id="preview-image" class="h-24 w-24 rounded-full object-cover" src="{{ asset('storage/' . auth()->user()->profile_picture) }}" alt="Profile">
                                    @else
                                        <img id="preview-image" class="h-24 w-24 rounded-full" src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}&background=3073ff&color=fff&size=128" alt="Profile">
                                    @endif
                                </div>
                                <div class="flex-1">
                                    <input type="file" name="profile_picture" id="profile_picture" accept="image/*" class="form-input" onchange="previewProfilePicture(event)">
                                    <p class="mt-1 text-xs text-gray-500">JPG, PNG, GIF up to 10MB</p>
                                    @error('profile_picture')
                                        <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        
                        <!-- Name -->
                        <div>
                            <label for="name" class="form-label">Name</label>
                            <input type="text" name="name" id="name" value="{{ old('name', auth()->user()->name) }}" class="form-input mt-1 block w-full" required>
                            @error('name')
                                <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                            @enderror
                        </div>
                        
                        <!-- Email -->
                        <div>
                            <label for="email" class="form-label">Email</label>
                            <input type="email" name="email" id="email" value="{{ old('email', auth()->user()->email) }}" class="form-input mt-1 block w-full" required>
                            @error('email')
                                <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                            @enderror
                        </div>
                        
                        <!-- Phone Number -->
                        <div>
                            <label for="phone_number" class="form-label">Phone Number</label>
                            <input type="text" name="phone_number" id="phone_number" value="{{ old('phone_number', auth()->user()->phone_number) }}" class="form-input mt-1 block w-full">
                            @error('phone_number')
                                <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                            @enderror
                        </div>
                        
                        <!-- Address -->
                        <div>
                            <label for="address" class="form-label">Address</label>
                            <textarea name="address" id="address" rows="3" class="form-input mt-1 block w-full">{{ old('address', auth()->user()->address) }}</textarea>
                            @error('address')
                                <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                            @enderror
                        </div>
                        
                        <!-- Buttons -->
                        <div class="flex justify-end space-x-2">
                            <button type="button" onclick="toggleEditMode()" class="btn btn-secondary">
                                Cancel
                            </button>
                            <button type="submit" class="btn btn-primary">
                                Save Changes
                            </button>
                        </div>
                    </form>
                </div>
            </div>
            
            <!-- Change Password -->
            <div class="bg-white shadow overflow-hidden sm:rounded-lg mt-6">
                <div class="px-4 py-5 sm:px-6">
                    <h3 class="text-lg leading-6 font-medium text-gray-900">Change Password</h3>
                    <p class="mt-1 max-w-2xl text-sm text-gray-500">Update your account password.</p>
                </div>
                <div class="p-6 border-t border-gray-200">
                    <form action="{{ route('profile.password') }}" method="POST" class="space-y-6">
                        @csrf
                        @method('PUT')
                        
                        <!-- Current Password -->
                        <div>
                            <label for="current_password" class="form-label">Current Password</label>
                            <input type="password" name="current_password" id="current_password" class="form-input mt-1 block w-full" required>
                        </div>
                        
                        <!-- New Password -->
                        <div>
                            <label for="password" class="form-label">New Password</label>
                            <input type="password" name="password" id="password" class="form-input mt-1 block w-full" required>
                        </div>
                        
                        <!-- Confirm Password -->
                        <div>
                            <label for="password_confirmation" class="form-label">Confirm New Password</label>
                            <input type="password" name="password_confirmation" id="password_confirmation" class="form-input mt-1 block w-full" required>
                        </div>
                        
                        <!-- Submit Button -->
                        <div class="flex justify-end">
                            <button type="submit" class="btn btn-primary">
                                Update Password
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        
        <!-- Stats Panel -->
        @if(!auth()->user()->isAdmin() && !auth()->user()->isLibrarian())
        <div class="lg:col-span-1">
            <div class="bg-white shadow overflow-hidden sm:rounded-lg">
                <div class="px-4 py-5 sm:px-6">
                    <h3 class="text-lg leading-6 font-medium text-gray-900">Account Statistics</h3>
                    <p class="mt-1 max-w-2xl text-sm text-gray-500">Your library activity statistics.</p>
                </div>
                <div class="border-t border-gray-200">
                    <dl>
                        <div class="bg-gray-50 px-4 py-5 sm:grid sm:grid-cols-2 sm:gap-4 sm:px-6">
                            <dt class="text-sm font-medium text-gray-500">Current Borrowings</dt>
                            <dd class="mt-1 text-sm text-gray-900 sm:mt-0">
                                {{ auth()->user()->borrowings()->whereNull('return_date')->count() }}
                            </dd>
                        </div>
                        <div class="bg-white px-4 py-5 sm:grid sm:grid-cols-2 sm:gap-4 sm:px-6">
                            <dt class="text-sm font-medium text-gray-500">Total Borrowings</dt>
                            <dd class="mt-1 text-sm text-gray-900 sm:mt-0">
                                {{ auth()->user()->borrowings()->count() }}
                            </dd>
                        </div>
                        <div class="bg-gray-50 px-4 py-5 sm:grid sm:grid-cols-2 sm:gap-4 sm:px-6">
                            <dt class="text-sm font-medium text-gray-500">Overdue Books</dt>
                            <dd class="mt-1 text-sm text-gray-900 sm:mt-0">
                                {{ auth()->user()->borrowings()->whereNull('return_date')->whereDate('due_date', '<', now())->count() }}
                            </dd>
                        </div>
                    </dl>
                </div>
            </div>
            
            <div class="mt-6">
                <a href="{{ route('user.borrowings') }}" class="btn btn-primary w-full flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-11a1 1 0 10-2 0v2H7a1 1 0 100 2h2v2a1 1 0 102 0v-2h2a1 1 0 100-2h-2V7z" clip-rule="evenodd" />
                    </svg>
                    View All My Borrowings
                </a>
            </div>
        </div>
        @endif
    </div>
    
    <script>
        function toggleEditMode() {
            const viewMode = document.getElementById('view-mode');
            const editMode = document.getElementById('edit-mode');
            
            if (viewMode.classList.contains('hidden')) {
                viewMode.classList.remove('hidden');
                editMode.classList.add('hidden');
            } else {
                viewMode.classList.add('hidden');
                editMode.classList.remove('hidden');
            }
        }

        function previewProfilePicture(event) {
            const input = event.target;
            const preview = document.getElementById('preview-image');
            
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                
                reader.onload = function(e) {
                    preview.src = e.target.result;
                };
                
                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>
@endsection
