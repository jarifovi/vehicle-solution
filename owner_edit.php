<?php
session_start();
include 'config.php';
if(!isset($_GET['ownerNID']) && !isset($_SESSION['ownerNID'])){ header("Location: view_owner.php"); exit(); }
if(isset($_GET['ownerNID'])) $_SESSION['ownerNID'] = $_GET['ownerNID'];
$id = $_SESSION['ownerNID'];
$owner=mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM owner WHERE ownerNID='$id'"));
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Edit Workshop — Vehicle Solution</title>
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
    <li><a href="view_owner.php" class="active">Workshops</a></li>
    <li><a href="view_customer.php">Customers</a></li>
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
        <h1>Edit <span style="background:linear-gradient(135deg,var(--primary),var(--accent));-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text">Workshop</span></h1>
      </div>
      <a href="view_owner.php" class="btn-glass"><i class="fas fa-arrow-left"></i> Back to Workshops</a>
    </div>
  </div>
</div>

<div class="container vs-section" style="padding-top:1rem">
  <div class="row justify-content-center fade-in-up">
    <div class="col-lg-8">
      <div class="glass-card">
        <h4 style="margin-bottom:1.5rem"><i class="fas fa-store" style="color:var(--accent);margin-right:.5rem"></i> <?= htmlspecialchars($owner['shopname']) ?> Info</h4>
        
        <form method="post">
          <div class="row g-3">
            <div class="col-md-6 form-group-vs">
              <label class="form-label-vs">Shop Name</label>
              <input type="text" class="form-control-vs" value="<?= htmlspecialchars($owner['shopname']) ?>" readonly>
            </div>
            <div class="col-md-6 form-group-vs">
              <label class="form-label-vs">Owner Name</label>
              <input type="text" class="form-control-vs" value="<?= htmlspecialchars($owner['ownername']) ?>" readonly>
            </div>
            <div class="col-md-6 form-group-vs">
              <label class="form-label-vs">Owner NID</label>
              <input type="text" class="form-control-vs" value="<?= htmlspecialchars($owner['ownerNID']) ?>" readonly>
            </div>
            <div class="col-md-6 form-group-vs">
              <label class="form-label-vs">Trade Licence</label>
              <input type="text" class="form-control-vs" value="<?= htmlspecialchars($owner['tradelicence']) ?>" readonly>
            </div>
            <div class="col-md-6 form-group-vs">
              <label class="form-label-vs">Workshop Number</label>
              <input type="text" class="form-control-vs" value="<?= htmlspecialchars($owner['workshopnumber']) ?>" readonly>
            </div>
            <div class="col-md-6 form-group-vs">
              <label class="form-label-vs">Workshop Type</label>
              <input type="text" class="form-control-vs" value="<?= htmlspecialchars($owner['workshoptype']) ?>" readonly>
            </div>
            <div class="col-12 form-group-vs">
              <label class="form-label-vs">Address</label>
              <input type="text" class="form-control-vs" value="<?= htmlspecialchars($owner['shopaddress']) ?>" readonly>
            </div>
            <div class="col-12 form-group-vs">
              <label class="form-label-vs">Services</label>
              <input type="text" class="form-control-vs" value="<?= htmlspecialchars($owner['workshopservice']) ?>" readonly>
            </div>
            
            <hr class="glow-divider" style="margin:1.5rem 0">
            
            <div class="col-12 form-group-vs">
              <label class="form-label-vs"><i class="fas fa-toggle-on" style="color:var(--success);margin-right:.4rem"></i>Update Status</label>
              <select name="status" class="form-control-vs" required style="border-color:var(--primary);background:rgba(14,165,233,0.05)">
                <option value="pending" <?= $owner['status']=='pending'?'selected':'' ?>>Pending</option>
                <option value="active" <?= $owner['status']=='active'?'selected':'' ?>>Active</option>
                <option value="inactive" <?= $owner['status']=='inactive'?'selected':'' ?>>Inactive</option>
              </select>
            </div>
          </div>
          
          <div style="margin-top:2rem;display:flex;gap:1rem;justify-content:flex-end">
            <button type="submit" name="update" class="btn-primary-vs"><i class="fas fa-save"></i> Save Changes</button>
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
  $sql = mysqli_query($conn, "UPDATE owner SET status='$status' WHERE ownerNID='$id'");
  if($sql){
    echo '<script>Swal.fire({icon: "success", title: "Status updated", showConfirmButton: false, timer: 2000}).then(()=>{window.location.href="view_owner.php";});</script>';
  }else{
    echo '<script>Swal.fire({icon: "error", title: "Update failed", showConfirmButton: false, timer: 2000});</script>';
  }
}
?>
</body>
</html>
