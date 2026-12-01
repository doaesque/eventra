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
        ], [
            'event_id.required'          => 'Kegiatan wajib dipilih.',
            'event_id.exists'            => 'Kegiatan yang dipilih tidak valid.',
            'participant_id.required'    => 'Peserta wajib dipilih.',
            'participant_id.exists'      => 'Peserta yang dipilih tidak valid.',
            'registration_date.required' => 'Tanggal pendaftaran wajib diisi.',
            'registration_date.date'     => 'Format tanggal pendaftaran tidak valid.',
            'status.required'            => 'Status pendaftaran wajib dipilih.',
            'status.in'                  => 'Status pendaftaran tidak valid.',
        ]);

        // load selected event to check quota limit
        $event = Event::findOrFail($validated['event_id']);

        // reject duplicate active registration for the same participant and event
        $alreadyRegistered = Registration::where('event_id', $event->id)
            ->where('participant_id', $validated['participant_id'])
            ->where('status', '!=', 'cancelled')
            ->exists();

        if ($alreadyRegistered) {
            return back()
                ->withErrors(['participant_id' => 'Peserta ini sudah terdaftar pada kegiatan tersebut.'])
                ->withInput();
        }

        // check remaining quota for non-cancelled registrations
        if ($validated['status'] !== 'cancelled') {
            $activeCount = Registration::where('event_id', $event->id)
                ->where('status', '!=', 'cancelled')
                ->count();

            if ($activeCount >= $event->quota) {
                return back()
                    ->withErrors(['event_id' => 'Kuota kegiatan ini sudah penuh (' . $event->quota . ' peserta).'])
                    ->withInput();
            }
        }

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
        ], [
            'event_id.required'          => 'Kegiatan wajib dipilih.',
            'event_id.exists'            => 'Kegiatan yang dipilih tidak valid.',
            'participant_id.required'    => 'Peserta wajib dipilih.',
            'participant_id.exists'      => 'Peserta yang dipilih tidak valid.',
            'registration_date.required' => 'Tanggal pendaftaran wajib diisi.',
            'registration_date.date'     => 'Format tanggal pendaftaran tidak valid.',
            'status.required'            => 'Status pendaftaran wajib dipilih.',
            'status.in'                  => 'Status pendaftaran tidak valid.',
        ]);

        // load target event to check quota limit
        $event = Event::findOrFail($validated['event_id']);

        // reject duplicate active registration excluding current record
        $alreadyRegistered = Registration::where('event_id', $event->id)
            ->where('participant_id', $validated['participant_id'])
            ->where('status', '!=', 'cancelled')
            ->where('id', '!=', $registration->id)
            ->exists();

        if ($alreadyRegistered) {
            return back()
                ->withErrors(['participant_id' => 'Peserta ini sudah terdaftar pada kegiatan tersebut.'])
                ->withInput();
        }

        // count other active registrations so updating the same row does not falsely block
        if ($validated['status'] !== 'cancelled') {
            $activeCount = Registration::where('event_id', $event->id)
                ->where('status', '!=', 'cancelled')
                ->where('id', '!=', $registration->id)
                ->count();

            if ($activeCount >= $event->quota) {
                return back()
                    ->withErrors(['event_id' => 'Kuota kegiatan ini sudah penuh (' . $event->quota . ' peserta).'])
                    ->withInput();
            }
        }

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
