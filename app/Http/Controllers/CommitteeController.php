<?php

namespace App\Http\Controllers;

use App\Models\Committee;
use App\Models\Event;
use Illuminate\Http\Request;

class CommitteeController extends Controller
{
    // display list of all committees with their related event
    public function index()
    {
        $committees = Committee::with('event')->latest()->get();
        return view('committees.index', compact('committees'));
    }

    // show form to create a new committee member
    public function create()
    {
        $events = Event::orderBy('title')->get();
        return view('committees.create', compact('events'));
    }

    // validate and store a new committee member
    public function store(Request $request)
    {
        $validated = $request->validate([
            'event_id' => ['required', 'exists:events,id'],
            'name' => ['required', 'string', 'max:255'],
            'nim' => ['required', 'string', 'max:20'],
            'division' => ['required', 'string', 'max:255'],
            'role' => ['required', 'string', 'max:255'],
        ], [
            'event_id.required' => 'Kegiatan wajib dipilih.',
            'event_id.exists' => 'Kegiatan yang dipilih tidak valid.',
            'name.required' => 'Nama panitia wajib diisi.',
            'nim.required' => 'NIM wajib diisi.',
            'nim.max' => 'NIM maksimal 20 karakter.',
            'division.required' => 'Divisi wajib diisi.',
            'role.required' => 'Jabatan wajib diisi.',
        ]);

        Committee::create($validated);

        return redirect()->route('committees.index')->with('success', 'Data panitia berhasil ditambahkan.');
    }

    // show form to edit an existing committee member
    public function edit(Committee $committee)
    {
        $events = Event::orderBy('title')->get();
        return view('committees.edit', compact('committee', 'events'));
    }

    // validate and update an existing committee member
    public function update(Request $request, Committee $committee)
    {
        $validated = $request->validate([
            'event_id' => ['required', 'exists:events,id'],
            'name' => ['required', 'string', 'max:255'],
            'nim' => ['required', 'string', 'max:20'],
            'division' => ['required', 'string', 'max:255'],
            'role' => ['required', 'string', 'max:255'],
        ], [
            'event_id.required' => 'Kegiatan wajib dipilih.',
            'event_id.exists' => 'Kegiatan yang dipilih tidak valid.',
            'name.required' => 'Nama panitia wajib diisi.',
            'nim.required' => 'NIM wajib diisi.',
            'nim.max' => 'NIM maksimal 20 karakter.',
            'division.required' => 'Divisi wajib diisi.',
            'role.required' => 'Jabatan wajib diisi.',
        ]);

        $committee->update($validated);

        return redirect()->route('committees.index')->with('success', 'Data panitia berhasil diperbarui.');
    }

    // delete a committee member from database
    public function destroy(Committee $committee)
    {
        $committee->delete();

        return redirect()->route('committees.index')->with('success', 'Data panitia berhasil dihapus.');
    }
}
