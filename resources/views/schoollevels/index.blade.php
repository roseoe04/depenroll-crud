@extends('layouts.app')
@section('title','School Levels')
@section('content')

<div class="d-flex justify-content-between align-items-center mb-3">
  <h3>School Levels</h3>
  <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalCreateLevel">+ Add Level</button>
</div>

<div class="card">
  <div class="card-body p-0 table-responsive">
    <table class="table table-hover mb-0">
      <thead class="table-light">
        <tr>
          <th>#</th><th>School</th><th>Level</th><th>Enrollment</th><th>Rooms</th><th>Class Size</th><th>Teachers</th><th width="160">Actions</th>
        </tr>
      </thead>
      <tbody>
        @foreach($schoollevels as $lvl)
        <tr>
          <td>{{ $lvl->id }}</td>
          <td>{{ $lvl->schooldata->school ?? '—' }}</td>
          <td>{{ $lvl->level }}</td>
          <td>{{ $lvl->enrollment ?? '—' }}</td>
          <td>{{ $lvl->actual_classrooms ?? '—' }}</td>
          <td>{{ $lvl->class_size ?? '—' }}</td>
          <td>{{ $lvl->actual_teachers ?? '—' }}</td>
          <td>
            <button
              class="btn btn-sm btn-warning btn-edit-level"
              data-bs-toggle="modal"
              data-bs-target="#modalEditLevel"
              data-id="{{ $lvl->id }}"
              data-schooldata_id="{{ $lvl->schooldata_id }}"
              data-level="{{ $lvl->level }}"
              data-actual_classrooms="{{ $lvl->actual_classrooms }}"
              data-enrollment="{{ $lvl->enrollment }}"
              data-actual_classes="{{ $lvl->actual_classes }}"
              data-class_size="{{ $lvl->class_size }}"
              data-max_classes="{{ $lvl->max_classes }}"
              data-actual_teachers="{{ $lvl->actual_teachers }}"
              data-required_teachers="{{ $lvl->required_teachers }}"
              data-excess_teachers="{{ $lvl->excess_teachers }}"
              data-teacher_shortage="{{ $lvl->teacher_shortage }}"
              data-remarks="{{ $lvl->remarks }}"
            >Edit</button>

            <button
              class="btn btn-sm btn-danger btn-delete-level"
              data-bs-toggle="modal"
              data-bs-target="#modalDeleteLevel"
              data-id="{{ $lvl->id }}"
              data-level="{{ $lvl->level }}"
            >Delete</button>
          </td>
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>

<div class="mt-3">
  {{ $schoollevels->links() }}
</div>

{{-- Create Level Modal --}}
<div class="modal fade" id="modalCreateLevel" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <form action="{{ route('schoollevels.store') }}" method="POST" class="modal-content">
      @csrf
      <div class="modal-header">
        <h5 class="modal-title">Add School Level</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">
        <div class="mb-2">
          <label class="form-label">School</label>
          <select name="schooldata_id" class="form-select" required>
            <option value="">-- select school --</option>
            @foreach($schooldatas as $s)
              <option value="{{ $s->id }}">{{ $s->school }} ({{ $s->school_year }})</option>
            @endforeach
          </select>
        </div>

        <div class="row">
          <div class="col-md-4 mb-2">
            <label class="form-label">Level</label>
            <input name="level" class="form-control" required>
          </div>
          <div class="col-md-4 mb-2">
            <label class="form-label">Actual Classrooms</label>
            <input name="actual_classrooms" type="number" class="form-control">
          </div>
          <div class="col-md-4 mb-2">
            <label class="form-label">Enrollment</label>
            <input name="enrollment" type="number" class="form-control">
          </div>

          <div class="col-md-4 mb-2">
            <label class="form-label">Actual Classes</label>
            <input name="actual_classes" type="number" class="form-control">
          </div>
          <div class="col-md-4 mb-2">
            <label class="form-label">Class Size</label>
            <input name="class_size" type="number" class="form-control">
          </div>
          <div class="col-md-4 mb-2">
            <label class="form-label">Max Classes</label>
            <input name="max_classes" type="number" class="form-control">
          </div>

          <div class="col-md-4 mb-2">
            <label class="form-label">Actual Teachers</label>
            <input name="actual_teachers" type="number" class="form-control">
          </div>
          <div class="col-md-4 mb-2">
            <label class="form-label">Required Teachers</label>
            <input name="required_teachers" type="number" class="form-control">
          </div>
          <div class="col-md-4 mb-2">
            <label class="form-label">Excess Teachers</label>
            <input name="excess_teachers" type="number" class="form-control">
          </div>
          <div class="col-md-4 mb-2">
            <label class="form-label">Teacher Shortage</label>
            <input name="teacher_shortage" type="number" class="form-control">
          </div>
        </div>

        <div class="mb-2">
          <label class="form-label">Remarks</label>
          <input name="remarks" class="form-control">
        </div>
      </div>

      <div class="modal-footer">
        <button class="btn btn-primary">Save</button>
      </div>
    </form>
  </div>
</div>

{{-- Edit Level Modal --}}
<div class="modal fade" id="modalEditLevel" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <form id="formEditLevel" method="POST" class="modal-content">
      @csrf
      @method('PUT')
      <div class="modal-header">
        <h5 class="modal-title">Edit School Level</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">
        <input type="hidden" id="edit_level_id">

        <div class="mb-2">
          <label class="form-label">School</label>
          <select id="edit_schooldata_id" name="schooldata_id" class="form-select" required>
            <option value="">-- select school --</option>
            @foreach($schooldatas as $s)
              <option value="{{ $s->id }}">{{ $s->school }} ({{ $s->school_year }})</option>
            @endforeach
          </select>
        </div>

        <div class="row">
          <div class="col-md-4 mb-2">
            <label class="form-label">Level</label>
            <input id="edit_level" name="level" class="form-control" required>
          </div>
          <div class="col-md-4 mb-2">
            <label class="form-label">Actual Classrooms</label>
            <input id="edit_actual_classrooms" name="actual_classrooms" type="number" class="form-control">
          </div>
          <div class="col-md-4 mb-2">
            <label class="form-label">Enrollment</label>
            <input id="edit_enrollment" name="enrollment" type="number" class="form-control">
          </div>

          <div class="col-md-4 mb-2">
            <label class="form-label">Actual Classes</label>
            <input id="edit_actual_classes" name="actual_classes" type="number" class="form-control">
          </div>
          <div class="col-md-4 mb-2">
            <label class="form-label">Class Size</label>
            <input id="edit_class_size" name="class_size" type="number" class="form-control">
          </div>
          <div class="col-md-4 mb-2">
            <label class="form-label">Max Classes</label>
            <input id="edit_max_classes" name="max_classes" type="number" class="form-control">
          </div>

          <div class="col-md-4 mb-2">
            <label class="form-label">Actual Teachers</label>
            <input id="edit_actual_teachers" name="actual_teachers" type="number" class="form-control">
          </div>
          <div class="col-md-4 mb-2">
            <label class="form-label">Required Teachers</label>
            <input id="edit_required_teachers" name="required_teachers" type="number" class="form-control">
          </div>
          <div class="col-md-4 mb-2">
            <label class="form-label">Excess Teachers</label>
            <input id="edit_excess_teachers" name="excess_teachers" type="number" class="form-control">
          </div>
          <div class="col-md-4 mb-2">
            <label class="form-label">Teacher Shortage</label>
            <input id="edit_teacher_shortage" name="teacher_shortage" type="number" class="form-control">
          </div>
        </div>

        <div class="mb-2">
          <label class="form-label">Remarks</label>
          <input id="edit_remarks" name="remarks" class="form-control">
        </div>
      </div>

      <div class="modal-footer">
        <button class="btn btn-success">Save Changes</button>
      </div>
    </form>
  </div>
</div>

{{-- Delete Level Modal --}}
<div class="modal fade" id="modalDeleteLevel" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <form id="formDeleteLevel" method="POST" class="modal-content">
      @csrf @method('DELETE')
      <div class="modal-header">
        <h5 class="modal-title text-danger">Delete Level</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">
        <p>Delete level <strong id="delete_level_name"></strong> ?</p>
      </div>

      <div class="modal-footer">
        <button class="btn btn-danger">Delete</button>
      </div>
    </form>
  </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
  // Edit level
  document.querySelectorAll('.btn-edit-level').forEach(btn => {
    btn.addEventListener('click', function () {
      const id = this.dataset.id;
      document.getElementById('edit_level_id').value = id;
      document.getElementById('edit_level').value = this.dataset.level || '';
      document.getElementById('edit_actual_classrooms').value = this.dataset.actual_classrooms ?? '';
      document.getElementById('edit_enrollment').value = this.dataset.enrollment ?? '';
      document.getElementById('edit_actual_classes').value = this.dataset.actual_classes ?? '';
      document.getElementById('edit_class_size').value = this.dataset.class_size ?? '';
      document.getElementById('edit_max_classes').value = this.dataset.max_classes ?? '';
      document.getElementById('edit_actual_teachers').value = this.dataset.actual_teachers ?? '';
      document.getElementById('edit_required_teachers').value = this.dataset.required_teachers ?? '';
      document.getElementById('edit_excess_teachers').value = this.dataset.excess_teachers ?? '';
      document.getElementById('edit_teacher_shortage').value = this.dataset.teacher_shortage ?? '';
      document.getElementById('edit_remarks').value = this.dataset.remarks ?? '';

      // select school in dropdown
      const schoolSelect = document.getElementById('edit_schooldata_id');
      if (schoolSelect) schoolSelect.value = this.dataset.schooldata_id ?? '';

      // set form action
      document.getElementById('formEditLevel').action = '/schoollevels/' + id;
    });
  });

  // Delete level
  document.querySelectorAll('.btn-delete-level').forEach(btn => {
    btn.addEventListener('click', function () {
      const id = this.dataset.id;
      document.getElementById('delete_level_name').textContent = this.dataset.level || '';
      document.getElementById('formDeleteLevel').action = '/schoollevels/' + id;
    });
  });
});
</script>
@endpush

@endsection
