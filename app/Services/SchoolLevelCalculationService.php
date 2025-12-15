<?php

namespace App\Services;

class SchoolLevelCalculationService
{
    public function compute(array $data): array
    {
        // Compute required teachers
        $requiredTeachers = intval(ceil($data['enrollment'] / $data['class_size']));

        // Compute class max based on room availability
        $maxClasses = $data['actual_classrooms'];

        // Compute excess / shortage
        $excessTeachers = max(0, $data['actual_teachers'] - $requiredTeachers);
        $teacherShortage = max(0, $requiredTeachers - $data['actual_teachers']);

        return [
            'required_teachers' => $requiredTeachers,
            'max_classes'       => $maxClasses,
            'excess_teachers'   => $excessTeachers,
            'teacher_shortage'  => $teacherShortage,
        ];
    }
}
