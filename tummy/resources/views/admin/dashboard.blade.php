@extends('layouts.admin')
@section('title','Dashboard – EduPay')
@section('page-title','Dashboard')

@section('content')

{{-- ── Stat Cards ─────────────────────────────────────────── --}}
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card" style="background:linear-gradient(135deg,#4f46e5,#7c3aed)">
            
            <div class="label">Total Courses</div>
            <div class="value">{{ $totalCourses }}</div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card" style="background:linear-gradient(135deg,#0ea5e9,#06b6d4)">
            
            <div class="label">Total Staff</div>
            <div class="value">{{ $totalStaff }}</div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card" style="background:linear-gradient(135deg,#10b981,#059669)">
            
            <div class="label">Total Students</div>
            <div class="value">{{ $totalStudents }}</div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card" style="background:linear-gradient(135deg,#f59e0b,#d97706)">
            
            <div class="label">Total Revenue</div>
            <div class="value">₹{{ number_format($totalRevenue,0) }}</div>
        </div>
    </div>
</div>

{{-- ── Quick Links ─────────────────────────────────────────── --}}
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <a href="{{ route('admin.courses.index') }}" class="btn btn-outline-primary w-100 py-2">
             Add Course
        </a>
    </div>
    <div class="col-md-3">
        <a href="{{ route('admin.staff.index') }}" class="btn btn-outline-info w-100 py-2">
             Add Staff
        </a>
    </div>
    <div class="col-md-3">
        <a href="{{ route('admin.students.index') }}" class="btn btn-outline-success w-100 py-2">
             Add Student
        </a>
    </div>
    <div class="col-md-3">
        <a href="{{ route('admin.payments.index') }}" class="btn btn-outline-warning w-100 py-2">
             New Payment
        </a>
    </div>
</div>

{{-- ── Recent Payments ─────────────────────────────────────── --}}
<div class="tbl-card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span class="fw-semibold">Recent Payments</span>
        <a href="{{ route('admin.payments.index') }}" class="btn btn-sm btn-outline-primary rounded-pill">View All</a>
    </div>
    <div class="table-responsive">
        <table class="table mb-0">
            <thead>
                <tr>
                    <th>Invoice</th><th>Student</th><th>Course</th>
                    <th>Amount</th><th>Months</th><th>Status</th><th>Date</th><th>PDF</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentPayments as $p)
                <tr>
                    <td><code class="text-primary">{{ $p->invoice_no }}</code></td>
                    <td class="fw-semibold">{{ $p->student->name ?? '—' }}</td>
                    <td>{{ $p->course->name ?? '—' }}</td>
                    <td><strong>₹{{ number_format($p->amount,0) }}</strong></td>
                    <td>{{ $p->months }} mo.</td>
                    <td><span class="badge-{{ $p->status }}">{{ ucfirst($p->status) }}</span></td>
                    <td>{{ $p->created_at->format('d M Y') }}</td>
                    <td>
                        @if($p->status === 'paid')
                        <a href="{{ route('admin.payments.invoice', $p->id) }}" target="_blank"
                           class="btn btn-sm btn-outline-success rounded-pill">
                            
                        </a>
                        @else <span class="text-muted">—</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="8" class="text-center py-4 text-muted">No payments yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

