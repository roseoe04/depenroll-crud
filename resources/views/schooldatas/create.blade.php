@extends('layouts.app')

@section('title', 'Add School')

@section('content')
<h2>Add New School</h2>

<div class="card">
    <div class="card-body">

        <form action="{{ route('schooldatas.store') }}" method="POST">
            @csrf

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label>School Name</label>
                    <input type="text" name="school" class="form-control" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label>School Year</label>
                    <input type="text" name="school_year" class="form-control" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label>School Head / OIC</label>
                    <input type="text" name="school_head" class="form-control">
                </div>

                <div class="col-md-6 mb-3">
                    <label>No. of Shift</label>
                    <input type="number" name="no_of_shift" class="form-control">
                </div>

                <div class="col-md-6 mb-3">
                    <label>Total Classrooms</label>
                    <input type="number" name="total_classrooms" class="form-control">
                </div>
            </div>

            <button class="btn btn-primary">Save</button>
            <a href="{{ route('schooldatas.index') }}" class="btn btn-secondary">Cancel</a>
        </form>

    </div>
</div>
@endsection
