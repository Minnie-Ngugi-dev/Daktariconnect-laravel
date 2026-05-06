<!DOCTYPE html>
<html>
<head><meta charset="utf-8">
<style>
body{font-family:Arial,sans-serif;background:#f4f4f4;margin:0;padding:0}
.wrap{max-width:600px;margin:30px auto;background:#fff;border-radius:8px;overflow:hidden}
.hdr{background:#057a55;padding:30px;text-align:center;color:#fff}
.body{padding:30px}
.foot{background:#f4f4f4;padding:20px;text-align:center;color:#888;font-size:12px}
</style>
</head>
<body>
<div class="wrap">
  <div class="hdr"><h1>📋 SHA Claim Update</h1></div>
  <div class="body">
    <p>Dear Hospital Admin,</p>
    <p>Your claim <strong>{{ $claim->claim_ref }}</strong> for appointment <strong>{{ $claim->appointment->appointment_ref }}</strong> has been <strong>{{ ucfirst($statusLabel) }}</strong>.</p>
    @if($statusLabel === 'approved')
      <p>Approved amount: KES {{ number_format($claim->amount_approved,2) }}</p>
    @elseif($statusLabel === 'paid')
      <p>Payment amount: KES {{ number_format($claim->amount_paid,2) }}</p>
    @elseif($statusLabel === 'rejected')
      <p>Reason: {{ $claim->rejection_reason }}</p>
    @endif
    <p>Login to your dashboard for full details.</p>
  </div>
  <div class="foot">&copy; {{ date('Y') }} DaktariConnect</div>
</div>
</body>
</html>