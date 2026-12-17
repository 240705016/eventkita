<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Workshop;

class EventKitaSeeder extends Seeder
{
    public function run(): void
    {
        // DATA KATEGORI
        $categories = [
            [
                'name' => 'Teknologi Informasi',
                'description' => 'Kegiatan seputar perkembangan teknologi, komputer, dan dunia digital.',
            ],
            [
                'name' => 'Pemrograman',
                'description' => 'Pelatihan bahasa pemrograman dan pengembangan aplikasi.',
            ],
            [
                'name' => 'Desain Digital',
                'description' => 'Kegiatan desain grafis, UI/UX, dan pengembangan antarmuka digital.',
            ],
            [
                'name' => 'Data dan AI',
                'description' => 'Workshop pengolahan data, data science, dan kecerdasan buatan.',
            ],
            [
                'name' => 'Pengembangan Karier',
                'description' => 'Pelatihan soft skill dan persiapan memasuki dunia kerja.',
            ],
        ];

        foreach ($categories as $item) {
            Category::firstOrCreate(
                ['name' => $item['name']],
                ['description' => $item['description']]
            );
        }

        // AMBIL ID KATEGORI
        $categoryIds = Category::pluck('id', 'name');

        // DATA WORKSHOP
        $workshops = [
            [
                'category_id' => $categoryIds['Pemrograman'],
                'code' => 'WKS-001',
                'title' => 'Fundamental Web Development',
                'speaker' => 'Ahmad Rizky, S.Kom.',
                'event_date' => '2027-01-20',
                'quota' => 30,
            ],
            [
                'category_id' => $categoryIds['Desain Digital'],
                'code' => 'WKS-002',
                'title' => 'UI/UX Design with Figma',
                'speaker' => 'Siti Rahma, S.Ds.',
                'event_date' => '2027-01-25',
                'quota' => 25,
            ],
            [
                'category_id' => $categoryIds['Data dan AI'],
                'code' => 'WKS-003',
                'title' => 'Introduction to Artificial Intelligence',
                'speaker' => 'Muhammad Farhan, M.Kom.',
                'event_date' => '2027-02-02',
                'quota' => 40,
            ],
            [
                'category_id' => $categoryIds['Teknologi Informasi'],
                'code' => 'WKS-004',
                'title' => 'Cyber Security Awareness',
                'speaker' => 'Andi Pratama, S.Kom.',
                'event_date' => '2027-02-08',
                'quota' => 30,
            ],
            [
                'category_id' => $categoryIds['Pengembangan Karier'],
                'code' => 'WKS-005',
                'title' => 'Public Speaking for Students',
                'speaker' => 'Dewi Anggraini, M.Pd.',
                'event_date' => '2027-02-15',
                'quota' => 35,
            ],
        ];

        foreach ($workshops as $item) {
            Workshop::firstOrCreate(
                ['code' => $item['code']],
                $item
            );
        }
    }
}