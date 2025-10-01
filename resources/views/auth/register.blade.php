@extends('layouts.app')

@section('title', 'Register')

@section('content')
<div class="flex min-h-full flex-col justify-center py-12 sm:px-6 lg:px-8">
    <div class="sm:mx-auto sm:w-full sm:max-w-md">
        <h2 class="mt-6 text-center text-2xl font-bold leading-9 tracking-tight text-gray-900">Create your account</h2>
    </div>

    <div class="mt-10 sm:mx-auto sm:w-full sm:max-w-md">
        <div class="bg-white px-6 py-8 shadow sm:rounded-lg sm:px-12">
            <form class="space-y-6" method="POST" action="{{ route('register') }}">
                @csrf

                <div>
                    <label for="name" class="form-label">{{ __('Name') }}</label>
                    <div class="mt-2">
                        <input id="name" type="text" name="name" value="{{ old('name') }}" required autocomplete="name" autofocus
                            class="form-input block w-full @error('name') border-red-500 @enderror">
                        
                        @error('name')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label for="email" class="form-label">{{ __('Email Address') }}</label>
                    <div class="mt-2">
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="email"
                            class="form-input block w-full @error('email') border-red-500 @enderror">
                        
                        @error('email')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label for="password" class="form-label">{{ __('Password') }}</label>
                    <div class="mt-2">
                        <input id="password" type="password" name="password" required autocomplete="new-password"
                            class="form-input block w-full @error('password') border-red-500 @enderror">
                        
                        @error('password')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label for="password-confirm" class="form-label">{{ __('Confirm Password') }}</label>
                    <div class="mt-2">
                        <input id="password-confirm" type="password" name="password_confirmation" required autocomplete="new-password"
                            class="form-input block w-full">
                    </div>
                </div>

                <div>
                    <button type="submit" class="btn btn-primary w-full">
                        {{ __('Register') }}
                    </button>
                </div>
            </form>
        </div>

        <p class="mt-10 text-center text-sm text-gray-500">
            Already have an account?
            <a href="{{ route('login') }}" class="font-medium text-primary-600 hover:text-primary-500">
                Login here
            </a>
        </p>
    </div>
</div>
@endsection
