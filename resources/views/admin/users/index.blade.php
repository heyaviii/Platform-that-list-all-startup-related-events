<x-app-layout>
    <!-- Page Header -->
    <div class="mb-8">
        <h1 class="text-3xl font-extrabold text-white tracking-tight">Registered Ecosystem Users</h1>
        <p class="text-slate-400 text-sm mt-1">Review ecosystem participants, roles, and platform registration volumes</p>
    </div>

    <!-- Users Table -->
    <div class="glassmorphism rounded-3xl overflow-hidden border border-slate-800 shadow-2xl">
        <div class="overflow-x-auto">
            <table class="w-full border-collapse text-left">
                <thead>
                    <tr class="border-b border-slate-800 bg-slate-900/40 text-xs font-extrabold text-purple-400 uppercase tracking-widest">
                        <th class="py-4 px-6">ID</th>
                        <th class="py-4 px-6">User Detail</th>
                        <th class="py-4 px-6">Account Role</th>
                        <th class="py-4 px-6">Joined Date</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-900/80 text-sm">
                    @forelse($users as $user)
                        <tr class="hover:bg-slate-900/10 transition duration-150">
                            <!-- ID -->
                            <td class="py-4 px-6 font-semibold text-slate-400">
                                #{{ $user->id }}
                            </td>
                            
                            <!-- Name / Email -->
                            <td class="py-4 px-6">
                                <p class="font-bold text-slate-100">{{ $user->name }}</p>
                                <p class="text-xs text-slate-500 mt-0.5">{{ $user->email }}</p>
                            </td>

                            <!-- Role -->
                            <td class="py-4 px-6">
                                <span class="px-2.5 py-1 rounded-xl text-[10px] font-extrabold uppercase tracking-wider
                                    {{ $user->role === 'Student' ? 'bg-blue-950 text-blue-400 border border-blue-900/40' : '' }}
                                    {{ $user->role === 'Founder' ? 'bg-fuchsia-950 text-fuchsia-400 border border-fuchsia-900/40' : '' }}
                                    {{ $user->role === 'Investor' ? 'bg-amber-950 text-amber-400 border border-amber-900/40' : '' }}
                                ">
                                    {{ $user->role }}
                                </span>
                            </td>

                            <!-- Joined Date -->
                            <td class="py-4 px-6 text-slate-400 text-xs font-semibold">
                                {{ $user->created_at->format('M d, Y - h:i A') }} ({{ $user->created_at->diffForHumans() }})
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-8 px-6 text-center text-slate-500 text-xs">
                                No registered users found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pagination -->
    <div class="mt-8">
        {{ $users->links() }}
    </div>
</x-app-layout>
