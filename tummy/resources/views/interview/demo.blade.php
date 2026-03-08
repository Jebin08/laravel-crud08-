<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Interview Demo - Student CRUD</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 24px; background: #f8f9fb; }
        .wrap { max-width: 1100px; margin: 0 auto; }
        .card { background: #fff; border: 1px solid #ddd; border-radius: 8px; padding: 16px; margin-bottom: 16px; }
        .grid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 10px; }
        label { font-size: 12px; display: block; margin-bottom: 4px; color: #555; }
        input, select { width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 6px; }
        .full { grid-column: span 4; }
        button { padding: 8px 12px; border: 0; border-radius: 6px; cursor: pointer; }
        .btn-primary { background: #0d6efd; color: #fff; }
        .btn-secondary { background: #6c757d; color: #fff; }
        .btn-danger { background: #dc3545; color: #fff; }
        table { width: 100%; border-collapse: collapse; background: #fff; }
        th, td { border: 1px solid #e3e3e3; padding: 8px; text-align: left; font-size: 14px; }
        th { background: #f3f4f6; }
        .actions { display: flex; gap: 6px; }
        .error { color: #dc3545; font-size: 12px; min-height: 16px; margin-top: 2px; }
        #message { margin-bottom: 10px; font-weight: 600; }
        @media (max-width: 900px) {
            .grid { grid-template-columns: 1fr 1fr; }
            .full { grid-column: span 2; }
        }
    </style>
</head>
<body>
<div class="wrap">
    <h2>Simple Student CRUD (AJAX POST Only)</h2>

    <div id="message"></div>

    <div class="card">
        <input type="hidden" id="student_id">
        <div class="grid">
            <div>
                <label>Name</label>
                <input id="name" type="text">
                <div class="error" id="err_name"></div>
            </div>
            <div>
                <label>Email</label>
                <input id="email" type="email">
                <div class="error" id="err_email"></div>
            </div>
            <div>
                <label>Phone</label>
                <input id="phone" type="text">
                <div class="error" id="err_phone"></div>
            </div>
            <div>
                <label>DOB</label>
                <input id="dob" type="date" max="{{ date('Y-m-d') }}">
                <div class="error" id="err_dob"></div>
            </div>
            <div>
                <label>Course</label>
                <select id="course_id">
                    <option value="">Select Course</option>
                    @foreach($courses as $course)
                        <option value="{{ $course->id }}">{{ $course->name }}</option>
                    @endforeach
                </select>
                <div class="error" id="err_course_id"></div>
            </div>
            <div>
                <label>Staff</label>
                <select id="staff_id">
                    <option value="">Select Staff</option>
                    @foreach($staffList as $staff)
                        <option value="{{ $staff->id }}">{{ $staff->name }}</option>
                    @endforeach
                </select>
                <div class="error" id="err_staff_id"></div>
            </div>
            <div class="full">
                <label>Address</label>
                <input id="address" type="text">
                <div class="error" id="err_address"></div>
            </div>
        </div>
        <div style="margin-top: 12px; display: flex; gap: 8px;">
            <button class="btn-primary" onclick="saveStudent()">Save</button>
            <button class="btn-secondary" onclick="resetForm()">Clear</button>
        </div>
    </div>

    <div class="card">
        <table>
            <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Course</th>
                <th>Staff</th>
                <th>Action</th>
            </tr>
            </thead>
            <tbody id="student_rows"></tbody>
        </table>
    </div>
</div>

<script>
    const ACTION_URL = '{{ route("interview.demo.action") }}';
    const CSRF = '{{ csrf_token() }}';

    function clearErrors() {
        document.querySelectorAll('.error').forEach(function (el) { el.textContent = ''; });
    }

    function showMessage(text, ok) {
        const message = document.getElementById('message');
        message.textContent = text || '';
        message.style.color = ok ? '#198754' : '#dc3545';
    }

    function getFormData() {
        return {
            id: document.getElementById('student_id').value,
            name: document.getElementById('name').value.trim(),
            email: document.getElementById('email').value.trim(),
            phone: document.getElementById('phone').value.trim(),
            dob: document.getElementById('dob').value,
            course_id: document.getElementById('course_id').value,
            staff_id: document.getElementById('staff_id').value,
            address: document.getElementById('address').value.trim()
        };
    }

    function validateClient(data) {
        const errors = {};
        if (!data.name) errors.name = 'Name is required';
        if (!data.email) errors.email = 'Email is required';
        if (data.email && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(data.email)) errors.email = 'Invalid email';
        if (!/^\d{10}$/.test(data.phone)) errors.phone = 'Phone must be 10 digits';
        if (!data.dob) errors.dob = 'DOB is required';
        if (!data.course_id) errors.course_id = 'Course is required';
        if (!data.staff_id) errors.staff_id = 'Staff is required';
        if (!data.address) errors.address = 'Address is required';

        clearErrors();
        Object.keys(errors).forEach(function (key) {
            const el = document.getElementById('err_' + key);
            if (el) el.textContent = errors[key];
        });
        return Object.keys(errors).length === 0;
    }

    function loadStudents() {
        $.ajax({
            url: ACTION_URL,
            type: 'POST',
            headers: { 'X-CSRF-TOKEN': CSRF },
            data: { action: 'list' },
            success: function (data) {
                const tbody = document.getElementById('student_rows');
                tbody.innerHTML = '';

                if (!data.students.length) {
                    tbody.innerHTML = '<tr><td colspan="7">No students found</td></tr>';
                    return;
                }

                data.students.forEach(function (student) {
                    const row = document.createElement('tr');
                    row.innerHTML = `
                        <td>${student.id}</td>
                        <td>${student.name}</td>
                        <td>${student.email}</td>
                        <td>${student.phone}</td>
                        <td>${student.course_name || '-'}</td>
                        <td>${student.staff_name || '-'}</td>
                        <td class="actions">
                            <button class="btn-secondary" onclick="editStudent(${student.id})">Edit</button>
                            <button class="btn-danger" onclick="deleteStudent(${student.id})">Delete</button>
                        </td>
                    `;
                    tbody.appendChild(row);
                });
            },
            error: function () {
                showMessage('Unable to load student list', false);
            }
        });
    }

    function saveStudent() {
        const data = getFormData();
        if (!validateClient(data)) return;

        clearErrors();
        showMessage('');

        $.ajax({
            url: ACTION_URL,
            type: 'POST',
            headers: { 'X-CSRF-TOKEN': CSRF },
            data: { action: 'save', ...data },
            success: function (result) {
                showMessage(result.message || 'Saved', true);
                resetForm();
                loadStudents();
            },
            error: function (xhr) {
                const error = xhr.responseJSON || {};
                if (error.errors) {
                    Object.keys(error.errors).forEach(function (key) {
                        const el = document.getElementById('err_' + key);
                        if (el) el.textContent = error.errors[key][0];
                    });
                } else if (error.message) {
                    showMessage(error.message, false);
                } else {
                    showMessage('Save failed', false);
                }
            }
        });
    }

    function editStudent(id) {
        clearErrors();
        showMessage('');

        $.ajax({
            url: ACTION_URL,
            type: 'POST',
            headers: { 'X-CSRF-TOKEN': CSRF },
            data: { action: 'get', id: id },
            success: function (result) {
                const s = result.student;
                document.getElementById('student_id').value = s.id;
                document.getElementById('name').value = s.name;
                document.getElementById('email').value = s.email;
                document.getElementById('phone').value = s.phone;
                document.getElementById('dob').value = s.dob;
                document.getElementById('course_id').value = s.course_id;
                document.getElementById('staff_id').value = s.staff_id;
                document.getElementById('address').value = s.address;
            },
            error: function (xhr) {
                const error = xhr.responseJSON || {};
                showMessage(error.message || 'Unable to load student', false);
            }
        });
    }

    function deleteStudent(id) {
        if (!confirm('Delete this student?')) return;

        $.ajax({
            url: ACTION_URL,
            type: 'POST',
            headers: { 'X-CSRF-TOKEN': CSRF },
            data: { action: 'delete', id: id },
            success: function (result) {
                showMessage(result.message || 'Deleted', true);
                loadStudents();
            },
            error: function (xhr) {
                const error = xhr.responseJSON || {};
                showMessage(error.message || 'Delete failed', false);
            }
        });
    }

    function resetForm() {
        clearErrors();
        document.getElementById('student_id').value = '';
        document.getElementById('name').value = '';
        document.getElementById('email').value = '';
        document.getElementById('phone').value = '';
        document.getElementById('dob').value = '';
        document.getElementById('course_id').value = '';
        document.getElementById('staff_id').value = '';
        document.getElementById('address').value = '';
    }

</script>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script>
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': CSRF,
            'Accept': 'application/json'
        }
    });
    loadStudents();
</script>
</body>
</html>
