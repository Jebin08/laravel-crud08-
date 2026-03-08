<?php $__env->startSection('title','Staff - EduPay'); ?>
<?php $__env->startSection('page-title','Staff'); ?>

<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="mb-0">Staff</h5>
    <button class="btn btn-primary btn-sm" onclick="openAddForm()">Add Staff</button>
</div>

<div id="staffFormCard" class="card mb-3 d-none">
    <div class="card-body">
        <h6 id="formTitle" class="mb-3">Add Staff</h6>
        <input type="hidden" id="staffId">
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
                <label class="form-label small mb-1">Subject</label>
                <input type="text" id="subject" name="subject" class="form-control form-control-sm">
                <div class="field-error" id="err_subject"></div>
            </div>
            <div class="col-md-2">
                <label class="form-label small mb-1">Salary</label>
                <input type="number" id="salary" name="salary" class="form-control form-control-sm">
                <div class="field-error" id="err_salary"></div>
            </div>
            <div class="col-md-2">
                <label class="form-label small mb-1">State</label>
                <select id="state" class="form-select form-select-sm" onchange="onStateChange()">
                    <option value="">Select</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small mb-1">District</label>
                <select id="district" class="form-select form-select-sm">
                    <option value="">Select state first</option>
                </select>
            </div>
        </div>
        <div class="mt-3 d-flex gap-2">
            <button class="btn btn-primary btn-sm" id="saveStaffBtn" onclick="saveStaff()">Save</button>
            <button class="btn btn-outline-secondary btn-sm" onclick="closeForm()">Cancel</button>
        </div>
    </div>
</div>

<div class="tbl-card">
    <div class="table-responsive">
        <table class="table table-sm mb-0">
            <thead class="table-light">
                <tr><th>#</th><th>Name</th><th>Email</th><th>Phone</th><th>Subject</th><th>Salary</th><th>Action</th></tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $staffList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr id="sr-<?php echo e($s->id); ?>">
                    <td><?php echo e($i+1); ?></td>
                    <td><?php echo e($s->name); ?></td>
                    <td><?php echo e($s->email); ?></td>
                    <td><?php echo e($s->phone); ?></td>
                    <td><?php echo e($s->subject); ?></td>
                    <td>Rs <?php echo e(number_format($s->salary,0)); ?></td>
                    <td class="d-flex gap-1">
                        <button class="btn btn-outline-secondary btn-sm" onclick="editStaff(<?php echo e($s->id); ?>)">Edit</button>
                        <button class="btn btn-outline-danger btn-sm" onclick="deleteStaff(<?php echo e($s->id); ?>)">Delete</button>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr><td colspan="7" class="text-center py-3 text-muted">No staff found.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
const STAFF_BASE = '<?php echo e(url("admin/staff")); ?>';
const STAFF_STORE_URL = '<?php echo e(route("admin.staff.store")); ?>';
const STATE_DISTRICT_MAP = {
    'Tamil Nadu': ['Chennai', 'Coimbatore', 'Madurai', 'Salem', 'Tirunelveli'],
    'Kerala': ['Thiruvananthapuram', 'Kochi', 'Kozhikode', 'Thrissur', 'Kannur'],
    'Karnataka': ['Bengaluru', 'Mysuru', 'Mangaluru', 'Belagavi', 'Hubballi'],
    'Andhra Pradesh': ['Visakhapatnam', 'Vijayawada', 'Guntur', 'Tirupati', 'Nellore'],
    'Telangana': ['Hyderabad', 'Warangal', 'Nizamabad', 'Karimnagar', 'Khammam']
};

function loadStates() {
    const stateSel = document.getElementById('state');
    stateSel.innerHTML = '<option value="">Select</option>';
    Object.keys(STATE_DISTRICT_MAP).forEach(function (state) {
        const opt = document.createElement('option');
        opt.value = state;
        opt.textContent = state;
        stateSel.appendChild(opt);
    });
}

function onStateChange() {
    const state = document.getElementById('state').value;
    const districtSel = document.getElementById('district');
    districtSel.innerHTML = '<option value="">Select</option>';

    if (!state || !STATE_DISTRICT_MAP[state]) {
        districtSel.innerHTML = '<option value="">Select state first</option>';
        return;
    }

    STATE_DISTRICT_MAP[state].forEach(function (district) {
        const opt = document.createElement('option');
        opt.value = district;
        opt.textContent = district;
        districtSel.appendChild(opt);
    });
}

function openAddForm() {
    clearFieldErrors();
    document.getElementById('formTitle').textContent = 'Add Staff';
    document.getElementById('staffId').value = '';
    document.getElementById('name').value = '';
    document.getElementById('email').value = '';
    document.getElementById('phone').value = '';
    document.getElementById('subject').value = '';
    document.getElementById('salary').value = '';
    document.getElementById('state').value = '';
    document.getElementById('district').innerHTML = '<option value="">Select state first</option>';
    document.getElementById('staffFormCard').classList.remove('d-none');
}

function closeForm() {
    document.getElementById('staffFormCard').classList.add('d-none');
}

async function saveStaff() {
    clearFieldErrors();
    const id = document.getElementById('staffId').value;
    const url = id ? `${STAFF_BASE}/${id}` : STAFF_STORE_URL;
    const method = id ? 'PUT' : 'POST';
    const saveBtn = document.getElementById('saveStaffBtn');

    saveBtn.disabled = true;
    saveBtn.textContent = 'Saving...';

    try {
        const res = await apiRequest(url, method, {
            name: document.getElementById('name').value.trim(),
            email: document.getElementById('email').value.trim(),
            phone: document.getElementById('phone').value.trim(),
            subject: document.getElementById('subject').value.trim(),
            salary: document.getElementById('salary').value
        });
        showSuccess(res.message || 'Saved');
        setTimeout(() => location.reload(), 700);
    } catch (r) {
        if (r && r.errors) showFieldErrors(r.errors);
        else showError((r && r.message) ? r.message : 'Save failed.');
    } finally {
        saveBtn.disabled = false;
        saveBtn.textContent = 'Save';
    }
}

async function editStaff(id) {
    clearFieldErrors();
    try {
        const res = await apiRequest(`${STAFF_BASE}/${id}/edit`, 'GET');
        const s = res.staff;
        document.getElementById('formTitle').textContent = 'Edit Staff';
        document.getElementById('staffId').value = s.id;
        document.getElementById('name').value = s.name || '';
        document.getElementById('email').value = s.email || '';
        document.getElementById('phone').value = s.phone || '';
        document.getElementById('subject').value = s.subject || '';
        document.getElementById('salary').value = s.salary || '';
        document.getElementById('state').value = '';
        document.getElementById('district').innerHTML = '<option value="">Select state first</option>';
        document.getElementById('staffFormCard').classList.remove('d-none');
    } catch (e) {
        showError('Unable to load staff.');
    }
}

async function deleteStaff(id) {
    try {
        const res = await apiRequest(`${STAFF_BASE}/${id}`, 'DELETE');
        showSuccess(res.message || 'Deleted');
        const row = document.getElementById('sr-' + id);
        if (row) row.remove();
    } catch (e) {
        showError((e && e.message) ? e.message : 'Delete failed.');
    }
}

loadStates();
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH E:\edu-payment\resources\views/admin/staff/index.blade.php ENDPATH**/ ?>