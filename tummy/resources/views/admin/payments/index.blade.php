@extends('layouts.admin')
@section('title','Payments - EduPay')
@section('page-title','Payments')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="mb-0">Payments</h5>
    <button class="btn btn-success btn-sm" onclick="togglePaymentForm()">New Payment</button>
</div>

<div id="payFormCard" class="card mb-3 d-none">
    <div class="card-body">
        <h6 class="mb-3">Create Payment</h6>
        <div class="row g-2">
            <div class="col-md-6">
                <label class="form-label small mb-1">Student</label>
                <select id="pay_student_id" class="form-select form-select-sm" onchange="onStudentChange()">
                    <option value="">Select Student</option>
                    @foreach($students as $s)
                        <option value="{{ $s->id }}" data-fee="{{ $s->course->fee ?? 0 }}" data-course="{{ $s->course->name ?? '' }}">
                            {{ $s->name }} - {{ $s->course->name ?? 'No Course' }}
                        </option>
                    @endforeach
                </select>
                <div class="field-error" id="err_student_id"></div>
            </div>
            <div class="col-md-2">
                <label class="form-label small mb-1">Months</label>
                <select id="pay_months" class="form-select form-select-sm" onchange="calcTotal()">
                    @for($m=1;$m<=12;$m++)
                        <option value="{{ $m }}">{{ $m }}</option>
                    @endfor
                </select>
                <div class="field-error" id="err_months"></div>
            </div>
            <div class="col-md-4">
                <label class="form-label small mb-1">Total</label>
                <input type="text" id="totalPreview" class="form-control form-control-sm" value="Rs 0" readonly>
                <div class="small text-muted mt-1">Course: <span id="preview_course">-</span></div>
            </div>
        </div>
        <div class="mt-3 d-flex gap-2">
            <button class="btn btn-success btn-sm" id="payBtn" onclick="initiatePayment()">Pay with Razorpay</button>
            <button class="btn btn-outline-secondary btn-sm" onclick="togglePaymentForm()">Cancel</button>
        </div>
    </div>
</div>

<div class="tbl-card">
    <div class="table-responsive">
        <table class="table table-sm mb-0">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Invoice</th>
                    <th>Student</th>
                    <th>Course</th>
                    <th>Amount</th>
                    <th>Months</th>
                    <th>Status</th>
                    <th>Date</th>
                    <th>Invoice</th>
                </tr>
            </thead>
            <tbody>
                @forelse($payments as $i => $p)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $p->invoice_no }}</td>
                    <td>{{ $p->student->name ?? '-' }}</td>
                    <td>{{ $p->course->name ?? '-' }}</td>
                    <td>Rs {{ number_format($p->amount, 0) }}</td>
                    <td>{{ $p->months }}</td>
                    <td><span class="badge-{{ $p->status }}">{{ ucfirst($p->status) }}</span></td>
                    <td>{{ $p->created_at->format('d M Y') }}</td>
                    <td>
                        @if($p->status === 'paid')
                            <a href="{{ route('admin.payments.invoice', $p->id) }}" target="_blank" class="btn btn-outline-secondary btn-sm">Download</a>
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="9" class="text-center py-3 text-muted">No payments found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
@endsection

@push('scripts')
<script>
let feePerMonth = 0;
const PAYMENT_CREATE_ORDER_URL = '{{ route("admin.payments.create-order") }}';
const PAYMENT_VERIFY_URL = '{{ route("admin.payments.verify") }}';

function togglePaymentForm() {
    clearFieldErrors();
    const box = document.getElementById('payFormCard');
    box.classList.toggle('d-none');
    if (!box.classList.contains('d-none')) {
        document.getElementById('pay_student_id').value = '';
        document.getElementById('pay_months').value = '1';
        document.getElementById('preview_course').textContent = '-';
        document.getElementById('totalPreview').value = 'Rs 0';
        feePerMonth = 0;
    }
}

function onStudentChange() {
    const select = document.getElementById('pay_student_id');
    const opt = select.options[select.selectedIndex];
    feePerMonth = parseFloat(opt.getAttribute('data-fee')) || 0;
    document.getElementById('preview_course').textContent = opt.getAttribute('data-course') || '-';
    calcTotal();
}

function calcTotal() {
    const months = parseInt(document.getElementById('pay_months').value, 10) || 1;
    const total = feePerMonth * months;
    document.getElementById('totalPreview').value = 'Rs ' + Number(total).toLocaleString('en-IN');
}

function initiatePayment() {
    clearFieldErrors();
    const payBtn = document.getElementById('payBtn');
    payBtn.disabled = true;
    payBtn.textContent = 'Processing...';

    $.ajax({
        url: PAYMENT_CREATE_ORDER_URL,
        type: 'POST',
        data: {
            student_id: document.getElementById('pay_student_id').value,
            months: document.getElementById('pay_months').value
        },
        success: function (res) {
            if (!res || res.status !== 'success') {
                showError('Order creation failed.');
                return;
            }

            const rzp = new Razorpay({
                key: res.key_id,
                amount: res.amount,
                currency: 'INR',
                name: 'EduPay',
                description: 'Course Fee Payment',
                order_id: res.order_id,
                prefill: {
                    name: res.student_name,
                    email: res.student_email,
                    contact: res.student_phone
                },
                handler: function (rpRes) {
                    $.ajax({
                        url: PAYMENT_VERIFY_URL,
                        type: 'POST',
                        data: {
                            razorpay_payment_id: rpRes.razorpay_payment_id,
                            razorpay_order_id: rpRes.razorpay_order_id,
                            razorpay_signature: rpRes.razorpay_signature,
                            payment_id: res.payment_id
                        },
                        success: function (vRes) {
                            showSuccess('Payment successful. Invoice: ' + vRes.invoice_no);
                            setTimeout(function () { location.reload(); }, 1000);
                        },
                        error: function (xhr) {
                            const e = xhr.responseJSON || {};
                            if (e.message) {
                                showError(e.message);
                            } else {
                                showError('Verification failed.');
                            }
                        }
                    });
                }
            });
            rzp.open();
        },
        error: function (xhr) {
            const r = xhr.responseJSON || {};
            if (r.errors) {
                showFieldErrors(r.errors);
            } else if (r.message) {
                showError(r.message);
            } else {
                showError('Something went wrong.');
            }
        },
        complete: function () {
            payBtn.disabled = false;
            payBtn.textContent = 'Pay with Razorpay';
        }
    });
}
</script>
@endpush
