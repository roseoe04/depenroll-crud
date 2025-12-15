<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreSchoolLevelRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'schooldata_id' => 'required|exists:schooldatas,id',
            'level' => 'required|string|max:50',
            'actual_classrooms' => 'nullable|integer|min:0',
            'enrollment' => 'nullable|integer|min:0',
            'actual_classes' => 'nullable|integer|min:0',
            'class_size' => 'nullable|integer|min:0',
            'max_classes' => 'nullable|integer|min:0',
            'actual_teachers' => 'nullable|integer|min:0',
            'required_teachers' => 'nullable|integer|min:0',
            'excess_teachers' => 'nullable|integer',
            'teacher_shortage' => 'nullable|integer',
            'remarks' => 'nullable|string',
        ];
    }
}
