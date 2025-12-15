<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\SchoolLevel;

class SchoolLevelSeeder extends Seeder
{
    public function run(): void
    {
        SchoolLevel::create([
            'schooldata_id' => 1,
            'level' => 'Grade 1',
            'actual_classrooms' => 3,
            'enrollment' => 90,
            'actual_classes' => 3,
            'class_size' => 30,
            'max_classes' => 3,
            'actual_teachers' => 3,
            'required_teachers' => 3,
            'excess_teachers' => 0,
            'teacher_shortage' => 0,
            'remarks' => 'Sample',
        ]);
    }
}
