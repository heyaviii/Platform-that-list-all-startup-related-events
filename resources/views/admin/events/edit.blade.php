<x-app-layout>
    <!-- Back Navigation -->
    <div class="mb-6">
        <a href="{{ route('admin.events') }}" class="text-sm text-slate-400 hover:text-purple-400 transition duration-200 flex items-center space-x-1.5 font-semibold">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            <span>Back to Event Manager</span>
        </a>
    </div>

    <!-- Page Title -->
    <div class="mb-8">
        <h1 class="text-3xl font-extrabold text-white tracking-tight">Edit Startup Event</h1>
        <p class="text-slate-400 text-sm mt-1">Modify event parameters. Changes propagate instantly to all user dashboards.</p>
    </div>

    <!-- Form Container -->
    <div class="glassmorphism p-8 rounded-3xl border border-slate-800 shadow-2xl max-w-4xl">
        <form method="POST" action="{{ route('admin.events.update', $event->id) }}" class="space-y-6">
            @csrf
            @method('PUT')

            <div class="grid sm:grid-cols-2 gap-6">
                <!-- Title -->
                <div class="sm:col-span-2">
                    <label for="title" class="block text-sm font-semibold text-slate-300 mb-2">Event Title</label>
                    <input type="text" id="title" name="title" value="{{ old('title', $event->title) }}" placeholder="e.g. Fintech Disruptors Accelerator 2026" class="block w-full px-4 py-3 bg-slate-900/50 border border-slate-800 rounded-xl text-slate-200 placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-purple-500/30 focus:border-purple-500 transition duration-200" required />
                    @error('title')
                        <p class="mt-1.5 text-xs text-red-400 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Description -->
                <div class="sm:col-span-2">
                    <label for="description" class="block text-sm font-semibold text-slate-300 mb-2">Detailed Description</label>
                    <textarea id="description" name="description" rows="5" placeholder="Explain the event goals, schedule, who is eligible, and what participants can win or learn..." class="block w-full px-4 py-3 bg-slate-900/50 border border-slate-800 rounded-xl text-slate-200 placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-purple-500/30 focus:border-purple-500 transition duration-200" required>{{ old('description', $event->description) }}</textarea>
                    @error('description')
                        <p class="mt-1.5 text-xs text-red-400 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Category -->
                <div>
                    <label for="category" class="block text-sm font-semibold text-slate-300 mb-2">Event Category</label>
                    <div class="relative">
                        <select id="category" name="category" class="block w-full pl-4 pr-10 py-3 bg-slate-900/50 border border-slate-800 rounded-xl text-slate-200 focus:outline-none focus:ring-2 focus:ring-purple-500/30 focus:border-purple-500 transition duration-200 appearance-none cursor-pointer" required>
                            @foreach($categories as $cat)
                                <option class="bg-slate-950 text-slate-200" value="{{ $cat }}" {{ old('category', $event->category) === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                            @endforeach
                        </select>
                        <span class="absolute inset-y-0 right-0 flex items-center pr-3.5 pointer-events-none text-slate-500">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </span>
                    </div>
                    @error('category')
                        <p class="mt-1.5 text-xs text-red-400 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Organizer -->
                <div>
                    <label for="organizer" class="block text-sm font-semibold text-slate-300 mb-2">Organizer Name</label>
                    <input type="text" id="organizer" name="organizer" value="{{ old('organizer', $event->organizer) }}" placeholder="e.g. GrowthCircle India" class="block w-full px-4 py-3 bg-slate-900/50 border border-slate-800 rounded-xl text-slate-200 placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-purple-500/30 focus:border-purple-500 transition duration-200" required />
                    @error('organizer')
                        <p class="mt-1.5 text-xs text-red-400 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Location -->
                <div>
                    <label for="location" class="block text-sm font-semibold text-slate-300 mb-2">Venue / Location</label>
                    <input type="text" id="location" name="location" value="{{ old('location', $event->location) }}" placeholder="e.g. IIT Delhi, New Delhi or Online (Zoom)" class="block w-full px-4 py-3 bg-slate-900/50 border border-slate-800 rounded-xl text-slate-200 placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-purple-500/30 focus:border-purple-500 transition duration-200" required />
                    @error('location')
                        <p class="mt-1.5 text-xs text-red-400 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Capacity -->
                <div>
                    <label for="capacity" class="block text-sm font-semibold text-slate-300 mb-2">Maximum Capacity</label>
                    <input type="number" id="capacity" name="capacity" value="{{ old('capacity', $event->capacity) }}" placeholder="e.g. 50" min="1" class="block w-full px-4 py-3 bg-slate-900/50 border border-slate-800 rounded-xl text-slate-200 placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-purple-500/30 focus:border-purple-500 transition duration-200" required />
                    @error('capacity')
                        <p class="mt-1.5 text-xs text-red-400 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Image URL -->
                <div>
                    <label for="image" class="block text-sm font-semibold text-slate-300 mb-2">Image URL (Optional)</label>
                    <input type="url" id="image" name="image" value="{{ old('image', $event->image) }}" placeholder="e.g. https://unsplash.com/photos/..." class="block w-full px-4 py-3 bg-slate-900/50 border border-slate-800 rounded-xl text-slate-200 placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-purple-500/30 focus:border-purple-500 transition duration-200" />
                    @error('image')
                        <p class="mt-1.5 text-xs text-red-400 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Event Date -->
                <div>
                    <label for="date" class="block text-sm font-semibold text-slate-300 mb-2">Event Start Date & Time</label>
                    <input type="datetime-local" id="date" name="date" value="{{ old('date', $event->date->format('Y-m-d\TH:i')) }}" class="block w-full px-4 py-3 bg-slate-900/50 border border-slate-800 rounded-xl text-slate-200 focus:outline-none focus:ring-2 focus:ring-purple-500/30 focus:border-purple-500 transition duration-200" required />
                    @error('date')
                        <p class="mt-1.5 text-xs text-red-400 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Registration Deadline -->
                <div>
                    <label for="deadline" class="block text-sm font-semibold text-slate-300 mb-2">Registration Deadline</label>
                    <input type="datetime-local" id="deadline" name="deadline" value="{{ old('deadline', $event->deadline->format('Y-m-d\TH:i')) }}" class="block w-full px-4 py-3 bg-slate-900/50 border border-slate-800 rounded-xl text-slate-200 focus:outline-none focus:ring-2 focus:ring-purple-500/30 focus:border-purple-500 transition duration-200" required />
                    @error('deadline')
                        <p class="mt-1.5 text-xs text-red-400 font-medium">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Submit Buttons -->
            <div class="pt-6 border-t border-slate-900 flex items-center justify-end space-x-4">
                <a href="{{ route('admin.events') }}" class="py-3 px-6 bg-slate-900 border border-slate-800 hover:bg-slate-800 text-slate-400 hover:text-white font-semibold rounded-xl text-xs transition duration-200">
                    Cancel
                </a>
                <button type="submit" class="py-3 px-6 bg-gradient-to-r from-purple-600 to-indigo-600 hover:from-purple-500 hover:to-indigo-500 text-white font-bold rounded-xl text-xs transition duration-200 transform hover:-translate-y-0.5 shadow-lg shadow-purple-500/20">
                    Update Event
                </button>
            </div>
        </form>
    </div>
</x-app-layout>
