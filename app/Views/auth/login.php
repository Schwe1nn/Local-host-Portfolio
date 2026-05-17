<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login</title>
  <link rel="stylesheet" href="/myportfolio/public/css/style.css">
</head>
<body>
  <div class="form-container">
    <h2>Login</h2>

    <?php if(session()->getFlashdata('success')): ?>
      <p class="success"><?= session()->getFlashdata('success') ?></p>
    <?php endif; ?>

    <?php if(isset($error)): ?>
      <p class="error"><?= $error ?></p>
    <?php endif; ?>

    <form method="POST" action="http://localhost:8080/login">
      <?= csrf_field() ?>
      <input type="email" name="email" placeholder="Email" required>
      <input type="password" name="password" placeholder="Password" required>
      <button type="submit">Log In</button>
    </form>
    <a href="/register">No account? Register here</a>
  </div>
</body>
</html>