<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Event;
use App\Models\Registration;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        // Redirect admin to admin dashboard
        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        $totalEvents = Event::count();
        $upcomingEvents = Event::where('date', '>=', now())->count();
        $registeredEventsCount = $user->registrations()->count();

        // Recent Activities feed
        $myRecentRegistrations = $user->registrations()
            ->with('event')
            ->latest()
            ->take(3)
            ->get();
            
        $recentlyAddedEvents = Event::latest()->take(3)->get();

        $activities = collect();

        foreach ($myRecentRegistrations as $reg) {
            if ($reg->event) {
                $activities->push([
                    'type' => 'registration',
                    'title' => 'Registered for Event',
                    'description' => 'You registered for "' . $reg->event->title . '"',
                    'time' => $reg->created_at->diffForHumans(),
                    'icon' => 'ticket',
                ]);
            }
        }

        foreach ($recentlyAddedEvents as $evt) {
            $activities->push([
                'type' => 'event_added',
                'title' => 'New Event Added',
                'description' => $evt->organizer . ' listed a new event: "' . $evt->title . '"',
                'time' => $evt->created_at->diffForHumans(),
                'icon' => 'plus-circle',
            ]);
        }

        $activities = $activities->sortByDesc(fn($x) => $x['time'])->take(4);

        $latestEvents = Event::where('date', '>=', now())
            ->orderBy('date', 'asc')
            ->take(3)
            ->get();

        return view('dashboard', compact(
            'totalEvents',
            'upcomingEvents',
            'registeredEventsCount',
            'activities',
            'latestEvents'
        ));
    }
}
