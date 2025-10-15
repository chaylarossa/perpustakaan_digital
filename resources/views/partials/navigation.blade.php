<nav class="bg-white border-b border-gray-100 shadow">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <!-- Logo -->
            <div class="flex-shrink-0 flex items-center">
                <a href="{{ url('/') }}" class="flex items-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-primary-600" viewBox="0 0 20 20" fill="currentColor">
                        <path d="M9 4.804A1 1 0 0 0 7.998 4H5.997a2 2 0 0 0-2 2v12c0 1.105.895 2 2 2h8.001a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2h-2.002a1 1 0 0 0-1.001.804L10 7H8L9 4.804z"/>
                    </svg>
                    <span class="ml-2 text-xl font-bold text-gray-800">Pustaloka</span>
                </a>
            </div>            <!-- Navigation Links -->
            <div class="hidden space-x-8 sm:flex sm:items-center sm:ml-6">
                @auth
                    @if (Auth::user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'text-primary-600 bg-primary-50' : 'text-gray-600 hover:text-primary-600' }} px-3 py-2 rounded-md text-sm font-medium">Dashboard</a>
                        <a href="{{ route('admin.member-id.requests') }}" class="{{ request()->routeIs('admin.member-id.*') ? 'text-primary-600 bg-primary-50' : 'text-gray-600 hover:text-primary-600' }} px-3 py-2 rounded-md text-sm font-medium">Member ID Requests</a>
                        <a href="{{ route('books.index') }}" class="{{ request()->routeIs('books.*') || request()->routeIs('admin.books.*') ? 'text-primary-600 bg-primary-50' : 'text-gray-600 hover:text-primary-600' }} px-3 py-2 rounded-md text-sm font-medium">Books</a>
                        <a href="{{ route('admin.borrowings.index') }}" class="{{ request()->routeIs('admin.borrowings.*') ? 'text-primary-600 bg-primary-50' : 'text-gray-600 hover:text-primary-600' }} px-3 py-2 rounded-md text-sm font-medium">Borrowings</a>
                        <a href="{{ route('admin.users.index') }}" class="{{ request()->routeIs('admin.users.*') ? 'text-primary-600 bg-primary-50' : 'text-gray-600 hover:text-primary-600' }} px-3 py-2 rounded-md text-sm font-medium">Users</a>
                        <a href="{{ route('admin.reports') }}" class="{{ request()->routeIs('admin.reports*') ? 'text-primary-600 bg-primary-50' : 'text-gray-600 hover:text-primary-600' }} px-3 py-2 rounded-md text-sm font-medium">Reports</a>
                    @elseif (Auth::user()->isLibrarian())
                        <a href="{{ route('librarian.dashboard') }}" class="{{ request()->routeIs('librarian.dashboard') ? 'text-primary-600 bg-primary-50' : 'text-gray-600 hover:text-primary-600' }} px-3 py-2 rounded-md text-sm font-medium">Dashboard</a>
                        <a href="{{ route('librarian.borrowings') }}" class="{{ request()->routeIs('librarian.borrowings*') && !request()->routeIs('librarian.reports*') ? 'text-primary-600 bg-primary-50' : 'text-gray-600 hover:text-primary-600' }} px-3 py-2 rounded-md text-sm font-medium">Manage Borrowings</a>
                        <a href="{{ route('books.index') }}" class="{{ request()->routeIs('books.*') ? 'text-primary-600 bg-primary-50' : 'text-gray-600 hover:text-primary-600' }} px-3 py-2 rounded-md text-sm font-medium">Book Catalog</a>
                        <a href="{{ route('librarian.reports') }}" class="{{ request()->routeIs('librarian.reports*') ? 'text-primary-600 bg-primary-50' : 'text-gray-600 hover:text-primary-600' }} px-3 py-2 rounded-md text-sm font-medium">Reports</a>
                    @else
                        <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'text-primary-600 bg-primary-50' : 'text-gray-600 hover:text-primary-600' }} px-3 py-2 rounded-md text-sm font-medium">Dashboard</a>
                        <a href="{{ route('books.index') }}" class="{{ request()->routeIs('books.*') ? 'text-primary-600 bg-primary-50' : 'text-gray-600 hover:text-primary-600' }} px-3 py-2 rounded-md text-sm font-medium">Book Catalog</a>
                        <a href="{{ route('user.borrowings') }}" class="{{ request()->routeIs('user.borrowings') ? 'text-primary-600 bg-primary-50' : 'text-gray-600 hover:text-primary-600' }} px-3 py-2 rounded-md text-sm font-medium">My Borrowings</a>
                        
                        <!-- Notifications Bell -->
                        <a href="{{ route('notifications.index') }}" class="relative {{ request()->routeIs('notifications.*') ? 'text-primary-600' : 'text-gray-600 hover:text-primary-600' }} px-3 py-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                            </svg>
                            @if(auth()->user()->unreadNotificationsCount() > 0)
                                <span class="absolute top-1 right-1 inline-flex items-center justify-center px-2 py-1 text-xs font-bold leading-none text-white transform translate-x-1/2 -translate-y-1/2 bg-red-600 rounded-full">
                                    {{ auth()->user()->unreadNotificationsCount() }}
                                </span>
                            @endif
                        </a>
                    @endif
                @else
                    <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'text-primary-600 bg-primary-50' : 'text-gray-600 hover:text-primary-600' }} px-3 py-2 rounded-md text-sm font-medium">Home</a>
                    <a href="{{ route('books.index') }}" class="{{ request()->routeIs('books.*') ? 'text-primary-600 bg-primary-50' : 'text-gray-600 hover:text-primary-600' }} px-3 py-2 rounded-md text-sm font-medium">Book Catalog</a>
                @endauth
            </div>

            <!-- User Menu -->
            <div class="hidden sm:flex sm:items-center sm:ml-6">
                @guest
                    @if (Route::has('login'))
                        <a href="{{ route('login') }}" class="ml-4 btn btn-primary">{{ __('Login') }}</a>
                    @endif

                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="ml-4 text-gray-600 hover:text-primary-600 px-3 py-2 rounded-md text-sm font-medium">{{ __('Register') }}</a>
                    @endif
                @else
                    <div class="ml-3 relative">
                        <div>
                            <button type="button" class="flex items-center text-sm font-medium text-gray-700 hover:text-primary-600 focus:outline-none transition duration-150 ease-in-out" id="user-menu-button" aria-expanded="false" aria-haspopup="true" onclick="document.getElementById('user-menu').classList.toggle('hidden')">
                                <img class="h-8 w-8 rounded-full object-cover mr-2" src="{{ Auth::user()->profile_picture ? asset('storage/' . Auth::user()->profile_picture) : 'https://ui-avatars.com/api/?name=' . urlencode(Auth::user()->name) . '&background=3073ff&color=fff' }}" alt="{{ Auth::user()->name }}">
                                <span class="mr-2">{{ Auth::user()->name }}</span>
                                <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </button>
                        </div>
                          <div class="hidden origin-top-right absolute right-0 mt-2 w-48 rounded-md shadow-lg py-1 bg-white ring-1 ring-black ring-opacity-5 z-10" role="menu" aria-orientation="vertical" aria-labelledby="user-menu-button" id="user-menu">
                            <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100" role="menuitem">Profile Settings</a>
                            <a href="{{ route('logout') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100" role="menuitem"
                                onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                {{ __('Logout') }}
                            </a>

                            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">
                                @csrf
                            </form>
                        </div>
                    </div>
                @endguest
            </div>
            
            <!-- Mobile menu button -->
            <div class="flex items-center sm:hidden">
                <button type="button" class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-primary-600 hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-inset focus:ring-primary-500" aria-controls="mobile-menu" aria-expanded="false" onclick="document.getElementById('mobile-menu').classList.toggle('hidden')">
                    <span class="sr-only">Open main menu</span>
                    <svg class="h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
            </div>
        </div>
    </div>
      <!-- Mobile menu -->
    <div class="hidden sm:hidden" id="mobile-menu">
        <div class="pt-2 pb-3 space-y-1">
            @auth
                @if (Auth::user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'text-primary-600 bg-primary-50' : 'text-gray-600 hover:text-primary-600' }} block px-3 py-2 rounded-md text-base font-medium">Dashboard</a>
                    <a href="{{ route('admin.member-id.requests') }}" class="{{ request()->routeIs('admin.member-id.*') ? 'text-primary-600 bg-primary-50' : 'text-gray-600 hover:text-primary-600' }} block px-3 py-2 rounded-md text-base font-medium">Member ID Requests</a>
                    <a href="{{ route('books.index') }}" class="{{ request()->routeIs('books.*') || request()->routeIs('admin.books.*') ? 'text-primary-600 bg-primary-50' : 'text-gray-600 hover:text-primary-600' }} block px-3 py-2 rounded-md text-base font-medium">Books</a>
                    <a href="{{ route('admin.borrowings.index') }}" class="{{ request()->routeIs('admin.borrowings.*') ? 'text-primary-600 bg-primary-50' : 'text-gray-600 hover:text-primary-600' }} block px-3 py-2 rounded-md text-base font-medium">Borrowings</a>
                    <a href="{{ route('admin.users.index') }}" class="{{ request()->routeIs('admin.users.*') ? 'text-primary-600 bg-primary-50' : 'text-gray-600 hover:text-primary-600' }} block px-3 py-2 rounded-md text-base font-medium">Users</a>
                    <a href="{{ route('admin.reports') }}" class="{{ request()->routeIs('admin.reports*') ? 'text-primary-600 bg-primary-50' : 'text-gray-600 hover:text-primary-600' }} block px-3 py-2 rounded-md text-base font-medium">Reports</a>
                @elseif (Auth::user()->isLibrarian())
                    <a href="{{ route('librarian.dashboard') }}" class="{{ request()->routeIs('librarian.dashboard') ? 'text-primary-600 bg-primary-50' : 'text-gray-600 hover:text-primary-600' }} block px-3 py-2 rounded-md text-base font-medium">Dashboard</a>
                    <a href="{{ route('librarian.borrowings') }}" class="{{ request()->routeIs('librarian.borrowings*') && !request()->routeIs('librarian.reports*') ? 'text-primary-600 bg-primary-50' : 'text-gray-600 hover:text-primary-600' }} block px-3 py-2 rounded-md text-base font-medium">Manage Borrowings</a>
                    <a href="{{ route('books.index') }}" class="{{ request()->routeIs('books.*') ? 'text-primary-600 bg-primary-50' : 'text-gray-600 hover:text-primary-600' }} block px-3 py-2 rounded-md text-base font-medium">Book Catalog</a>
                    <a href="{{ route('librarian.reports') }}" class="{{ request()->routeIs('librarian.reports*') ? 'text-primary-600 bg-primary-50' : 'text-gray-600 hover:text-primary-600' }} block px-3 py-2 rounded-md text-base font-medium">Reports</a>
                @else
                    <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'text-primary-600 bg-primary-50' : 'text-gray-600 hover:text-primary-600' }} block px-3 py-2 rounded-md text-base font-medium">Dashboard</a>
                    <a href="{{ route('books.index') }}" class="{{ request()->routeIs('books.*') ? 'text-primary-600 bg-primary-50' : 'text-gray-600 hover:text-primary-600' }} block px-3 py-2 rounded-md text-base font-medium">Book Catalog</a>
                    <a href="{{ route('user.borrowings') }}" class="{{ request()->routeIs('user.borrowings') ? 'text-primary-600 bg-primary-50' : 'text-gray-600 hover:text-primary-600' }} block px-3 py-2 rounded-md text-base font-medium">My Borrowings</a>
                @endif
            @else
                <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'text-primary-600 bg-primary-50' : 'text-gray-600 hover:text-primary-600' }} block px-3 py-2 rounded-md text-base font-medium">Home</a>
                <a href="{{ route('books.index') }}" class="{{ request()->routeIs('books.*') ? 'text-primary-600 bg-primary-50' : 'text-gray-600 hover:text-primary-600' }} block px-3 py-2 rounded-md text-base font-medium">Book Catalog</a>
            @endauth
        </div>
        <div class="pt-4 pb-3 border-t border-gray-200">
            @guest
                <div class="space-y-1">
                    @if (Route::has('login'))
                        <a href="{{ route('login') }}" class="block px-4 py-2 text-base font-medium text-gray-600 hover:text-primary-600">Login</a>
                    @endif
                    
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="block px-4 py-2 text-base font-medium text-gray-600 hover:text-primary-600">Register</a>
                    @endif
                </div>
            @else
                <div class="px-4 flex items-center">
                    <div class="flex-shrink-0">
                        <img class="h-10 w-10 rounded-full object-cover" src="{{ Auth::user()->profile_picture ? asset('storage/' . Auth::user()->profile_picture) : 'https://ui-avatars.com/api/?name=' . urlencode(Auth::user()->name) . '&background=3073ff&color=fff' }}" alt="{{ Auth::user()->name }}">
                    </div>
                    <div class="ml-3">
                        <div class="text-base font-medium text-gray-800">{{ Auth::user()->name }}</div>
                        <div class="text-sm font-medium text-gray-500">{{ Auth::user()->email }}</div>
                    </div>
                </div>                <div class="mt-3 space-y-1">
                    <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-base font-medium text-gray-600 hover:text-primary-600">Profile Settings</a>
                    <a href="{{ route('logout') }}" class="block px-4 py-2 text-base font-medium text-gray-600 hover:text-primary-600"
                       onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                        {{ __('Logout') }}
                    </a>
                </div>
            @endguest
        </div>
    </div>
</nav>
