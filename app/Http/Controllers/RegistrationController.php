<?php

namespace App\Http\Controllers;

use App\Models\Participant;
use App\Models\Registration;
use App\Models\Workshop;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RegistrationController extends Controller
{
    public function index()
    {
        $registrations = Registration::with(['participant', 'workshops'])
            ->latest()->paginate(10);

        return view('registrations.index', compact('registrations'));
    }

    public function create()
    {
        $participants = Participant::orderBy('name')->get();

        $workshops = Workshop::with('category')
            ->where('quota', '>', 0)
            ->orderBy('event_date')->get();

        return view('registrations.create', compact('participants', 'workshops'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'participant_id' => ['required', 'exists:participants,id'],
            'registration_date' => ['required', 'date'],
            'notes' => ['nullable', 'string', 'max:500'],
            'workshop_ids' => ['required', 'array', 'min:1'],
            'workshop_ids.*' => ['exists:workshops,id'],
        ]);

        $full = Workshop::whereIn('id', $data['workshop_ids'])
            ->where('quota', '<', 1)->exists();

        if ($full) {
            return back()->withInput()
                ->with('error', 'Salah satu workshop yang dipilih kuotanya sudah penuh.');
        }

        DB::transaction(function () use ($data) {
            $registration = Registration::create([
                'participant_id' => $data['participant_id'],
                'registration_date' => $data['registration_date'],
                'notes' => $data['notes'] ?? null,
            ]);

            $pivotData = [];

            foreach ($data['workshop_ids'] as $wsId) {
                $pivotData[$wsId] = [
                    'attendance_status' => 'terdaftar'
                ];
            }

            $registration->workshops()->attach($pivotData);

            foreach ($data['workshop_ids'] as $wsId) {
                Workshop::where('id', $wsId)->decrement('quota');
            }
        });

        return redirect()->route('registrations.index')
            ->with('success', 'Pendaftaran workshop berhasil dibuat.');
    }

    public function show(Registration $registration)
    {
        $registration->load(['participant', 'workshops.category']);

        return view('registrations.show', compact('registration'));
    }

    public function updateStatus(Request $request, Registration $registration, Workshop $workshop)
    {
        $data = $request->validate([
            'attendance_status' => [
                'required',
                'in:terdaftar,hadir,lulus,tidak_hadir'
            ],
        ]);

        if (!$registration->workshops()->where('workshops.id', $workshop->id)->exists()) {
            abort(404);
        }

        $registration->workshops()->updateExistingPivot(
            $workshop->id,
            ['attendance_status' => $data['attendance_status']]
        );

        return back()->with('success', 'Status berhasil diperbarui.');
    }

    public function destroy(Registration $registration)
    {
        DB::transaction(function () use ($registration) {
            $workshops = $registration->workshops()->get();

            foreach ($workshops as $workshop) {
                $workshop->increment('quota');
            }

            $registration->workshops()->detach();
            $registration->delete();
        });

        return redirect()->route('registrations.index')
            ->with('success', 'Pendaftaran berhasil dibatalkan.');
    }
}