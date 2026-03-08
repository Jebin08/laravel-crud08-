<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'EduPay Admin')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <style>
        body { background: #f8f9fa; }
        .sidebar {
            width: 220px;
            min-height: 100vh;
            background: #fff;
            border-right: 1px solid #dee2e6;
            position: fixed;
            left: 0;
            top: 0;
            z-index: 1030;
        }
        .sidebar .brand {
            padding: 16px;
            font-weight: 700;
            border-bottom: 1px solid #dee2e6;
        }
        .sidebar .nav-link {
            color: #212529;
            border-radius: 6px;
            margin-bottom: 6px;
            font-size: 0.92rem;
        }
        .sidebar .nav-link.active {
            background: #e9ecef;
            font-weight: 600;
        }
        .main {
            margin-left: 220px;
            min-height: 100vh;
        }
        .topbar {
            background: #fff;
            border-bottom: 1px solid #dee2e6;
            padding: 12px 20px;
            position: sticky;
            top: 0;
            z-index: 1020;
        }
        .content {
            padding: 20px;
        }
        .tbl-card {
            background: #fff;
            border: 1px solid #dee2e6;
            border-radius: 8px;
            overflow: hidden;
        }
        .badge-paid { background: #d1e7dd; color: #0f5132; padding: 4px 10px; border-radius: 999px; font-size: 0.75rem; }
        .badge-pending { background: #fff3cd; color: #664d03; padding: 4px 10px; border-radius: 999px; font-size: 0.75rem; }
        .badge-failed { background: #f8d7da; color: #842029; padding: 4px 10px; border-radius: 999px; font-size: 0.75rem; }
        .field-error { color: #dc3545; font-size: 0.8rem; margin-top: 4px; display: none; }
        @media (max-width: 768px) {
            .sidebar { transform: translateX(-100%); transition: transform .2s ease; }
            .sidebar.open { transform: translateX(0); }
            .main { margin-left: 0; }
        }
    </style>
    @stack('styles')
</head>
<body>
<aside class="sidebar" id="sidebar">
    <div class="brand">EduPay Admin</div>
    <div class="p-3">
        <ul class="nav flex-column">
            <li class="nav-item">
                <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    Dashboard
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('admin.courses.index') }}" class="nav-link {{ request()->routeIs('admin.courses*') ? 'active' : '' }}">
                    Courses
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('admin.staff.index') }}" class="nav-link {{ request()->routeIs('admin.staff*') ? 'active' : '' }}">
                    Staff
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('admin.students.index') }}" class="nav-link {{ request()->routeIs('admin.students*') ? 'active' : '' }}">
                    Students
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('admin.payments.index') }}" class="nav-link {{ request()->routeIs('admin.payments*') ? 'active' : '' }}">
                    Payments
                </a>
            </li>
        </ul>

        <form action="{{ route('logout') }}" method="POST" class="mt-3">
            @csrf
            <button class="btn btn-outline-secondary w-100 btn-sm" type="submit" onclick="sessionStorage.removeItem('admin_email')">
                Logout
            </button>
        </form>
    </div>
</aside>

<main class="main">
    <div class="topbar d-flex align-items-center justify-content-between">
        <div class="d-flex align-items-center gap-2">
            <button class="btn btn-sm btn-light d-md-none" id="sidebarToggle">Menu</button>
            <strong>@yield('page-title', 'Dashboard')</strong>
        </div>
        <span class="badge text-bg-light" id="sessionEmail">{{ session('admin_email', 'Admin') }}</span>
    </div>
    <div class="content">
        <div id="appAlert" class="alert small py-1 px-2 mb-2 d-none" role="alert"></div>
        @yield('content')
    </div>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script>
const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
$.ajaxSetup({
    headers: {
        'X-CSRF-TOKEN': csrfToken,
        'Accept': 'application/json'
    }
});
const serverSessionEmail = @json(session('admin_email'));
if (serverSessionEmail) {
    sessionStorage.setItem('admin_email', serverSessionEmail);
}
const storedEmail = sessionStorage.getItem('admin_email');
if (storedEmail) {
    document.getElementById('sessionEmail').textContent = storedEmail;
}

document.getElementById('sidebarToggle').addEventListener('click', function () {
    document.getElementById('sidebar').classList.toggle('open');
});

function showSuccess(msg) {
    const box = document.getElementById('appAlert');
    box.classList.remove('d-none', 'alert-danger');
    box.classList.add('alert-success');
    box.textContent = msg;
    window.scrollTo({ top: 0, behavior: 'smooth' });
    setTimeout(() => box.classList.add('d-none'), 1500);
}

function showError(msg) {
    const box = document.getElementById('appAlert');
    box.classList.remove('d-none', 'alert-success');
    box.classList.add('alert-danger');
    box.textContent = msg;
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

function showFieldErrors(errors) {
    Object.keys(errors).forEach(function (field) {
        const errorBox = document.getElementById('err_' + field);
        const input = document.querySelector('[name="' + field + '"]');
        if (errorBox) {
            errorBox.textContent = errors[field][0];
            errorBox.style.display = 'block';
        }
        if (input) {
            input.classList.add('is-invalid');
        }
    });
}

function clearFieldErrors() {
    document.querySelectorAll('.field-error').forEach(function (el) {
        el.style.display = 'none';
        el.textContent = '';
    });
    document.querySelectorAll('.is-invalid').forEach(function (el) {
        el.classList.remove('is-invalid');
    });
}

document.addEventListener('input', function (e) {
    if (!e.target.classList.contains('form-control') && !e.target.classList.contains('form-select')) return;
    const name = e.target.getAttribute('name') || e.target.id;
    if (name) {
        const err = document.getElementById('err_' + name);
        if (err) {
            err.style.display = 'none';
            err.textContent = '';
        }
    }
    e.target.classList.remove('is-invalid');
});

document.addEventListener('change', function (e) {
    if (!e.target.classList.contains('form-control') && !e.target.classList.contains('form-select')) return;
    const name = e.target.getAttribute('name') || e.target.id;
    if (name) {
        const err = document.getElementById('err_' + name);
        if (err) {
            err.style.display = 'none';
            err.textContent = '';
        }
    }
    e.target.classList.remove('is-invalid');
});

</script>
@stack('scripts')
</body>
</html>


