<?php

namespace App\Http\Controllers;

use App\Models\Participant;
use Illuminate\Http\Request;

class ParticipantController extends Controller
{
    public function index(Request $request)
    {
        $participants = Participant::withCount('registrations')
            ->latest()->paginate(10);

        return view('participants.index', compact('participants'));
    }

    public function create()
    {
        return view('participants.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'participant_code' => ['required', 'string', 'max:30', 'unique:participants,participant_code'],
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:150', 'unique:participants,email'],
            'phone' => ['nullable', 'string', 'max:20'],
            'type' => ['required', 'in:mahasiswa,umum'],
        ]);

        Participant::create($data);

        return redirect()->route('participants.index')
            ->with('success', 'Peserta berhasil ditambahkan.');
    }

    public function show(Participant $participant)
    {
        $participant->load([
            'registrations' => fn($q) => $q->with('workshops')->latest()
        ]);

        return view('participants.show', compact('participant'));
    }

    public function edit(Participant $participant)
    {
        return view('participants.edit', compact('participant'));
    }

    public function update(Request $request, Participant $participant)
    {
        $data = $request->validate([
            'participant_code' => ['required', 'string', 'max:30', 'unique:participants,participant_code,' . $participant->id],
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:150', 'unique:participants,email,' . $participant->id],
            'phone' => ['nullable', 'string', 'max:20'],
            'type' => ['required', 'in:mahasiswa,umum'],
        ]);

        $participant->update($data);

        return redirect()->route('participants.index')
            ->with('success', 'Data peserta berhasil diperbarui.');
    }

    public function destroy(Participant $participant)
    {
        if ($participant->registrations()->exists()) {
            return redirect()->route('participants.index')
                ->with('error', 'Peserta tidak dapat dihapus karena memiliki riwayat pendaftaran.');
        }

        $participant->delete();

        return redirect()->route('participants.index')
            ->with('success', 'Peserta berhasil dihapus.');
    }
}