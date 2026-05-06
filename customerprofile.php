<?php
session_start();
include 'config.php';
if(strlen($_SESSION['customeremail'])==0){ header("Location: index.php"); exit(); }
$id=$_SESSION['customeremail'];
$customer=mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM customer WHERE email='$id'"));
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Customer Profile — Vehicle Solution</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
  <link href="Css/css/modern.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
<div id="scroll-progress"></div>

<nav class="vs-navbar" id="navbar">
  <a href="customerhome.php" class="vs-brand"><i class="fas fa-car-side"></i> Vehicle Solution</a>
  <ul class="vs-nav-links" id="navLinks">
    <li><a href="customerhome.php">Home</a></li>
    <li><a href="customer_about.php">About</a></li>
    <li><a href="customerprofile.php" class="active">Profile</a></li>
    <li><a href="customer_contact.php">Contact</a></li>
    <li><a href="Homepage2.php" style="color:var(--danger)"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
  </ul>
  <button class="vs-mobile-toggle" id="mobileToggle"><i class="fas fa-bars"></i></button>
</nav>

<div class="page-header">
  <div class="container">
    <div class="section-label">Account Settings</div>
    <h1>My <span style="background:linear-gradient(135deg,#10b981,#059669);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text">Profile</span></h1>
  </div>
</div>

<div class="container vs-section" style="padding-top:1rem">
  <div class="row g-4">
    <div class="col-lg-4 fade-in-up">
      <div class="glass-card text-center">
        <form method="post" enctype="multipart/form-data">
          <?php if(!empty($customer['image'])): ?>
          <img src="./uploaded_img/<?= htmlspecialchars($customer['image']) ?>" class="profile-avatar mb-3" alt="Profile">
          <?php else: ?>
          <div class="profile-avatar-placeholder mb-3"><i class="fas fa-user"></i></div>
          <?php endif; ?>
          
          <h4><?= htmlspecialchars($customer['name']) ?></h4>
          <span class="badge-vs <?= $customer['status']=='active'?'badge-active':'badge-pending' ?> mb-3"><?= ucfirst($customer['status']??'pending') ?></span>
          
          <div style="margin:1rem 0">
            <label class="file-upload-label" style="width:100%;justify-content:center">
              <i class="fas fa-camera"></i> Change Photo
              <input type="file" name="update_image" accept="image/*">
            </label>
          </div>
          <button type="submit" name="update_img_btn" class="btn-success-vs" style="width:100%;justify-content:center;padding:.6rem"><i class="fas fa-upload"></i> Upload</button>
        </form>

        <div style="background:rgba(255,255,255,.03);border-radius:10px;padding:1rem;text-align:left;margin-top:1.5rem">
          <p style="margin-bottom:.5rem;font-size:.875rem"><i class="fas fa-envelope" style="color:var(--primary);margin-right:.5rem;width:16px"></i> <?= htmlspecialchars($customer['email']) ?></p>
          <p style="margin-bottom:.5rem;font-size:.875rem"><i class="fas fa-phone" style="color:var(--success);margin-right:.5rem;width:16px"></i> <?= htmlspecialchars($customer['number']) ?></p>
          <p style="margin-bottom:0;font-size:.875rem"><i class="fas fa-map-marker-alt" style="color:var(--accent);margin-right:.5rem;width:16px"></i> <?= htmlspecialchars($customer['address']) ?></p>
        </div>
      </div>
    </div>

    <div class="col-lg-8 fade-in-up" style="transition-delay:.1s">
      <div class="glass-card">
        <h5 style="margin-bottom:1.5rem;color:var(--success)"><i class="fas fa-user-edit"></i> Edit Information</h5>
        <form method="post">
          <div class="row g-3">
            <div class="col-md-6 form-group-vs">
              <label class="form-label-vs">Full Name</label>
              <input type="text" name="name" class="form-control-vs" value="<?= htmlspecialchars($customer['name']) ?>" required>
            </div>
            <div class="col-md-6 form-group-vs">
              <label class="form-label-vs">Phone Number</label>
              <input type="text" name="number" class="form-control-vs" value="<?= htmlspecialchars($customer['number']) ?>" required>
            </div>
            <div class="col-12 form-group-vs">
              <label class="form-label-vs">Email Address (Read Only)</label>
              <input type="email" class="form-control-vs" value="<?= htmlspecialchars($customer['email']) ?>" readonly style="opacity:0.7">
            </div>
            <div class="col-12 form-group-vs">
              <label class="form-label-vs">Address</label>
              <input type="text" name="address" class="form-control-vs" value="<?= htmlspecialchars($customer['address']) ?>" required>
            </div>
          </div>
          <div style="margin-top:1.5rem;text-align:right">
            <button type="submit" name="update_profile" class="btn-success-vs"><i class="fas fa-save"></i> Save Changes</button>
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
  $number = mysqli_real_escape_string($conn, $_POST['number']);
  $address = mysqli_real_escape_string($conn, $_POST['address']);
  $sql = mysqli_query($conn,"UPDATE customer SET name='$name', number='$number', address='$address' WHERE email='$id'");
  if($sql) echo '<script>Swal.fire({icon:"success",title:"Profile Updated",showConfirmButton:false,timer:2000}).then(()=>{window.location.href="customerprofile.php"});</script>';
  else echo '<script>Swal.fire({icon:"error",title:"Update Failed",showConfirmButton:false,timer:2000});</script>';
}
if(isset($_POST['update_password'])){
  $old = $_POST['oldpassword'];
  $new = $_POST['newpassword'];
  $con = $_POST['conpassword'];
  if($new !== $con){
    echo '<script>Swal.fire({icon:"error",title:"Passwords do not match",showConfirmButton:false,timer:2000});</script>';
  } else {
    if(password_verify($old, $customer['password'])){
      $hashed = password_hash($new, PASSWORD_DEFAULT);
      $sql = mysqli_query($conn,"UPDATE customer SET password='$hashed' WHERE email='$id'");
      if($sql) echo '<script>Swal.fire({icon:"success",title:"Password Updated",showConfirmButton:false,timer:2000}).then(()=>{window.location.href="customerprofile.php"});</script>';
      else echo '<script>Swal.fire({icon:"error",title:"Update Failed",showConfirmButton:false,timer:2000});</script>';
    } else {
      echo '<script>Swal.fire({icon:"error",title:"Incorrect Current Password",showConfirmButton:false,timer:2000});</script>';
    }
  }
}
if(isset($_POST['update_img_btn'])){
  if(!empty($_FILES['update_image']['name'])){
    $img_name = $_FILES['update_image']['name'];
    $img_size = $_FILES['update_image']['size'];
    $img_tmp_name = $_FILES['update_image']['tmp_name'];
    $img_folder = 'uploaded_img/'.$img_name;
    if($img_size > 2000000){
      echo '<script>Swal.fire({icon:"error",title:"Image too large (Max 2MB)",showConfirmButton:false,timer:2000});</script>';
    } else {
      if(move_uploaded_file($img_tmp_name, $img_folder)){
        mysqli_query($conn, "UPDATE customer SET image='$img_name' WHERE email='$id'");
        echo '<script>Swal.fire({icon:"success",title:"Photo Updated",showConfirmButton:false,timer:2000}).then(()=>{window.location.href="customerprofile.php"});</script>';
      } else {
        echo '<script>Swal.fire({icon:"error",title:"Upload Failed",showConfirmButton:false,timer:2000});</script>';
      }
    }
  }
}
?>
</body>
</html>
