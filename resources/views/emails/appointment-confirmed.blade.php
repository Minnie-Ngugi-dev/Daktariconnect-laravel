<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Appointment Booked — DaktariConnect</title>
<style>
*{box-sizing:border-box;margin:0;padding:0}
body{font-family:'Segoe UI',Arial,sans-serif;background:#eff6ff;color:#1e293b}
.wrap{max-width:600px;margin:32px auto;background:#fff;border-radius:16px;overflow:hidden;box-shadow:0 4px 24px rgba(0,0,0,.08)}
.header{background:linear-gradient(135deg,#2563eb,#0d9488);padding:36px 32px;text-align:center}
.header h1{color:#fff;font-size:24px;font-weight:800;margin-bottom:4px}
.header p{color:rgba(255,255,255,.8);font-size:14px}
.body{padding:36px 32px}
.hi{font-size:20px;font-weight:700;color:#1e293b;margin-bottom:8px}
.sub{color:#64748b;font-size:14px;line-height:1.6;margin-bottom:24px}
.ref-box{background:linear-gradient(135deg,#eff6ff,#f0fdf4);border:2px solid #93c5fd;border-radius:12px;padding:20px;text-align:center;margin-bottom:24px}
.ref-box p{font-size:12px;color:#1e40af;font-weight:700;text-transform:uppercase;letter-spacing:.08em;margin-bottom:6px}
.ref-box .code{font-family:monospace;font-size:24px;font-weight:900;color:#1d4ed8;letter-spacing:.12em}
.detail-box{background:#f8fafc;border:1.5px solid #e2e8f0;border-radius:12px;padding:20px;margin-bottom:24px}
.detail-box h3{font-size:13px;font-weight:700;color:#64748b;text-transform:uppercase;letter-spacing:.05em;margin-bottom:14px}
.row{display:flex;justify-content:space-between;align-items:center;padding:8px 0;border-bottom:1px solid #f1f5f9;font-size:14px}
.row:last-child{border-bottom:none}
.row .label{color:#64748b}
.row .val{font-weight:600;color:#1e293b;text-align:right}
.payment-badge{background:#fefce8;border:1.5px solid #fde047;border-radius:8px;padding:12px 16px;margin-bottom:24px;font-size:13px;color:#713f12;line-height:1.6}
.sha-badge{background:#f0fdf4;border:1.5px solid #86efac;border-radius:8px;padding:12px 16px;margin-bottom:24px;font-size:13px;color:#14532d;line-height:1.6}
.btn{display:block;background:linear-gradient(135deg,#2563eb,#0d9488);color:#fff;text-decoration:none;text-align:center;padding:14px 28px;border-radius:10px;font-weight:700;font-size:15px;margin:0 auto 8px;max-width:280px}
.footer{background:#f8fafc;padding:24px 32px;text-align:center;border-top:1px solid #e2e8f0}
.footer p{font-size:12px;color:#94a3b8;line-height:1.8}
.footer a{color:#2563eb;text-decoration:none}
</style>
</head>
<body>
<div class="wrap">
  <div class="header">
    <h1>🏥 DaktariConnect</h1>
    <p>Your appointment has been booked!</p>
  </div>

  <div class="body">
    <p class="hi">Hello, {{ $appointment->user->name }} 👋</p>
    <p class="sub">
      Your appointment has been successfully booked. Please save your reference number below.
    </p>

    <div class="ref-box">
      <p>Appointment Reference</p>
      <div class="code">{{ $appointment->appointment_ref }}</div>
    </div>

    <div class="detail-box">
      <h3>Appointment Details</h3>
      <div class="row"><span class="label">Doctor</span><span class="val">Dr. {{ $appointment->doctor->name }}</span></div>
      <div class="row"><span class="label">Specialty</span><span class="val">{{ $appointment->doctor->specialty }}</span></div>
      <div class="row"><span class="label">Hospital</span><span class="val">{{ $appointment->hospital->name }}</span></div>
      <div class="row"><span class="label">Date</span><span class="val">{{ \Carbon\Carbon::parse($appointment->appointment_date)->format('l, d F Y') }}</span></div>
      <div class="row"><span class="label">Time</span><span class="val">{{ \Carbon\Carbon::parse($appointment->appointment_time)->format('g:i A') }}</span></div>
      <div class="row"><span class="label">Queue Position</span><span class="val">#{{ $appointment->queue_position }}</span></div>
      <div class="row">
        <span class="label">Consultation Fee</span>
        <span class="val" style="color:#059669;font-weight:800">
          KES {{ number_format($appointment->amount_due, 2) }}
        </span>
      </div>
    </div>

    @if($appointment->sha_covered === 'yes')
    <div class="sha-badge">
      🛡️ <strong>SHA Covered</strong> — This appointment is covered under the Social Health Authority. No out-of-pocket payment required for covered services.
    </div>
    @else
    <div class="payment-badge">
      💳 <strong>Payment Required</strong> — Please pay KES {{ number_format($appointment->amount_due, 2) }} via M-Pesa before your appointment.
      Log in to DaktariConnect to pay now.
    </div>
    @endif

    <a href="{{ config('app.url') }}/patient/pay/{{ $appointment->id }}" class="btn">
      {{ $appointment->sha_covered === 'yes' ? 'View Appointment' : 'Pay Now via M-Pesa' }}
    </a>

    <div style="background:#f1f5f9;border-radius:10px;padding:16px;font-size:13px;color:#475569;line-height:1.7;margin-top:20px">
      <strong>📍 Reminder:</strong><br>
      • Arrive <strong>15 minutes early</strong> for check-in<br>
      • Bring your National ID or valid identification<br>
      • Contact the hospital if you need to cancel or reschedule
    </div>
  </div>

  <div class="footer">
    <p>
      Sent by <a href="{{ config('app.url') }}">DaktariConnect</a> &bull;
      <a href="mailto:support@daktariconnect.co.ke">support@daktariconnect.co.ke</a><br>
      &copy; {{ date('Y') }} DaktariConnect &bull; Nairobi, Kenya 🇰🇪
    </p>
  </div>
</div>
</body>
</html>