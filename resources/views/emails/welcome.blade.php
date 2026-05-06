<!DOCTYPE html>
<html>
<head><meta charset="utf-8">
<style>
body{font-family:Arial,sans-serif;background:#f4f4f4;margin:0;padding:0}
.wrap{max-width:600px;margin:30px auto;background:#fff;border-radius:8px;overflow:hidden}
.hdr{background:#057a55;padding:30px;text-align:center}
.hdr h1{color:#fff;margin:0;font-size:22px}
.body{padding:30px}
.btn{display:inline-block;background:#057a55;color:#fff;padding:12px 28px;border-radius:6px;text-decoration:none;margin:16px 0}
.foot{background:#f4f4f4;padding:20px;text-align:center;color:#888;font-size:12px}
</style>
</head>
<body>
<div class="wrap">
  <div class="hdr"><h1>🏥 DaktariConnect</h1></div>
  <div class="body">
    <h2>Welcome, {{ $user->name }}!</h2>
    <p>Your account has been created successfully as a <strong>{{ ucfirst(str_replace('_',' ',$user->role)) }}</strong>.</p>
    @if($user->role==='patient')
    <p>You can now find SHA-accredited hospitals, book appointments, pay via M-Pesa, and track your health.</p>
    @elseif($user->role==='hospital_admin')
    <p>Your hospital portal is ready. Manage appointments, submit SHA claims, and handle disputes.</p>
    @endif
    <a href="{{ config('app.url') }}" class="btn">Go to DaktariConnect</a>
  </div>
  <div class="foot">&copy; {{ date('Y') }} DaktariConnect &bull; Nairobi, Kenya 🇰🇪</div>
</div>
</body>
</html>