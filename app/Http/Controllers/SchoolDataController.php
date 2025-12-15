<?php

namespace App\Http\Controllers;

use App\Models\SchoolData;
use Illuminate\Http\Request;

class SchoolDataController extends Controller
{
    public function index()
    {
        $schooldatas = SchoolData::orderBy('id', 'DESC')->paginate(10);
        return view('schooldatas.index', compact('schooldatas'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'school' => 'required|string|max:150',
            'school_year' => 'required|string|max:20',
            'school_head' => 'nullable|string|max:150',
            'no_of_shift' => 'nullable|integer|min:0|max:10',
            'total_classrooms' => 'nullable|integer|min:0|max:10000',
        ]);

        SchoolData::create($validated);

        return redirect()->route('schooldatas.index')->with('success', 'School added successfully.');
    }

    public function update(Request $request, SchoolData $schooldata)
    {
        $validated = $request->validate([
            'school' => 'required|string|max:150',
            'school_year' => 'required|string|max:20',
            'school_head' => 'nullable|string|max:150',
            'no_of_shift' => 'nullable|integer|min:0|max:10',
            'total_classrooms' => 'nullable|integer|min:0|max:10000',
        ]);

        $schooldata->update($validated);

        return redirect()->route('schooldatas.index')->with('success', 'School updated successfully.');
    }

    public function destroy(SchoolData $schooldata)
    {
        $schooldata->delete();
        return redirect()->route('schooldatas.index')->with('success', 'School deleted successfully.');
    }
}
