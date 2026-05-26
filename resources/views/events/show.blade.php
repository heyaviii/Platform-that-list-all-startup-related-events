<x-app-layout>
    <!-- Back to Catalog Link -->
    <div class="mb-6">
        <a href="{{ route('events.index') }}" class="text-sm text-slate-400 hover:text-purple-400 transition duration-200 flex items-center space-x-1.5 font-semibold">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            <span>Back to Events Hub</span>
        </a>
    </div>

    <!-- Main Detail Container -->
    <div class="grid lg:grid-cols-3 gap-10">
        
        <!-- Left 2 Columns: Large Event Card & Details -->
        <div class="lg:col-span-2 space-y-8">
            <div class="glassmorphism rounded-3xl overflow-hidden shadow-2xl border border-slate-800">
                <!-- Large Event Header Image -->
                <div class="h-80 md:h-[400px] relative bg-slate-950 overflow-hidden border-b border-slate-900">
                    <img class="w-full h-full object-cover" src="{{ $event->image }}" alt="{{ $event->title }}">
                    <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-slate-950/30 to-transparent"></div>
                    
                    <span class="absolute top-6 left-6 px-4 py-1.5 rounded-xl text-xs font-extrabold uppercase tracking-wider bg-purple-600 text-white shadow-lg border border-purple-500/25">
                        {{ $event->category }}
                    </span>
                </div>

                <!-- Main Details Card Body -->
                <div class="p-6 md:p-10 space-y-6">
                    <div>
                        <h1 class="text-3xl md:text-4xl font-extrabold text-white leading-tight">
                            {{ $event->title }}
                        </h1>
                        <p class="text-sm text-purple-400 font-semibold uppercase tracking-wider mt-3">
                            Organized by {{ $event->organizer }}
                        </p>
                    </div>

                    <!-- Meta Tags Row (Location & Date) -->
                    <div class="grid sm:grid-cols-2 gap-4 py-5 border-y border-slate-900">
                        <div class="flex items-center space-x-3 text-slate-300">
                            <div class="p-2.5 bg-slate-900 rounded-xl text-purple-400 border border-slate-800">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            </div>
                            <div>
                                <span class="text-[10px] text-slate-500 uppercase tracking-wider font-semibold block">Location / Venue</span>
                                <span class="text-sm font-medium">{{ $event->location }}</span>
                            </div>
                        </div>

                        <div class="flex items-center space-x-3 text-slate-300">
                            <div class="p-2.5 bg-slate-900 rounded-xl text-purple-400 border border-slate-800">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            </div>
                            <div>
                                <span class="text-[10px] text-slate-500 uppercase tracking-wider font-semibold block">Event Date & Time</span>
                                <span class="text-sm font-medium">{{ $event->date->format('F d, Y - h:i A') }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Event Description -->
                    <div>
                        <h3 class="text-lg font-bold text-slate-200 mb-3">About this Event</h3>
                        <p class="text-slate-400 text-sm leading-relaxed whitespace-pre-line">
                            {{ $event->description }}
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right 1 Column: Registration Manager -->
        <div class="space-y-6">
            
            <!-- Registration Card -->
            <div class="glassmorphism p-8 rounded-3xl border border-slate-800 shadow-2xl relative overflow-hidden flex flex-col justify-between">
                <!-- Top Accent Line -->
                <div class="absolute top-0 left-0 w-full h-[2px] bg-gradient-to-r from-purple-500 to-indigo-500"></div>

                <div>
                    <h3 class="text-xl font-bold text-white mb-2">Event Registration</h3>
                    <p class="text-xs text-slate-400 leading-normal">Secure your ticket for this exclusive startup session today. All events require pre-approval or registration confirmation.</p>
                    
                    <!-- Stats / Dates inside card -->
                    <div class="mt-6 space-y-4">
                        <div class="flex items-center justify-between p-3.5 bg-slate-950/80 border border-slate-900 rounded-2xl">
                            <div>
                                <span class="text-[9px] text-slate-500 uppercase tracking-wider font-semibold block">Deadline</span>
                                <span class="text-xs font-bold text-slate-300">{{ $event->deadline->format('F d, Y - h:i A') }}</span>
                            </div>
                            @if(now()->greaterThan($event->deadline))
                                <span class="px-2 py-0.5 rounded-lg text-[9px] font-bold uppercase tracking-wider bg-red-950 text-red-400 border border-red-900/40">Closed</span>
                            @else
                                <span class="px-2 py-0.5 rounded-lg text-[9px] font-bold uppercase tracking-wider bg-green-950 text-green-400 border border-green-900/40">Open</span>
                            @endif
                        </div>
                        <div class="flex items-center justify-between p-3.5 bg-slate-950/80 border border-slate-900 rounded-2xl">
                            <div>
                                <span class="text-[9px] text-slate-500 uppercase tracking-wider font-semibold block">Capacity</span>
                                <span class="text-xs font-bold text-slate-300">{{ $registrationsCount }} / {{ $event->capacity }} Registered</span>
                            </div>
                            @if($registrationsCount >= $event->capacity)
                                <span class="px-2 py-0.5 rounded-lg text-[9px] font-bold uppercase tracking-wider bg-orange-950 text-orange-400 border border-orange-900/40">Waitlist Active</span>
                            @else
                                <span class="px-2 py-0.5 rounded-lg text-[9px] font-bold uppercase tracking-wider bg-blue-950 text-blue-400 border border-blue-900/40">{{ $event->capacity - $registrationsCount }} Seats Left</span>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Registration Actions -->
                <div class="mt-8 pt-6 border-t border-slate-900">
                    @auth
                        @if($isRegistered)
                            <div class="mb-4 flex items-center justify-center p-3 bg-purple-950/20 border border-purple-900/40 rounded-2xl text-purple-400 font-semibold text-xs text-center space-x-1.5 shadow-inner">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                                <span>You are registered for this event!</span>
                            </div>

                            @if(now()->lessThan($event->date))
                                <form method="POST" action="{{ route('events.cancel', $event->id) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="w-full py-3 px-4 bg-slate-950/80 border border-red-900/30 hover:border-red-900/60 hover:bg-red-950/15 text-red-400 font-bold rounded-2xl text-xs transition duration-200 transform hover:-translate-y-0.5 focus:outline-none">
                                        Cancel Registration
                                    </button>
                                </form>
                            @else
                                <button disabled class="w-full py-3 px-4 bg-slate-900 text-slate-500 font-bold rounded-2xl text-xs cursor-not-allowed">
                                    Past Event - Cannot Cancel
                                </button>
                            @endif
                        @else
                            @if(now()->greaterThan($event->deadline))
                                <button disabled class="w-full py-3 px-4 bg-slate-900 text-slate-500 font-bold rounded-2xl text-xs cursor-not-allowed border border-slate-800">
                                    Registration Closed
                                </button>
                            @else
                                <form method="POST" action="{{ route('events.register', $event->id) }}">
                                    @csrf
                                    <button type="submit" class="w-full py-3 px-4 bg-gradient-to-r from-purple-600 to-indigo-600 hover:from-purple-500 hover:to-indigo-500 text-white font-bold rounded-2xl text-xs transition duration-200 transform hover:-translate-y-0.5 shadow-lg shadow-purple-500/15 focus:outline-none">
                                        Register Now
                                    </button>
                                </form>
                            @endif
                        @endif
                    @else
                        <a href="{{ route('login') }}" class="w-full py-3 px-4 bg-slate-900 hover:bg-slate-800 text-slate-200 hover:text-white font-bold rounded-2xl text-xs block text-center border border-slate-800 transition duration-200 transform hover:-translate-y-0.5">
                            Log In to Register
                        </a>
                    @endguest
                </div>
            </div>

            <!-- Organizer Info Card -->
            <div class="glassmorphism p-6 rounded-3xl border border-slate-850 shadow-lg text-slate-400 space-y-4">
                <h4 class="text-xs font-bold text-slate-200 uppercase tracking-widest">Support / Contact</h4>
                <div class="text-xs space-y-2 leading-relaxed">
                    <p>Have questions regarding scheduling, pre-requisites, or logistics for this session?</p>
                    <p class="text-purple-400 font-bold">contact@startupsphere.com</p>
                </div>
            </div>

        </div>

    </div>

    <!-- Related/Similar Events Section -->
    @if(count($relatedEvents) > 0)
        <div class="mt-16 pt-10 border-t border-slate-900 space-y-6">
            <h2 class="text-2xl font-extrabold text-white">Recommended Events for You</h2>
            
            <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($relatedEvents as $rel)
                    <div class="glassmorphism rounded-3xl overflow-hidden shadow-lg group hover:border-slate-700 transition duration-300 flex flex-col justify-between">
                        <div class="h-36 relative bg-slate-950 border-b border-slate-900">
                            <img class="w-full h-full object-cover group-hover:scale-105 transition duration-500" src="{{ $rel->image }}" alt="{{ $rel->title }}">
                        </div>
                        <div class="p-5 flex-1 flex flex-col justify-between">
                            <div>
                                <span class="text-[9px] font-bold text-purple-400 uppercase tracking-wider">{{ $rel->category }}</span>
                                <h3 class="font-bold text-slate-200 mt-1 text-sm line-clamp-1 group-hover:text-purple-400 transition duration-200">{{ $rel->title }}</h3>
                                <p class="text-[11px] text-slate-400 mt-1.5 line-clamp-2 leading-relaxed">{{ $rel->description }}</p>
                            </div>
                            
                            <div class="mt-4 pt-3 border-t border-slate-900/60 flex items-center justify-between text-[10px]">
                                <span class="text-slate-500">Date: <span class="text-slate-300 font-semibold">{{ $rel->date->format('M d') }}</span></span>
                                <a href="{{ route('events.show', $rel->id) }}" class="text-purple-400 hover:text-purple-300 font-bold">Details &rarr;</a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</x-app-layout>
