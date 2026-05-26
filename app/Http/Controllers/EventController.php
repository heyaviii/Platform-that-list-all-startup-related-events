<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Event;

class EventController extends Controller
{
    /**
     * Display the landing page with featured events.
     */
    public function landing()
    {
        // 1. Trending Event (Most Registrations)
        $trendingEvent = Event::where('date', '>=', now())
            ->withCount('registrations')
            ->orderBy('registrations_count', 'desc')
            ->first();

        // 2. Closing Soon Event (Deadline in next 7 days, excluding trending if possible)
        $closingSoonQuery = Event::where('date', '>=', now())
            ->where('deadline', '<=', now()->addDays(7))
            ->orderBy('deadline', 'asc');
            
        if ($trendingEvent) {
            $closingSoonQuery->where('id', '!=', $trendingEvent->id);
        }
        
        $closingSoonEvent = $closingSoonQuery->first();

        // 3. Newest / Other featured event
        $excludeIds = collect([$trendingEvent?->id, $closingSoonEvent?->id])->filter()->toArray();
        $otherEvent = Event::where('date', '>=', now())
            ->whereNotIn('id', $excludeIds)
            ->orderBy('created_at', 'desc')
            ->first();

        $featuredEvents = collect([$trendingEvent, $closingSoonEvent, $otherEvent])->filter();
        
        // Pass special badge flags
        if ($trendingEvent) $trendingEvent->highlight_badge = 'TRENDING';
        if ($closingSoonEvent) $closingSoonEvent->highlight_badge = 'CLOSING SOON';

        return view('welcome', compact('featuredEvents'));
    }

    /**
     * Display a listing of the events with search and filters.
     */
    public function index(Request $request)
    {
        $query = Event::query();

        // Search query
        if ($request->filled('search')) {
            $searchTerm = '%' . $request->search . '%';
            $query->where(function($q) use ($searchTerm) {
                $q->where('title', 'like', $searchTerm)
                  ->orWhere('description', 'like', $searchTerm)
                  ->orWhere('organizer', 'like', $searchTerm)
                  ->orWhere('location', 'like', $searchTerm);
            });
        }

        // Category filter
        if ($request->filled('category') && $request->category !== 'All') {
            $query->where('category', $request->category);
        }

        $events = $query->orderBy('date', 'asc')->paginate(9);

        // Predefined categories for filtering
        $categories = [
            'Hackathons',
            'Workshops',
            'Funding Events',
            'Startup Meetups',
            'Incubation Programs',
        ];

        return view('events.index', compact('events', 'categories'));
    }

    /**
     * Display details of a specific event.
     */
    public function show(Event $event)
    {
        $user = auth()->user();
        $isRegistered = false;

        if ($user) {
            $isRegistered = $user->registrations()->where('event_id', $event->id)->exists();
        }

        // Suggest other similar events
        $relatedEvents = Event::where('category', $event->category)
            ->where('id', '!=', $event->id)
            ->where('date', '>=', now())
            ->take(3)
            ->get();
            
        $registrationsCount = $event->registrations()->where('status', 'registered')->count();

        return view('events.show', compact('event', 'isRegistered', 'relatedEvents', 'registrationsCount'));
    }
}
