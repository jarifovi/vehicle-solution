<?php
session_start();
include 'config.php';
if(!isset($_GET['customeremail']) && !isset($_SESSION['customeremail_edit'])){ header("Location: view_customer.php"); exit(); }
if(isset($_GET['customeremail'])) $_SESSION['customeremail_edit'] = $_GET['customeremail'];
$id = $_SESSION['customeremail_edit'];
$customer=mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM customer WHERE email='$id'"));
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Edit Customer — Vehicle Solution</title>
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
    <li><a href="view_owner.php">Workshops</a></li>
    <li><a href="view_customer.php" class="active">Customers</a></li>
    <li><a href="adminprofile.php">Profile</a></li>
    <li><a href="Homepage2.php" style="color:var(--danger)"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
  </ul>
  <button class="vs-mobile-toggle" id="mobileToggle"><i class="fas fa-bars"></i></button>
</nav>

<div class="page-header">
  <div class="container">
    <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:1rem">
      <div>
        <div class="section-label">Admin Panel</div>
        <h1>Edit <span style="background:linear-gradient(135deg,#10b981,#059669);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text">Customer</span></h1>
      </div>
      <a href="view_customer.php" class="btn-glass"><i class="fas fa-arrow-left"></i> Back to Customers</a>
    </div>
  </div>
</div>

<div class="container vs-section" style="padding-top:1rem">
  <div class="row justify-content-center fade-in-up">
    <div class="col-lg-8">
      <div class="glass-card">
        <div style="display:flex;align-items:center;gap:1rem;margin-bottom:1.5rem">
          <?php if(!empty($customer['image'])): ?>
            <img src="./uploaded_img/<?= htmlspecialchars($customer['image']) ?>" style="width:60px;height:60px;border-radius:50%;object-fit:cover;border:2px solid var(--success)">
          <?php else: ?>
            <div style="width:60px;height:60px;border-radius:50%;background:linear-gradient(135deg,#10b981,#059669);display:flex;align-items:center;justify-content:center;font-size:1.5rem;color:#fff"><i class="fas fa-user"></i></div>
          <?php endif; ?>
          <h4 style="margin:0"><?= htmlspecialchars($customer['name']) ?></h4>
        </div>
        
        <form method="post">
          <div class="row g-3">
            <div class="col-md-6 form-group-vs">
              <label class="form-label-vs">Name</label>
              <input type="text" class="form-control-vs" value="<?= htmlspecialchars($customer['name']) ?>" readonly>
            </div>
            <div class="col-md-6 form-group-vs">
              <label class="form-label-vs">Email</label>
              <input type="text" class="form-control-vs" value="<?= htmlspecialchars($customer['email']) ?>" readonly>
            </div>
            <div class="col-md-6 form-group-vs">
              <label class="form-label-vs">Phone Number</label>
              <input type="text" class="form-control-vs" value="<?= htmlspecialchars($customer['number']) ?>" readonly>
            </div>
            <div class="col-12 form-group-vs">
              <label class="form-label-vs">Address</label>
              <input type="text" class="form-control-vs" value="<?= htmlspecialchars($customer['address']) ?>" readonly>
            </div>
            
            <hr class="glow-divider" style="margin:1.5rem 0">
            
            <div class="col-12 form-group-vs">
              <label class="form-label-vs"><i class="fas fa-toggle-on" style="color:var(--success);margin-right:.4rem"></i>Update Status</label>
              <select name="status" class="form-control-vs" required style="border-color:var(--success);background:rgba(16,185,129,0.05)">
                <option value="pending" <?= $customer['status']=='pending'?'selected':'' ?>>Pending</option>
                <option value="active" <?= $customer['status']=='active'?'selected':'' ?>>Active</option>
                <option value="inactive" <?= $customer['status']=='inactive'?'selected':'' ?>>Inactive</option>
              </select>
            </div>
          </div>
          
          <div style="margin-top:2rem;display:flex;gap:1rem;justify-content:flex-end">
            <button type="submit" name="update" class="btn-success-vs"><i class="fas fa-save"></i> Save Changes</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<footer class="vs-footer" style="margin-top:3rem">
  <div class="container">
    <hr class="footer-divider" style="margin-top:0">
    <p class="footer-bottom">&copy; 2024 Vehicle Solution. All rights reserved.</p>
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
if(isset($_POST['update'])){
  $status = mysqli_real_escape_string($conn, $_POST['status']);
  $sql = mysqli_query($conn, "UPDATE customer SET status='$status' WHERE email='$id'");
  if($sql){
    echo '<script>Swal.fire({icon: "success", title: "Status updated", showConfirmButton: false, timer: 2000}).then(()=>{window.location.href="view_customer.php";});</script>';
  }else{
    echo '<script>Swal.fire({icon: "error", title: "Update failed", showConfirmButton: false, timer: 2000});</script>';
  }
}
?>
</body>
</html>
