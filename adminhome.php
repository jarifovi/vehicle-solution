<?php
session_start();
include 'config.php';
if(strlen($_SESSION['username'])==0){ header("Location: index.php"); exit(); }
$us=$_SESSION['username'];
$admin=mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM admin WHERE username='$us'"));
$ownerCount=mysqli_fetch_array(mysqli_query($conn,"SELECT COUNT(*) FROM owner"))[0];
$custCount=mysqli_fetch_array(mysqli_query($conn,"SELECT COUNT(*) FROM customer"))[0];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Admin Dashboard — Vehicle Solution</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
  <link href="Css/css/modern.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
<div id="scroll-progress"></div>

<!-- NAVBAR -->
<nav class="vs-navbar" id="navbar">
  <a href="adminhome.php" class="vs-brand"><i class="fas fa-car-side"></i> Vehicle Solution</a>
  <ul class="vs-nav-links" id="navLinks">
    <li><a href="adminhome.php" class="active">Dashboard</a></li>
    <li><a href="adminprofile.php">Profile</a></li>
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

<!-- PAGE HEADER -->
<div class="page-header">
  <div class="container">
    <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:1rem;">
      <div>
        <div class="section-label">Admin Dashboard</div>
        <h1>Welcome back, <span style="background:linear-gradient(135deg,var(--primary),var(--accent));-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text"><?= htmlspecialchars($admin['name']?:$us) ?></span> 👋</h1>
        <p style="margin-top:.25rem;font-size:.9rem">Here's what's happening with Vehicle Solution today.</p>
      </div>
      <div style="display:flex;gap:.75rem;flex-wrap:wrap">
        <a href="view_owner.php" class="btn-primary-vs"><i class="fas fa-wrench"></i> Workshops</a>
        <a href="view_customer.php" class="btn-glass"><i class="fas fa-users"></i> Customers</a>
      </div>
    </div>
  </div>
</div>

<!-- STATS -->
<div class="container vs-section" style="padding-top:2rem">
  <div class="row g-4">
    <div class="col-md-4 fade-in-up">
      <div class="stat-card">
        <div class="stat-icon"><i class="fas fa-store"></i></div>
        <div class="stat-number"><?= $ownerCount ?></div>
        <p style="margin-top:.5rem;color:var(--text-secondary);font-weight:500">Registered Workshops</p>
        <a href="view_owner.php" style="font-size:.8rem;color:var(--primary);display:inline-flex;align-items:center;gap:.3rem;margin-top:.75rem">View all <i class="fas fa-arrow-right" style="font-size:.7rem"></i></a>
      </div>
    </div>
    <div class="col-md-4 fade-in-up" style="transition-delay:.1s">
      <div class="stat-card">
        <div class="stat-icon" style="background:linear-gradient(135deg,#00d4ff,#0099cc);box-shadow:0 8px 20px rgba(16,185,129,.3)"><i class="fas fa-users"></i></div>
        <div class="stat-number" style="background:linear-gradient(135deg,var(--accent),#0099cc);-webkit-background-clip:text;background-clip:text;"><?= $custCount ?></div>
        <p style="margin-top:.5rem;color:var(--text-secondary);font-weight:500">Total Customers</p>
        <a href="view_customer.php" style="font-size:.8rem;color:var(--accent);display:inline-flex;align-items:center;gap:.3rem;margin-top:.75rem">View all <i class="fas fa-arrow-right" style="font-size:.7rem"></i></a>
      </div>
    </div>
    <div class="col-md-4 fade-in-up" style="transition-delay:.2s">
      <div class="stat-card">
        <div class="stat-icon" style="background:linear-gradient(135deg,#f59e0b,#d97706);box-shadow:0 8px 20px rgba(245,158,11,.3)"><i class="fas fa-star"></i></div>
        <div class="stat-number" style="background:linear-gradient(135deg,#f59e0b,#d97706);-webkit-background-clip:text;background-clip:text;">
          <?php $r=mysqli_fetch_array(mysqli_query($conn,"SELECT COUNT(*) FROM review")); echo $r[0]??0; ?>
        </div>
        <p style="margin-top:.5rem;color:var(--text-secondary);font-weight:500">Customer Reviews</p>
        <a href="shop_review.php" style="font-size:.8rem;color:#f59e0b;display:inline-flex;align-items:center;gap:.3rem;margin-top:.75rem">View all <i class="fas fa-arrow-right" style="font-size:.7rem"></i></a>
      </div>
    </div>
  </div>

  <!-- Quick Actions -->
  <h3 style="margin:3rem 0 1.5rem;font-size:1.25rem">Quick Actions</h3>
  <div class="row g-3">
    <div class="col-md-6 col-lg-3 fade-in-up">
      <a href="view_owner.php" style="text-decoration:none">
        <div class="glass-card" style="display:flex;align-items:center;gap:1rem;padding:1.25rem">
          <div class="stat-icon" style="width:46px;height:46px;font-size:1.1rem;margin:0;flex-shrink:0"><i class="fas fa-wrench"></i></div>
          <div><h6 style="margin:0;font-size:.9rem">Manage Workshops</h6><p style="margin:0;font-size:.8rem">Approve or suspend</p></div>
        </div>
      </a>
    </div>
    <div class="col-md-6 col-lg-3 fade-in-up" style="transition-delay:.05s">
      <a href="view_customer.php" style="text-decoration:none">
        <div class="glass-card" style="display:flex;align-items:center;gap:1rem;padding:1.25rem">
          <div class="stat-icon" style="width:46px;height:46px;font-size:1.1rem;margin:0;flex-shrink:0;background:linear-gradient(135deg,#00d4ff,#0099cc);box-shadow:0 4px 12px rgba(16,185,129,.3)"><i class="fas fa-users"></i></div>
          <div><h6 style="margin:0;font-size:.9rem">Manage Customers</h6><p style="margin:0;font-size:.8rem">View & update status</p></div>
        </div>
      </a>
    </div>
    <div class="col-md-6 col-lg-3 fade-in-up" style="transition-delay:.1s">
      <a href="all_review.php" style="text-decoration:none">
        <div class="glass-card" style="display:flex;align-items:center;gap:1rem;padding:1.25rem">
          <div class="stat-icon" style="width:46px;height:46px;font-size:1.1rem;margin:0;flex-shrink:0;background:linear-gradient(135deg,#10b981,#059669);box-shadow:0 4px 12px rgba(16,185,129,.3)"><i class="fas fa-envelope"></i></div>
          <div><h6 style="margin:0;font-size:.9rem">Contact Messages</h6><p style="margin:0;font-size:.8rem">Reply to enquiries</p></div>
        </div>
      </a>
    </div>
    <div class="col-md-6 col-lg-3 fade-in-up" style="transition-delay:.15s">
      <a href="adminprofile.php" style="text-decoration:none">
        <div class="glass-card" style="display:flex;align-items:center;gap:1rem;padding:1.25rem">
          <div class="stat-icon" style="width:46px;height:46px;font-size:1.1rem;margin:0;flex-shrink:0;background:linear-gradient(135deg,#f59e0b,#d97706);box-shadow:0 4px 12px rgba(245,158,11,.3)"><i class="fas fa-user-cog"></i></div>
          <div><h6 style="margin:0;font-size:.9rem">My Profile</h6><p style="margin:0;font-size:.8rem">Update your info</p></div>
        </div>
      </a>
    </div>
  </div>
</div>

<!-- FOOTER -->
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
</body>
</html>
