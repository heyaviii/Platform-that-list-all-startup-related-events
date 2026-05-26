<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Event;
use App\Models\User;
use App\Models\Registration;

class AdminController extends Controller
{
    /**
     * Admin dashboard with high-level statistics.
     */
    public function index()
    {
        $stats = [
            'total_users' => User::where('role', '!=', 'Admin')->count(),
            'total_events' => Event::count(),
            'total_registrations' => Registration::count(),
            'upcoming_events' => Event::where('date', '>=', now())->count(),
        ];

        // Recent registrations
        $recentRegistrations = Registration::with(['user', 'event'])
            ->latest()
            ->take(5)
            ->get();

        // Chart Data: Events by Category
        $eventsByCategory = Event::select('category', \DB::raw('count(*) as count'))
            ->groupBy('category')
            ->pluck('count', 'category');

        // Chart Data: Registrations over last 7 days
        $registrationsOverTime = Registration::select(\DB::raw('DATE(created_at) as date'), \DB::raw('count(*) as count'))
            ->where('created_at', '>=', now()->subDays(7))
            ->groupBy('date')
            ->orderBy('date', 'asc')
            ->pluck('count', 'date');

        return view('admin.dashboard', compact('stats', 'recentRegistrations', 'eventsByCategory', 'registrationsOverTime'));
    }

    /**
     * List all events.
     */
    public function events()
    {
        $events = Event::orderBy('date', 'desc')->paginate(10);
        return view('admin.events.index', compact('events'));
    }

    /**
     * Show create event form.
     */
    public function createEvent()
    {
        $categories = [
            'Hackathons',
            'Workshops',
            'Funding Events',
            'Startup Meetups',
            'Incubation Programs',
        ];
        return view('admin.events.create', compact('categories'));
    }

    /**
     * Store new event.
     */
    public function storeEvent(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'category' => 'required|string|in:Hackathons,Workshops,Funding Events,Startup Meetups,Incubation Programs',
            'organizer' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'capacity' => 'required|integer|min:1',
            'date' => 'required|date',
            'deadline' => 'required|date|before:date',
            'image' => 'nullable|url|max:2048',
        ]);

        // Default image fallback if none provided
        if (empty($validated['image'])) {
            $validated['image'] = match($validated['category']) {
                'Hackathons' => 'https://images.unsplash.com/photo-1522071820081-009f0129c71c?w=800&auto=format&fit=crop',
                'Workshops' => 'https://images.unsplash.com/photo-1531482615713-2afd69097998?w=800&auto=format&fit=crop',
                'Funding Events' => 'https://images.unsplash.com/photo-1559526324-4b87b5e36e44?w=800&auto=format&fit=crop',
                'Startup Meetups' => 'https://images.unsplash.com/photo-1540575467063-178a50c2df87?w=800&auto=format&fit=crop',
                'Incubation Programs' => 'https://images.unsplash.com/photo-1515187029135-18ee286d815b?w=800&auto=format&fit=crop',
                default => 'https://images.unsplash.com/photo-1540575467063-178a50c2df87?w=800&auto=format&fit=crop'
            };
        }

        Event::create($validated);

        return redirect()->route('admin.events')->with('success', 'Event created successfully!');
    }

    /**
     * Show edit event form.
     */
    public function editEvent(Event $event)
    {
        $categories = [
            'Hackathons',
            'Workshops',
            'Funding Events',
            'Startup Meetups',
            'Incubation Programs',
        ];
        return view('admin.events.edit', compact('event', 'categories'));
    }

    /**
     * Update an event.
     */
    public function updateEvent(Request $request, Event $event)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'category' => 'required|string|in:Hackathons,Workshops,Funding Events,Startup Meetups,Incubation Programs',
            'organizer' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'capacity' => 'required|integer|min:1',
            'date' => 'required|date',
            'deadline' => 'required|date|before:date',
            'image' => 'nullable|url|max:2048',
        ]);

        if (empty($validated['image'])) {
            // keep the previous fallback or assign based on new category if changed
            $validated['image'] = $event->image;
        }

        $event->update($validated);

        return redirect()->route('admin.events')->with('success', 'Event updated successfully!');
    }

    /**
     * Delete an event.
     */
    public function deleteEvent(Event $event)
    {
        $event->delete();
        return redirect()->route('admin.events')->with('success', 'Event deleted successfully!');
    }

    /**
     * View all registered users.
     */
    public function users()
    {
        $users = User::where('role', '!=', 'Admin')
            ->orderBy('created_at', 'desc')
            ->paginate(15);
            
        return view('admin.users.index', compact('users'));
    }

    /**
     * View all event registrations.
     */
    public function registrations()
    {
        $registrations = Registration::with(['user', 'event'])
            ->orderBy('created_at', 'desc')
            ->paginate(15);
            
        return view('admin.registrations.index', compact('registrations'));
    }
}
