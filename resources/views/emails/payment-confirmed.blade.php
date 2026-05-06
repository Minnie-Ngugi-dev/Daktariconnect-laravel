<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Payment Confirmed — DaktariConnect</title>
<style>
*{box-sizing:border-box;margin:0;padding:0}
body{font-family:'Segoe UI',Arial,sans-serif;background:#f0fdf4;color:#1e293b}
.wrap{max-width:600px;margin:32px auto;background:#ffffff;border-radius:16px;overflow:hidden;box-shadow:0 4px 24px rgba(0,0,0,.08)}
.header{background:linear-gradient(135deg,#059669,#0d9488);padding:36px 32px;text-align:center}
.header h1{color:#fff;font-size:24px;font-weight:800;margin-bottom:4px}
.header p{color:rgba(255,255,255,.8);font-size:14px}
.badge{display:inline-block;background:rgba(255,255,255,.2);color:#fff;border:1.5px solid rgba(255,255,255,.5);padding:4px 16px;border-radius:99px;font-size:13px;margin-top:12px}
.body{padding:36px 32px}
.success-box{background:#f0fdf4;border:2px solid #86efac;border-radius:12px;padding:24px;text-align:center;margin-bottom:28px}
.success-box .tick{font-size:48px;display:block;margin-bottom:8px}
.success-box h2{color:#15803d;font-size:22px;font-weight:800}
.success-box .amount{font-size:36px;font-weight:900;color:#166534;margin:8px 0}
.receipt-box{background:#f8fafc;border:1.5px solid #e2e8f0;border-radius:12px;padding:20px;margin-bottom:24px}
.receipt-box h3{font-size:13px;font-weight:700;color:#64748b;text-transform:uppercase;letter-spacing:.05em;margin-bottom:14px}
.row{display:flex;justify-content:space-between;align-items:center;padding:8px 0;border-bottom:1px solid #f1f5f9;font-size:14px}
.row:last-child{border-bottom:none}
.row .label{color:#64748b}
.row .val{font-weight:600;color:#1e293b;text-align:right}
.receipt-number{background:#dbeafe;border:1.5px solid #93c5fd;border-radius:8px;padding:12px 16px;text-align:center;margin-bottom:24px}
.receipt-number p{font-size:12px;color:#1e40af;font-weight:600;text-transform:uppercase;letter-spacing:.08em;margin-bottom:4px}
.receipt-number .code{font-family:monospace;font-size:20px;font-weight:900;color:#1d4ed8;letter-spacing:.1em}
.btn{display:block;background:linear-gradient(135deg,#059669,#0d9488);color:#fff;text-decoration:none;text-align:center;padding:14px 28px;border-radius:10px;font-weight:700;font-size:15px;margin:0 auto 8px;max-width:280px}
.info{background:#eff6ff;border-radius:10px;padding:16px;font-size:13px;color:#1e40af;line-height:1.6;margin-bottom:24px}
.footer{background:#f8fafc;padding:24px 32px;text-align:center;border-top:1px solid #e2e8f0}
.footer p{font-size:12px;color:#94a3b8;line-height:1.8}
.footer a{color:#059669;text-decoration:none}
</style>
</head>
<body>
<div class="wrap">
  <div class="header">
    <h1>🏥 DaktariConnect</h1>
    <p>Healthcare Access for Every Kenyan</p>
    <span class="badge">🇰🇪 SHA-Accredited Platform</span>
  </div>

  <div class="body">
    <div class="success-box">
      <span class="tick">✅</span>
      <h2>Payment Confirmed!</h2>
      <div class="amount">KES {{ number_format($payment->amount, 2) }}</div>
      <p style="color:#15803d;font-size:13px">Your appointment has been confirmed</p>
    </div>

    <div class="receipt-number">
      <p>M-Pesa Receipt Number</p>
      <div class="code">{{ $payment->mpesa_receipt_number }}</div>
    </div>

    <div class="receipt-box">
      <h3>Appointment Details</h3>
      <div class="row">
        <span class="label">Reference</span>
        <span class="val" style="font-family:monospace;color:#0d9488">{{ $appointment->appointment_ref }}</span>
      </div>
      <div class="row">
        <span class="label">Patient</span>
        <span class="val">{{ $appointment->user->name }}</span>
      </div>
      <div class="row">
        <span class="label">Doctor</span>
        <span class="val">Dr. {{ $appointment->doctor->name }}</span>
      </div>
      <div class="row">
        <span class="label">Hospital</span>
        <span class="val">{{ $appointment->hospital->name }}</span>
      </div>
      <div class="row">
        <span class="label">Date</span>
        <span class="val">{{ \Carbon\Carbon::parse($appointment->appointment_date)->format('l, d F Y') }}</span>
      </div>
      <div class="row">
        <span class="label">Time</span>
        <span class="val">{{ \Carbon\Carbon::parse($appointment->appointment_time)->format('g:i A') }}</span>
      </div>
      <div class="row">
        <span class="label">Amount Paid</span>
        <span class="val" style="color:#059669;font-size:16px;font-weight:800">KES {{ number_format($payment->amount, 2) }}</span>
      </div>
      <div class="row">
        <span class="label">Payment Date</span>
        <span class="val">{{ ($payment->paid_at ?? now())->format('d M Y, g:i A') }}</span>
      </div>
    </div>

    <div class="info">
      <strong>📍 What to bring:</strong><br>
      • This email or your reference number <strong>{{ $appointment->appointment_ref }}</strong><br>
      • National ID or any valid ID<br>
      • SHA card (if applicable)<br>
      • Arrive <strong>15 minutes early</strong> for check-in
    </div>

    <a href="{{ config('app.url') }}/patient/appointments" class="btn">View My Appointments</a>
  </div>

  <div class="footer">
    <p>
      This is an automated confirmation from <a href="{{ config('app.url') }}">DaktariConnect</a>.<br>
      For support, contact us at <a href="mailto:support@daktariconnect.co.ke">support@daktariconnect.co.ke</a><br>
      &copy; {{ date('Y') }} DaktariConnect &bull; Nairobi, Kenya 🇰🇪
    </p>
  </div>
</div>
</body>
</html>