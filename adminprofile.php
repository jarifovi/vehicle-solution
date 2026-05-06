<?php
session_start();
include 'config.php';
if(strlen($_SESSION['username'])==0){ header("Location: index.php"); exit(); }
$us=$_SESSION['username'];
$admin=mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM admin WHERE username='$us'"));
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Admin Profile — Vehicle Solution</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
  <link href="Css/css/modern.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
<div id="scroll-progress"></div>

<nav class="vs-navbar" id="navbar">
  <a href="adminhome.php" class="vs-brand"><i class="fas fa-car-side"></i> Vehicle Solution</a>
  <ul class="vs-nav-links" id="navLinks">
    <li><a href="adminhome.php">Dashboard</a></li>
    <li><a href="adminprofile.php" class="active">Profile</a></li>
    <li class="vs-dropdown">
      <a href="#" style="display:flex;align-items:center;gap:.4rem;">Reviews <i class="fas fa-chevron-down" style="font-size:.7rem"></i></a>
      <div class="vs-dropdown-menu">
        <a href="all_review.php"><i class="fas fa-envelope"></i> Contact Messages</a>
        <a href="shop_review.php"><i class="fas fa-star"></i> Customer Reviews</a>
      </div>
    </li>
    <li><a href="Homepage2.php" style="color:var(--danger)"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
  </ul>
  <button class="vs-mobile-toggle" id="mobileToggle"><i class="fas fa-bars"></i></button>
</nav>

<div class="page-header">
  <div class="container">
    <div class="section-label">Admin Settings</div>
    <h1>My <span style="background:linear-gradient(135deg,var(--primary),var(--accent));-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text">Profile</span></h1>
  </div>
</div>

<div class="container vs-section" style="padding-top:1rem">
  <div class="row g-4">
    <div class="col-lg-4 fade-in-up">
      <div class="glass-card text-center">
        <div class="profile-avatar-placeholder mb-3"><i class="fas fa-user-shield"></i></div>
        <h4><?= htmlspecialchars($admin['name']?:$us) ?></h4>
        <p style="color:var(--text-muted);font-size:.9rem;margin-bottom:1.5rem">System Administrator</p>
        <div style="background:rgba(255,255,255,.03);border-radius:10px;padding:1rem;text-align:left">
          <p style="margin-bottom:.5rem;font-size:.875rem"><i class="fas fa-envelope" style="color:var(--primary);margin-right:.5rem;width:16px"></i> <?= htmlspecialchars($admin['email']) ?></p>
          <p style="margin-bottom:.5rem;font-size:.875rem"><i class="fas fa-phone" style="color:var(--success);margin-right:.5rem;width:16px"></i> <?= htmlspecialchars($admin['number']) ?></p>
          <p style="margin-bottom:.5rem;font-size:.875rem"><i class="fas fa-id-card" style="color:var(--warning);margin-right:.5rem;width:16px"></i> <?= htmlspecialchars($admin['nid']) ?></p>
          <p style="margin-bottom:0;font-size:.875rem"><i class="fas fa-map-marker-alt" style="color:var(--accent);margin-right:.5rem;width:16px"></i> <?= htmlspecialchars($admin['address']) ?></p>
        </div>
      </div>
    </div>

    <div class="col-lg-8 fade-in-up" style="transition-delay:.1s">
      <div class="glass-card">
        <h5 style="margin-bottom:1.5rem;color:var(--primary)"><i class="fas fa-user-edit"></i> Edit Information</h5>
        <form method="post">
          <div class="row g-3">
            <div class="col-md-6 form-group-vs">
              <label class="form-label-vs">Full Name</label>
              <input type="text" name="name" class="form-control-vs" value="<?= htmlspecialchars($admin['name']) ?>" required>
            </div>
            <div class="col-md-6 form-group-vs">
              <label class="form-label-vs">NID Number</label>
              <input type="text" name="nid" class="form-control-vs" value="<?= htmlspecialchars($admin['nid']) ?>" required>
            </div>
            <div class="col-md-6 form-group-vs">
              <label class="form-label-vs">Phone Number</label>
              <input type="text" name="number" class="form-control-vs" value="<?= htmlspecialchars($admin['number']) ?>" required>
            </div>
            <div class="col-md-6 form-group-vs">
              <label class="form-label-vs">Email Address</label>
              <input type="email" name="email" class="form-control-vs" value="<?= htmlspecialchars($admin['email']) ?>" required>
            </div>
            <div class="col-12 form-group-vs">
              <label class="form-label-vs">Address</label>
              <input type="text" name="address" class="form-control-vs" value="<?= htmlspecialchars($admin['address']) ?>" required>
            </div>
          </div>
          <div style="margin-top:1.5rem;text-align:right">
            <button type="submit" name="update_profile" class="btn-primary-vs"><i class="fas fa-save"></i> Save Changes</button>
          </div>
        </form>

        <hr class="glow-divider" style="margin:2rem 0">

        <h5 style="margin-bottom:1.5rem;color:var(--danger)"><i class="fas fa-lock"></i> Change Password</h5>
        <form method="post">
          <div class="row g-3">
            <div class="col-md-4 form-group-vs">
              <label class="form-label-vs">Current Password</label>
              <input type="password" name="oldpassword" class="form-control-vs" required>
            </div>
            <div class="col-md-4 form-group-vs">
              <label class="form-label-vs">New Password</label>
              <input type="password" name="newpassword" class="form-control-vs" required>
            </div>
            <div class="col-md-4 form-group-vs">
              <label class="form-label-vs">Confirm Password</label>
              <input type="password" name="conpassword" class="form-control-vs" required>
            </div>
          </div>
          <div style="margin-top:1.5rem;text-align:right">
            <button type="submit" name="update_password" class="btn-danger-vs"><i class="fas fa-key"></i> Update Password</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<footer class="dev-footer" style="margin-top:4rem">
  <div class="container">
    <div class="dev-social-grid">
      <a href="mailto:jarifovi7@gmail.com" class="dev-social-item">
        <div class="dev-social-icon"><i class="fas fa-envelope"></i></div>
        <span class="dev-social-text">jarifovi7@gmail.com</span>
      </a>
      <a href="tel:+8801860275244" class="dev-social-item">
        <div class="dev-social-icon"><i class="fas fa-phone"></i></div>
        <span class="dev-social-text">+8801860275244</span>
      </a>
      <a href="#" class="dev-social-item">
        <div class="dev-social-icon"><i class="fab fa-linkedin-in"></i></div>
        <span class="dev-social-text">jarifovi7</span>
      </a>
      <a href="#" class="dev-social-item">
        <div class="dev-social-icon"><i class="fab fa-github"></i></div>
        <span class="dev-social-text">jarifovi</span>
      </a>
      <a href="#" class="dev-social-item">
        <div class="dev-social-icon"><i class="fab fa-facebook-f"></i></div>
        <span class="dev-social-text">panda.jarifovi</span>
      </a>
      <a href="#" class="dev-social-item">
        <div class="dev-social-icon"><i class="fab fa-instagram"></i></div>
        <span class="dev-social-text">panda.jarifovi</span>
      </a>
      <a href="#" class="dev-social-item">
        <div class="dev-social-icon"><i class="fab fa-twitter"></i></div>
        <span class="dev-social-text">jarifovi7</span>
      </a>
    </div>
    
    <div class="dev-footer-bottom">
      &copy; 2026 Md. Jariful Abedin Ovi. All rights reserved.
    </div>
  </div>
</footer>

<script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
<script>
window.addEventListener('scroll',()=>{
  document.getElementById('scroll-progress').style.width=((window.scrollY/(document.documentElement.scrollHeight-window.innerHeight))*100)+'%';
  document.getElementById('navbar').classList.toggle('scrolled',window.scrollY>50);
});
document.getElementById('mobileToggle').addEventListener('click',()=>document.getElementById('navLinks').classList.toggle('open'));
const obs=new IntersectionObserver(e=>e.forEach(x=>x.isIntersecting&&x.target.classList.add('visible')),{threshold:0.1});
document.querySelectorAll('.fade-in-up').forEach(el=>obs.observe(el));
</script>

<?php
if(isset($_POST['update_profile'])){
  $name = mysqli_real_escape_string($conn, $_POST['name']);
  $nid = mysqli_real_escape_string($conn, $_POST['nid']);
  $number = mysqli_real_escape_string($conn, $_POST['number']);
  $email = mysqli_real_escape_string($conn, $_POST['email']);
  $address = mysqli_real_escape_string($conn, $_POST['address']);
  $sql = mysqli_query($conn,"UPDATE admin SET name='$name', nid='$nid', number='$number', email='$email', address='$address' WHERE username='$us'");
  if($sql) echo '<script>Swal.fire({icon:"success",title:"Profile Updated",showConfirmButton:false,timer:2000}).then(()=>{window.location.href="adminprofile.php"});</script>';
  else echo '<script>Swal.fire({icon:"error",title:"Update Failed",showConfirmButton:false,timer:2000});</script>';
}
if(isset($_POST['update_password'])){
  $old = $_POST['oldpassword'];
  $new = $_POST['newpassword'];
  $con = $_POST['conpassword'];
  if($new !== $con){
    echo '<script>Swal.fire({icon:"error",title:"Passwords do not match",showConfirmButton:false,timer:2000});</script>';
  } else {
    if(password_verify($old, $admin['password'])){
      $hashed = password_hash($new, PASSWORD_DEFAULT);
      $sql = mysqli_query($conn,"UPDATE admin SET password='$hashed' WHERE username='$us'");
      if($sql) echo '<script>Swal.fire({icon:"success",title:"Password Updated",showConfirmButton:false,timer:2000}).then(()=>{window.location.href="adminprofile.php"});</script>';
      else echo '<script>Swal.fire({icon:"error",title:"Update Failed",showConfirmButton:false,timer:2000});</script>';
    } else {
      echo '<script>Swal.fire({icon:"error",title:"Incorrect Current Password",showConfirmButton:false,timer:2000});</script>';
    }
  }
}
?>
</body>
</html>
