<x-app-layout>
    <!-- Welcome Header Banner -->
    <div class="mb-8 p-6 sm:p-8 rounded-3xl bg-gradient-to-r from-purple-900/60 to-indigo-900/40 border border-purple-800/40 relative overflow-hidden shadow-2xl">
        <!-- Glow accents -->
        <div class="absolute -right-10 -top-10 w-40 h-40 bg-purple-500/20 rounded-full blur-2xl pointer-events-none"></div>
        <div class="absolute -left-10 -bottom-10 w-40 h-40 bg-indigo-500/10 rounded-full blur-2xl pointer-events-none"></div>
        
        <div class="relative z-10">
            <span class="px-2.5 py-1 rounded-lg bg-purple-950/80 text-purple-400 text-[10px] font-extrabold uppercase tracking-wider border border-purple-800">
                Workspace
            </span>
            <h1 class="text-2xl sm:text-3xl md:text-4xl font-extrabold text-white mt-4">
                Hello, {{ auth()->user()->name }}!
            </h1>
            <p class="text-slate-300 text-sm sm:text-base mt-2 max-w-xl">
                Welcome back to your StartupSphere workspace. You are signed in as a <span class="text-purple-400 font-bold capitalize">{{ auth()->user()->role }}</span>. Ready to connect and scale?
            </p>
        </div>
    </div>

    <!-- Analytics Cards Grid -->
    <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6 mb-10">
        
        <!-- Total Events -->
        <div class="glassmorphism p-6 rounded-3xl relative overflow-hidden shadow-lg group hover:border-purple-500/40 transition duration-300">
            <div class="absolute right-4 top-4 text-purple-600/20 group-hover:text-purple-500/10 transition duration-300 pointer-events-none">
                <svg class="w-20 h-20" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd"/></svg>
            </div>
            <div class="flex items-center space-x-4">
                <div class="p-3 bg-purple-600/10 rounded-2xl text-purple-400">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                </div>
                <div>
                    <p class="text-xs text-slate-400 font-semibold uppercase tracking-wider">Total Ecosystem Events</p>
                    <h3 class="text-3xl font-extrabold text-white mt-1">{{ $totalEvents }}</h3>
                </div>
            </div>
            <div class="mt-4 pt-3 border-t border-slate-900">
                <a href="{{ route('events.index') }}" class="text-xs text-purple-400 hover:text-purple-300 font-semibold flex items-center space-x-1">
                    <span>Browse all events</span>
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7m0 0l-7 7m7-7H3"/></svg>
                </a>
            </div>
        </div>

        <!-- Upcoming Events -->
        <div class="glassmorphism p-6 rounded-3xl relative overflow-hidden shadow-lg group hover:border-blue-500/40 transition duration-300">
            <div class="absolute right-4 top-4 text-blue-600/20 group-hover:text-blue-500/10 transition duration-300 pointer-events-none">
                <svg class="w-20 h-20" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"/></svg>
            </div>
            <div class="flex items-center space-x-4">
                <div class="p-3 bg-blue-600/10 rounded-2xl text-blue-400">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <div>
                    <p class="text-xs text-slate-400 font-semibold uppercase tracking-wider">Active/Upcoming Events</p>
                    <h3 class="text-3xl font-extrabold text-white mt-1">{{ $upcomingEvents }}</h3>
                </div>
            </div>
            <div class="mt-4 pt-3 border-t border-slate-900">
                <a href="{{ route('events.index') }}?category=All" class="text-xs text-blue-400 hover:text-blue-300 font-semibold flex items-center space-x-1">
                    <span>Filter active events</span>
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7m0 0l-7 7m7-7H3"/></svg>
                </a>
            </div>
        </div>

        <!-- Registered Events -->
        <div class="glassmorphism p-6 rounded-3xl relative overflow-hidden shadow-lg group hover:border-indigo-500/40 transition duration-300 sm:col-span-2 lg:col-span-1">
            <div class="absolute right-4 top-4 text-indigo-600/20 group-hover:text-indigo-500/10 transition duration-300 pointer-events-none">
                <svg class="w-20 h-20" fill="currentColor" viewBox="0 0 20 20"><path d="M9 2a1 1 0 000 2h2a1 1 0 100-2H9z"/><path fill-rule="evenodd" d="M4 5a2 2 0 012-2 3 3 0 003 3h2a3 3 0 003-3 2 2 0 012 2v11a2 2 0 01-2 2H6a2 2 0 01-2-2V5zm3 4a1 1 0 000 2h.01a1 1 0 100-2H7zm3 0a1 1 0 000 2h3a1 1 0 100-2h-3zm-3 4a1 1 0 000 2h.01a1 1 0 100-2H7zm3 0a1 1 0 000 2h3a1 1 0 100-2h-3z" clip-rule="evenodd"/></svg>
            </div>
            <div class="flex items-center space-x-4">
                <div class="p-3 bg-indigo-600/10 rounded-2xl text-indigo-400">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                </div>
                <div>
                    <p class="text-xs text-slate-400 font-semibold uppercase tracking-wider">Your Registrations</p>
                    <h3 class="text-3xl font-extrabold text-white mt-1">{{ $registeredEventsCount }}</h3>
                </div>
            </div>
            <div class="mt-4 pt-3 border-t border-slate-900">
                <a href="{{ route('registrations.index') }}" class="text-xs text-indigo-400 hover:text-indigo-300 font-semibold flex items-center space-x-1">
                    <span>Manage registrations</span>
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7m0 0l-7 7m7-7H3"/></svg>
                </a>
            </div>
        </div>

    </div>

    <!-- Main Workspace Layout Grid (Recent Activities & Latest Events) -->
    <div class="grid lg:grid-cols-3 gap-8">
        
        <!-- Left: Latest Startup Events -->
        <div class="lg:col-span-2 space-y-6">
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-extrabold text-slate-200">Recommended Startup Events</h2>
                <a href="{{ route('events.index') }}" class="text-xs text-purple-400 hover:text-purple-300 font-bold flex items-center space-x-1">
                    <span>View all events</span>
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7m0 0l-7 7m7-7H3"/></svg>
                </a>
            </div>

            <div class="grid sm:grid-cols-2 gap-6">
                @forelse($latestEvents as $event)
                    <div class="glassmorphism rounded-3xl overflow-hidden shadow-lg flex flex-col justify-between group hover:border-slate-700 transition duration-300">
                        <div class="h-40 relative bg-slate-950 border-b border-slate-900 overflow-hidden">
                            <img class="w-full h-full object-cover group-hover:scale-105 transition duration-500" src="{{ $event->image }}" alt="{{ $event->title }}">
                            <span class="absolute top-3 left-3 px-2 py-0.5 rounded-lg text-[9px] font-extrabold uppercase tracking-wider bg-purple-600/90 text-white border border-purple-500/20">
                                {{ $event->category }}
                            </span>
                        </div>
                        <div class="p-5 flex-1 flex flex-col justify-between">
                            <div>
                                <span class="text-[10px] text-slate-500 font-semibold">{{ $event->organizer }}</span>
                                <h3 class="font-bold text-slate-200 mt-1.5 text-base line-clamp-1 group-hover:text-purple-400 transition duration-200">{{ $event->title }}</h3>
                                <p class="text-xs text-slate-400 mt-2 line-clamp-2 leading-relaxed">{{ $event->description }}</p>
                            </div>
                            
                            <div class="mt-4 pt-3 border-t border-slate-900/60 flex items-center justify-between text-[11px]">
                                <span class="text-slate-500">Date: <span class="text-slate-300 font-semibold">{{ $event->date->format('M d') }}</span></span>
                                <a href="{{ route('events.show', $event->id) }}" class="text-purple-400 hover:text-purple-300 font-bold">Details &rarr;</a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-2 p-8 text-center bg-slate-900/40 rounded-3xl border border-slate-900 text-slate-500 text-sm">
                        No upcoming events found. Check back later!
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Right: Recent Activities -->
        <div class="space-y-6">
            <h2 class="text-xl font-extrabold text-slate-200">Recent Activity Log</h2>
            
            <div class="glassmorphism p-6 rounded-3xl shadow-lg border border-slate-800/80 space-y-5">
                @forelse($activities as $act)
                    <div class="flex items-start space-x-3.5">
                        <div class="p-2 bg-slate-900 rounded-xl text-purple-400 border border-slate-800 shrink-0">
                            @if($act['icon'] === 'ticket')
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"/></svg>
                            @else
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            @endif
                        </div>
                        <div class="overflow-hidden">
                            <h4 class="font-bold text-slate-200 text-xs tracking-wide">{{ $act['title'] }}</h4>
                            <p class="text-[11px] text-slate-400 mt-1 leading-normal line-clamp-2">{{ $act['description'] }}</p>
                            <span class="text-[10px] text-slate-500 font-medium block mt-1.5">{{ $act['time'] }}</span>
                        </div>
                    </div>
                @empty
                    <div class="py-8 text-center text-slate-500 text-xs">
                        No recent activities recorded on this workspace yet.
                    </div>
                @endforelse
            </div>
        </div>

    </div>
</x-app-layout>
