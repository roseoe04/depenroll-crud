<div class="mb-2">
    <label>School</label>
    <input type="text" name="school" class="form-control"
           value="{{ $schooldata->school ?? '' }}" required>
</div>

<div class="mb-2">
    <label>School Year</label>
    <input type="text" name="school_year" class="form-control"
           value="{{ $schooldata->school_year ?? '' }}" required>
</div>

<div class="mb-2">
    <label>School Head</label>
    <input type="text" name="school_head" class="form-control"
           value="{{ $schooldata->school_head ?? '' }}">
</div>

<div class="mb-2">
    <label>No. of Shifts</label>
    <input type="number" name="no_of_shift" class="form-control"
           value="{{ $schooldata->no_of_shift ?? '' }}">
</div>

<div class="mb-2">
    <label>Total Classrooms</label>
    <input type="number" name="total_classrooms" class="form-control"
           value="{{ $schooldata->total_classrooms ?? '' }}">
</div>
