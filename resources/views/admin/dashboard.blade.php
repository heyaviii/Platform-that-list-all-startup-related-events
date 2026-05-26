<x-app-layout>
    <!-- Welcome Header Banner -->
    <div class="mb-8 p-6 sm:p-8 rounded-3xl bg-gradient-to-r from-purple-900/40 to-indigo-900/30 border border-purple-800/40 relative overflow-hidden shadow-2xl">
        <div class="absolute -right-10 -top-10 w-40 h-40 bg-purple-500/10 rounded-full blur-2xl pointer-events-none"></div>
        <div class="relative z-10">
            <span class="px-2.5 py-1 rounded-lg bg-purple-950/80 text-purple-400 text-[10px] font-extrabold uppercase tracking-wider border border-purple-800">
                Administration Panel
            </span>
            <h1 class="text-2xl sm:text-3xl md:text-4xl font-extrabold text-white mt-4">
                Admin Console
            </h1>
            <p class="text-slate-300 text-sm sm:text-base mt-2 max-w-xl">
                Global overview and operational control of the StartupSphere hub. Create events, review attendees, and audit ecosystem registrations.
            </p>
        </div>
    </div>

    <!-- Stats Grid -->
    <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
        
        <!-- Total Users -->
        <div class="glassmorphism p-6 rounded-3xl relative overflow-hidden shadow-lg hover:border-purple-500/30 transition duration-300">
            <div class="flex items-center space-x-4">
                <div class="p-3 bg-purple-600/10 rounded-2xl text-purple-400">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                </div>
                <div>
                    <p class="text-xs text-slate-500 font-semibold uppercase tracking-wider">Ecosystem Users</p>
                    <h3 class="text-3xl font-extrabold text-white mt-1">{{ $stats['total_users'] }}</h3>
                </div>
            </div>
        </div>

        <!-- Total Events -->
        <div class="glassmorphism p-6 rounded-3xl relative overflow-hidden shadow-lg hover:border-purple-500/30 transition duration-300">
            <div class="flex items-center space-x-4">
                <div class="p-3 bg-purple-600/10 rounded-2xl text-purple-400">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                </div>
                <div>
                    <p class="text-xs text-slate-500 font-semibold uppercase tracking-wider">Startup Events</p>
                    <h3 class="text-3xl font-extrabold text-white mt-1">{{ $stats['total_events'] }}</h3>
                </div>
            </div>
        </div>

        <!-- Total Registrations -->
        <div class="glassmorphism p-6 rounded-3xl relative overflow-hidden shadow-lg hover:border-purple-500/30 transition duration-300">
            <div class="flex items-center space-x-4">
                <div class="p-3 bg-purple-600/10 rounded-2xl text-purple-400">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"/></svg>
                </div>
                <div>
                    <p class="text-xs text-slate-500 font-semibold uppercase tracking-wider">Registrations</p>
                    <h3 class="text-3xl font-extrabold text-white mt-1">{{ $stats['total_registrations'] }}</h3>
                </div>
            </div>
        </div>

        <!-- Upcoming Events -->
        <div class="glassmorphism p-6 rounded-3xl relative overflow-hidden shadow-lg hover:border-purple-500/30 transition duration-300">
            <div class="flex items-center space-x-4">
                <div class="p-3 bg-purple-600/10 rounded-2xl text-purple-400">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <div>
                    <p class="text-xs text-slate-500 font-semibold uppercase tracking-wider">Active Events</p>
                    <h3 class="text-3xl font-extrabold text-white mt-1">{{ $stats['upcoming_events'] }}</h3>
                </div>
            </div>
        </div>

    </div>

    <!-- Charts Section -->
    <div class="grid lg:grid-cols-2 gap-8 mb-10">
        <!-- Events by Category Pie Chart -->
        <div class="glassmorphism p-6 rounded-3xl border border-slate-800 shadow-2xl">
            <h3 class="text-lg font-bold text-slate-200 mb-4">Events by Category</h3>
            <div class="relative h-64">
                <canvas id="categoryChart"></canvas>
            </div>
        </div>

        <!-- Registrations over time Bar Chart -->
        <div class="glassmorphism p-6 rounded-3xl border border-slate-800 shadow-2xl">
            <h3 class="text-lg font-bold text-slate-200 mb-4">Registrations (Last 7 Days)</h3>
            <div class="relative h-64">
                <canvas id="registrationsChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Chart.js Script -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            // Category Pie Chart
            const ctxCategory = document.getElementById('categoryChart').getContext('2d');
            const categoryData = @json($eventsByCategory);
            new Chart(ctxCategory, {
                type: 'doughnut',
                data: {
                    labels: Object.keys(categoryData),
                    datasets: [{
                        data: Object.values(categoryData),
                        backgroundColor: [
                            'rgba(168, 85, 247, 0.8)', // Purple 500
                            'rgba(99, 102, 241, 0.8)', // Indigo 500
                            'rgba(59, 130, 246, 0.8)', // Blue 500
                            'rgba(236, 72, 153, 0.8)', // Pink 500
                            'rgba(245, 158, 11, 0.8)'  // Amber 500
                        ],
                        borderWidth: 0,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { position: 'right', labels: { color: '#cbd5e1' } }
                    }
                }
            });

            // Registrations Bar Chart
            const ctxReg = document.getElementById('registrationsChart').getContext('2d');
            const regData = @json($registrationsOverTime);
            new Chart(ctxReg, {
                type: 'bar',
                data: {
                    labels: Object.keys(regData),
                    datasets: [{
                        label: 'Registrations',
                        data: Object.values(regData),
                        backgroundColor: 'rgba(99, 102, 241, 0.6)',
                        borderColor: 'rgba(99, 102, 241, 1)',
                        borderWidth: 1,
                        borderRadius: 4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: { beginAtZero: true, grid: { color: '#1e293b' }, ticks: { color: '#94a3b8', stepSize: 1 } },
                        x: { grid: { display: false }, ticks: { color: '#94a3b8' } }
                    },
                    plugins: {
                        legend: { display: false }
                    }
                }
            });
        });
    </script>

    <!-- Recent Global Registrations Table -->
    <div class="space-y-6">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-extrabold text-slate-200">Recent Registrations</h2>
            <a href="{{ route('admin.registrations') }}" class="text-xs text-purple-400 hover:text-purple-300 font-bold flex items-center space-x-1">
                <span>View all registrations</span>
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7m0 0l-7 7m7-7H3"/></svg>
            </a>
        </div>

        <div class="glassmorphism rounded-3xl overflow-hidden border border-slate-800 shadow-2xl">
            <div class="overflow-x-auto">
                <table class="w-full border-collapse text-left">
                    <thead>
                        <tr class="border-b border-slate-800 bg-slate-900/40 text-xs font-extrabold text-purple-400 uppercase tracking-widest">
                            <th class="py-4 px-6">User / Email</th>
                            <th class="py-4 px-6">Event</th>
                            <th class="py-4 px-6">Role</th>
                            <th class="py-4 px-6">Timestamp</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-900/80 text-sm">
                        @forelse($recentRegistrations as $reg)
                            <tr class="hover:bg-slate-900/10 transition duration-150">
                                <td class="py-4 px-6">
                                    <p class="font-bold text-slate-200">{{ $reg->user ? $reg->user->name : 'N/A' }}</p>
                                    <p class="text-xs text-slate-500">{{ $reg->user ? $reg->user->email : 'N/A' }}</p>
                                </td>
                                <td class="py-4 px-6 text-slate-300 font-medium">
                                    {{ $reg->event ? $reg->event->title : 'Deleted Event' }}
                                </td>
                                <td class="py-4 px-6">
                                    <span class="px-2 py-0.5 rounded bg-slate-900 text-purple-400 text-xs font-bold border border-slate-800">
                                        {{ $reg->user ? $reg->user->role : 'N/A' }}
                                    </span>
                                </td>
                                <td class="py-4 px-6 text-xs text-slate-500 font-semibold">
                                    {{ $reg->created_at->format('M d, Y - h:i A') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-8 px-6 text-center text-slate-500 text-xs">
                                    No registrations have occurred yet on the platform.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
