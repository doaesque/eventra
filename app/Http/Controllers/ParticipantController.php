<?php

namespace App\Http\Controllers;

use App\Models\Participant;
use Illuminate\Http\Request;

class ParticipantController extends Controller
{
    // display list of all participants
    public function index()
    {
        $participants = Participant::latest()->get();
        return view('participants.index', compact('participants'));
    }

    // show form to create a new participant
    public function create()
    {
        return view('participants.create');
    }

    // validate and store a newly created participant
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'email'       => 'required|email|max:255|unique:participants,email',
            'phone'       => 'required|string|max:20',
            'institution' => 'required|string|max:255',
        ]);

        Participant::create($validated);

        return redirect()->route('participants.index')
                         ->with('success', 'Data peserta berhasil ditambahkan.');
    }

    // show form to edit an existing participant
    public function edit(Participant $participant)
    {
        return view('participants.edit', compact('participant'));
    }

    // validate and update an existing participant
    public function update(Request $request, Participant $participant)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'email'       => 'required|email|max:255|unique:participants,email,' . $participant->id,
            'phone'       => 'required|string|max:20',
            'institution' => 'required|string|max:255',
        ]);

        $participant->update($validated);

        return redirect()->route('participants.index')
                         ->with('success', 'Data peserta berhasil diperbarui.');
    }

    // delete a participant from database
    public function destroy(Participant $participant)
    {
        $participant->delete();

        return redirect()->route('participants.index')
                         ->with('success', 'Data peserta berhasil dihapus.');
    }
}
