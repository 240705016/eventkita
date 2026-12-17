<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Participant;
use App\Models\Registration;
use App\Models\Workshop;

class PesertaSeeder extends Seeder
{
    public function run(): void
    {
        // DATA PESERTA
        $participants = [
            [
                'participant_code' => 'PST-001',
                'name' => 'Aulia Putri',
                'email' => 'aulia@example.com',
                'phone' => '081234567801',
                'type' => 'mahasiswa',
                'workshops' => ['WKS-001', 'WKS-002'],
            ],
            [
                'participant_code' => 'PST-002',
                'name' => 'Rizky Ramadhan',
                'email' => 'rizky@example.com',
                'phone' => '081234567802',
                'type' => 'mahasiswa',
                'workshops' => ['WKS-001', 'WKS-003'],
            ],
            [
                'participant_code' => 'PST-003',
                'name' => 'Nadia Safitri',
                'email' => 'nadia@example.com',
                'phone' => '081234567803',
                'type' => 'mahasiswa',
                'workshops' => ['WKS-002', 'WKS-004'],
            ],
            [
                'participant_code' => 'PST-004',
                'name' => 'Fajar Maulana',
                'email' => 'fajar@example.com',
                'phone' => '081234567804',
                'type' => 'mahasiswa',
                'workshops' => ['WKS-003', 'WKS-005'],
            ],
            [
                'participant_code' => 'PST-005',
                'name' => 'Dinda Maharani',
                'email' => 'dinda@example.com',
                'phone' => '081234567805',
                'type' => 'umum',
                'workshops' => ['WKS-001', 'WKS-005'],
            ],
            [
                'participant_code' => 'PST-006',
                'name' => 'Andika Pratama',
                'email' => 'andika@example.com',
                'phone' => '081234567806',
                'type' => 'umum',
                'workshops' => ['WKS-003', 'WKS-004'],
            ],
        ];

        foreach ($participants as $item) {
            DB::transaction(function () use ($item) {

                // Buat atau ambil peserta
                $participant = Participant::firstOrCreate(
                    ['participant_code' => $item['participant_code']],
                    [
                        'name' => $item['name'],
                        'email' => $item['email'],
                        'phone' => $item['phone'],
                        'type' => $item['type'],
                    ]
                );

                // Buat atau ambil pendaftaran simulasi
                $registration = Registration::firstOrCreate(
                    [
                        'participant_id' => $participant->id,
                        'notes' => 'Simulasi EventKita ' . $item['participant_code'],
                    ],
                    [
                        'registration_date' => '2026-12-16',
                    ]
                );

                // Hubungkan peserta dengan workshop
                foreach ($item['workshops'] as $code) {
                    $workshop = Workshop::where('code', $code)->first();

                    if (!$workshop) {
                        continue;
                    }

                    $alreadyRegistered = $registration->workshops()
                        ->where('workshops.id', $workshop->id)
                        ->exists();

                    if (!$alreadyRegistered && $workshop->quota > 0) {
                        $registration->workshops()->attach(
                            $workshop->id,
                            ['attendance_status' => 'terdaftar']
                        );

                        $workshop->decrement('quota');
                    }
                }
            });
        }
    }
}