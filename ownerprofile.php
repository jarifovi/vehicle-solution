<?php
session_start();
include 'config.php';
if(strlen($_SESSION['ownerNID'])==0){ header("Location: index.php"); exit(); }
$id=$_SESSION['ownerNID'];
$owner=mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM owner WHERE ownerNID='$id'"));
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Workshop Profile — Vehicle Solution</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
  <link href="Css/css/modern.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
<div id="scroll-progress"></div>

<nav class="vs-navbar" id="navbar">
  <a href="ownerhome.php" class="vs-brand"><i class="fas fa-car-side"></i> Vehicle Solution</a>
  <ul class="vs-nav-links" id="navLinks">
    <li><a href="ownerhome.php">Dashboard</a></li>
    <li><a href="ownerprofile.php" class="active">Profile</a></li>
    <li><a href="see_review.php">Reviews</a></li>
    <li><a href="owner_about.php">About</a></li>
    <li><a href="owner_contact.php">Contact</a></li>
    <li><a href="Homepage2.php" style="color:var(--danger)"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
  </ul>
  <button class="vs-mobile-toggle" id="mobileToggle"><i class="fas fa-bars"></i></button>
</nav>

<div class="page-header">
  <div class="container">
    <div class="section-label">Workshop Settings</div>
    <h1>Shop <span style="background:linear-gradient(135deg,var(--accent),#0099cc);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text">Profile</span></h1>
  </div>
</div>

<div class="container vs-section" style="padding-top:1rem">
  <div class="row g-4">
    <div class="col-lg-4 fade-in-up">
      <div class="glass-card text-center mb-4">
        <div class="profile-avatar-placeholder mb-3" style="background:linear-gradient(135deg,var(--accent),#0099cc);border-color:var(--accent);box-shadow:0 0 30px rgba(16,185,129,.3)"><i class="fas fa-store"></i></div>
        <h4><?= htmlspecialchars($owner['shopname']) ?></h4>
        <p style="color:var(--text-muted);font-size:.9rem;margin-bottom:1rem"><?= htmlspecialchars($owner['ownername']) ?></p>
        <span class="badge-vs <?= $owner['status']=='active'?'badge-active':'badge-pending' ?> mb-3"><?= ucfirst($owner['status']??'pending') ?></span>
        
        <div style="background:rgba(255,255,255,.03);border-radius:10px;padding:1rem;text-align:left;margin-top:1.5rem">
          <p style="margin-bottom:.5rem;font-size:.875rem"><i class="fas fa-id-card" style="color:var(--primary);margin-right:.5rem;width:16px"></i> <?= htmlspecialchars($owner['ownerNID']) ?></p>
          <p style="margin-bottom:.5rem;font-size:.875rem"><i class="fas fa-phone" style="color:var(--success);margin-right:.5rem;width:16px"></i> <?= htmlspecialchars($owner['workshopnumber']) ?></p>
          <p style="margin-bottom:.5rem;font-size:.875rem"><i class="fas fa-car" style="color:var(--warning);margin-right:.5rem;width:16px"></i> <?= htmlspecialchars($owner['workshoptype']) ?></p>
          <p style="margin-bottom:0;font-size:.875rem"><i class="fas fa-map-marker-alt" style="color:var(--accent);margin-right:.5rem;width:16px"></i> <?= htmlspecialchars($owner['shopaddress']) ?></p>
        </div>
      </div>

      <div class="glass-card">
        <h6 style="margin-bottom:1rem;color:var(--accent)"><i class="fas fa-images"></i> Upload Shop Photos</h6>
        <form action="" method="post" enctype="multipart/form-data">
          <div style="margin-bottom:1rem">
            <label class="file-upload-label" style="width:100%;justify-content:center;border-color:var(--accent);color:var(--accent)">
              <i class="fas fa-camera"></i> Select Image
              <input type="file" name="image" accept="image/*" required>
            </label>
          </div>
          <button type="submit" name="submit_img" class="btn-glass" style="width:100%;justify-content:center;padding:.6rem;border-color:var(--accent);color:var(--accent)"><i class="fas fa-upload"></i> Upload Photo</button>
        </form>
      </div>
    </div>

    <div class="col-lg-8 fade-in-up" style="transition-delay:.1s">
      <div class="glass-card mb-4">
        <h5 style="margin-bottom:1.5rem;color:var(--accent)"><i class="fas fa-edit"></i> Edit Shop Details</h5>
        <form method="post">
          <div class="row g-3">
            <div class="col-md-6 form-group-vs">
              <label class="form-label-vs">Shop Name</label>
              <input type="text" name="shopname" class="form-control-vs" value="<?= htmlspecialchars($owner['shopname']) ?>" required>
            </div>
            <div class="col-md-6 form-group-vs">
              <label class="form-label-vs">Owner Name</label>
              <input type="text" name="ownername" class="form-control-vs" value="<?= htmlspecialchars($owner['ownername']) ?>" required>
            </div>
            <div class="col-md-6 form-group-vs">
              <label class="form-label-vs">Trade Licence</label>
              <input type="text" name="tradelicence" class="form-control-vs" value="<?= htmlspecialchars($owner['tradelicence']) ?>" required>
            </div>
            <div class="col-md-6 form-group-vs">
              <label class="form-label-vs">Contact Number</label>
              <input type="text" name="workshopnumber" class="form-control-vs" value="<?= htmlspecialchars($owner['workshopnumber']) ?>" required>
            </div>
            <div class="col-md-6 form-group-vs">
              <label class="form-label-vs">Workshop Type</label>
              <select name="workshoptype" class="form-control-vs" required>
                <option value="Car" <?= $owner['workshoptype']=='Car'?'selected':'' ?>>Car</option>
                <option value="Bike" <?= $owner['workshoptype']=='Bike'?'selected':'' ?>>Bike</option>
                <option value="Bus" <?= $owner['workshoptype']=='Bus'?'selected':'' ?>>Bus</option>
                <option value="Truck" <?= $owner['workshoptype']=='Truck'?'selected':'' ?>>Truck</option>
              </select>
            </div>
            <div class="col-md-6 form-group-vs">
              <label class="form-label-vs">NID Number (Read Only)</label>
              <input type="text" class="form-control-vs" value="<?= htmlspecialchars($owner['ownerNID']) ?>" readonly style="opacity:0.7">
            </div>
            <div class="col-12 form-group-vs">
              <label class="form-label-vs">Address</label>
              <input type="text" name="shopaddress" class="form-control-vs" value="<?= htmlspecialchars($owner['shopaddress']) ?>" required>
            </div>
            <div class="col-12 form-group-vs">
              <label class="form-label-vs">Services Offered</label>
              <input type="text" name="workshopservice" class="form-control-vs" value="<?= htmlspecialchars($owner['workshopservice']) ?>" required>
            </div>
          </div>
          <div style="margin-top:1.5rem;text-align:right">
            <button type="submit" name="update_profile" class="btn-glass" style="border-color:var(--accent);color:var(--accent)"><i class="fas fa-save"></i> Save Changes</button>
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
      
      <!-- Shop Images Gallery -->
      <div class="glass-card">
        <h5 style="margin-bottom:1.5rem;color:var(--accent)"><i class="fas fa-images"></i> Shop Gallery</h5>
        <div class="row g-3">
          <?php
          $imgs = mysqli_query($conn,"SELECT * FROM shopimage WHERE ownerNID='$id'");
          if(mysqli_num_rows($imgs)>0):
            while($img=mysqli_fetch_assoc($imgs)):
          ?>
          <div class="col-sm-6 col-md-4">
            <div style="border-radius:10px;overflow:hidden;border:1px solid var(--glass-border);position:relative;padding-bottom:75%">
              <img src="shop_img/<?= htmlspecialchars($img['image']) ?>" style="position:absolute;top:0;left:0;width:100%;height:100%;object-fit:cover" alt="Shop Image">
            </div>
          </div>
          <?php endwhile; else: ?>
          <div class="col-12 text-center" style="padding:2rem">
            <p style="color:var(--text-muted);margin:0"><i class="fas fa-image mb-2" style="font-size:2rem;opacity:.5;display:block"></i> No photos uploaded yet.</p>
          </div>
          <?php endif; ?>
        </div>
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
  $shopname = mysqli_real_escape_string($conn, $_POST['shopname']);
  $ownername = mysqli_real_escape_string($conn, $_POST['ownername']);
  $tradelicence = mysqli_real_escape_string($conn, $_POST['tradelicence']);
  $workshopnumber = mysqli_real_escape_string($conn, $_POST['workshopnumber']);
  $workshoptype = mysqli_real_escape_string($conn, $_POST['workshoptype']);
  $shopaddress = mysqli_real_escape_string($conn, $_POST['shopaddress']);
  $workshopservice = mysqli_real_escape_string($conn, $_POST['workshopservice']);
  
  $sql = mysqli_query($conn,"UPDATE owner SET shopname='$shopname', ownername='$ownername', tradelicence='$tradelicence', workshopnumber='$workshopnumber', workshoptype='$workshoptype', shopaddress='$shopaddress', workshopservice='$workshopservice' WHERE ownerNID='$id'");
  if($sql) echo '<script>Swal.fire({icon:"success",title:"Profile Updated",showConfirmButton:false,timer:2000}).then(()=>{window.location.href="ownerprofile.php"});</script>';
  else echo '<script>Swal.fire({icon:"error",title:"Update Failed",showConfirmButton:false,timer:2000});</script>';
}
if(isset($_POST['update_password'])){
  $old = $_POST['oldpassword'];
  $new = $_POST['newpassword'];
  $con = $_POST['conpassword'];
  if($new !== $con){
    echo '<script>Swal.fire({icon:"error",title:"Passwords do not match",showConfirmButton:false,timer:2000});</script>';
  } else {
    if(password_verify($old, $owner['password'])){
      $hashed = password_hash($new, PASSWORD_DEFAULT);
      $sql = mysqli_query($conn,"UPDATE owner SET password='$hashed' WHERE ownerNID='$id'");
      if($sql) echo '<script>Swal.fire({icon:"success",title:"Password Updated",showConfirmButton:false,timer:2000}).then(()=>{window.location.href="ownerprofile.php"});</script>';
      else echo '<script>Swal.fire({icon:"error",title:"Update Failed",showConfirmButton:false,timer:2000});</script>';
    } else {
      echo '<script>Swal.fire({icon:"error",title:"Incorrect Current Password",showConfirmButton:false,timer:2000});</script>';
    }
  }
}
if(isset($_POST['submit_img'])){
  $img_name = $_FILES['image']['name'];
  $img_size = $_FILES['image']['size'];
  $img_tmp_name = $_FILES['image']['tmp_name'];
  $img_folder = 'shop_img/'.$img_name;
  if($img_size > 5000000){
    echo '<script>Swal.fire({icon:"error",title:"Image too large (Max 5MB)",showConfirmButton:false,timer:2000});</script>';
  } else {
    if(move_uploaded_file($img_tmp_name, $img_folder)){
      mysqli_query($conn, "INSERT INTO shopimage (ownerNID, image) VALUES ('$id', '$img_name')");
      echo '<script>Swal.fire({icon:"success",title:"Photo Uploaded",showConfirmButton:false,timer:2000}).then(()=>{window.location.href="ownerprofile.php"});</script>';
    } else {
      echo '<script>Swal.fire({icon:"error",title:"Upload Failed",showConfirmButton:false,timer:2000});</script>';
    }
  }
}
?>
</body>
</html>
