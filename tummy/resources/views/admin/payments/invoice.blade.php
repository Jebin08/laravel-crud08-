<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<style>
  /* DomPDF: inline styles only — no external CSS */
  * { margin:0; padding:0; box-sizing:border-box; }
  body { font-family: DejaVu Sans, Arial, sans-serif; font-size:13px; color:#1e293b; background:#fff; }
  .wrap { max-width:720px; margin:0 auto; padding:36px; }

  /* Header */
  .hdr { border-radius:10px; overflow:hidden; margin-bottom:26px; }
  .hdr-inner { background:#4f46e5; color:#fff; padding:24px 28px; }
  .hdr-title { font-size:24px; font-weight:700; }
  .hdr-sub   { font-size:11px; opacity:.8; margin-top:2px; }
  .hdr-right { text-align:right; }
  .inv-label { font-size:10px; opacity:.7; text-transform:uppercase; letter-spacing:.05em; }
  .inv-no    { font-size:18px; font-weight:700; }
  .status-pill { display:inline-block; background:rgba(255,255,255,.22); border-radius:20px; padding:3px 12px; font-size:11px; font-weight:700; margin-top:4px; }

  /* Info boxes */
  .info-row { width:100%; border-collapse:collapse; margin-bottom:22px; }
  .info-box { background:#f8fafc; border-radius:8px; padding:14px 16px; border-left:4px solid #4f46e5; vertical-align:top; width:48%; }
  .info-box.green { border-left-color:#10b981; }
  .info-box h6 { font-size:9px; text-transform:uppercase; letter-spacing:.06em; color:#64748b; margin-bottom:8px; }
  .info-box p  { margin:3px 0; font-size:12.5px; }

  /* Items table */
  .items { width:100%; border-collapse:collapse; margin-bottom:18px; }
  .items thead tr { background:#4f46e5; color:#fff; }
  .items thead th { padding:9px 12px; font-size:11px; text-transform:uppercase; text-align:left; }
  .items tbody tr { border-bottom:1px solid #f1f5f9; }
  .items tbody tr:nth-child(even) { background:#f8fafc; }
  .items tbody td { padding:10px 12px; }
  .items tfoot tr { background:#1e293b; color:#fff; }
  .items tfoot td { padding:11px 12px; font-size:14px; font-weight:700; }

  /* Thank you */
  .thanks { background:#f0fdf4; border-radius:8px; padding:12px; text-align:center; color:#15803d; font-weight:600; margin-bottom:18px; font-size:12.5px; }

  /* Footer */
  .ftr { border-top:1px dashed #e2e8f0; padding-top:14px; text-align:center; color:#94a3b8; font-size:11px; }
</style>
</head>
<body>
<div class="wrap">

  {{-- Header --}}
  <div class="hdr">
    <table class="hdr-inner" style="width:100%;border-collapse:collapse;">
      <tr>
        <td>
          <div style="font-size:2rem;">🎓</div>
          <div class="hdr-title">EduPay</div>
          <div class="hdr-sub">Education Payment System</div>
        </td>
        <td class="hdr-right">
          <div class="inv-label">Invoice</div>
          <div class="inv-no">{{ $payment->invoice_no }}</div>
          <div class="status-pill">✓ {{ strtoupper($payment->status) }}</div>
        </td>
      </tr>
    </table>
  </div>

  {{-- Info row --}}
  <table class="info-row">
    <tr>
      <td class="info-box" style="padding-right:12px;">
        <h6>Billed To</h6>
        <p><strong>{{ $payment->student->name }}</strong></p>
        <p>{{ $payment->student->email }}</p>
        <p>{{ $payment->student->phone }}</p>
        <p style="font-size:11px;color:#64748b;">{{ $payment->student->address }}</p>
      </td>
      <td style="width:4%;"></td>
      <td class="info-box green">
        <h6>Invoice Details</h6>
        <p><strong>Invoice No:</strong> {{ $payment->invoice_no }}</p>
        <p><strong>Date:</strong> {{ now()->format('d M Y') }}</p>
        <p><strong>Paid On:</strong> {{ $payment->paid_at ? $payment->paid_at->format('d M Y, h:i A') : 'N/A' }}</p>
        <p style="font-size:10px;"><strong>Payment ID:</strong> {{ $payment->razorpay_payment_id ?? 'N/A' }}</p>
      </td>
    </tr>
  </table>

  {{-- Items --}}
  <table class="items">
    <thead>
      <tr>
        <th>Description</th>
        <th>Course</th>
        <th>Months</th>
        <th>Rate / Month</th>
        <th>Total</th>
      </tr>
    </thead>
    <tbody>
      <tr>
        <td>Course Enrollment Fee</td>
        <td>{{ $payment->course->name }}</td>
        <td>{{ $payment->months }}</td>
        <td>₹{{ number_format($payment->course->fee, 2) }}</td>
        <td><strong>₹{{ number_format($payment->amount, 2) }}</strong></td>
      </tr>
    </tbody>
    <tfoot>
      <tr>
        <td colspan="4" style="text-align:right;padding-right:18px;">TOTAL PAID (INR)</td>
        <td>₹{{ number_format($payment->amount, 2) }}</td>
      </tr>
    </tfoot>
  </table>

  {{-- Thank you --}}
  <div class="thanks">
    ✅ Payment received successfully. Thank you for choosing EduPay!<br>
    <span style="font-weight:400;font-size:11px;">This is a computer-generated invoice and does not require a signature.</span>
  </div>

  {{-- Footer --}}
  <div class="ftr">
    <strong>EduPay Education Payment System</strong> &nbsp;|&nbsp; support@edupay.com<br>
    Generated on {{ now()->format('d M Y, h:i A') }}
  </div>

</div>
</body>
</html>
