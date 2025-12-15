<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreSchoolDataRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        // For create/update we accept same rules; controllers can pass model id if needed
        return [
            'school' => 'required|string|max:150',
            'school_year' => 'required|string|max:20',
            'school_head' => 'nullable|string|max:150',
            'no_of_shift' => 'nullable|integer|min:0|max:10',
            'total_classrooms' => 'nullable|integer|min:0|max:10000',
        ];
    }
}
