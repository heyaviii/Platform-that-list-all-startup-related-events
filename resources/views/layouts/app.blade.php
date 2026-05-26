<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>StartupSphere - Modern Event Hub</title>

        <!-- Google Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

        <!-- Tailwind CSS & JS Compilation -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        
        <style>
            body {
                font-family: 'Plus Jakarta Sans', sans-serif;
            }
            h1, h2, h3, h4, h5, h6 {
                font-family: 'Outfit', sans-serif;
            }
            .glassmorphism {
                background: rgba(255, 255, 255, 0.8);
                backdrop-filter: blur(12px);
                border: 1px solid rgba(226, 232, 240, 0.8);
            }
            .dark .glassmorphism {
                background: rgba(15, 23, 42, 0.6);
                border: 1px solid rgba(51, 65, 85, 0.4);
            }
            .sidebar-gradient {
                background: linear-gradient(180deg, rgba(248, 250, 252, 0.95) 0%, rgba(241, 245, 249, 0.9) 100%);
            }
            .dark .sidebar-gradient {
                background: linear-gradient(180deg, rgba(15, 23, 42, 0.95) 0%, rgba(88, 28, 135, 0.15) 100%);
            }
            .custom-scrollbar::-webkit-scrollbar {
                width: 6px;
            }
            .custom-scrollbar::-webkit-scrollbar-track {
                background: transparent;
            }
            .dark .custom-scrollbar::-webkit-scrollbar-track {
                background: #090d16;
            }
            .custom-scrollbar::-webkit-scrollbar-thumb {
                background: #cbd5e1;
                border-radius: 3px;
            }
            .dark .custom-scrollbar::-webkit-scrollbar-thumb {
                background: #334155;
            }
        </style>
        <script>
            if (localStorage.getItem('theme') === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
                document.documentElement.classList.add('dark');
            } else {
                document.documentElement.classList.remove('dark');
            }
        </script>
    </head>
    <body class="font-sans antialiased bg-slate-50 dark:bg-slate-950 text-slate-900 dark:text-slate-100 overflow-x-hidden min-h-screen flex flex-col md:flex-row transition-colors duration-300">
        
        <!-- Mobile Header -->
        <div class="md:hidden flex items-center justify-between px-6 py-4 bg-slate-900 border-b border-slate-800 w-full z-50">
            <a href="{{ route('dashboard') }}" class="flex items-center space-x-2">
                <span class="p-2 bg-gradient-to-tr from-purple-600 to-indigo-600 rounded-lg text-white font-bold text-lg shadow-lg shadow-purple-500/20">SS</span>
                <span class="text-xl font-bold bg-gradient-to-r from-purple-400 to-indigo-400 bg-clip-text text-transparent tracking-wide">StartupSphere</span>
            </a>
            <button id="mobile-menu-toggle" class="text-slate-300 hover:text-white focus:outline-none">
                <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                    <path class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </button>
        </div>

        <!-- Sidebar -->
        <aside id="sidebar" class="fixed inset-y-0 left-0 transform -translate-x-full md:translate-x-0 transition duration-300 ease-in-out z-40 w-64 sidebar-gradient border-r border-slate-800/80 p-6 flex flex-col justify-between shrink-0 h-screen md:sticky">
            <div class="flex flex-col h-full justify-between">
                <div>
                    <!-- Logo / Brand -->
                    <div class="hidden md:flex items-center space-x-3 mb-8">
                        <span class="p-2 bg-gradient-to-tr from-purple-600 to-indigo-600 rounded-xl text-white font-bold text-xl shadow-lg shadow-purple-500/25">SS</span>
                        <span class="text-2xl font-extrabold bg-gradient-to-r from-purple-400 to-indigo-400 bg-clip-text text-transparent tracking-wide">StartupSphere</span>
                    </div>

                    <!-- Navigation Links -->
                    <nav class="space-y-1">
                        @if(request()->is('admin') || request()->is('admin/*'))
                            <!-- Admin Panel Navigation -->
                            <div class="text-xs font-semibold text-purple-400 uppercase tracking-wider px-3 mb-3">Admin Panel</div>
                            
                            <a href="{{ route('admin.dashboard') }}" class="flex items-center space-x-3 px-4 py-3 rounded-xl transition duration-200 {{ request()->routeIs('admin.dashboard') ? 'bg-purple-600/20 text-purple-400 font-semibold border-l-4 border-purple-500' : 'text-slate-400 hover:bg-slate-900 hover:text-slate-200' }}">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2H6a2 2 0 01-2-2v-4zM14 16a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2h-2a2 2 0 01-2-2v-4z"/></svg>
                                <span>Overview</span>
                            </a>
                            
                            <a href="{{ route('admin.events') }}" class="flex items-center space-x-3 px-4 py-3 rounded-xl transition duration-200 {{ request()->routeIs('admin.events') || request()->is('admin/events/*') ? 'bg-purple-600/20 text-purple-400 font-semibold border-l-4 border-purple-500' : 'text-slate-400 hover:bg-slate-900 hover:text-slate-200' }}">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                <span>Manage Events</span>
                            </a>
                            
                            <a href="{{ route('admin.users') }}" class="flex items-center space-x-3 px-4 py-3 rounded-xl transition duration-200 {{ request()->routeIs('admin.users') ? 'bg-purple-600/20 text-purple-400 font-semibold border-l-4 border-purple-500' : 'text-slate-400 hover:bg-slate-900 hover:text-slate-200' }}">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                                <span>Manage Users</span>
                            </a>
                            
                            <a href="{{ route('admin.registrations') }}" class="flex items-center space-x-3 px-4 py-3 rounded-xl transition duration-200 {{ request()->routeIs('admin.registrations') ? 'bg-purple-600/20 text-purple-400 font-semibold border-l-4 border-purple-500' : 'text-slate-400 hover:bg-slate-900 hover:text-slate-200' }}">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/></svg>
                                <span>Registrations</span>
                            </a>
                            
                            <div class="border-t border-slate-800 my-4 pt-4"></div>
                            
                            <a href="{{ route('dashboard') }}" class="flex items-center space-x-3 px-4 py-3 rounded-xl text-slate-400 hover:bg-slate-900 hover:text-slate-200 transition duration-200">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                                <span>User Dashboard</span>
                            </a>
                        @else
                            <!-- User Site Navigation -->
                            <a href="{{ route('dashboard') }}" class="flex items-center space-x-3 px-4 py-3 rounded-xl transition duration-200 {{ request()->routeIs('dashboard') ? 'bg-purple-600/20 text-purple-400 font-semibold border-l-4 border-purple-500' : 'text-slate-400 hover:bg-slate-900 hover:text-slate-200' }}">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                                <span>Dashboard</span>
                            </a>
                            
                            <a href="{{ route('events.index') }}" class="flex items-center space-x-3 px-4 py-3 rounded-xl transition duration-200 {{ request()->routeIs('events.index') || request()->routeIs('events.show') ? 'bg-purple-600/20 text-purple-400 font-semibold border-l-4 border-purple-500' : 'text-slate-400 hover:bg-slate-900 hover:text-slate-200' }}">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1M19 20a2 2 0 002-2V8a2 2 0 00-2-2h-5m5 14v-4m0 0H9m12 0v4M9 9h1.01M9 13h1.01M9 17h1.01"/></svg>
                                <span>Events Directory</span>
                            </a>
                            
                            <a href="{{ route('registrations.index') }}" class="flex items-center space-x-3 px-4 py-3 rounded-xl transition duration-200 {{ request()->routeIs('registrations.index') ? 'bg-purple-600/20 text-purple-400 font-semibold border-l-4 border-purple-500' : 'text-slate-400 hover:bg-slate-900 hover:text-slate-200' }}">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"/></svg>
                                <span>My Registrations</span>
                            </a>
                            
                            <a href="{{ route('profile.edit') }}" class="flex items-center space-x-3 px-4 py-3 rounded-xl transition duration-200 {{ request()->routeIs('profile.edit') ? 'bg-purple-600/20 text-purple-400 font-semibold border-l-4 border-purple-500' : 'text-slate-400 hover:bg-slate-900 hover:text-slate-200' }}">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                <span>My Profile</span>
                            </a>
                            
                            @if(auth()->user() && auth()->user()->isAdmin())
                                <div class="border-t border-slate-800 my-4 pt-4"></div>
                                <a href="{{ route('admin.dashboard') }}" class="flex items-center space-x-3 px-4 py-3 rounded-xl text-purple-400 hover:bg-purple-950/30 hover:text-purple-300 transition duration-200 font-medium">
                                    <svg class="w-5 h-5 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                    <span>Admin Console</span>
                                </a>
                            @endif
                        @endif
                    </nav>
                </div>

                <!-- User Profile Summary at bottom & Logout -->
                <div class="mt-8">
                    @auth
                        <a href="{{ route('profile.show') }}" class="flex items-center space-x-3 mb-4 p-3 bg-slate-900/50 border border-slate-800 rounded-2xl hover:bg-slate-800/80 hover:border-purple-500/50 transition duration-300 group cursor-pointer block w-full text-left">
                            <div class="w-10 h-10 rounded-full bg-gradient-to-tr from-purple-500 to-indigo-500 flex items-center justify-center font-bold text-slate-100 shadow-md flex-shrink-0">
                                {{ substr(auth()->user()->name, 0, 1) }}
                            </div>
                            <div class="overflow-hidden">
                                <h4 class="font-bold text-sm text-slate-200 truncate group-hover:text-purple-300 transition-colors">{{ auth()->user()->name }}</h4>
                                <p class="text-xs text-purple-400 capitalize truncate font-medium">{{ auth()->user()->role }}</p>
                            </div>
                        </a>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="w-full flex items-center justify-center space-x-2 px-4 py-2.5 rounded-xl border border-slate-800 bg-slate-950/20 text-slate-400 hover:text-white hover:bg-red-950/30 hover:border-red-900/40 transition duration-200 font-medium">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                                <span>Logout</span>
                            </button>
                        </form>
                    @else
                        <div class="space-y-3">
                            <a href="{{ route('login') }}" class="w-full flex items-center justify-center px-4 py-2.5 rounded-xl border border-slate-800 bg-slate-950/20 text-slate-300 hover:text-white transition duration-200 font-medium">
                                Log In
                            </a>
                            <a href="{{ route('register') }}" class="w-full flex items-center justify-center px-4 py-2.5 rounded-xl bg-purple-600 hover:bg-purple-500 text-white transition duration-200 font-medium">
                                Create Account
                            </a>
                        </div>
                    @endauth
                </div>
            </div>
        </aside>

        <!-- Main Body -->
        <div class="flex-1 flex flex-col min-h-screen relative w-full overflow-hidden">
            <!-- Toast notification handler -->
            @if(session('success') || session('error') || session('warning') || session('status'))
                <div id="toast" class="fixed top-4 right-4 z-50 flex items-center p-4 w-full max-w-sm rounded-2xl glassmorphism shadow-xl transition-all duration-500 border border-slate-700/50" style="opacity: 0; transform: translateY(-20px);">
                    <div class="inline-flex flex-shrink-0 justify-center items-center w-8 h-8 rounded-xl shadow-lg
                        {{ session('success') ? 'bg-green-950/80 text-green-400' : '' }}
                        {{ session('error') ? 'bg-red-950/80 text-red-400' : '' }}
                        {{ session('warning') ? 'bg-amber-950/80 text-amber-400' : '' }}
                        {{ session('status') ? 'bg-blue-950/80 text-blue-400' : '' }}
                    ">
                        @if(session('success'))
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        @elseif(session('error'))
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        @elseif(session('warning'))
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                        @else
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        @endif
                    </div>
                    <div class="ml-3 text-sm font-medium text-slate-200">
                        {{ session('success') ?? session('error') ?? session('warning') ?? session('status') }}
                    </div>
                    <button type="button" onclick="closeToast()" class="ml-auto -mx-1.5 -my-1.5 bg-slate-900/40 text-slate-400 hover:text-slate-200 rounded-xl focus:ring-2 focus:ring-slate-300 p-1.5 hover:bg-slate-800/80 inline-flex h-8 w-8">
                        <span class="sr-only">Close</span>
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
            @endif

            <!-- Main Content Area -->
            <main class="flex-1 p-6 md:p-10 overflow-y-auto custom-scrollbar max-w-7xl mx-auto w-full">
                <!-- Page Header (Optional) -->
                @isset($header)
                    <div class="mb-8">
                        {{ $header }}
                    </div>
                @endisset

                <!-- Slot Content -->
                {{ $slot }}
            </main>
        </div>

        <script>
            // Sidebar Mobile Toggle
            const toggleBtn = document.getElementById('mobile-menu-toggle');
            const sidebar = document.getElementById('sidebar');

            if(toggleBtn && sidebar) {
                toggleBtn.addEventListener('click', () => {
                    sidebar.classList.toggle('-translate-x-full');
                });
            }

            // Toast Animation
            const toast = document.getElementById('toast');
            if (toast) {
                setTimeout(() => {
                    toast.style.opacity = '1';
                    toast.style.transform = 'translateY(0)';
                }, 100);

                // Auto-close after 5 seconds
                setTimeout(() => {
                    closeToast();
                }, 5000);
            }

            function closeToast() {
                if (toast) {
                    toast.style.opacity = '0';
                    toast.style.transform = 'translateY(-20px)';
                    setTimeout(() => {
                        toast.remove();
                    }, 500);
                }
            }
        </script>
    </body>
</html>
