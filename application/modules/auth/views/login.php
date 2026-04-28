<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Sign In — Manufacturing ERP</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
body{font-family:'Plus Jakarta Sans',sans-serif;min-height:100vh;background:#0F1117;display:flex;align-items:center;justify-content:center}
.wrap{width:100%;max-width:420px;padding:1.5rem}
.card{background:#1A1D27;border:1px solid #2A2D3A;border-radius:16px;padding:2.5rem}
.logo{width:48px;height:48px;background:linear-gradient(135deg,#3B82F6,#1D4ED8);border-radius:12px;display:flex;align-items:center;justify-content:center;margin:0 auto 1.25rem;font-size:20px;font-weight:700;color:#fff}
h1{text-align:center;font-size:20px;font-weight:700;color:#F1F5F9;margin-bottom:4px}
.sub{text-align:center;font-size:13px;color:#64748B;margin-bottom:1.75rem}
.err{background:#450A0A;border:1px solid #7F1D1D;color:#FCA5A5;border-radius:8px;padding:10px 14px;font-size:13px;margin-bottom:1.25rem}
label{display:block;font-size:12px;font-weight:500;color:#94A3B8;margin-bottom:5px}
input{width:100%;background:#0F1117;border:1px solid #2A2D3A;border-radius:8px;padding:10px 12px;font-size:13px;color:#F1F5F9;font-family:inherit;outline:none;transition:border .15s}
input:focus{border-color:#3B82F6}
.mb{margin-bottom:1rem}
.pw-wrap{position:relative}
.pw-wrap input{padding-right:38px}
.eye{position:absolute;right:10px;top:50%;transform:translateY(-50%);background:none;border:none;color:#64748B;cursor:pointer;font-size:14px}
.btn{width:100%;background:linear-gradient(135deg,#3B82F6,#1D4ED8);border:none;border-radius:8px;padding:11px;font-size:14px;font-weight:600;color:#fff;font-family:inherit;cursor:pointer;margin-top:4px;transition:opacity .15s}
.btn:hover{opacity:.9}
.demo{background:#0F1117;border:1px solid #1E293B;border-radius:8px;padding:12px 14px;font-size:11px;color:#64748B;margin-top:1.25rem;line-height:1.8}
.demo strong{color:#94A3B8}
</style>
</head>
<body>
<div class="wrap">
  <div class="card">
    <div class="logo">⚙</div>
    <h1>Manufacturing ERP</h1>
    <p class="sub">Sign in to continue</p>

    <?php if ($error): ?>
    <div class="err">⚠ <?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <?= form_open(base_url('auth/login')) ?>
      <div class="mb">
        <label>Email address</label>
        <input type="email" name="email" value="<?= set_value('email','admin@factory.com') ?>" required autofocus>
      </div>
      <div class="mb">
        <label>Password</label>
        <div class="pw-wrap">
          <input type="password" name="password" id="pw" value="admin123" required>
          <button type="button" class="eye" onclick="togglePw()">👁</button>
        </div>
      </div>
      <button type="submit" class="btn">Sign In →</button>
    <?= form_close() ?>

    <div class="demo">
      <strong>Demo credentials</strong><br>
      Email: <strong>admin@factory.com</strong><br>
      Password: <strong>admin123</strong>
    </div>
  </div>
</div>
<script>
function togglePw(){
  const p=document.getElementById('pw');
  p.type=p.type==='password'?'text':'password';
}
</script>
</body>
</html>
