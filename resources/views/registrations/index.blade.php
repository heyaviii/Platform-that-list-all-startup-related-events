<x-app-layout>
    <!-- Page Header -->
    <div class="mb-8">
        <h1 class="text-3xl font-extrabold text-white tracking-tight">My Registered Events</h1>
        <p class="text-slate-400 text-sm mt-1">Track and manage your scheduled conferences, workshops, and hackathons</p>
    </div>

    <!-- Registrations List -->
    <div class="glassmorphism rounded-3xl overflow-hidden border border-slate-800 shadow-2xl">
        <div class="overflow-x-auto">
            <table class="w-full border-collapse text-left">
                <thead>
                    <tr class="border-b border-slate-800 bg-slate-900/40 text-xs font-extrabold text-purple-400 uppercase tracking-widest">
                        <th class="py-4 px-6">Event</th>
                        <th class="py-4 px-6">Organizer & Venue</th>
                        <th class="py-4 px-6">Date & Time</th>
                        <th class="py-4 px-6">Status</th>
                        <th class="py-4 px-6 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-900/80 text-sm">
                    @forelse($registrations as $reg)
                        <tr class="hover:bg-slate-900/10 transition duration-150">
                            <!-- Event Column -->
                            <td class="py-5 px-6">
                                <div class="flex items-center space-x-4">
                                    <div class="w-12 h-12 rounded-xl bg-slate-950 overflow-hidden border border-slate-800 shrink-0">
                                        @if($reg->event)
                                            <img class="w-full h-full object-cover" src="{{ $reg->event->image }}" alt="{{ $reg->event->title }}">
                                        @endif
                                    </div>
                                    <div>
                                        <h4 class="font-bold text-slate-100 line-clamp-1">
                                            {{ $reg->event ? $reg->event->title : 'Deleted Event' }}
                                        </h4>
                                        <span class="text-[10px] px-2 py-0.5 rounded-md bg-purple-950/80 text-purple-400 border border-purple-900/40 mt-1 inline-block font-semibold">
                                            {{ $reg->event ? $reg->event->category : 'N/A' }}
                                        </span>
                                    </div>
                                </div>
                            </td>

                            <!-- Organizer Column -->
                            <td class="py-5 px-6 text-slate-300">
                                <p class="font-semibold text-xs">{{ $reg->event ? $reg->event->organizer : 'N/A' }}</p>
                                <p class="text-xs text-slate-500 mt-1">{{ $reg->event ? $reg->event->location : 'N/A' }}</p>
                            </td>

                            <!-- Date Column -->
                            <td class="py-5 px-6 text-slate-300">
                                @if($reg->event)
                                    <p class="font-semibold text-xs">{{ $reg->event->date->format('M d, Y') }}</p>
                                    <p class="text-xs text-slate-500 mt-1">{{ $reg->event->date->format('h:i A') }}</p>
                                @else
                                    N/A
                                @endif
                            </td>

                            <!-- Status Column -->
                            <td class="py-5 px-6">
                                @if($reg->status === 'waitlisted')
                                    <span class="px-2.5 py-1 rounded-xl text-[10px] font-extrabold uppercase tracking-wider bg-orange-950 text-orange-400 border border-orange-900/40">
                                        Waitlisted
                                    </span>
                                @else
                                    <span class="px-2.5 py-1 rounded-xl text-[10px] font-extrabold uppercase tracking-wider bg-green-950 text-green-400 border border-green-900/40">
                                        {{ $reg->status }}
                                    </span>
                                @endif
                            </td>

                            <!-- Actions Column -->
                            <td class="py-5 px-6 text-right">
                                <div class="flex items-center justify-end space-x-3">
                                    @if($reg->event)
                                        <a href="{{ route('events.show', $reg->event->id) }}" class="text-xs font-bold text-slate-400 hover:text-white transition duration-150">
                                            View Info
                                        </a>

                                        @if($reg->status === 'registered')
                                            <a href="{{ route('events.calendar', $reg->event->id) }}" class="text-xs font-bold text-blue-400 hover:text-blue-300 transition duration-150 flex items-center">
                                                <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                                ICS
                                            </a>
                                        @endif

                                        @if(now()->lessThan($reg->event->date))
                                            <form method="POST" action="{{ route('events.cancel', $reg->event->id) }}" onsubmit="return confirm('Are you sure you want to cancel this event registration?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-xs font-bold text-red-500 hover:text-red-400 transition duration-150">
                                                    Cancel Ticket
                                                </button>
                                            </form>
                                        @else
                                            <span class="text-xs text-slate-600 font-semibold italic">Past Event</span>
                                        @endif
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-12 px-6 text-center text-slate-500 text-sm">
                                <div class="max-w-md mx-auto py-4">
                                    <svg class="mx-auto h-12 w-12 text-slate-700 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"/></svg>
                                    <h4 class="font-bold text-slate-400">No Registrations Yet</h4>
                                    <p class="text-xs text-slate-500 mt-1.5 mb-5">You haven't registered for any events yet. Explore our curated events list and grab your spot!</p>
                                    <a href="{{ route('events.index') }}" class="py-2.5 px-5 bg-purple-600 hover:bg-purple-500 text-white font-semibold rounded-xl text-xs shadow-md transition duration-200">
                                        Browse Startup Events
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pagination links -->
    <div class="mt-8">
        {{ $registrations->links() }}
    </div>
</x-app-layout>
