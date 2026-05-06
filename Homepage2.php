<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Vehicle Solution — Portal</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
  <link href="Css/css/modern.css" rel="stylesheet">
</head>
<body>

<div id="scroll-progress"></div>

<!-- NAVBAR -->
<nav class="vs-navbar" id="navbar">
  <a href="index.php" class="vs-brand"><i class="fas fa-car-side"></i> Vehicle Solution</a>
  <ul class="vs-nav-links" id="navLinks">
    <li><a href="Homepage2.php" class="active">Home</a></li>
    <li><a href="aboutus.php">About</a></li>
    <li class="vs-dropdown">
      <a href="#" style="display:flex;align-items:center;gap:.4rem;">Login <i class="fas fa-chevron-down" style="font-size:.7rem"></i></a>
      <div class="vs-dropdown-menu">
        <a href="adminlogin.php"><i class="fas fa-shield-alt"></i> Admin</a>
        <a href="owner_login.php"><i class="fas fa-wrench"></i> Workshop</a>
        <a href="customer_login.php"><i class="fas fa-user"></i> Customer</a>
      </div>
    </li>
    <li><a href="contactus.php">Contact</a></li>
  </ul>
  <button class="vs-mobile-toggle" id="mobileToggle"><i class="fas fa-bars"></i></button>
</nav>

<!-- HERO -->
<section class="vs-hero">
  <div class="vs-hero-bg" style="background-image:url('11.jpg');"></div>
  <div class="vs-hero-overlay"></div>
  <div class="container vs-hero-content text-center" style="width:100%">
    <div class="fade-in-up">
      <div class="vs-hero-badge" style="margin:0 auto 1.5rem"><i class="fas fa-shield-alt"></i> Secure Portal</div>
      <h1>Welcome to <span>Vehicle Solution</span></h1>
      <p style="margin:0 auto 3rem;max-width:520px">Choose your portal to continue. Admin, Workshop Owner, or Customer — all in one place.</p>
    </div>
    <!-- Portal Cards -->
    <div class="row justify-content-center g-4 fade-in-up" style="transition-delay:.2s">
      <div class="col-md-4 col-lg-3">
        <a href="adminlogin.php" style="text-decoration:none">
          <div class="glass-card text-center" style="padding:2.5rem 1.5rem;cursor:pointer">
            <div class="stat-icon" style="background:linear-gradient(135deg,#6c63ff,#4f46e5);margin-bottom:1.25rem"><i class="fas fa-shield-alt"></i></div>
            <h5 style="margin-bottom:.5rem">Admin</h5>
            <p style="font-size:.875rem">Manage workshops and customers</p>
            <div class="btn-primary-vs" style="margin-top:1.25rem;justify-content:center">Login <i class="fas fa-arrow-right"></i></div>
          </div>
        </a>
      </div>
      <div class="col-md-4 col-lg-3">
        <a href="owner_login.php" style="text-decoration:none">
          <div class="glass-card text-center" style="padding:2.5rem 1.5rem;cursor:pointer">
            <div class="stat-icon" style="background:linear-gradient(135deg,#00d4ff,#0099cc);box-shadow:0 8px 20px rgba(16,185,129,.3);margin-bottom:1.25rem"><i class="fas fa-wrench"></i></div>
            <h5 style="margin-bottom:.5rem">Workshop</h5>
            <p style="font-size:.875rem">Manage your shop and reviews</p>
            <div class="btn-glass" style="margin-top:1.25rem;justify-content:center">Login <i class="fas fa-arrow-right"></i></div>
          </div>
        </a>
      </div>
      <div class="col-md-4 col-lg-3">
        <a href="customer_login.php" style="text-decoration:none">
          <div class="glass-card text-center" style="padding:2.5rem 1.5rem;cursor:pointer">
            <div class="stat-icon" style="background:linear-gradient(135deg,#10b981,#059669);box-shadow:0 8px 20px rgba(16,185,129,.3);margin-bottom:1.25rem"><i class="fas fa-user"></i></div>
            <h5 style="margin-bottom:.5rem">Customer</h5>
            <p style="font-size:.875rem">Find workshops and leave reviews</p>
            <div class="btn-success-vs" style="margin-top:1.25rem;justify-content:center">Login <i class="fas fa-arrow-right"></i></div>
          </div>
        </a>
      </div>
    </div>
  </div>
</section>

<!-- FOOTER -->
<footer class="vs-footer">
  <div class="container">
    <hr class="footer-divider" style="margin-top:0">
    <p class="footer-bottom">&copy; 2024 <a href="index.php" style="color:var(--primary)">Vehicle Solution</a>. All rights reserved.</p>
  </div>
</footer>

<script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
<script>
window.addEventListener('scroll',()=>{
  const p=(window.scrollY/(document.documentElement.scrollHeight-window.innerHeight))*100;
  document.getElementById('scroll-progress').style.width=p+'%';
  document.getElementById('navbar').classList.toggle('scrolled',window.scrollY>50);
});
document.getElementById('mobileToggle').addEventListener('click',()=>document.getElementById('navLinks').classList.toggle('open'));
const obs=new IntersectionObserver(entries=>entries.forEach(e=>e.isIntersecting&&e.target.classList.add('visible')),{threshold:0.1});
document.querySelectorAll('.fade-in-up').forEach(el=>obs.observe(el));
</script>
</body>
</html>
