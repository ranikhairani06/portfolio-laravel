<?php

namespace Database\Seeders;

use App\Models\Education;
use Illuminate\Database\Seeder;

class EducationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Data riwayat pendidikan persis sesuai konten statis halaman Education.
        $educations = [
            [
                'label' => 'Education',
                'level' => 'SMP',
                'institution' => 'SMPN 1 Barat Magetan',
                'period' => null,
                'description' => null,
                'sort_order' => 1,
            ],
            [
                'label' => 'Education',
                'level' => 'SMA / SMK',
                'institution' => 'SMAN 1 Karas Magetan',
                'period' => null,
                'description' => null,
                'sort_order' => 2,
            ],
            [
                'label' => 'Education',
                'level' => 'Universitas',
                'institution' => 'Universitas Gadjah Mada',
                'period' => null,
                'description' => null,
                'sort_order' => 3,
            ],
        ];

        foreach ($educations as $education) {
            Education::firstOrCreate(
                [
                    'level' => $education['level'],
                    'institution' => $education['institution'],
                ],
                $education
            );
        }
    }
}
