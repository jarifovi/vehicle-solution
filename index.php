<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Vehicle Solution — Find Trusted Workshops</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Vehicle Solution — One stop platform to find trusted workshops for your vehicle.">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
  <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">
  <link href="Css/css/modern.css" rel="stylesheet">
</head>
<body>

<!-- Scroll Progress -->
<div id="scroll-progress"></div>

<!-- NAVBAR -->
<nav class="vs-navbar" id="navbar">
  <a href="index.php" class="vs-brand"><i class="fas fa-car-side me-2"></i>Vehicle Solution</a>
  <ul class="vs-nav-links" id="navLinks">
    <li><a href="index.php" class="active">Home</a></li>
    <li><a href="aboutus.php">About</a></li>
    <li class="vs-dropdown">
      <a href="#" style="display:flex;align-items:center;gap:.4rem;">Login <i class="fas fa-chevron-down" style="font-size:.7rem;"></i></a>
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
<section class="vs-hero" id="home">
  <div class="vs-hero-bg" style="background-image:url('22.jpg');"></div>
  <div class="vs-hero-overlay"></div>
  <div class="container vs-hero-content">
    <div class="row align-items-center min-vh-80">
      <div class="col-lg-7 fade-in-up">
        <div class="vs-hero-badge"><i class="fas fa-bolt"></i> Trusted Workshop Network</div>
        <h1>Keep Your <span>Vehicle</span> Running Perfectly</h1>
        <p>Find verified, professional workshops near you. Book services, track maintenance, and drive with confidence.</p>
        <div style="display:flex;gap:1rem;flex-wrap:wrap;">
          <a href="customer_login.php" class="btn-primary-vs"><i class="fas fa-search"></i> Find a Workshop</a>
          <a href="owner_login.php" class="btn-glass"><i class="fas fa-store"></i> List Your Shop</a>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- STATS -->
<section class="vs-section" style="padding-top:3rem;padding-bottom:3rem;">
  <div class="container">
    <div class="row g-4">
      <div class="col-md-4 fade-in-up">
        <div class="stat-card">
          <div class="stat-icon"><i class="fas fa-wrench"></i></div>
          <div class="stat-number">
            <?php $r=mysqli_fetch_array(mysqli_query($conn,"SELECT COUNT(*) FROM owner")); echo $r[0]; ?>
          </div>
          <p style="color:var(--text-secondary);margin-top:.5rem;font-weight:500;">Registered Workshops</p>
        </div>
      </div>
      <div class="col-md-4 fade-in-up" style="transition-delay:.1s">
        <div class="stat-card">
          <div class="stat-icon" style="background:linear-gradient(135deg,#00d4ff,#0099cc);box-shadow:0 8px 20px rgba(16,185,129,0.3)"><i class="fas fa-users"></i></div>
          <div class="stat-number" style="background:linear-gradient(135deg,var(--accent),#0099cc);-webkit-background-clip:text;background-clip:text;">
            <?php $r=mysqli_fetch_array(mysqli_query($conn,"SELECT COUNT(*) FROM customer")); echo $r[0]; ?>
          </div>
          <p style="color:var(--text-secondary);margin-top:.5rem;font-weight:500;">Happy Customers</p>
        </div>
      </div>
      <div class="col-md-4 fade-in-up" style="transition-delay:.2s">
        <div class="stat-card">
          <div class="stat-icon" style="background:linear-gradient(135deg,#10b981,#059669);box-shadow:0 8px 20px rgba(16,185,129,0.3)"><i class="fas fa-shield-check"></i></div>
          <div class="stat-number" style="background:linear-gradient(135deg,#10b981,#059669);-webkit-background-clip:text;background-clip:text;">100%</div>
          <p style="color:var(--text-secondary);margin-top:.5rem;font-weight:500;">Verified Shops</p>
        </div>
      </div>
    </div>
  </div>
</section>

<hr class="glow-divider">

<!-- FEATURES -->
<section class="vs-section" id="features">
  <div class="container">
    <div class="text-center mb-5 fade-in-up">
      <div class="section-label" style="margin:0 auto 0.75rem;">What We Offer</div>
      <h2 class="section-title">Everything You Need in <span>One Platform</span></h2>
      <p style="max-width:520px;margin:0 auto;">A seamless experience for vehicle owners and workshop managers alike.</p>
    </div>
    <div class="row g-4">
      <div class="col-md-6 col-lg-3 fade-in-up">
        <div class="glass-card h-100">
          <div class="feature-icon-wrap"><i class="fas fa-search-location" style="color:var(--primary)"></i></div>
          <h5 style="margin-bottom:.5rem">Find Workshops</h5>
          <p style="font-size:.9rem">Search for workshops by type — cars, bikes, trucks, and more.</p>
        </div>
      </div>
      <div class="col-md-6 col-lg-3 fade-in-up" style="transition-delay:.1s">
        <div class="glass-card h-100">
          <div class="feature-icon-wrap"><i class="fas fa-star" style="color:#f59e0b"></i></div>
          <h5 style="margin-bottom:.5rem">Verified Reviews</h5>
          <p style="font-size:.9rem">Read honest reviews from real customers before choosing a workshop.</p>
        </div>
      </div>
      <div class="col-md-6 col-lg-3 fade-in-up" style="transition-delay:.2s">
        <div class="glass-card h-100">
          <div class="feature-icon-wrap"><i class="fas fa-user-shield" style="color:#10b981"></i></div>
          <h5 style="margin-bottom:.5rem">Trusted Network</h5>
          <p style="font-size:.9rem">Every workshop is verified and approved by our admin team.</p>
        </div>
      </div>
      <div class="col-md-6 col-lg-3 fade-in-up" style="transition-delay:.3s">
        <div class="glass-card h-100">
          <div class="feature-icon-wrap"><i class="fas fa-mobile-alt" style="color:var(--accent)"></i></div>
          <h5 style="margin-bottom:.5rem">Easy to Use</h5>
          <p style="font-size:.9rem">Simple, clean interface that works perfectly on any device.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- CTA -->
<section class="vs-section" style="padding-top:2rem">
  <div class="container fade-in-up">
    <div class="glass-card text-center" style="padding:4rem 2rem;background:linear-gradient(135deg,rgba(14,165,233,0.1),rgba(16,185,129,0.05))">
      <h2 style="font-size:2.5rem;margin-bottom:1rem">Ready to Get Started?</h2>
      <p style="margin-bottom:2rem;font-size:1.05rem">Join hundreds of customers finding trusted workshops every day.</p>
      <div style="display:flex;gap:1rem;justify-content:center;flex-wrap:wrap">
        <a href="customer_signup.php" class="btn-primary-vs"><i class="fas fa-user-plus"></i> Register as Customer</a>
        <a href="owner_signup.php" class="btn-glass"><i class="fas fa-store"></i> Register Your Workshop</a>
      </div>
    </div>
  </div>
</section>

<!-- FOOTER -->
<footer class="dev-footer">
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
<script src="lib/owlcarousel/owl.carousel.min.js"></script>
<script src="lib/waypoints/waypoints.min.js"></script>
<script src="lib/counterup/counterup.min.js"></script>
<script>
// Scroll progress
window.addEventListener('scroll',()=>{
  const p=(window.scrollY/(document.documentElement.scrollHeight-window.innerHeight))*100;
  document.getElementById('scroll-progress').style.width=p+'%';
});
// Navbar scroll effect
window.addEventListener('scroll',()=>{
  document.getElementById('navbar').classList.toggle('scrolled',window.scrollY>50);
});
// Mobile menu
document.getElementById('mobileToggle').addEventListener('click',()=>{
  document.getElementById('navLinks').classList.toggle('open');
});
// Fade in on scroll
const obs=new IntersectionObserver((entries)=>{
  entries.forEach(e=>{ if(e.isIntersecting){ e.target.classList.add('visible'); } });
},{threshold:0.1});
document.querySelectorAll('.fade-in-up').forEach(el=>obs.observe(el));
</script>
</body>
</html>
