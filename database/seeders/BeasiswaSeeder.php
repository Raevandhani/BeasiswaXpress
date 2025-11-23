<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BeasiswaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $beasiswas = [
            ['name' => 'Academik', 'desc' => 'An academic scholarship provides financial support to high-achieving students, helping reduce education costs and motivating them to continue performing well in their studies.'],
            ['name' => 'Non-Academik', 'desc' => 'A non-academic scholarship provides financial support to students who excel in areas such as sports, arts, leadership, or community service, helping them grow their talents beyond the classroom.'],
        ];

        foreach ($beasiswas as $data) {
            DB::table('beasiswas')->insert([
                'name' => $data['name'],
                'desc' => $data['desc'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
