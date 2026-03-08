@extends('layouts.admin')
@section('title','Courses - EduPay')
@section('page-title','Courses')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="mb-0">Courses</h5>
    <button class="btn btn-primary btn-sm" onclick="openAddForm()">Add Course</button>
</div>

<div id="courseFormCard" class="card mb-3 d-none">
    <div class="card-body">
        <h6 id="formTitle" class="mb-3">Add Course</h6>
        <input type="hidden" id="courseId">
        <div class="row g-2">
            <div class="col-md-4">
                <label class="form-label small mb-1">Name</label>
                <input type="text" id="name" name="name" class="form-control form-control-sm">
                <div class="field-error" id="err_name"></div>
            </div>
            <div class="col-md-2">
                <label class="form-label small mb-1">Duration</label>
                <input type="text" id="duration" name="duration" class="form-control form-control-sm">
                <div class="field-error" id="err_duration"></div>
            </div>
            <div class="col-md-2">
                <label class="form-label small mb-1">Fee</label>
                <input type="number" id="fee" name="fee" class="form-control form-control-sm">
                <div class="field-error" id="err_fee"></div>
            </div>
            <div class="col-md-4">
                <label class="form-label small mb-1">Description</label>
                <input type="text" id="description" name="description" class="form-control form-control-sm">
                <div class="field-error" id="err_description"></div>
            </div>
        </div>
        <div class="mt-3 d-flex gap-2">
            <button class="btn btn-primary btn-sm" id="saveCourseBtn" onclick="saveCourse()">Save</button>
            <button class="btn btn-outline-secondary btn-sm" onclick="closeForm()">Cancel</button>
        </div>
    </div>
</div>

<div class="tbl-card">
    <div class="table-responsive">
        <table class="table table-sm mb-0" id="courseTbl">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Duration</th>
                    <th>Fee</th>
                    <th>Description</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($courses as $i => $c)
                <tr id="cr-{{ $c->id }}">
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $c->name }}</td>
                    <td>{{ $c->duration }}</td>
                    <td>Rs {{ number_format($c->fee,0) }}</td>
                    <td>{{ Str::limit($c->description, 50) }}</td>
                    <td class="d-flex gap-1">
                        <button class="btn btn-outline-secondary btn-sm" onclick="editCourse({{ $c->id }})">Edit</button>
                        <button class="btn btn-outline-danger btn-sm" onclick="deleteCourse({{ $c->id }})">Delete</button>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center py-3 text-muted">No courses found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script>
const COURSE_BASE = '{{ url("admin/courses") }}';
const COURSE_STORE_URL = '{{ route("admin.courses.store") }}';

function openAddForm() {
    clearFieldErrors();
    document.getElementById('formTitle').textContent = 'Add Course';
    document.getElementById('courseId').value = '';
    document.getElementById('name').value = '';
    document.getElementById('duration').value = '';
    document.getElementById('fee').value = '';
    document.getElementById('description').value = '';
    document.getElementById('courseFormCard').classList.remove('d-none');
}

function closeForm() {
    document.getElementById('courseFormCard').classList.add('d-none');
}

function saveCourse() {
    clearFieldErrors();
    const id = document.getElementById('courseId').value;
    const url = id ? `${COURSE_BASE}/${id}` : COURSE_STORE_URL;
    const saveBtn = document.getElementById('saveCourseBtn');
    const payload = {
        name: document.getElementById('name').value.trim(),
        duration: document.getElementById('duration').value.trim(),
        fee: document.getElementById('fee').value,
        description: document.getElementById('description').value.trim()
    };

    if (id) {
        payload._method = 'PUT';
    }

    saveBtn.disabled = true;
    saveBtn.textContent = 'Saving...';

    $.ajax({
        url: url,
        type: 'POST',
        data: payload,
        success: function (res) {
            if (res && res.message) {
                showSuccess(res.message);
            } else {
                showSuccess('Saved');
            }
            setTimeout(function () { location.reload(); }, 700);
        },
        error: function (xhr) {
            const r = xhr.responseJSON || {};
            if (r.errors) {
                showFieldErrors(r.errors);
            } else if (r.message) {
                showError(r.message);
            } else {
                showError('Save failed.');
            }
        },
        complete: function () {
            saveBtn.disabled = false;
            saveBtn.textContent = 'Save';
        }
    });
}

function editCourse(id) {
    clearFieldErrors();
    $.ajax({
        url: `${COURSE_BASE}/${id}/edit`,
        type: 'GET',
        success: function (res) {
            const c = res.course;
            document.getElementById('formTitle').textContent = 'Edit Course';
            document.getElementById('courseId').value = c.id;
            document.getElementById('name').value = c.name || '';
            document.getElementById('duration').value = c.duration || '';
            document.getElementById('fee').value = c.fee || '';
            document.getElementById('description').value = c.description || '';
            document.getElementById('courseFormCard').classList.remove('d-none');
        },
        error: function () {
            showError('Unable to load course.');
        }
    });
}

function deleteCourse(id) {
    $.ajax({
        url: `${COURSE_BASE}/${id}`,
        type: 'POST',
        data: { _method: 'DELETE' },
        success: function (res) {
            if (res && res.message) {
                showSuccess(res.message);
            } else {
                showSuccess('Deleted');
            }
            const row = document.getElementById('cr-' + id);
            if (row) row.remove();
        },
        error: function (xhr) {
            const r = xhr.responseJSON || {};
            if (r.message) {
                showError(r.message);
            } else {
                showError('Delete failed.');
            }
        }
    });
}
</script>
@endpush
