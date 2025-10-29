<!doctype html><html><head>
<meta charset="utf-8"><title>Login</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head><body class="p-4">
<div class="container" style="max-width:420px">
  <h3 class="mb-3">Login POS</h3>
  <?php if(!empty($err)): ?><div class="alert alert-danger"><?= esc($err) ?></div><?php endif; ?>
  <form method="post" action="/login">
    <div class="mb-3">
      <label class="form-label">Username</label>
      <input class="form-control" name="username" required autofocus>
    </div>
    <div class="mb-3">
      <label class="form-label">Password</label>
      <input type="password" class="form-control" name="password" required>
    </div>
    <button class="btn btn-primary w-100">Masuk</button>
  </form>
</div>
</body></html>
