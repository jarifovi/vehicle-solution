<?php
session_start();
include 'config.php';
if(strlen($_SESSION['ownerNID'])==0){ header("Location: index.php"); exit(); }
$id=$_SESSION['ownerNID'];
$owner=mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM owner WHERE ownerNID='$id'"));
$imgCount=mysqli_fetch_array(mysqli_query($conn,"SELECT COUNT(*) FROM shopimage WHERE ownerNID='$id'"))[0];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Workshop Dashboard — Vehicle Solution</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
  <link href="Css/css/modern.css" rel="stylesheet">
</head>
<body>
<div id="scroll-progress"></div>

<nav class="vs-navbar" id="navbar">
  <a href="ownerhome.php" class="vs-brand"><i class="fas fa-car-side"></i> Vehicle Solution</a>
  <ul class="vs-nav-links" id="navLinks">
    <li><a href="ownerhome.php" class="active">Dashboard</a></li>
    <li><a href="ownerprofile.php">Profile</a></li>
    <li><a href="see_review.php">Reviews</a></li>
    <li><a href="owner_about.php">About</a></li>
    <li><a href="owner_contact.php">Contact</a></li>
    <li><a href="Homepage2.php" style="color:var(--danger)"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
  </ul>
  <button class="vs-mobile-toggle" id="mobileToggle"><i class="fas fa-bars"></i></button>
</nav>

<div class="page-header">
  <div class="container">
    <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:1rem;">
      <div>
        <div class="section-label">Workshop Portal</div>
        <h1>Welcome, <span style="background:linear-gradient(135deg,var(--accent),#0099cc);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text"><?= htmlspecialchars($owner['shopname']) ?></span> 🔧</h1>
        <p style="margin-top:.25rem;font-size:.9rem">Manage your workshop profile and view customer feedback.</p>
      </div>
      <div style="display:flex;gap:.75rem;flex-wrap:wrap">
        <a href="ownerprofile.php" class="btn-glass" style="border-color:var(--accent);color:var(--accent)"><i class="fas fa-edit"></i> Edit Profile</a>
        <a href="see_review.php" class="btn-glass"><i class="fas fa-star"></i> Reviews</a>
      </div>
    </div>
  </div>
</div>

<div class="container vs-section" style="padding-top:2rem">
  <!-- Shop Info Card -->
  <div class="row g-4 mb-4">
    <div class="col-lg-8">
      <div class="glass-card fade-in-up">
        <h5 style="margin-bottom:1.25rem;color:var(--accent)"><i class="fas fa-store"></i> Shop Information</h5>
        <div class="row g-3">
          <div class="col-sm-6">
            <p style="font-size:.8rem;color:var(--text-muted);margin-bottom:.25rem;text-transform:uppercase;letter-spacing:.5px">Shop Name</p>
            <p style="font-weight:600;color:var(--text-primary)"><?= htmlspecialchars($owner['shopname']) ?></p>
          </div>
          <div class="col-sm-6">
            <p style="font-size:.8rem;color:var(--text-muted);margin-bottom:.25rem;text-transform:uppercase;letter-spacing:.5px">Workshop Type</p>
            <p style="font-weight:600;color:var(--text-primary)"><?= htmlspecialchars($owner['workshoptype']) ?></p>
          </div>
          <div class="col-sm-6">
            <p style="font-size:.8rem;color:var(--text-muted);margin-bottom:.25rem;text-transform:uppercase;letter-spacing:.5px">Address</p>
            <p style="font-weight:600;color:var(--text-primary)"><?= htmlspecialchars($owner['shopaddress']) ?></p>
          </div>
          <div class="col-sm-6">
            <p style="font-size:.8rem;color:var(--text-muted);margin-bottom:.25rem;text-transform:uppercase;letter-spacing:.5px">Contact Number</p>
            <p style="font-weight:600;color:var(--text-primary)"><?= htmlspecialchars($owner['workshopnumber']) ?></p>
          </div>
          <div class="col-sm-6">
            <p style="font-size:.8rem;color:var(--text-muted);margin-bottom:.25rem;text-transform:uppercase;letter-spacing:.5px">Services</p>
            <p style="font-weight:600;color:var(--text-primary)"><?= htmlspecialchars($owner['workshopservice']) ?></p>
          </div>
          <div class="col-sm-6">
            <p style="font-size:.8rem;color:var(--text-muted);margin-bottom:.25rem;text-transform:uppercase;letter-spacing:.5px">Status</p>
            <span class="badge-vs <?= $owner['status']=='active'?'badge-active':'badge-pending' ?>"><?= ucfirst($owner['status']??'pending') ?></span>
          </div>
        </div>
      </div>
    </div>
    <div class="col-lg-4">
      <div class="row g-3 h-100">
        <div class="col-12">
          <div class="stat-card fade-in-up" style="transition-delay:.1s">
            <div class="stat-icon" style="background:linear-gradient(135deg,var(--accent),#0099cc);box-shadow:0 8px 20px rgba(16,185,129,.3)"><i class="fas fa-images"></i></div>
            <div class="stat-number" style="background:linear-gradient(135deg,var(--accent),#0099cc);-webkit-background-clip:text;background-clip:text;"><?= $imgCount ?></div>
            <p style="color:var(--text-secondary);margin-top:.5rem;font-weight:500">Shop Photos</p>
            <a href="ownerprofile.php" style="font-size:.8rem;color:var(--accent);display:inline-flex;align-items:center;gap:.3rem;margin-top:.75rem">Upload more <i class="fas fa-arrow-right" style="font-size:.7rem"></i></a>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Quick Actions -->
  <h3 style="margin:2rem 0 1.25rem;font-size:1.2rem">Quick Actions</h3>
  <div class="row g-3">
    <div class="col-sm-6 col-lg-3 fade-in-up">
      <a href="ownerprofile.php" style="text-decoration:none">
        <div class="glass-card text-center" style="padding:1.75rem">
          <div class="feature-icon-wrap" style="margin:0 auto 1rem"><i class="fas fa-user-edit" style="color:var(--primary)"></i></div>
          <h6>Edit Profile</h6><p style="font-size:.8rem">Update shop details</p>
        </div>
      </a>
    </div>
    <div class="col-sm-6 col-lg-3 fade-in-up" style="transition-delay:.05s">
      <a href="see_review.php" style="text-decoration:none">
        <div class="glass-card text-center" style="padding:1.75rem">
          <div class="feature-icon-wrap" style="margin:0 auto 1rem"><i class="fas fa-star" style="color:#f59e0b"></i></div>
          <h6>View Reviews</h6><p style="font-size:.8rem">Customer feedback</p>
        </div>
      </a>
    </div>
    <div class="col-sm-6 col-lg-3 fade-in-up" style="transition-delay:.1s">
      <a href="owner_about.php" style="text-decoration:none">
        <div class="glass-card text-center" style="padding:1.75rem">
          <div class="feature-icon-wrap" style="margin:0 auto 1rem"><i class="fas fa-info-circle" style="color:#10b981"></i></div>
          <h6>About</h6><p style="font-size:.8rem">Platform information</p>
        </div>
      </a>
    </div>
    <div class="col-sm-6 col-lg-3 fade-in-up" style="transition-delay:.15s">
      <a href="owner_contact.php" style="text-decoration:none">
        <div class="glass-card text-center" style="padding:1.75rem">
          <div class="feature-icon-wrap" style="margin:0 auto 1rem"><i class="fas fa-headset" style="color:var(--accent)"></i></div>
          <h6>Contact Support</h6><p style="font-size:.8rem">Get help from admin</p>
        </div>
      </a>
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
</body>
</html>
