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
  <title>Customer Dashboard — Vehicle Solution</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
  <link href="Css/css/modern.css" rel="stylesheet">
</head>
<body>
<div id="scroll-progress"></div>

<nav class="vs-navbar" id="navbar">
  <a href="customerhome.php" class="vs-brand"><i class="fas fa-car-side"></i> Vehicle Solution</a>
  <ul class="vs-nav-links" id="navLinks">
    <li><a href="customerhome.php" class="active">Home</a></li>
    <li><a href="customer_about.php">About</a></li>
    <li><a href="customerprofile.php">Profile</a></li>
    <li><a href="customer_contact.php">Contact</a></li>
    <li><a href="Homepage2.php" style="color:var(--danger)"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
  </ul>
  <button class="vs-mobile-toggle" id="mobileToggle"><i class="fas fa-bars"></i></button>
</nav>

<div class="page-header">
  <div class="container">
    <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:1rem;">
      <div>
        <div class="section-label">Customer Portal</div>
        <h1>Hello, <span style="background:linear-gradient(135deg,#10b981,#059669);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text"><?= htmlspecialchars($customer['name']) ?></span> 👋</h1>
        <p style="margin-top:.25rem;font-size:.9rem">Ready to find your perfect workshop?</p>
      </div>
      <a href="customer_search_for_workshop.php" class="btn-success-vs"><i class="fas fa-search"></i> Find a Workshop</a>
    </div>
  </div>
</div>

<div class="container vs-section" style="padding-top:2rem">
  <!-- Profile Summary -->
  <div class="row g-4 mb-4">
    <div class="col-lg-8">
      <div class="glass-card fade-in-up" style="display:flex;align-items:center;gap:1.5rem;flex-wrap:wrap">
        <?php if(!empty($customer['image'])): ?>
        <img src="./uploaded_img/<?= htmlspecialchars($customer['image']) ?>" class="profile-avatar" style="width:80px;height:80px" alt="Profile">
        <?php else: ?>
        <div class="profile-avatar-placeholder" style="width:80px;height:80px;font-size:1.8rem;background:linear-gradient(135deg,#10b981,#059669);box-shadow:0 0 20px rgba(16,185,129,.3)"><i class="fas fa-user"></i></div>
        <?php endif; ?>
        <div style="flex:1">
          <h4 style="margin:0 0 .25rem"><?= htmlspecialchars($customer['name']) ?></h4>
          <p style="margin:0;font-size:.875rem"><i class="fas fa-envelope" style="color:var(--primary);margin-right:.4rem"></i><?= htmlspecialchars($customer['email']) ?></p>
          <p style="margin:.25rem 0 0;font-size:.875rem"><i class="fas fa-phone" style="color:var(--success);margin-right:.4rem"></i><?= htmlspecialchars($customer['number']) ?></p>
        </div>
        <div>
          <span class="badge-vs <?= $customer['status']=='active'?'badge-active':'badge-pending' ?>"><?= ucfirst($customer['status']??'pending') ?></span>
        </div>
      </div>
    </div>
    <div class="col-lg-4">
      <div class="glass-card fade-in-up h-100" style="text-align:center;transition-delay:.1s">
        <div class="stat-icon" style="background:linear-gradient(135deg,#10b981,#059669);box-shadow:0 8px 20px rgba(16,185,129,.3)"><i class="fas fa-map-marker-alt"></i></div>
        <p style="font-size:.85rem;margin:.5rem 0 0"><?= htmlspecialchars($customer['address']?:'No address set') ?></p>
      </div>
    </div>
  </div>

  <!-- Quick Actions -->
  <h3 style="margin:2rem 0 1.25rem;font-size:1.2rem">What would you like to do?</h3>
  <div class="row g-3">
    <div class="col-sm-6 col-lg-3 fade-in-up">
      <a href="customer_search_for_workshop.php" style="text-decoration:none">
        <div class="glass-card text-center" style="padding:2rem">
          <div class="feature-icon-wrap" style="margin:0 auto 1rem"><i class="fas fa-search-location" style="color:var(--primary)"></i></div>
          <h6>Find Workshop</h6>
          <p style="font-size:.8rem">Search by type or location</p>
        </div>
      </a>
    </div>
    <div class="col-sm-6 col-lg-3 fade-in-up" style="transition-delay:.05s">
      <a href="Customer_review.php" style="text-decoration:none">
        <div class="glass-card text-center" style="padding:2rem">
          <div class="feature-icon-wrap" style="margin:0 auto 1rem"><i class="fas fa-star" style="color:#f59e0b"></i></div>
          <h6>Leave a Review</h6>
          <p style="font-size:.8rem">Rate a workshop you visited</p>
        </div>
      </a>
    </div>
    <div class="col-sm-6 col-lg-3 fade-in-up" style="transition-delay:.1s">
      <a href="customer_see_review.php" style="text-decoration:none">
        <div class="glass-card text-center" style="padding:2rem">
          <div class="feature-icon-wrap" style="margin:0 auto 1rem"><i class="fas fa-comments" style="color:#10b981"></i></div>
          <h6>My Reviews</h6>
          <p style="font-size:.8rem">View your past reviews</p>
        </div>
      </a>
    </div>
    <div class="col-sm-6 col-lg-3 fade-in-up" style="transition-delay:.15s">
      <a href="customerprofile.php" style="text-decoration:none">
        <div class="glass-card text-center" style="padding:2rem">
          <div class="feature-icon-wrap" style="margin:0 auto 1rem"><i class="fas fa-user-edit" style="color:var(--accent)"></i></div>
          <h6>Edit Profile</h6>
          <p style="font-size:.8rem">Update your information</p>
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
