<x-app-layout>
    <!-- Page Header -->
    <div class="mb-8 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-3xl font-extrabold text-white tracking-tight">Manage Startup Events</h1>
            <p class="text-slate-400 text-sm mt-1">Review, create, update, or remove listed events from the database</p>
        </div>
        
        <a href="{{ route('admin.events.create') }}" class="py-3 px-6 bg-gradient-to-r from-purple-600 to-indigo-600 hover:from-purple-500 hover:to-indigo-500 text-white font-bold rounded-xl text-xs transition duration-200 transform hover:-translate-y-0.5 shadow-lg shadow-purple-500/20 flex items-center space-x-1.5 focus:outline-none">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            <span>Add New Event</span>
        </a>
    </div>

    <!-- Events Management Catalog -->
    <div class="glassmorphism rounded-3xl overflow-hidden border border-slate-800 shadow-2xl">
        <div class="overflow-x-auto">
            <table class="w-full border-collapse text-left">
                <thead>
                    <tr class="border-b border-slate-800 bg-slate-900/40 text-xs font-extrabold text-purple-400 uppercase tracking-widest">
                        <th class="py-4 px-6">Event Detail</th>
                        <th class="py-4 px-6">Category</th>
                        <th class="py-4 px-6">Date</th>
                        <th class="py-4 px-6">Venue</th>
                        <th class="py-4 px-6 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-900/80 text-sm">
                    @forelse($events as $event)
                        <tr class="hover:bg-slate-900/10 transition duration-150">
                            <!-- Detail Column -->
                            <td class="py-4 px-6">
                                <div class="flex items-center space-x-4">
                                    <div class="w-10 h-10 rounded-lg bg-slate-950 overflow-hidden border border-slate-800 shrink-0">
                                        <img class="w-full h-full object-cover" src="{{ $event->image }}" alt="{{ $event->title }}">
                                    </div>
                                    <div>
                                        <h4 class="font-bold text-slate-100 line-clamp-1">{{ $event->title }}</h4>
                                        <p class="text-xs text-slate-500 mt-0.5">By {{ $event->organizer }}</p>
                                    </div>
                                </div>
                            </td>
                            
                            <!-- Category Column -->
                            <td class="py-4 px-6">
                                <span class="px-2 py-0.5 rounded-lg text-[9px] font-extrabold uppercase tracking-wider bg-purple-950 text-purple-400 border border-purple-900/40">
                                    {{ $event->category }}
                                </span>
                            </td>

                            <!-- Date Column -->
                            <td class="py-4 px-6 text-slate-300 font-semibold text-xs">
                                {{ $event->date->format('M d, Y') }}
                            </td>

                            <!-- Location Column -->
                            <td class="py-4 px-6 text-slate-400 text-xs truncate max-w-[150px]">
                                {{ $event->location }}
                            </td>

                            <!-- Actions Column -->
                            <td class="py-4 px-6 text-right">
                                <div class="flex items-center justify-end space-x-4">
                                    <a href="{{ route('admin.events.edit', $event->id) }}" class="text-xs font-bold text-purple-400 hover:text-purple-300 transition duration-150">
                                        Edit
                                    </a>
                                    
                                    <form method="POST" action="{{ route('admin.events.destroy', $event->id) }}" onsubmit="return confirm('Are you sure you want to delete this event? This will also delete all user registrations for this event!');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-xs font-bold text-red-500 hover:text-red-400 transition duration-150">
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-12 px-6 text-center text-slate-500 text-sm">
                                No events have been added yet to StartupSphere.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pagination -->
    <div class="mt-8">
        {{ $events->links() }}
    </div>
</x-app-layout>
