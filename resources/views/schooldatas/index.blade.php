@extends('layouts.app')
@section('title','Schools')
@section('content')

<div class="d-flex justify-content-between align-items-center mb-3">
  <h3>Schools</h3>
  <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalCreateSchool">+ Add School</button>
</div>

<div class="card">
  <div class="card-body p-0 table-responsive">
    <table class="table table-hover mb-0">
      <thead class="table-light">
        <tr>
          <th>#</th><th>School</th><th>Year</th><th>Head</th><th>Shifts</th><th>Classrooms</th><th width="160">Actions</th>
        </tr>
      </thead>
      <tbody>
        @foreach($schooldatas as $s)
        <tr>
          <td>{{ $s->id }}</td>
          <td>{{ $s->school }}</td>
          <td>{{ $s->school_year }}</td>
          <td>{{ $s->school_head ?? '—' }}</td>
          <td>{{ $s->no_of_shift ?? '—' }}</td>
          <td>{{ $s->total_classrooms ?? '—' }}</td>
          <td>
            <button
              class="btn btn-sm btn-warning btn-edit-school"
              data-bs-toggle="modal"
              data-bs-target="#modalEditSchool"
              data-id="{{ $s->id }}"
              data-school="{{ $s->school }}"
              data-school_year="{{ $s->school_year }}"
              data-school_head="{{ $s->school_head }}"
              data-no_of_shift="{{ $s->no_of_shift }}"
              data-total_classrooms="{{ $s->total_classrooms }}"
            >Edit</button>

            <button
              class="btn btn-sm btn-danger btn-delete-school"
              data-bs-toggle="modal"
              data-bs-target="#modalDeleteSchool"
              data-id="{{ $s->id }}"
              data-school="{{ $s->school }}"
            >Delete</button>
          </td>
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>

<div class="mt-3">
  {{ $schooldatas->links() }}
</div>

{{-- Create Modal --}}
<div class="modal fade" id="modalCreateSchool" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <form action="{{ route('schooldatas.store') }}" method="POST" class="modal-content">
      @csrf
      <div class="modal-header">
        <h5 class="modal-title">Add School</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">
        <div class="mb-2">
          <label class="form-label">School</label>
          <input name="school" class="form-control" required>
        </div>

        <div class="mb-2">
          <label class="form-label">School Year</label>
          <input name="school_year" class="form-control" placeholder="e.g. SY2024-2025" required>
        </div>

        <div class="mb-2">
          <label class="form-label">School Head</label>
          <input name="school_head" class="form-control">
        </div>

        <div class="row">
          <div class="col-md-6 mb-2">
            <label class="form-label">No. of Shifts</label>
            <input name="no_of_shift" type="number" class="form-control" min="0">
          </div>
          <div class="col-md-6 mb-2">
            <label class="form-label">Total Classrooms</label>
            <input name="total_classrooms" type="number" class="form-control" min="0">
          </div>
        </div>

      </div>

      <div class="modal-footer">
        <button class="btn btn-primary">Save</button>
      </div>
    </form>
  </div>
</div>

{{-- Edit Modal --}}
<div class="modal fade" id="modalEditSchool" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <form id="formEditSchool" method="POST" class="modal-content">
      @csrf
      @method('PUT')

      <div class="modal-header">
        <h5 class="modal-title">Edit School</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">
        <input type="hidden" name="id" id="edit_school_id">

        <div class="mb-2">
          <label class="form-label">School</label>
          <input id="edit_school" name="school" class="form-control" required>
        </div>

        <div class="mb-2">
          <label class="form-label">School Year</label>
          <input id="edit_school_year" name="school_year" class="form-control" required>
        </div>

        <div class="mb-2">
          <label class="form-label">School Head</label>
          <input id="edit_school_head" name="school_head" class="form-control">
        </div>

        <div class="row">
          <div class="col-md-6 mb-2">
            <label class="form-label">No. of Shifts</label>
            <input id="edit_no_of_shift" name="no_of_shift" type="number" class="form-control" min="0">
          </div>
          <div class="col-md-6 mb-2">
            <label class="form-label">Total Classrooms</label>
            <input id="edit_total_classrooms" name="total_classrooms" type="number" class="form-control" min="0">
          </div>
        </div>
      </div>

      <div class="modal-footer">
        <button class="btn btn-success">Save Changes</button>
      </div>
    </form>
  </div>
</div>

{{-- Delete Modal --}}
<div class="modal fade" id="modalDeleteSchool" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <form id="formDeleteSchool" method="POST" class="modal-content">
      @csrf
      @method('DELETE')

      <div class="modal-header">
        <h5 class="modal-title text-danger">Delete School</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">
        <p>Delete <strong id="delete_school_name"></strong> ?</p>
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
  // Edit school: fill form and set action
  document.querySelectorAll('.btn-edit-school').forEach(btn => {
    btn.addEventListener('click', function () {
      const id = this.dataset.id;
      document.getElementById('edit_school_id').value = id;
      document.getElementById('edit_school').value = this.dataset.school || '';
      document.getElementById('edit_school_year').value = this.dataset.school_year || '';
      document.getElementById('edit_school_head').value = this.dataset.school_head || '';
      document.getElementById('edit_no_of_shift').value = this.dataset.no_of_shift ?? '';
      document.getElementById('edit_total_classrooms').value = this.dataset.total_classrooms ?? '';

      // set form action
      document.getElementById('formEditSchool').action = '/schooldatas/' + id;
    });
  });

  // Delete school: set action and name
  document.querySelectorAll('.btn-delete-school').forEach(btn => {
    btn.addEventListener('click', function () {
      const id = this.dataset.id;
      document.getElementById('delete_school_name').textContent = this.dataset.school || '';
      document.getElementById('formDeleteSchool').action = '/schooldatas/' + id;
    });
  });
});
</script>
@endpush

@endsection
