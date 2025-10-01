@extends('layouts.app')

@section('title', 'Login')

@section('content')
<div class="flex min-h-full flex-col justify-center py-12 sm:px-6 lg:px-8">
    <div class="sm:mx-auto sm:w-full sm:max-w-md">
        <h2 class="mt-6 text-center text-2xl font-bold leading-9 tracking-tight text-gray-900">Login to your account</h2>
    </div>

    <div class="mt-10 sm:mx-auto sm:w-full sm:max-w-md">
        <div class="bg-white px-6 py-8 shadow sm:rounded-lg sm:px-12">
            <form class="space-y-6" method="POST" action="{{ route('login') }}">
                @csrf

                <div>
                    <label for="email" class="form-label">{{ __('Email Address') }}</label>
                    <div class="mt-2">
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus
                            class="form-input block w-full @error('email') border-red-500 @enderror">
                        
                        @error('email')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label for="password" class="form-label">{{ __('Password') }}</label>                    <div class="mt-2">
                        <input id="password" type="password" name="password" required autocomplete="current-password"
                            class="form-input block w-full @error('password') border-red-500 @enderror">
                        
                        @error('password')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <input id="remember" name="remember" type="checkbox" class="h-4 w-4 rounded border-gray-300 text-primary-600 focus:ring-primary-600" {{ old('remember') ? 'checked' : '' }}>
                        <label for="remember" class="ml-3 block text-sm leading-6 text-gray-700">{{ __('Remember Me') }}</label>
                    </div>

                    @if (Route::has('password.request'))
                        <div class="text-sm leading-6">
                            <a href="{{ route('password.request') }}" class="font-medium text-primary-600 hover:text-primary-500">
                                {{ __('Forgot Your Password?') }}
                            </a>
                        </div>
                    @endif
                </div>

                <div>
                    <button type="submit" class="btn btn-primary w-full">
                        {{ __('Login') }}
                    </button>
                </div>
            </form>

            <div class="mt-6">
                <div class="relative">
                    <div class="absolute inset-0 flex items-center">
                        <div class="w-full border-t border-gray-300"></div>
                    </div>
                    <div class="relative flex justify-center text-sm font-medium leading-6">
                        <span class="bg-white px-6 text-gray-900">Or continue with</span>
                    </div>
                </div>

                <div class="mt-6 grid grid-cols-1 gap-4">
                    <a href="#" class="flex w-full items-center justify-center gap-3 rounded-md bg-gray-800 px-3 py-2 text-white hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-gray-700 focus:ring-offset-2">
                        <span class="text-sm font-medium">Google</span>
                    </a>
                </div>
            </div>
        </div>

        <p class="mt-10 text-center text-sm text-gray-500">
            Not a member?
            <a href="{{ route('register') }}" class="font-medium text-primary-600 hover:text-primary-500">
                Register now
            </a>
        </p>
    </div>
</div>
@endsection
