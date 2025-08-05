<!-- Navigation Bar -->
<nav x-data="{ open: false, profileOpen: false }" class="bg-white dark:bg-slate-800 shadow-lg border-b border-slate-200 dark:border-slate-700 fixed w-full top-0 z-40">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <!-- Logo and Brand -->
            <div class="flex items-center">
                <div class="flex-shrink-0 flex items-center">
                    <!-- Mobile menu button -->
                    <button @click="open = !open" class="lg:hidden inline-flex items-center justify-center p-2 rounded-md text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white hover:bg-slate-100 dark:hover:bg-slate-700 transition-colors duration-200">
                        <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                            <path :class="{'hidden': open, 'inline-flex': !open }" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                            <path :class="{'hidden': !open, 'inline-flex': open }" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                    
                    <!-- Logo -->
                    <a href="{{ auth()->check() ? route('admin.dashboard') : route('home') }}" class="flex items-center ml-2 lg:ml-0">
                        <div class="w-8 h-8 bg-gradient-to-br from-blue-600 to-teal-600 rounded-lg flex items-center justify-center mr-3">
                            <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/>
                            </svg>
                        </div>
                        <span class="text-xl font-bold bg-gradient-to-r from-blue-600 to-teal-600 bg-clip-text text-transparent">
                            NetRator
                        </span>
                    </a>
                </div>

                <!-- Desktop Navigation -->
                <div class="hidden lg:ml-10 lg:flex lg:space-x-8">
                    @auth
                        @if(auth()->user()->hasRole(['admin', 'operator']))
                            <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'nav-link-active' : '' }}">
                                Dashboard
                            </a>
                            <a href="{{ route('admin.plans.index') }}" class="nav-link {{ request()->routeIs('admin.plans.*') ? 'nav-link-active' : '' }}">
                                Plans
                            </a>
                            <a href="{{ route('admin.vouchers.index') }}" class="nav-link {{ request()->routeIs('admin.vouchers.*') ? 'nav-link-active' : '' }}">
                                Vouchers
                            </a>
                            <a href="{{ route('admin.payments.index') }}" class="nav-link {{ request()->routeIs('admin.payments.*') ? 'nav-link-active' : '' }}">
                                Payments
                            </a>
                            <a href="{{ route('admin.sessions.index') }}" class="nav-link {{ request()->routeIs('admin.sessions.*') ? 'nav-link-active' : '' }}">
                                Sessions
                            </a>
                            <a href="{{ route('admin.reports.index') }}" class="nav-link {{ request()->routeIs('admin.reports.*') ? 'nav-link-active' : '' }}">
                                Reports
                            </a>
                        @else
                            <a href="{{ route('user.dashboard') }}" class="nav-link {{ request()->routeIs('user.dashboard') ? 'nav-link-active' : '' }}">
                                Dashboard
                            </a>
                            <a href="{{ route('plans.index') }}" class="nav-link {{ request()->routeIs('plans.*') ? 'nav-link-active' : '' }}">
                                Plans
                            </a>
                            <a href="{{ route('payments.history') }}" class="nav-link {{ request()->routeIs('payments.*') ? 'nav-link-active' : '' }}">
                                Payments
                            </a>
                            <a href="{{ route('vouchers.index') }}" class="nav-link {{ request()->routeIs('vouchers.*') ? 'nav-link-active' : '' }}">
                                Vouchers
                            </a>
                        @endif
                    @endauth
                </div>
            </div>

            <!-- Right Side -->
            <div class="flex items-center space-x-4">
                <!-- Dark Mode Toggle -->
                <button @click="toggleDarkMode()" class="p-2 rounded-lg text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white hover:bg-slate-100 dark:hover:bg-slate-700 transition-colors duration-200">
                    <svg x-show="!darkMode" class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 2a1 1 0 011 1v1a1 1 0 11-2 0V3a1 1 0 011-1zm4 8a4 4 0 11-8 0 4 4 0 018 0zm-.464 4.95l.707.707a1 1 0 001.414-1.414l-.707-.707a1 1 0 00-1.414 1.414zm2.12-10.607a1 1 0 010 1.414l-.706.707a1 1 0 11-1.414-1.414l.707-.707a1 1 0 011.414 0zM17 11a1 1 0 100-2h-1a1 1 0 100 2h1zm-7 4a1 1 0 011 1v1a1 1 0 11-2 0v-1a1 1 0 011-1zM5.05 6.464A1 1 0 106.465 5.05l-.708-.707a1 1 0 00-1.414 1.414l.707.707zm1.414 8.486l-.707.707a1 1 0 01-1.414-1.414l.707-.707a1 1 0 011.414 1.414zM4 11a1 1 0 100-2H3a1 1 0 000 2h1z" clip-rule="evenodd"/>
                    </svg>
                    <svg x-show="darkMode" class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M17.293 13.293A8 8 0 016.707 2.707a8.001 8.001 0 1010.586 10.586z"/>
                    </svg>
                </button>

                @auth
                    <!-- Notifications -->
                    <div class="relative">
                        <button class="p-2 rounded-lg text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white hover:bg-slate-100 dark:hover:bg-slate-700 transition-colors duration-200 relative">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M10 2a6 6 0 00-6 6v3.586l-.707.707A1 1 0 004 14h12a1 1 0 00.707-1.707L16 11.586V8a6 6 0 00-6-6zM10 18a3 3 0 01-3-3h6a3 3 0 01-3 3z"/>
                            </svg>
                            <span class="absolute top-1 right-1 w-2 h-2 bg-red-500 rounded-full"></span>
                        </button>
                    </div>

                    <!-- User Profile Dropdown -->
                    <div class="relative" x-data="{ open: false }" @click.away="open = false">
                        <button @click="open = !open" class="flex items-center space-x-3 p-2 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-700 transition-colors duration-200">
                            <div class="w-8 h-8 bg-gradient-to-br from-blue-500 to-teal-500 rounded-full flex items-center justify-center">
                                <span class="text-white text-sm font-semibold">
                                    {{ substr(auth()->user()->name, 0, 1) }}
                                </span>
                            </div>
                            <div class="hidden md:block text-left">
                                <div class="text-sm font-medium text-slate-900 dark:text-white">{{ auth()->user()->name }}</div>
                                <div class="text-xs text-slate-500 dark:text-slate-400">
                                    @if(auth()->user()->hasRole('admin'))
                                        Administrator
                                    @elseif(auth()->user()->hasRole('operator'))
                                        Operator
                                    @else
                                        User
                                    @endif
                                </div>
                            </div>
                            <svg class="w-4 h-4 text-slate-400" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"/>
                            </svg>
                        </button>

                        <!-- Dropdown Menu -->
                        <div x-show="open" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100" x-transition:leave="transition ease-in duration-75" x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-95" class="absolute right-0 mt-2 w-56 rounded-lg shadow-lg bg-white dark:bg-slate-800 ring-1 ring-black ring-opacity-5 focus:outline-none z-50">
                            <div class="py-1">
                                <a href="#" class="dropdown-item">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"/>
                                    </svg>
                                    Profile Settings
                                </a>
                                
                                @if(auth()->user()->hasRole(['admin', 'operator']))
                                    <a href="{{ route('admin.dashboard') }}" class="dropdown-item">
                                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M3 4a1 1 0 011-1h12a1 1 0 011 1v2a1 1 0 01-1 1H4a1 1 0 01-1-1V4zM3 10a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H4a1 1 0 01-1-1v-6zM14 9a1 1 0 00-1 1v6a1 1 0 001 1h2a1 1 0 001-1v-6a1 1 0 00-1-1h-2z"/>
                                        </svg>
                                        Admin Dashboard
                                    </a>
                                @endif
                                
                                <div class="border-t border-slate-200 dark:border-slate-600 my-1"></div>
                                
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item w-full text-left text-red-600 dark:text-red-400">
                                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M3 3a1 1 0 00-1 1v12a1 1 0 102 0V4a1 1 0 00-1-1zm10.293 9.293a1 1 0 001.414 1.414l3-3a1 1 0 000-1.414l-3-3a1 1 0 10-1.414 1.414L14.586 9H7a1 1 0 100 2h7.586l-1.293 1.293z" clip-rule="evenodd"/>
                                        </svg>
                                        Sign Out
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @else
                    <!-- Guest Navigation -->
                    <div class="flex items-center space-x-4">
                        <a href="{{ route('login') }}" class="text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white font-medium transition-colors duration-200">
                            Sign In
                        </a>
                        <a href="{{ route('register') }}" class="bg-gradient-to-r from-blue-600 to-teal-600 text-white px-4 py-2 rounded-lg font-medium hover:from-blue-700 hover:to-teal-700 transition-all duration-200 shadow-lg hover:shadow-xl">
                            Get Started
                        </a>
                    </div>
                @endauth
            </div>
        </div>
    </div>

    <!-- Mobile Navigation Menu -->
    <div x-show="open" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100" x-transition:leave="transition ease-in duration-75" x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-95" class="lg:hidden bg-white dark:bg-slate-800 border-t border-slate-200 dark:border-slate-700">
        <div class="px-4 pt-2 pb-4 space-y-1">
            @auth
                @if(auth()->user()->hasRole(['admin', 'operator']))
                    <a href="{{ route('admin.dashboard') }}" class="mobile-nav-link {{ request()->routeIs('admin.dashboard') ? 'mobile-nav-link-active' : '' }}">
                        Dashboard
                    </a>
                    <a href="{{ route('admin.plans.index') }}" class="mobile-nav-link {{ request()->routeIs('admin.plans.*') ? 'mobile-nav-link-active' : '' }}">
                        Plans
                    </a>
                    <a href="{{ route('admin.vouchers.index') }}" class="mobile-nav-link {{ request()->routeIs('admin.vouchers.*') ? 'mobile-nav-link-active' : '' }}">
                        Vouchers
                    </a>
                    <a href="{{ route('admin.payments.index') }}" class="mobile-nav-link {{ request()->routeIs('admin.payments.*') ? 'mobile-nav-link-active' : '' }}">
                        Payments
                    </a>
                    <a href="{{ route('admin.sessions.index') }}" class="mobile-nav-link {{ request()->routeIs('admin.sessions.*') ? 'mobile-nav-link-active' : '' }}">
                        Sessions
                    </a>
                    <a href="{{ route('admin.reports.index') }}" class="mobile-nav-link {{ request()->routeIs('admin.reports.*') ? 'mobile-nav-link-active' : '' }}">
                        Reports
                    </a>
                @else
                    <a href="{{ route('user.dashboard') }}" class="mobile-nav-link {{ request()->routeIs('user.dashboard') ? 'mobile-nav-link-active' : '' }}">
                        Dashboard
                    </a>
                    <a href="{{ route('plans.index') }}" class="mobile-nav-link {{ request()->routeIs('plans.*') ? 'mobile-nav-link-active' : '' }}">
                        Plans
                    </a>
                    <a href="{{ route('payments.history') }}" class="mobile-nav-link {{ request()->routeIs('payments.*') ? 'mobile-nav-link-active' : '' }}">
                        Payments
                    </a>
                    <a href="{{ route('vouchers.index') }}" class="mobile-nav-link {{ request()->routeIs('vouchers.*') ? 'mobile-nav-link-active' : '' }}">
                        Vouchers
                    </a>
                @endif
            @endauth
        </div>
    </div>
</nav>

<style>
    .nav-link {
        @apply inline-flex items-center px-1 pt-1 text-sm font-medium text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white transition-colors duration-200 border-b-2 border-transparent hover:border-slate-300 dark:hover:border-slate-600;
    }
    
    .nav-link-active {
        @apply text-blue-600 dark:text-blue-400 border-blue-600 dark:border-blue-400;
    }
    
    .mobile-nav-link {
        @apply block px-4 py-2 text-base font-medium text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white hover:bg-slate-100 dark:hover:bg-slate-700 rounded-lg transition-colors duration-200;
    }
    
    .mobile-nav-link-active {
        @apply text-blue-600 dark:text-blue-400 bg-blue-50 dark:bg-blue-900/20;
    }
    
    .dropdown-item {
        @apply flex items-center space-x-3 px-4 py-2 text-sm text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700 hover:text-slate-900 dark:hover:text-white transition-colors duration-200;
    }
</style>
