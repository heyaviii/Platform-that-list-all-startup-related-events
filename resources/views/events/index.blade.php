<x-app-layout>
    <!-- Page Header -->
    <div class="mb-8 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h1 class="text-3xl font-extrabold text-white tracking-tight">Startup Events Hub</h1>
            <p class="text-slate-400 text-sm mt-1">Discover, learn, network, and secure funding for your venture</p>
        </div>
        
        <!-- Search & Filter Form wrapper -->
        <form method="GET" action="{{ route('events.index') }}" class="flex flex-col sm:flex-row gap-3 max-w-xl w-full">
            <div class="relative flex-1">
                <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 pointer-events-none text-slate-500">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </span>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by title, organizer, location..." class="block w-full pl-10 pr-4 py-2.5 bg-slate-900 border border-slate-800 rounded-xl text-sm text-slate-200 placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-purple-500/30 focus:border-purple-500 transition duration-200" />
            </div>
            
            <!-- Category dropdown backup in mobile/search -->
            <input type="hidden" name="category" id="active-category" value="{{ request('category', 'All') }}">
            
            <button type="submit" class="py-2.5 px-5 bg-purple-600 hover:bg-purple-500 text-white font-semibold rounded-xl text-sm transition duration-200 shadow-md shadow-purple-500/10">
                Search
            </button>
        </form>
    </div>

    <!-- Category Tabs Navigation -->
    <div class="mb-10 overflow-x-auto pb-2 scrollbar-hide">
        <div class="flex space-x-2 min-w-max">
            <!-- All Tab -->
            <button onclick="filterByCategory('All')" class="px-5 py-2.5 rounded-xl text-xs font-bold uppercase tracking-wider border transition duration-200
                {{ request('category', 'All') === 'All' ? 'bg-purple-600 border-purple-500 text-white shadow-lg shadow-purple-500/20' : 'bg-slate-900 border-slate-800 text-slate-400 hover:text-slate-200 hover:border-slate-700' }}
            ">
                All Events
            </button>
            
            @foreach($categories as $cat)
                <button onclick="filterByCategory('{{ $cat }}')" class="px-5 py-2.5 rounded-xl text-xs font-bold uppercase tracking-wider border transition duration-200
                    {{ request('category') === $cat ? 'bg-purple-600 border-purple-500 text-white shadow-lg shadow-purple-500/20' : 'bg-slate-900 border-slate-800 text-slate-400 hover:text-slate-200 hover:border-slate-700' }}
                ">
                    {{ $cat }}
                </button>
            @endforeach
        </div>
    </div>

    <!-- Events Listing Grid -->
    <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-8">
        @forelse($events as $event)
            <div class="glassmorphism rounded-3xl overflow-hidden shadow-xl flex flex-col justify-between group hover:border-slate-750 transition duration-300 transform hover:-translate-y-0.5">
                
                <!-- Image Container -->
                <div class="h-48 relative overflow-hidden bg-slate-950 border-b border-slate-900">
                    <img class="w-full h-full object-cover group-hover:scale-105 transition duration-500" src="{{ $event->image }}" alt="{{ $event->title }}">
                    <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-slate-950/20 to-transparent"></div>
                    
                    <span class="absolute top-4 left-4 px-3 py-1 rounded-xl text-[10px] font-extrabold uppercase tracking-wider bg-purple-600 text-white border border-purple-500/20">
                        {{ $event->category }}
                    </span>
                    
                    <!-- Date badge -->
                    <span class="absolute bottom-4 right-4 px-3 py-1 rounded-xl text-[10px] font-bold bg-slate-900/90 text-slate-200 border border-slate-800">
                        {{ $event->date->format('M d, Y') }}
                    </span>
                </div>

                <!-- Content Info -->
                <div class="p-6 flex-1 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center space-x-2 text-xs text-slate-500 mb-2 font-medium">
                            <span>By {{ $event->organizer }}</span>
                            <span>&bull;</span>
                            <span class="truncate">{{ $event->location }}</span>
                        </div>
                        
                        <h3 class="text-xl font-bold text-white group-hover:text-purple-400 transition duration-200 line-clamp-1">
                            {{ $event->title }}
                        </h3>
                        
                        <p class="text-slate-400 text-xs mt-3 leading-relaxed line-clamp-3">
                            {{ $event->description }}
                        </p>
                    </div>

                    <!-- Card footer -->
                    <div class="mt-6 pt-5 border-t border-slate-900/60 flex items-center justify-between">
                        <div class="text-[11px] text-slate-500">
                            Registration Ends: <span class="text-red-400 font-semibold">{{ $event->deadline->format('M d, Y') }}</span>
                        </div>
                        <a href="{{ route('events.show', $event->id) }}" class="text-xs font-bold text-purple-400 hover:text-purple-300 transition duration-200 flex items-center space-x-1">
                            <span>View details</span>
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7m0 0l-7 7m7-7H3"/></svg>
                        </a>
                    </div>
                </div>
                
            </div>
        @empty
            <div class="col-span-3 text-center py-20 bg-slate-900/20 border border-slate-900 rounded-3xl">
                <svg class="mx-auto h-12 w-12 text-slate-600 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <h3 class="text-base font-bold text-slate-400">No Events Found</h3>
                <p class="text-xs text-slate-500 mt-2">We couldn't find any startup events matching your search or filters. Try adjusting them!</p>
            </div>
        @endforelse
    </div>

    <!-- Pagination links -->
    <div class="mt-12">
        {{ $events->appends(request()->query())->links() }}
    </div>

    <script>
        function filterByCategory(categoryName) {
            document.getElementById('active-category').value = categoryName;
            // Submit search form
            document.getElementById('active-category').closest('form').submit();
        }
    </script>
</x-app-layout>
