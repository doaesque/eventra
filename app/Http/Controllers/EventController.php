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
            'event_date' => ['required', 'date_format:Y-m-d', 'after_or_equal:2000-01-01', 'before_or_equal:2099-12-31'],
            'location' => ['required', 'string', 'max:255'],
            'quota' => ['required', 'integer', 'min:1'],
        ], [
            'title.required' => 'Nama kegiatan wajib diisi.',
            'event_date.required' => 'Tanggal kegiatan wajib diisi.',
            'event_date.date_format' => 'Format tanggal harus YYYY-MM-DD (tahun 4 digit).',
            'event_date.after_or_equal' => 'Tahun kegiatan harus antara 2000 hingga 2099.',
            'event_date.before_or_equal' => 'Tahun kegiatan harus antara 2000 hingga 2099.',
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
            'event_date' => ['required', 'date_format:Y-m-d', 'after_or_equal:2000-01-01', 'before_or_equal:2099-12-31'],
            'location' => ['required', 'string', 'max:255'],
            'quota' => ['required', 'integer', 'min:1'],
        ], [
            'title.required' => 'Nama kegiatan wajib diisi.',
            'event_date.required' => 'Tanggal kegiatan wajib diisi.',
            'event_date.date_format' => 'Format tanggal harus YYYY-MM-DD (tahun 4 digit).',
            'event_date.after_or_equal' => 'Tahun kegiatan harus antara 2000 hingga 2099.',
            'event_date.before_or_equal' => 'Tahun kegiatan harus antara 2000 hingga 2099.',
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
