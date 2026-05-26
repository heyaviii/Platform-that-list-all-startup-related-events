<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Event;
use App\Models\Registration;

class RegistrationController extends Controller
{
    /**
     * Display a list of the user's registrations.
     */
    public function index()
    {
        $user = auth()->user();
        
        $registrations = $user->registrations()
            ->with('event')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('registrations.index', compact('registrations'));
    }

    /**
     * Store a new registration for an event.
     */
    public function store(Event $event)
    {
        $user = auth()->user();

        // Check if registration deadline has passed
        if (now()->greaterThan($event->deadline)) {
            return redirect()->back()->with('error', 'Registration deadline has already passed!');
        }

        // Avoid duplicate registrations
        $exists = Registration::where('user_id', $user->id)
            ->where('event_id', $event->id)
            ->exists();

        if ($exists) {
            return redirect()->back()->with('warning', 'You are already registered for this event.');
        }

        // Check if event is at capacity
        $currentRegistrations = Registration::where('event_id', $event->id)
            ->where('status', 'registered')
            ->count();
            
        $status = ($currentRegistrations >= $event->capacity) ? 'waitlisted' : 'registered';

        Registration::create([
            'user_id' => $user->id,
            'event_id' => $event->id,
            'status' => $status,
        ]);

        if ($status === 'registered') {
            // Send Email Notification only if actually registered
            \Illuminate\Support\Facades\Mail::to($user->email)->send(new \App\Mail\EventRegistered($event, $user));
            return redirect()->route('registrations.index')->with('success', 'Successfully registered for ' . $event->title . '!');
        } else {
            return redirect()->route('registrations.index')->with('warning', 'Event is full! You have been added to the waitlist for ' . $event->title . '.');
        }
    }

    /**
     * Download calendar invite for an event.
     */
    public function calendar(Event $event)
    {
        $user = auth()->user();
        $registration = Registration::where('user_id', $user->id)->where('event_id', $event->id)->first();
        
        if (!$registration || $registration->status !== 'registered') {
            return redirect()->back()->with('error', 'You must be fully registered to download the calendar invite.');
        }

        $startDate = $event->date->timezone('UTC')->format('Ymd\THis\Z');
        // Assume event is 3 hours long for calendar purposes
        $endDate = $event->date->copy()->addHours(3)->timezone('UTC')->format('Ymd\THis\Z');

        $ics = "BEGIN:VCALENDAR\n" .
               "VERSION:2.0\n" .
               "PRODID:-//StartupSphere//EN\n" .
               "BEGIN:VEVENT\n" .
               "UID:event-{$event->id}@startupsphere.com\n" .
               "DTSTAMP:{$startDate}\n" .
               "DTSTART:{$startDate}\n" .
               "DTEND:{$endDate}\n" .
               "SUMMARY:{$event->title}\n" .
               "DESCRIPTION:{$event->description}\n" .
               "LOCATION:{$event->location}\n" .
               "END:VEVENT\n" .
               "END:VCALENDAR";

        return response($ics)
            ->header('Content-Type', 'text/calendar; charset=utf-8')
            ->header('Content-Disposition', 'attachment; filename="event_' . $event->id . '.ics"');
    }

    /**
     * Cancel an existing event registration.
     */
    public function destroy(Event $event)
    {
        $user = auth()->user();

        $registration = Registration::where('user_id', $user->id)
            ->where('event_id', $event->id)
            ->first();

        if (!$registration) {
            return redirect()->back()->with('error', 'Registration not found.');
        }

        // Check if event has already happened/started
        if (now()->greaterThan($event->date)) {
            return redirect()->back()->with('error', 'Cannot cancel registration for a past event.');
        }

        $registration->delete();

        return redirect()->back()->with('success', 'Registration cancelled successfully.');
    }
}
