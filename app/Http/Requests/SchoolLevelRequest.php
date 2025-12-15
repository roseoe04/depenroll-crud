<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SchoolLevelRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'schooldata_id'     => 'required|exists:schooldatas,id',
            'level'             => 'required|string|max:255',
            'actual_classrooms' => 'required|integer|min:0',
            'enrollment'        => 'required|integer|min:0',
            'actual_classes'    => 'required|integer|min:0',
            'class_size'        => 'required|integer|min:1',
            'actual_teachers'   => 'required|integer|min:0',
            'remarks'           => 'nullable|string|max:500',
        ];
    }
}
