<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;
use App\Models\Event;

class ProfileController extends Controller
{
    /**
     * Display the user's profile overview and suggestions.
     */
    public function show(Request $request): View
    {
        $user = $request->user();
        
        // Base query for upcoming events
        $query = Event::where('date', '>=', now())->orderBy('date', 'asc');
        
        // Filter suggestions based on user role
        if ($user->role === 'Student') {
            $query->whereIn('category', ['Hackathons', 'Workshops']);
        } elseif ($user->role === 'Founder') {
            $query->whereIn('category', ['Incubation Programs', 'Funding Events', 'Startup Meetups']);
        } elseif ($user->role === 'Investor') {
            $query->whereIn('category', ['Startup Meetups', 'Funding Events']);
        }

        $suggestedEvents = $query->take(3)->get();

        return view('profile.show', [
            'user' => $user,
            'suggestedEvents' => $suggestedEvents
        ]);
    }

    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $request->user()->fill($request->validated());

        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }

        $request->user()->save();

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}
