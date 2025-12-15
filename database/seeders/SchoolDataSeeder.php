<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\SchoolData;

class SchoolDataSeeder extends Seeder
{
    public function run(): void
    {
        SchoolData::create([
            'school' => 'Barangka Elementary School',
            'school_year' => 'SY2024-2025',
            'school_head' => 'Sample Name',
            'no_of_shift' => 1,
            'total_classrooms' => 26,
        ]);
    }
}
