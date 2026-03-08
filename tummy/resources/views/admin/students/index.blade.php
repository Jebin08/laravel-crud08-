@extends('layouts.admin')
@section('title','Students - EduPay')
@section('page-title','Students')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="mb-0">Students</h5>
    <button class="btn btn-primary btn-sm" onclick="openAddForm()">Add Student</button>
</div>

<div id="studentFormCard" class="card mb-3 d-none">
    <div class="card-body">
        <h6 id="formTitle" class="mb-3">Add Student</h6>
        <input type="hidden" id="studentId">
        <div class="row g-2">
            <div class="col-md-3">
                <label class="form-label small mb-1">Name</label>
                <input type="text" id="name" name="name" class="form-control form-control-sm">
                <div class="field-error" id="err_name"></div>
            </div>
            <div class="col-md-3">
                <label class="form-label small mb-1">Email</label>
                <input type="email" id="email" name="email" class="form-control form-control-sm">
                <div class="field-error" id="err_email"></div>
            </div>
            <div class="col-md-2">
                <label class="form-label small mb-1">Phone</label>
                <input type="text" id="phone" name="phone" class="form-control form-control-sm">
                <div class="field-error" id="err_phone"></div>
            </div>
            <div class="col-md-2">
                <label class="form-label small mb-1">DOB</label>
                <input type="date" id="dob" name="dob" class="form-control form-control-sm" max="{{ date('Y-m-d') }}">
                <div class="field-error" id="err_dob"></div>
            </div>
            <div class="col-md-2">
                <label class="form-label small mb-1">Course</label>
                <select id="course_id" name="course_id" class="form-select form-select-sm" onchange="loadStaff()">
                    <option value="">Select</option>
                    @foreach($courses as $c)
                        <option value="{{ $c->id }}">{{ $c->name }}</option>
                    @endforeach
                </select>
                <div class="field-error" id="err_course_id"></div>
            </div>
            <div class="col-md-2">
                <label class="form-label small mb-1">Staff</label>
                <select id="staff_id" name="staff_id" class="form-select form-select-sm">
                    <option value="">Select</option>
                </select>
                <div class="field-error" id="err_staff_id"></div>
            </div>
            <div class="col-md-2">
                <label class="form-label small mb-1">File</label>
                <input type="file" id="photo" name="photo" class="form-control form-control-sm" accept=".jpg,.jpeg,.png,.pdf">
                <div class="field-error" id="err_photo"></div>
            </div>
            <div class="col-md-8">
                <label class="form-label small mb-1">Address</label>
                <input type="text" id="address" name="address" class="form-control form-control-sm">
                <div class="field-error" id="err_address"></div>
            </div>
        </div>
        <div class="mt-3 d-flex gap-2">
            <button class="btn btn-primary btn-sm" id="saveStudentBtn" onclick="saveStudent()">Save</button>
            <button class="btn btn-outline-secondary btn-sm" onclick="closeForm()">Cancel</button>
        </div>
    </div>
</div>

<div class="tbl-card">
    <div class="table-responsive">
        <table class="table table-sm mb-0">
            <thead class="table-light">
                <tr><th>#</th><th>Name</th><th>Email</th><th>Phone</th><th>Course</th><th>Staff</th><th>DOB</th><th>File</th><th>Action</th></tr>
            </thead>
            <tbody>
                @forelse($students as $i => $s)
                <tr id="sturow-{{ $s->id }}">
                    <td>{{ $i+1 }}</td>
                    <td>{{ $s->name }}</td>
                    <td>{{ $s->email }}</td>
                    <td>{{ $s->phone }}</td>
                    <td>{{ $s->course->name ?? '-' }}</td>
                    <td>{{ $s->staff->name ?? '-' }}</td>
                    <td>{{ \Carbon\Carbon::parse($s->dob)->format('d M Y') }}</td>
                    <td>
                        @if($s->photo)
                            <a href="{{ asset('storage/' . $s->photo) }}" target="_blank" class="btn btn-outline-secondary btn-sm">View</a>
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </td>
                    <td class="d-flex gap-1">
                        <button class="btn btn-outline-secondary btn-sm" onclick="editStudent({{ $s->id }})">Edit</button>
                        <button class="btn btn-outline-danger btn-sm" onclick="deleteStudent({{ $s->id }})">Delete</button>
                    </td>
                </tr>
                @empty
                <tr><td colspan="9" class="text-center py-3 text-muted">No students found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script>
const STAFF_URL = '{{ route("admin.ajax.staff-list") }}';
const STUDENT_BASE = '{{ url("admin/students") }}';
const STUDENT_STORE_URL = '{{ route("admin.students.store") }}';

function openAddForm() {
    clearFieldErrors();
    document.getElementById('formTitle').textContent = 'Add Student';
    document.getElementById('studentId').value = '';
    document.getElementById('name').value = '';
    document.getElementById('email').value = '';
    document.getElementById('phone').value = '';
    document.getElementById('dob').value = '';
    document.getElementById('address').value = '';
    document.getElementById('photo').value = '';
    document.getElementById('course_id').value = '';
    document.getElementById('staff_id').value = '';
    loadStaff();
    document.getElementById('studentFormCard').classList.remove('d-none');
}

function closeForm() {
    document.getElementById('studentFormCard').classList.add('d-none');
}

function loadStaff(preselectId = null) {
    const staffSel = document.getElementById('staff_id');
    staffSel.disabled = true;
    $.ajax({
        url: STAFF_URL,
        type: 'GET',
        success: function (res) {
            staffSel.innerHTML = '<option value="">Select</option>';
            (res.staff || []).forEach(function (s) {
                const option = document.createElement('option');
                option.value = s.id;
                option.textContent = s.name + ' (' + s.subject + ')';
                if (preselectId && String(s.id) === String(preselectId)) {
                    option.selected = true;
                }
                staffSel.appendChild(option);
            });
        },
        complete: function () {
            staffSel.disabled = false;
        }
    });
}

function saveStudent() {
    clearFieldErrors();
    const id = document.getElementById('studentId').value;
    const url = id ? `${STUDENT_BASE}/${id}` : STUDENT_STORE_URL;
    const formData = new FormData();
    formData.append('name', document.getElementById('name').value.trim());
    formData.append('email', document.getElementById('email').value.trim());
    formData.append('phone', document.getElementById('phone').value.trim());
    formData.append('dob', document.getElementById('dob').value);
    formData.append('course_id', document.getElementById('course_id').value);
    formData.append('staff_id', document.getElementById('staff_id').value);
    formData.append('address', document.getElementById('address').value.trim());

    const photoInput = document.getElementById('photo');
    if (photoInput.files.length > 0) {
        formData.append('photo', photoInput.files[0]);
    }
    if (id) {
        formData.append('_method', 'PUT');
    }

    const saveBtn = document.getElementById('saveStudentBtn');
    saveBtn.disabled = true;
    saveBtn.textContent = 'Saving...';

    $.ajax({
        url: url,
        type: 'POST',
        data: formData,
        processData: false,
        contentType: false,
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

function editStudent(id) {
    clearFieldErrors();
    $.ajax({
        url: `${STUDENT_BASE}/${id}/edit`,
        type: 'GET',
        success: function (res) {
            const s = res.student;
            document.getElementById('formTitle').textContent = 'Edit Student';
            document.getElementById('studentId').value = s.id;
            document.getElementById('name').value = s.name || '';
            document.getElementById('email').value = s.email || '';
            document.getElementById('phone').value = s.phone || '';
            document.getElementById('dob').value = s.dob || '';
            document.getElementById('course_id').value = s.course_id || '';
            document.getElementById('address').value = s.address || '';
            document.getElementById('photo').value = '';
            loadStaff(s.staff_id);
            document.getElementById('studentFormCard').classList.remove('d-none');
        },
        error: function () {
            showError('Unable to load student.');
        }
    });
}

function deleteStudent(id) {
    $.ajax({
        url: `${STUDENT_BASE}/${id}`,
        type: 'POST',
        data: { _method: 'DELETE' },
        success: function (res) {
            if (res && res.message) {
                showSuccess(res.message);
            } else {
                showSuccess('Deleted');
            }
            const row = document.getElementById('sturow-' + id);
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
