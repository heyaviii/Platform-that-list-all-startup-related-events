<x-app-layout>
    <!-- Page Header -->
    <div class="mb-8">
        <h1 class="text-3xl font-extrabold text-white tracking-tight">Ecosystem Event Registrations</h1>
        <p class="text-slate-400 text-sm mt-1">Review global registration lists, participant check-ins, and event ticket allocations</p>
    </div>

    <!-- Registrations Table -->
    <div class="glassmorphism rounded-3xl overflow-hidden border border-slate-800 shadow-2xl">
        <div class="overflow-x-auto">
            <table class="w-full border-collapse text-left">
                <thead>
                    <tr class="border-b border-slate-800 bg-slate-900/40 text-xs font-extrabold text-purple-400 uppercase tracking-widest">
                        <th class="py-4 px-6">ID</th>
                        <th class="py-4 px-6">User Details</th>
                        <th class="py-4 px-6">Registered Event</th>
                        <th class="py-4 px-6">Status</th>
                        <th class="py-4 px-6">Timestamp</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-900/80 text-sm">
                    @forelse($registrations as $reg)
                        <tr class="hover:bg-slate-900/10 transition duration-150">
                            <!-- ID -->
                            <td class="py-4 px-6 font-semibold text-slate-400">
                                #{{ $reg->id }}
                            </td>
                            
                            <!-- User Details -->
                            <td class="py-4 px-6">
                                <p class="font-bold text-slate-100">{{ $reg->user ? $reg->user->name : 'N/A' }}</p>
                                <p class="text-xs text-slate-500 mt-0.5">{{ $reg->user ? $reg->user->email : 'N/A' }}</p>
                                <span class="text-[9px] px-1.5 py-0.5 rounded bg-slate-950 text-purple-400 font-bold border border-slate-900/60 mt-1 inline-block uppercase tracking-wider">
                                    {{ $reg->user ? $reg->user->role : 'N/A' }}
                                </span>
                            </td>

                            <!-- Registered Event -->
                            <td class="py-4 px-6">
                                <p class="font-semibold text-slate-300">
                                    {{ $reg->event ? $reg->event->title : 'Deleted Event' }}
                                </p>
                                <p class="text-xs text-slate-500 mt-0.5">
                                    Category: {{ $reg->event ? $reg->event->category : 'N/A' }}
                                </p>
                            </td>

                            <!-- Status -->
                            <td class="py-4 px-6">
                                <span class="px-2 py-0.5 rounded-lg text-[9px] font-extrabold uppercase tracking-wider bg-green-950 text-green-400 border border-green-900/40">
                                    {{ $reg->status }}
                                </span>
                            </td>

                            <!-- Timestamp -->
                            <td class="py-4 px-6 text-slate-400 text-xs font-semibold">
                                {{ $reg->created_at->format('M d, Y - h:i A') }} ({{ $reg->created_at->diffForHumans() }})
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-8 px-6 text-center text-slate-500 text-xs">
                                No event registrations have occurred yet.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pagination -->
    <div class="mt-8">
        {{ $registrations->links() }}
    </div>
</x-app-layout>
