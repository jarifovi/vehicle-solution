<?php
session_start();
include 'config.php';
if(isset($_POST['signup'])){
    $shopname = mysqli_real_escape_string($conn, $_POST['shopname']);
    $ownername = mysqli_real_escape_string($conn, $_POST['ownername']);
    $ownerNID = mysqli_real_escape_string($conn, $_POST['ownerNID']);
    $shopaddress = mysqli_real_escape_string($conn, $_POST['shopaddress']);
    $tradelicence = mysqli_real_escape_string($conn, $_POST['tradelicence']);
    $workshoptype = mysqli_real_escape_string($conn, $_POST['workshoptype']);
    $workshopnumber = mysqli_real_escape_string($conn, $_POST['workshopnumber']);
    $workshopservice = mysqli_real_escape_string($conn, $_POST['workshopservice']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    
    // Check if NID exists
    $check_query = "SELECT * FROM owner WHERE ownerNID='$ownerNID'";
    $check_result = mysqli_query($conn, $check_query);
    if(mysqli_num_rows($check_result) > 0){
        $err = "Owner NID is already registered!";
    } else {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $query = "INSERT INTO owner(shopname, ownername, ownerNID, shopaddress, tradelicence, workshoptype, workshopnumber, workshopservice, password, status) VALUES ('$shopname', '$ownername', '$ownerNID', '$shopaddress', '$tradelicence', '$workshoptype', '$workshopnumber', '$workshopservice', '$hashed_password', 'pending')";
        $result = mysqli_query($conn, $query);
        if($result){
            $success = "Registration successful! You can now login. Please wait for admin approval.";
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
  <title>Workshop Signup — Vehicle Solution</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
  <link href="Css/css/modern.css" rel="stylesheet">
</head>
<body>
<div class="auth-page" style="padding: 4rem 2rem;">
  <div class="auth-card fade-in-up visible" style="max-width: 800px;">
    <div class="auth-icon" style="background:linear-gradient(135deg,#00d4ff,#0099cc);box-shadow:0 12px 30px rgba(16,185,129,.35)">
      <i class="fas fa-store"></i>
    </div>
    <h2 class="auth-title">Workshop Registration</h2>
    <p class="auth-sub">List your workshop on our platform</p>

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
          <label class="form-label-vs">Shop Name</label>
          <input type="text" name="shopname" class="form-control-vs" placeholder="Enter workshop name" required>
        </div>
        <div class="col-md-6 form-group-vs">
          <label class="form-label-vs">Owner Name</label>
          <input type="text" name="ownername" class="form-control-vs" placeholder="Enter your full name" required>
        </div>
        <div class="col-md-6 form-group-vs">
          <label class="form-label-vs">Owner NID</label>
          <input type="text" name="ownerNID" class="form-control-vs" placeholder="Enter your NID number" required>
        </div>
        <div class="col-md-6 form-group-vs">
          <label class="form-label-vs">Trade Licence</label>
          <input type="text" name="tradelicence" class="form-control-vs" placeholder="Enter trade licence number" required>
        </div>
        <div class="col-md-6 form-group-vs">
          <label class="form-label-vs">Workshop Number</label>
          <input type="text" name="workshopnumber" class="form-control-vs" placeholder="+8801XXXXXXXXX" pattern="^\+880\d{10}$" title="Must start with +880 followed by 10 digits" required>
        </div>
        <div class="col-md-6 form-group-vs">
          <label class="form-label-vs">Workshop Type</label>
          <select name="workshoptype" class="form-control-vs" required>
            <option value="" disabled selected>Select vehicle type</option>
            <option value="Car">Car</option>
            <option value="Bike">Bike</option>
            <option value="Bus">Bus</option>
            <option value="Truck">Truck</option>
          </select>
        </div>
        <div class="col-12 form-group-vs">
          <label class="form-label-vs">Address</label>
          <input type="text" name="shopaddress" class="form-control-vs" placeholder="Enter full workshop address" required>
        </div>
        <div class="col-12 form-group-vs">
          <label class="form-label-vs">Services Offered</label>
          <input type="text" name="workshopservice" class="form-control-vs" placeholder="e.g., Engine Repair, Painting, Wash" required>
        </div>
        <div class="col-12 form-group-vs">
          <label class="form-label-vs">Password</label>
          <input type="password" name="password" class="form-control-vs" placeholder="Create a strong password" required>
        </div>
      </div>
      
      <button type="submit" name="signup" class="btn-glass" style="width:100%;justify-content:center;border-radius:10px;padding:1rem;font-size:1rem;margin-top:.5rem;border-color:var(--accent);color:var(--accent)">
        Register Workshop <i class="fas fa-arrow-right"></i>
      </button>
    </form>

    <p style="text-align:center;margin-top:1.5rem;font-size:.9rem;color:var(--text-muted)">
      Already have a workshop registered? <a href="owner_login.php" style="color:var(--accent)">Sign in</a>
    </p>
    <p style="text-align:center;margin-top:.5rem;font-size:.875rem">
      <a href="index.php" style="color:var(--text-muted)"><i class="fas fa-home" style="font-size:.75rem"></i> Back to Home</a>
    </p>
  </div>
</div>
</body>
</html>
