<?php
session_start();
include 'config.php';
if(isset($_POST['login'])){
  $nid = mysqli_real_escape_string($conn, $_POST['ownerNID']);
  $password = $_POST['password'];
  $result = mysqli_query($conn,"SELECT password FROM owner WHERE ownerNID='$nid'");
  if(mysqli_num_rows($result)>0){
    $row = mysqli_fetch_assoc($result);
    if(password_verify($password,$row['password'])){
      $_SESSION['ownerNID']=$nid;
      header("Location: ownerhome.php"); exit();
    } else { $err="Invalid password. Please try again."; }
  } else { $err="No workshop account found with that NID."; }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Workshop Login — Vehicle Solution</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
  <link href="Css/css/modern.css" rel="stylesheet">
</head>
<body>
<div class="auth-page">
  <div class="auth-card fade-in-up visible">
    <div class="auth-icon" style="background:linear-gradient(135deg,#00d4ff,#0099cc);box-shadow:0 12px 30px rgba(16,185,129,.35)">
      <i class="fas fa-wrench"></i>
    </div>
    <h2 class="auth-title">Workshop Login</h2>
    <p class="auth-sub">Access your workshop dashboard</p>

    <?php if(isset($err)): ?>
    <div style="background:rgba(239,68,68,.1);border:1px solid rgba(239,68,68,.3);border-radius:10px;padding:.875rem 1rem;margin-bottom:1.25rem;color:#ef4444;font-size:.875rem;display:flex;align-items:center;gap:.5rem">
      <i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($err) ?>
    </div>
    <?php endif; ?>

    <form method="post">
      <div class="form-group-vs">
        <label class="form-label-vs"><i class="fas fa-id-card" style="color:var(--accent);margin-right:.4rem"></i>Owner NID</label>
        <input type="text" name="ownerNID" class="form-control-vs" placeholder="Enter your NID number" required>
      </div>
      <div class="form-group-vs">
        <label class="form-label-vs"><i class="fas fa-lock" style="color:var(--accent);margin-right:.4rem"></i>Password</label>
        <input type="password" name="password" class="form-control-vs" placeholder="Enter your password" required>
      </div>
      <button type="submit" name="login" class="btn-glass" style="width:100%;justify-content:center;border-radius:10px;padding:1rem;font-size:1rem;margin-top:.5rem;border-color:var(--accent);color:var(--accent)">
        Sign In <i class="fas fa-arrow-right"></i>
      </button>
    </form>

    <p style="text-align:center;margin-top:1.5rem;font-size:.9rem;color:var(--text-muted)">
      New workshop? <a href="owner_signup.php" style="color:var(--accent)">Register here</a>
    </p>
    <p style="text-align:center;margin-top:.5rem;font-size:.875rem">
      <a href="Homepage2.php" style="color:var(--text-muted)"><i class="fas fa-arrow-left" style="font-size:.75rem"></i> Back to portal</a>
    </p>
  </div>
</div>
</body>
</html>
