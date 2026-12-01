<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Participant;
use App\Models\Registration;
use Illuminate\Http\Request;

class RegistrationController extends Controller
{
    // display list of all registrations with event and participant relations
    public function index()
    {
        $registrations = Registration::with(['event', 'participant'])->latest()->get();
        return view('registrations.index', compact('registrations'));
    }

    // show form to create a new registration
    public function create()
    {
        $events = Event::orderBy('title')->get();
        $participants = Participant::orderBy('name')->get();
        return view('registrations.create', compact('events', 'participants'));
    }

    // validate and store a newly created registration
    public function store(Request $request)
    {
        $validated = $request->validate([
            'event_id'          => 'required|exists:events,id',
            'participant_id'    => 'required|exists:participants,id',
            'registration_date' => 'required|date',
            'status'            => 'required|in:pending,confirmed,cancelled',
        ]);

        Registration::create($validated);

        return redirect()->route('registrations.index')
                         ->with('success', 'Data pendaftaran berhasil ditambahkan.');
    }

    // show form to edit an existing registration
    public function edit(Registration $registration)
    {
        $events = Event::orderBy('title')->get();
        $participants = Participant::orderBy('name')->get();
        return view('registrations.edit', compact('registration', 'events', 'participants'));
    }

    // validate and update an existing registration
    public function update(Request $request, Registration $registration)
    {
        $validated = $request->validate([
            'event_id'          => 'required|exists:events,id',
            'participant_id'    => 'required|exists:participants,id',
            'registration_date' => 'required|date',
            'status'            => 'required|in:pending,confirmed,cancelled',
        ]);

        $registration->update($validated);

        return redirect()->route('registrations.index')
                         ->with('success', 'Data pendaftaran berhasil diperbarui.');
    }

    // delete a registration from database
    public function destroy(Registration $registration)
    {
        $registration->delete();

        return redirect()->route('registrations.index')
                         ->with('success', 'Data pendaftaran berhasil dihapus.');
    }
}
