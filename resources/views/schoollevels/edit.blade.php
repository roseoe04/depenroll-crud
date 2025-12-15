@extends('layouts.app')

@section('title', 'Edit School Level')

@section('content')
<h2>Edit School Level</h2>

<div class="card">
    <div class="card-body">

        <form action="{{ route('schoollevels.update', $schoollevel->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label>Select School</label>
                <select name="schooldata_id" class="form-control" required>
                    @foreach ($schooldatas as $school)
                        <option value="{{ $school->id }}"
                                @if($school->id == $schoollevel->schooldata_id) selected @endif>
                            {{ $school->school }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="row">
                <div class="col-md-4 mb-3">
                    <label>Level</label>
                    <input type="text" name="level" class="form-control"
                           value="{{ $schoollevel->level }}" required>
                </div>

                <div class="col-md-4 mb-3">
                    <label>Actual Rooms</label>
                    <input type="number" name="actual_classrooms"
                           value="{{ $schoollevel->actual_classrooms }}"
                           class="form-control">
                </div>

                <div class="col-md-4 mb-3">
                    <label>Enrollment</label>
                    <input type="number" name="enrollment"
                           value="{{ $schoollevel->enrollment }}"
                           class="form-control">
                </div>

                <div class="col-md-4 mb-3">
                    <label>Actual Classes</label>
                    <input type="number" name="actual_classes"
                           value="{{ $schoollevel->actual_classes }}"
                           class="form-control">
                </div>

                <div class="col-md-4 mb-3">
                    <label>Class Size</label>
                    <input type="number" name="class_size"
                           value="{{ $schoollevel->class_size }}"
                           class="form-control">
                </div>

                <div class="col-md-4 mb-3">
                    <label>Classes to be Organized</label>
                    <input type="number" name="max_classes"
                           value="{{ $schoollevel->max_classes }}"
                           class="form-control">
                </div>

                <div class="col-md-4 mb-3">
                    <label>Actual Teachers</label>
                    <input type="number" name="actual_teachers"
                           value="{{ $schoollevel->actual_teachers }}"
                           class="form-control">
                </div>

                <div class="col-md-4 mb-3">
                    <label>Required Teachers</label>
                    <input type="number" name="required_teachers"
                           value="{{ $schoollevel->required_teachers }}"
                           class="form-control">
                </div>

                <div class="col-md-4 mb-3">
                    <label>Excess Teachers</label>
                    <input type="number" name="excess_teachers"
                           value="{{ $schoollevel->excess_teachers }}"
                           class="form-control">
                </div>

                <div class="col-md-4 mb-3">
                    <label>Teacher Shortage</label>
                    <input type="number" name="teacher_shortage"
                           value="{{ $schoollevel->teacher_shortage }}"
                           class="form-control">
                </div>
            </div>

            <button class="btn btn-primary">Update</button>
            <a href="{{ route('schoollevels.index') }}" class="btn btn-secondary">Cancel</a>

        </form>

    </div>
</div>
@endsection
