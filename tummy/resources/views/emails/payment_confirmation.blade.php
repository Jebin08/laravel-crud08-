<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<style>
  body { margin:0; padding:20px; background:#f1f5f9; font-family:Arial,sans-serif; }
  .wrap { max-width:580px; margin:0 auto; background:#fff; border-radius:14px; overflow:hidden; box-shadow:0 6px 30px rgba(0,0,0,.1); }
  .hdr  { background:linear-gradient(135deg,#4f46e5,#7c3aed); color:#fff; text-align:center; padding:32px 20px 24px; }
  .hdr .emoji { font-size:3rem; display:block; margin-bottom:6px; }
  .hdr h1 { font-size:22px; margin:0 0 4px; }
  .hdr p  { margin:0; font-size:13px; opacity:.85; }
  .body  { padding:30px 32px; }
  .body h2 { color:#1e293b; font-size:18px; margin:0 0 10px; }
  .body .intro { color:#475569; font-size:14px; line-height:1.65; margin-bottom:20px; }
  .amount-box { background:linear-gradient(135deg,#4f46e5,#7c3aed); border-radius:10px; color:#fff; text-align:center; padding:18px; margin-bottom:20px; }
  .amount-box .label { font-size:12px; opacity:.85; }
  .amount-box .value { font-size:2rem; font-weight:700; }
  .amount-box .pill  { display:inline-block; background:rgba(255,255,255,.2); border-radius:20px; padding:3px 14px; font-size:11px; font-weight:700; margin-top:6px; }
  .detail-box { background:#f8fafc; border-radius:10px; padding:16px 18px; border-left:4px solid #4f46e5; margin-bottom:20px; }
  .detail-box table { width:100%; border-collapse:collapse; }
  .detail-box td { padding:5px 0; font-size:13px; color:#475569; }
  .detail-box td:first-child { font-weight:700; color:#1e293b; width:42%; }
  .note { color:#64748b; font-size:12.5px; line-height:1.6; }
  .ftr  { background:#f8fafc; text-align:center; padding:18px; color:#94a3b8; font-size:11.5px; border-top:1px solid #f1f5f9; }
</style>
</head>
<body>
<div class="wrap">

  {{-- Header --}}
  <div class="hdr">
    <span class="emoji">🎓</span>
    <h1>EduPay</h1>
    <p>Payment Confirmation</p>
  </div>

  {{-- Body --}}
  <div class="body">
    <h2>Hi {{ $payment->student->name }}! 👋</h2>
    <p class="intro">
      Your payment has been <strong>successfully processed</strong>. You are now enrolled in
      <strong>{{ $payment->course->name }}</strong>. Your invoice is attached to this email — please keep it for your records.
    </p>

    {{-- Amount --}}
    <div class="amount-box">
      <div class="label">Total Amount Paid</div>
      <div class="value">₹{{ number_format($payment->amount, 2) }}</div>
      <div class="pill">✓ PAYMENT CONFIRMED</div>
    </div>

    {{-- Details --}}
    <div class="detail-box">
      <table>
        <tr><td>Invoice No</td>    <td>{{ $payment->invoice_no }}</td></tr>
        <tr><td>Course</td>        <td>{{ $payment->course->name }}</td></tr>
        <tr><td>Duration Paid</td> <td>{{ $payment->months }} Month(s)</td></tr>
        <tr><td>Fee / Month</td>   <td>₹{{ number_format($payment->course->fee, 2) }}</td></tr>
        <tr><td>Payment ID</td>    <td style="font-size:11px;">{{ $payment->razorpay_payment_id }}</td></tr>
        <tr><td>Paid On</td>       <td>{{ $payment->paid_at ? $payment->paid_at->format('d M Y, h:i A') : now()->format('d M Y') }}</td></tr>
      </table>
    </div>

    <p class="note">
      📎 <strong>Invoice PDF</strong> is attached to this email.<br>
      For any queries, contact us at <a href="mailto:support@edupay.com">support@edupay.com</a>
    </p>
  </div>

  {{-- Footer --}}
  <div class="ftr">
    <strong>EduPay Education Payment System</strong><br>
    This is an automated email. Please do not reply directly.<br>
    © {{ date('Y') }} EduPay. All rights reserved.
  </div>

</div>
</body>
</html>
