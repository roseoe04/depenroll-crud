@extends('layouts.app')

@section('title', 'Edit School')

@section('content')
<h2>Edit School</h2>

<div class="card">
    <div class="card-body">

        <form action="{{ route('schooldatas.update', $schooldata->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="row">

                <div class="col-md-6 mb-3">
                    <label>School Name</label>
                    <input type="text" name="school"
                           class="form-control" value="{{ $schooldata->school }}" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label>School Year</label>
                    <input type="text" name="school_year"
                           class="form-control" value="{{ $schooldata->school_year }}" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label>School Head / OIC</label>
                    <input type="text" name="school_head"
                           class="form-control" value="{{ $schooldata->school_head }}">
                </div>

                <div class="col-md-6 mb-3">
                    <label>No. of Shift</label>
                    <input type="number" name="no_of_shift"
                           class="form-control" value="{{ $schooldata->no_of_shift }}">
                </div>

                <div class="col-md-6 mb-3">
                    <label>Total Classrooms</label>
                    <input type="number" name="total_classrooms"
                           class="form-control" value="{{ $schooldata->total_classrooms }}">
                </div>
            </div>

            <button class="btn btn-primary">Update</button>
            <a href="{{ route('schooldatas.index') }}" class="btn btn-secondary">Cancel</a>

        </form>
    </div>
</div>
@endsection
