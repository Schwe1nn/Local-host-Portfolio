<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Register</title>
  <link rel="stylesheet" href="/myportfolio/public/css/style.css">
</head>
<body>
  <div class="form-container">
    <h2>Create Account</h2>

    <?php if(isset($errors)): ?>
      <?php foreach($errors as $e): ?>
        <p class="error"><?= $e ?></p>
      <?php endforeach; ?>
    <?php endif; ?>

<form method="POST" action="http://localhost:8080/register">
      <?= csrf_field() ?>
      <input type="text" name="username" placeholder="Username" required>
      <input type="email" name="email" placeholder="Email" required>
      <input type="password" name="password" placeholder="Password" required>
      <button type="submit">Register</button>
    </form>
    <a href="/login">Already have an account? Login</a>
  </div>
</body>
</html>