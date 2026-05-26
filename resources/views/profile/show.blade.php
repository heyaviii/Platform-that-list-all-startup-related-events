<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-slate-100">
            {{ __('Profile Overview') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto space-y-8">
            
            <!-- Profile Overview Card -->
            <div class="p-6 sm:p-10 glassmorphism shadow-xl rounded-3xl border border-slate-800">
                <div class="flex flex-col sm:flex-row items-center sm:items-start space-y-6 sm:space-y-0 sm:space-x-8">
                    <!-- Avatar -->
                    <div class="w-32 h-32 rounded-full bg-gradient-to-tr from-purple-500 to-indigo-500 flex items-center justify-center font-bold text-5xl text-white shadow-2xl">
                        {{ substr($user->name, 0, 1) }}
                    </div>
                    
                    <!-- Details -->
                    <div class="flex-1 text-center sm:text-left">
                        <div class="flex items-center justify-center sm:justify-start space-x-3 mb-2">
                            <h3 class="text-3xl font-extrabold text-slate-100">{{ $user->name }}</h3>
                            <span class="px-3 py-1 text-xs font-bold uppercase tracking-wider rounded-lg bg-purple-900/50 text-purple-400 border border-purple-800/50">
                                {{ $user->role }}
                            </span>
                        </div>
                        <p class="text-slate-400 text-sm mb-4">{{ $user->email }}</p>

                        @if($user->company_name)
                            <div class="inline-flex items-center space-x-2 text-sm text-slate-300 bg-slate-900/50 px-4 py-2 rounded-xl border border-slate-800 mb-4">
                                <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                                <span>{{ $user->company_name }}</span>
                            </div>
                        @endif

                        @if($user->bio)
                            <p class="text-slate-300 text-sm leading-relaxed max-w-2xl bg-slate-900/30 p-4 rounded-xl border border-slate-800/50">
                                "{{ $user->bio }}"
                            </p>
                        @endif

                        <div class="mt-6 flex gap-4 justify-center sm:justify-start">
                            <a href="{{ route('profile.edit') }}" class="py-2.5 px-6 bg-slate-800 hover:bg-slate-700 text-white font-semibold rounded-xl transition duration-300 text-sm">
                                Edit Profile
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Personalized Event Suggestions -->
            <div>
                <div class="flex items-center justify-between mb-6">
                    <div>
                        <h3 class="text-xl font-bold text-slate-100">Recommended for You</h3>
                        <p class="text-sm text-slate-400 mt-1">Curated suggestions based on your role as a {{ $user->role }}</p>
                    </div>
                </div>

                <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    @forelse($suggestedEvents as $event)
                        <div class="glassmorphism rounded-2xl overflow-hidden shadow-lg border border-slate-800/80 hover:border-purple-500/50 transition duration-300 group flex flex-col justify-between">
                            <div class="h-40 relative overflow-hidden bg-slate-900">
                                <img class="w-full h-full object-cover group-hover:scale-105 transition duration-500" src="{{ $event->image }}" alt="{{ $event->title }}">
                                <div class="absolute inset-0 bg-gradient-to-t from-slate-950 to-transparent"></div>
                                <span class="absolute top-3 left-3 px-2.5 py-1 rounded-lg text-[10px] font-bold uppercase tracking-wider bg-purple-600/90 text-white shadow-md">
                                    {{ $event->category }}
                                </span>
                            </div>
                            <div class="p-5 flex-1 flex flex-col justify-between">
                                <div>
                                    <h4 class="text-lg font-bold text-slate-100 group-hover:text-purple-400 transition duration-300 line-clamp-1 mb-2">{{ $event->title }}</h4>
                                    <div class="flex items-center text-xs text-slate-400 mb-1 space-x-2">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                        <span>{{ $event->date->format('M d, Y') }}</span>
                                    </div>
                                    <div class="flex items-center text-xs text-slate-400 space-x-2">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.243-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                        <span class="truncate">{{ $event->location }}</span>
                                    </div>
                                </div>
                                <div class="mt-4 pt-4 border-t border-slate-800/80">
                                    <a href="{{ route('events.show', $event->id) }}" class="w-full block text-center py-2 bg-purple-600/20 hover:bg-purple-600 text-purple-400 hover:text-white rounded-xl text-sm font-semibold transition duration-300">
                                        View Details
                                    </a>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-span-full p-8 text-center bg-slate-900/50 rounded-2xl border border-slate-800">
                            <p class="text-slate-400">No specific suggestions available right now. Check the main catalog.</p>
                        </div>
                    @endforelse
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
