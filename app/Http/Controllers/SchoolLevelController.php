<?php

namespace App\Http\Controllers;

use App\Models\SchoolLevel;
use App\Models\SchoolData;
use Illuminate\Http\Request;

class SchoolLevelController extends Controller
{
    public function index()
    {
        $schoollevels = SchoolLevel::with('schooldata')->orderBy('id', 'DESC')->paginate(10);
        $schooldatas = SchoolData::orderBy('school')->get();
        return view('schoollevels.index', compact('schoollevels', 'schooldatas'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'schooldata_id' => 'required|exists:schooldatas,id',
            'level' => 'required|string|max:50',
            'actual_classrooms' => 'nullable|integer|min:0',
            'enrollment' => 'nullable|integer|min:0',
            'actual_classes' => 'nullable|integer|min:0',
            'class_size' => 'nullable|integer|min:1',
            'max_classes' => 'nullable|integer|min:0',
            'actual_teachers' => 'nullable|integer|min:0',
            'required_teachers' => 'nullable|integer|min:0',
            'excess_teachers' => 'nullable|integer',
            'teacher_shortage' => 'nullable|integer',
            'remarks' => 'nullable|string',
        ]);

        SchoolLevel::create($validated);

        return redirect()->route('schoollevels.index')->with('success', 'Level added successfully.');
    }

    public function update(Request $request, SchoolLevel $schoollevel)
    {
        $validated = $request->validate([
            'schooldata_id' => 'required|exists:schooldatas,id',
            'level' => 'required|string|max:50',
            'actual_classrooms' => 'nullable|integer|min:0',
            'enrollment' => 'nullable|integer|min:0',
            'actual_classes' => 'nullable|integer|min:0',
            'class_size' => 'nullable|integer|min:1',
            'max_classes' => 'nullable|integer|min:0',
            'actual_teachers' => 'nullable|integer|min:0',
            'required_teachers' => 'nullable|integer|min:0',
            'excess_teachers' => 'nullable|integer',
            'teacher_shortage' => 'nullable|integer',
            'remarks' => 'nullable|string',
        ]);

        $schoollevel->update($validated);

        return redirect()->route('schoollevels.index')->with('success', 'Level updated successfully.');
    }

    public function destroy(SchoolLevel $schoollevel)
    {
        $schoollevel->delete();
        return redirect()->route('schoollevels.index')->with('success', 'Level deleted successfully.');
    }
}
