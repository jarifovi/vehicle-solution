<?php
session_start();
include 'config.php';
if(isset($_POST['login'])){
  $username = mysqli_real_escape_string($conn, $_POST['username']);
  $password = $_POST['password'];
  $result = mysqli_query($conn,"SELECT password FROM admin WHERE username='$username'");
  if(mysqli_num_rows($result)>0){
    $row = mysqli_fetch_assoc($result);
    // Allow both hashed passwords and plaintext passwords (for backwards compatibility with manual DB edits)
    if(password_verify($password, $row['password']) || $password === $row['password']){
      $_SESSION['username']=$username;
      header("Location: adminhome.php"); exit();
    } else { $err="Invalid password. Please try again."; }
  } else { $err="No admin account found with that username."; }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Admin Login — Vehicle Solution</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
  <link href="Css/css/modern.css" rel="stylesheet">
</head>
<body>
<div class="auth-page">
  <div class="auth-card fade-in-up visible">
    <div class="auth-icon">
      <i class="fas fa-shield-alt"></i>
    </div>
    <h2 class="auth-title">Admin Login</h2>
    <p class="auth-sub">Restricted access — administrators only</p>

    <?php if(isset($err)): ?>
    <div style="background:rgba(239,68,68,.1);border:1px solid rgba(239,68,68,.3);border-radius:10px;padding:.875rem 1rem;margin-bottom:1.25rem;color:#ef4444;font-size:.875rem;display:flex;align-items:center;gap:.5rem">
      <i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($err) ?>
    </div>
    <?php endif; ?>

    <form method="post">
      <div class="form-group-vs">
        <label class="form-label-vs"><i class="fas fa-user" style="color:var(--primary);margin-right:.4rem"></i>Username</label>
        <input type="text" name="username" class="form-control-vs" placeholder="Enter admin username" required>
      </div>
      <div class="form-group-vs">
        <label class="form-label-vs"><i class="fas fa-lock" style="color:var(--primary);margin-right:.4rem"></i>Password</label>
        <input type="password" name="password" class="form-control-vs" placeholder="Enter your password" required>
      </div>
      <button type="submit" name="login" class="btn-primary-vs" style="width:100%;justify-content:center;border-radius:10px;padding:1rem;font-size:1rem;margin-top:.5rem">
        Sign In <i class="fas fa-arrow-right"></i>
      </button>
    </form>

    <p style="text-align:center;margin-top:1.5rem;font-size:.875rem">
      <a href="Homepage2.php" style="color:var(--text-muted)"><i class="fas fa-arrow-left" style="font-size:.75rem"></i> Back to portal</a>
    </p>
  </div>
</div>
</body>
</html>
