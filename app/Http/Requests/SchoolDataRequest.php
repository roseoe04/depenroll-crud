<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SchoolDataRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'school_name' => 'required|string|max:255',
            'school_year' => 'required|string|max:50',
            'school_head' => 'nullable|string|max:255',
            'shift'       => 'nullable|string|max:255',
            'total_classrooms' => 'required|integer|min:0',
        ];
    }
}
