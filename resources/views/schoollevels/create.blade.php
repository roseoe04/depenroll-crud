@extends('layouts.app')

@section('title', 'Add School Level')

@section('content')
<h2>Add School Level</h2>

<div class="card">
    <div class="card-body">

        <form action="{{ route('schoollevels.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label>Select School</label>
                <select name="schooldata_id" class="form-control" required>
                    <option value="">-- Select --</option>
                    @foreach ($schooldatas as $school)
                        <option value="{{ $school->id }}">{{ $school->school }}</option>
                    @endforeach
                </select>
            </div>

            <div class="row">
                <div class="col-md-4 mb-3">
                    <label>Level</label>
                    <input type="text" name="level" class="form-control" required>
                </div>

                <div class="col-md-4 mb-3">
                    <label>Actual Classrooms</label>
                    <input type="number" name="actual_classrooms" class="form-control">
                </div>

                <div class="col-md-4 mb-3">
                    <label>Enrollment</label>
                    <input type="number" name="enrollment" class="form-control">
                </div>

                <div class="col-md-4 mb-3">
                    <label>Actual Classes</label>
                    <input type="number" name="actual_classes" class="form-control">
                </div>

                <div class="col-md-4 mb-3">
                    <label>Class Size</label>
                    <input type="number" name="class_size" class="form-control">
                </div>

                <div class="col-md-4 mb-3">
                    <label>Classes to be Organized</label>
                    <input type="number" name="max_classes" class="form-control">
                </div>

                <div class="col-md-4 mb-3">
                    <label>Actual Teachers</label>
                    <input type="number" name="actual_teachers" class="form-control">
                </div>

                <div class="col-md-4 mb-3">
                    <label>Required Teachers</label>
                    <input type="number" name="required_teachers" class="form-control">
                </div>

                <div class="col-md-4 mb-3">
                    <label>Excess Teachers</label>
                    <input type="number" name="excess_teachers" class="form-control">
                </div>

                <div class="col-md-4 mb-3">
                    <label>Teacher Shortage</label>
                    <input type="number" name="teacher_shortage" class="form-control">
                </div>
            </div>

            <button class="btn btn-primary">Save</button>
            <a href="{{ route('schoollevels.index') }}" class="btn btn-secondary">Cancel</a>

        </form>

    </div>
</div>
@endsection
