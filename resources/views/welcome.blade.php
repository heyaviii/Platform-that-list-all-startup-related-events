<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>StartupSphere - Accelerate Your Journey</title>

        <!-- Google Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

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
                background: rgba(15, 23, 42, 0.45);
                backdrop-filter: blur(12px);
                border: 1px solid rgba(51, 65, 85, 0.3);
            }
            .radial-glow {
                background: radial-gradient(circle at top, rgba(99, 102, 241, 0.18) 0%, rgba(168, 85, 247, 0.05) 50%, transparent 100%);
            }
            .animate-float {
                animation: float 6s ease-in-out infinite;
            }
            @keyframes float {
                0% { transform: translateY(0px); }
                50% { transform: translateY(-10px); }
                100% { transform: translateY(0px); }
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
    <body class="font-sans antialiased bg-white dark:bg-slate-950 text-slate-900 dark:text-slate-100 overflow-x-hidden relative radial-glow transition-colors duration-300">
        
        <!-- Glowing Ambient Lights -->
        <div class="absolute top-10 left-10 w-96 h-96 bg-purple-600/10 rounded-full blur-[140px] pointer-events-none"></div>
        <div class="absolute top-40 right-10 w-96 h-96 bg-indigo-600/10 rounded-full blur-[140px] pointer-events-none"></div>

        <!-- Top Header Navigation -->
        <header class="w-full py-5 px-6 md:px-12 border-b border-slate-200 dark:border-slate-900/60 sticky top-0 bg-white/80 dark:bg-slate-950/80 backdrop-blur-md z-50 flex items-center justify-between">
            <a href="/" class="flex items-center space-x-3 transform hover:scale-105 transition duration-300">
                <span class="p-2.5 bg-gradient-to-tr from-purple-600 to-indigo-600 rounded-xl text-white font-extrabold text-xl shadow-lg shadow-purple-500/20">SS</span>
                <span class="text-2xl font-extrabold bg-gradient-to-r from-purple-400 to-indigo-400 bg-clip-text text-transparent tracking-wide">StartupSphere</span>
            </a>
            
            <div class="flex items-center space-x-4">
                <button id="theme-toggle" class="p-2 rounded-xl bg-slate-800 text-slate-300 hover:text-white hover:bg-slate-700 transition">
                    <!-- Sun / Moon Icon -->
                    <svg id="theme-icon" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/></svg>
                </button>
                <a href="{{ route('events.index') }}" class="text-sm font-semibold text-slate-300 hover:text-white transition duration-200 mr-4 hidden sm:inline-block">Browse Events</a>
                
                @if (Route::has('login'))
                    @auth
                        <a href="{{ route('dashboard') }}" class="py-2.5 px-5 bg-purple-600 hover:bg-purple-500 text-white font-semibold rounded-xl shadow-md shadow-purple-500/20 transition duration-300 transform hover:-translate-y-0.5 text-sm">
                            Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="text-sm font-semibold text-slate-300 hover:text-white transition duration-200">
                            Log In
                        </a>
                        <a href="{{ route('register') }}" class="py-2.5 px-5 bg-gradient-to-r from-purple-600 to-indigo-600 hover:from-purple-500 hover:to-indigo-500 text-white font-semibold rounded-xl shadow-lg shadow-purple-500/25 transition duration-300 transform hover:-translate-y-0.5 text-sm">
                            Join Now
                        </a>
                    @endauth
                @endif
            </div>
        </header>

        <script>
            const themeToggleBtn = document.getElementById('theme-toggle');
            if (themeToggleBtn) {
                themeToggleBtn.addEventListener('click', () => {
                    document.documentElement.classList.toggle('dark');
                    if (document.documentElement.classList.contains('dark')) {
                        localStorage.setItem('theme', 'dark');
                    } else {
                        localStorage.setItem('theme', 'light');
                    }
                });
            }
        </script>

        <!-- Hero Section -->
        <section class="max-w-7xl mx-auto px-6 md:px-12 pt-20 pb-16 md:py-32 grid md:grid-cols-2 gap-12 items-center relative">
            <div>
                <span class="px-3 py-1.5 rounded-full bg-purple-950/60 border border-purple-800 text-purple-400 text-xs font-bold uppercase tracking-wider">Ecosystem Accelerator</span>
                
                <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold leading-tight mt-6 bg-gradient-to-b from-white to-slate-300 bg-clip-text text-transparent">
                    Where Ideas Meet <br>
                    <span class="bg-gradient-to-r from-purple-400 via-fuchsia-400 to-indigo-400 bg-clip-text text-transparent">Incredible Scale</span>
                </h1>
                
                <p class="text-slate-400 text-base sm:text-lg mt-6 leading-relaxed max-w-xl">
                    StartupSphere bridges the gap between ambitious students, pioneering founders, and global venture funds. Discover and register for top-tier hackathons, incubation cohorts, networking mixers, and funding workshops.
                </p>

                <div class="flex flex-wrap gap-4 mt-8">
                    <a href="{{ route('events.index') }}" class="py-3 px-6 bg-gradient-to-r from-purple-600 to-indigo-600 hover:from-purple-500 hover:to-indigo-500 text-white font-bold rounded-xl shadow-lg shadow-purple-500/20 transition duration-300 transform hover:-translate-y-0.5 flex items-center space-x-2">
                        <span>Explore Events</span>
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                    </a>
                    
                    @guest
                        <a href="{{ route('register') }}" class="py-3 px-6 bg-slate-900 border border-slate-800 hover:bg-slate-800 text-slate-200 hover:text-white font-bold rounded-xl transition duration-300 transform hover:-translate-y-0.5">
                            Create Free Account
                        </a>
                    @endguest
                </div>

                <!-- Ecosystem Trust Counters -->
                <div class="grid grid-cols-3 gap-6 pt-12 mt-12 border-t border-slate-900">
                    <div>
                        <h4 class="text-2xl sm:text-3xl font-extrabold text-white">50+</h4>
                        <p class="text-xs text-slate-500 uppercase tracking-wide font-semibold mt-1">Seeded Events</p>
                    </div>
                    <div>
                        <h4 class="text-2xl sm:text-3xl font-extrabold text-white">5K+</h4>
                        <p class="text-xs text-slate-500 uppercase tracking-wide font-semibold mt-1">Ecosystem Users</p>
                    </div>
                    <div>
                        <h4 class="text-2xl sm:text-3xl font-extrabold text-white">$10M+</h4>
                        <p class="text-xs text-slate-500 uppercase tracking-wide font-semibold mt-1">Funding Secured</p>
                    </div>
                </div>
            </div>

            <!-- Graphic Visual Component -->
            <div class="relative flex justify-center items-center">
                <!-- Glowing Aura -->
                <div class="absolute w-[80%] h-[80%] bg-purple-500/10 rounded-full blur-[90px] animate-pulse"></div>
                
                <div class="glassmorphism p-6 sm:p-8 rounded-3xl relative animate-float max-w-md w-full border border-slate-800 shadow-2xl">
                    <div class="flex items-center justify-between mb-6">
                        <div class="flex items-center space-x-2">
                            <span class="w-3 h-3 rounded-full bg-red-500"></span>
                            <span class="w-3 h-3 rounded-full bg-yellow-500"></span>
                            <span class="w-3 h-3 rounded-full bg-green-500"></span>
                        </div>
                        <span class="text-xs text-purple-400 font-bold uppercase tracking-wider">Live Hub Overview</span>
                    </div>

                    <!-- Embedded Demo Card inside graphic representation -->
                    <div class="bg-slate-950/80 border border-slate-800 rounded-2xl p-5 mb-5">
                        <div class="flex items-center justify-between mb-3">
                            <span class="px-2.5 py-1 text-[10px] font-bold uppercase tracking-wider rounded-lg bg-indigo-950 text-indigo-400 border border-indigo-900">Hackathon</span>
                            <span class="text-[10px] text-slate-500 font-medium">Starts in 3 days</span>
                        </div>
                        <h4 class="font-bold text-slate-100 text-base">NextGen AI Hackathon 2026</h4>
                        <p class="text-xs text-slate-400 mt-2 truncate">Build and showcase generative AI solutions for clean tech energy validation.</p>
                        
                        <div class="flex items-center justify-between mt-4 pt-3 border-t border-slate-900">
                            <span class="text-[10px] text-slate-500">Organized by AI Labs</span>
                            <span class="text-[11px] text-green-400 font-semibold flex items-center space-x-1">
                                <span class="w-1.5 h-1.5 bg-green-500 rounded-full inline-block animate-ping mr-1"></span>
                                <span>242 Registered</span>
                            </span>
                        </div>
                    </div>

                    <!-- Roles Preview -->
                    <div class="space-y-3">
                        <div class="flex items-center justify-between p-3 bg-purple-950/15 border border-purple-900/30 rounded-xl">
                            <span class="text-xs font-semibold text-purple-300">Investors Looking for Seed Teams</span>
                            <span class="text-xs text-purple-400 font-bold">28 Active</span>
                        </div>
                        <div class="flex items-center justify-between p-3 bg-fuchsia-950/15 border border-fuchsia-900/30 rounded-xl">
                            <span class="text-xs font-semibold text-fuchsia-300">Founder Incubators Open</span>
                            <span class="text-xs text-fuchsia-400 font-bold">12 Cohorts</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Platform Introduction / Ecosystem Roles Section -->
        <section class="border-t border-slate-900 bg-slate-900/20 py-20 px-6 md:px-12 relative">
            <div class="max-w-7xl mx-auto">
                <div class="text-center max-w-3xl mx-auto mb-16">
                    <span class="text-purple-400 text-xs font-bold uppercase tracking-widest">A Platform For Everyone</span>
                    <h2 class="text-3xl sm:text-4xl font-extrabold text-white mt-3">Tailored Experience Across the Board</h2>
                    <p class="text-slate-400 text-sm sm:text-base mt-4">We empower the three core pillars of the startup community. Our structured tools enable streamlined participation suited specifically to your operational role.</p>
                </div>

                <div class="grid sm:grid-cols-3 gap-8">
                    <!-- Student Role Card -->
                    <div class="glassmorphism p-8 rounded-3xl hover:border-purple-500/50 transition duration-300">
                        <div class="w-12 h-12 bg-purple-600/10 rounded-xl flex items-center justify-center text-purple-400 mb-6">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14zm-4 6v-7.5l4-2.222 4 2.222V20"/></svg>
                        </div>
                        <h3 class="text-xl font-bold text-white mb-3">Students</h3>
                        <p class="text-slate-400 text-sm leading-relaxed">Discover hackathons, find co-founders, develop validated MVPs, learn from workshops, and transition your project into an investable startup.</p>
                    </div>

                    <!-- Founder Role Card -->
                    <div class="glassmorphism p-8 rounded-3xl hover:border-fuchsia-500/50 transition duration-300">
                        <div class="w-12 h-12 bg-fuchsia-600/10 rounded-xl flex items-center justify-center text-fuchsia-400 mb-6">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                        </div>
                        <h3 class="text-xl font-bold text-white mb-3">Founders</h3>
                        <p class="text-slate-400 text-sm leading-relaxed">Access incubation programs, join matchmaking mixers to secure top engineers, and pitch products straight to seed VCs and active angel networks.</p>
                    </div>

                    <!-- Investor Role Card -->
                    <div class="glassmorphism p-8 rounded-3xl hover:border-indigo-500/50 transition duration-300">
                        <div class="w-12 h-12 bg-indigo-600/10 rounded-xl flex items-center justify-center text-indigo-400 mb-6">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        <h3 class="text-xl font-bold text-white mb-3">Investors</h3>
                        <p class="text-slate-400 text-sm leading-relaxed">Inspect early-stage hackathon winners, discover high-quality curated founder pitch decks, and participate in exclusive private syndication events.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Featured Events Preview Section -->
        <section class="max-w-7xl mx-auto px-6 md:px-12 py-24 relative">
            <div class="flex flex-col md:flex-row md:items-end justify-between mb-16">
                <div>
                    <span class="text-purple-400 text-xs font-bold uppercase tracking-widest">Ecosystem Timeline</span>
                    <h2 class="text-3xl sm:text-4xl font-extrabold text-white mt-3">Featured Startup Events</h2>
                </div>
                <a href="{{ route('events.index') }}" class="mt-4 md:mt-0 flex items-center space-x-2 text-purple-400 hover:text-purple-300 text-sm font-semibold transition duration-200">
                    <span>View all events</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7m0 0l-7 7m7-7H3"/></svg>
                </a>
            </div>

            <!-- Events Grid -->
            <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-8">
                @forelse($featuredEvents as $event)
                    <div class="glassmorphism rounded-3xl overflow-hidden shadow-xl hover:shadow-2xl transition duration-300 group flex flex-col justify-between">
                        <!-- Image Container -->
                        <div class="h-48 relative overflow-hidden bg-slate-900 border-b border-slate-800">
                            <img class="w-full h-full object-cover group-hover:scale-105 transition duration-500" src="{{ $event->image }}" alt="{{ $event->title }}">
                            <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-slate-950/20 to-transparent"></div>
                            
                            <span class="absolute top-4 left-4 px-3 py-1 rounded-xl text-[10px] font-extrabold uppercase tracking-wider bg-purple-600 text-white shadow-lg shadow-purple-500/20 border border-purple-400/20">
                                {{ $event->category }}
                            </span>

                            @if(isset($event->highlight_badge))
                                @if($event->highlight_badge === 'TRENDING')
                                    <span class="absolute top-4 right-4 px-3 py-1 rounded-xl text-[10px] font-extrabold uppercase tracking-wider bg-pink-600 text-white shadow-lg shadow-pink-500/30 border border-pink-400/30 flex items-center space-x-1">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
                                        <span>TRENDING</span>
                                    </span>
                                @elseif($event->highlight_badge === 'CLOSING SOON')
                                    <span class="absolute top-4 right-4 px-3 py-1 rounded-xl text-[10px] font-extrabold uppercase tracking-wider bg-orange-600 text-white shadow-lg shadow-orange-500/30 border border-orange-400/30 flex items-center space-x-1">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                        <span>CLOSING SOON</span>
                                    </span>
                                @endif
                            @endif
                        </div>

                        <!-- Info Content -->
                        <div class="p-6 flex-1 flex flex-col justify-between">
                            <div>
                                <div class="flex items-center justify-between text-xs text-slate-500 mb-3">
                                    <span class="flex items-center">
                                        <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                                        {{ $event->organizer }}
                                    </span>
                                    <span>
                                        {{ $event->date->format('M d, Y') }}
                                    </span>
                                </div>
                                
                                <h3 class="text-xl font-bold text-white group-hover:text-purple-400 transition duration-300 line-clamp-1">{{ $event->title }}</h3>
                                <p class="text-slate-400 text-xs mt-3 leading-relaxed line-clamp-3">{{ $event->description }}</p>
                            </div>

                            <div class="mt-6 pt-5 border-t border-slate-900 flex items-center justify-between">
                                <div class="text-[11px] text-slate-500">
                                    Deadline: <span class="text-red-400 font-semibold">{{ $event->deadline->format('M d') }}</span>
                                </div>
                                <a href="{{ route('events.show', $event->id) }}" class="text-xs font-bold text-purple-400 hover:text-purple-300 transition duration-200 flex items-center space-x-1">
                                    <span>Details</span>
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7m0 0l-7 7m7-7H3"/></svg>
                                </a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-3 text-center py-12 bg-slate-900/35 border border-slate-900 rounded-3xl">
                        <p class="text-slate-500 text-sm">No upcoming events listed at this time. Stay tuned!</p>
                    </div>
                @endforelse
            </div>
        </section>

        <!-- Footer -->
        <footer class="border-t border-slate-900/80 bg-slate-950 py-12 px-6 md:px-12 text-center text-slate-500 text-xs">
            <div class="max-w-7xl mx-auto flex flex-col sm:flex-row items-center justify-between gap-6">
                <a href="/" class="flex items-center space-x-2.5">
                    <span class="p-1.5 bg-purple-600 rounded-lg text-white font-bold text-sm">SS</span>
                    <span class="text-sm font-bold text-slate-300">StartupSphere</span>
                </a>
                <p>&copy; 2026 StartupSphere. Build for academic evaluation submission. All rights reserved.</p>
                <div class="flex space-x-4">
                    <a href="{{ route('events.index') }}" class="hover:text-purple-400 transition duration-200">Events Catalog</a>
                    <a href="{{ route('login') }}" class="hover:text-purple-400 transition duration-200">Admin Login</a>
                </div>
            </div>
        </footer>

    </body>
</html>
