<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;

class EventController extends Controller
{
    // display list of all events
    public function index()
    {
        $events = Event::latest()->get();
        return view('events.index', compact('events'));
    }

    // show form to create a new event
    public function create()
    {
        return view('events.create');
    }

    // validate and store a new event
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'event_date' => ['required', 'date'],
            'location' => ['required', 'string', 'max:255'],
            'quota' => ['required', 'integer', 'min:1'],
        ], [
            'title.required' => 'Nama kegiatan wajib diisi.',
            'event_date.required' => 'Tanggal kegiatan wajib diisi.',
            'event_date.date' => 'Format tanggal tidak valid.',
            'location.required' => 'Lokasi kegiatan wajib diisi.',
            'quota.required' => 'Kuota peserta wajib diisi.',
            'quota.integer' => 'Kuota harus berupa angka.',
            'quota.min' => 'Kuota minimal 1 peserta.',
        ]);

        Event::create($validated);

        return redirect()->route('events.index')->with('success', 'Kegiatan berhasil ditambahkan.');
    }

    // show form to edit an existing event
    public function edit(Event $event)
    {
        return view('events.edit', compact('event'));
    }

    // validate and update an existing event
    public function update(Request $request, Event $event)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'event_date' => ['required', 'date'],
            'location' => ['required', 'string', 'max:255'],
            'quota' => ['required', 'integer', 'min:1'],
        ], [
            'title.required' => 'Nama kegiatan wajib diisi.',
            'event_date.required' => 'Tanggal kegiatan wajib diisi.',
            'event_date.date' => 'Format tanggal tidak valid.',
            'location.required' => 'Lokasi kegiatan wajib diisi.',
            'quota.required' => 'Kuota peserta wajib diisi.',
            'quota.integer' => 'Kuota harus berupa angka.',
            'quota.min' => 'Kuota minimal 1 peserta.',
        ]);

        $event->update($validated);

        return redirect()->route('events.index')->with('success', 'Kegiatan berhasil diperbarui.');
    }

    // delete an event from database
    public function destroy(Event $event)
    {
        $event->delete();

        return redirect()->route('events.index')->with('success', 'Kegiatan berhasil dihapus.');
    }
}
