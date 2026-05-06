<?php
session_start();
include 'config.php';
if(isset($_POST['signup'])){
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $number = mysqli_real_escape_string($conn, $_POST['number']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    
    // Check if email exists
    $check_query = "SELECT * FROM customer WHERE email='$email'";
    $check_result = mysqli_query($conn, $check_query);
    if(mysqli_num_rows($check_result) > 0){
        $err = "Email address is already registered!";
    } else {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $query = "INSERT INTO customer(name, email, number, address, password) VALUES ('$name', '$email', '$number', '$address', '$hashed_password')";
        $result = mysqli_query($conn, $query);
        if($result){
            $success = "Registration successful! You can now login.";
        } else {
            $err = "Registration failed. Please try again.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Customer Signup — Vehicle Solution</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
  <link href="Css/css/modern.css" rel="stylesheet">
</head>
<body>
<div class="auth-page">
  <div class="auth-card fade-in-up visible" style="max-width: 600px;">
    <div class="auth-icon" style="background:linear-gradient(135deg,#10b981,#059669);box-shadow:0 12px 30px rgba(16,185,129,.35)">
      <i class="fas fa-user-plus"></i>
    </div>
    <h2 class="auth-title">Customer Registration</h2>
    <p class="auth-sub">Create an account to find and review workshops</p>

    <?php if(isset($err)): ?>
    <div style="background:rgba(239,68,68,.1);border:1px solid rgba(239,68,68,.3);border-radius:10px;padding:.875rem 1rem;margin-bottom:1.25rem;color:#ef4444;font-size:.875rem;display:flex;align-items:center;gap:.5rem">
      <i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($err) ?>
    </div>
    <?php endif; ?>
    <?php if(isset($success)): ?>
    <div style="background:rgba(16,185,129,.1);border:1px solid rgba(16,185,129,.3);border-radius:10px;padding:.875rem 1rem;margin-bottom:1.25rem;color:var(--success);font-size:.875rem;display:flex;align-items:center;gap:.5rem">
      <i class="fas fa-check-circle"></i> <?= htmlspecialchars($success) ?>
    </div>
    <?php endif; ?>

    <form method="post">
      <div class="row g-3">
        <div class="col-md-6 form-group-vs">
          <label class="form-label-vs">Full Name</label>
          <input type="text" name="name" class="form-control-vs" placeholder="John Doe" required>
        </div>
        <div class="col-md-6 form-group-vs">
          <label class="form-label-vs">Email Address</label>
          <input type="email" name="email" class="form-control-vs" placeholder="your@email.com" required>
        </div>
        <div class="col-md-6 form-group-vs">
          <label class="form-label-vs">Phone Number</label>
          <input type="text" name="number" class="form-control-vs" placeholder="+8801XXXXXXXXX" pattern="^(\+8801|01)[3-9]\d{8}$" title="Valid Bangladeshi mobile number required" required>
        </div>
        <div class="col-md-6 form-group-vs">
          <label class="form-label-vs">Password</label>
          <input type="password" name="password" class="form-control-vs" placeholder="Create a strong password" required>
        </div>
        <div class="col-12 form-group-vs">
          <label class="form-label-vs">Address</label>
          <input type="text" name="address" class="form-control-vs" placeholder="Your full address" required>
        </div>
      </div>
      
      <button type="submit" name="signup" class="btn-success-vs" style="width:100%;justify-content:center;border-radius:10px;padding:1rem;font-size:1rem;margin-top:.5rem">
        Create Account <i class="fas fa-arrow-right"></i>
      </button>
    </form>

    <p style="text-align:center;margin-top:1.5rem;font-size:.9rem;color:var(--text-muted)">
      Already have an account? <a href="customer_login.php" style="color:var(--success)">Sign in</a>
    </p>
    <p style="text-align:center;margin-top:.5rem;font-size:.875rem">
      <a href="index.php" style="color:var(--text-muted)"><i class="fas fa-home" style="font-size:.75rem"></i> Back to Home</a>
    </p>
  </div>
</div>
</body>
</html>
