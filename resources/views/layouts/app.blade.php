<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Digital Library') }} - @yield('title', 'Home')</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <!-- Page-specific styles -->
    @stack('styles')
    
    <style>
        /* Reuse subtle animated blob background from login, toned down for general pages */
        @keyframes blob {
            0% { transform: translate(0px, 0px) scale(1); }
            33% { transform: translate(30px, -50px) scale(1.06); }
            66% { transform: translate(-20px, 20px) scale(0.96); }
            100% { transform: translate(0px, 0px) scale(1); }
        }
        .animate-blob { animation: blob 10s infinite; }
        .animation-delay-2000 { animation-delay: 2s; }
        .animation-delay-4000 { animation-delay: 4s; }
    </style>
</head>
<body class="font-sans antialiased bg-gray-50 text-gray-900">
    <div class="min-h-screen flex flex-col relative overflow-hidden">
        @unless(Route::currentRouteName() == 'login' || Route::currentRouteName() == 'register')
            <!-- Global elegant background -->
            <div class="fixed inset-0 -z-10 pointer-events-none">
                <div class="absolute inset-0 bg-gradient-to-br from-blue-50 via-indigo-50 to-purple-50"></div>
                <div class="absolute -top-40 -right-40 w-80 h-80 bg-purple-300/40 rounded-full mix-blend-multiply filter blur-2xl opacity-60 animate-blob"></div>
                <div class="absolute -bottom-40 -left-40 w-80 h-80 bg-blue-300/40 rounded-full mix-blend-multiply filter blur-2xl opacity-60 animate-blob animation-delay-2000"></div>
                <div class="absolute top-1/3 left-1/4 w-72 h-72 bg-pink-300/30 rounded-full mix-blend-multiply filter blur-2xl opacity-60 animate-blob animation-delay-4000"></div>
            </div>
        @endunless
        @unless(Route::currentRouteName() == 'login' || Route::currentRouteName() == 'register')
            @include('partials.navigation')
        @endunless
        
        <!-- Page Header -->
        @hasSection('header')
            <header class="bg-white shadow">
                <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                    @yield('header')
                </div>
            </header>
        @endif
        
        <!-- Content -->
        @if(Route::currentRouteName() == 'login' || Route::currentRouteName() == 'register')
            <!-- Auth pages: full screen without max-width -->
            <main class="flex-grow">
                @yield('content')
            </main>
        @else
            <!-- Regular pages: with container -->
            <main class="flex-grow py-6">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    @if(session('success'))
                        <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
                            <span class="block sm:inline">{{ session('success') }}</span>
                        </div>
                    @endif
                    
                    @if(session('error'))
                        <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
                            <span class="block sm:inline">{{ session('error') }}</span>
                        </div>
                    @endif
                    
                    @yield('content')
                </div>
            </main>
        @endif
        
        <!-- Footer Section (full width) -->
        @unless(Route::currentRouteName() == 'login' || Route::currentRouteName() == 'register')
            @hasSection('footer')
                @yield('footer')
            @endif
        @endunless
    </div>
    
    @stack('scripts')
</body>
</html>
