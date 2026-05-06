<?php
session_start();
include 'config.php';
if(strlen($_SESSION['ownerNID'])==0){ header("Location: index.php"); exit(); }
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>About Us — Vehicle Solution</title>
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
    <li><a href="ownerhome.php">Dashboard</a></li>
    <li><a href="ownerprofile.php">Profile</a></li>
    <li><a href="see_review.php">Reviews</a></li>
    <li><a href="owner_about.php" class="active">About</a></li>
    <li><a href="owner_contact.php">Contact</a></li>
    <li><a href="Homepage2.php" style="color:var(--danger)"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
  </ul>
  <button class="vs-mobile-toggle" id="mobileToggle"><i class="fas fa-bars"></i></button>
</nav>

<div class="page-header">
  <div class="container text-center">
    <div class="section-label" style="margin:0 auto 1rem">Our Story</div>
    <h1>About <span style="background:linear-gradient(135deg,var(--accent),#0099cc);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text">Vehicle Solution</span></h1>
    <p style="margin:0 auto;max-width:600px;font-size:1.05rem">We connect vehicle owners with trusted, professional workshops across the country.</p>
  </div>
</div>

<div class="container vs-section" style="padding-top:2rem">
  <div class="row align-items-center g-5">
    <div class="col-lg-6 fade-in-up">
      <div style="position:relative;border-radius:20px;overflow:hidden;box-shadow:0 20px 40px rgba(0,0,0,.3)">
        <img src="22.jpg" alt="About Us" style="width:100%;height:auto;display:block">
        <div style="position:absolute;inset:0;background:linear-gradient(to top, rgba(10,10,15,0.8), transparent)"></div>
      </div>
    </div>
    <div class="col-lg-6 fade-in-up" style="transition-delay:.1s">
      <h2 style="margin-bottom:1.5rem">Empowering Drivers and Mechanics</h2>
      <p style="color:var(--text-secondary);line-height:1.8;margin-bottom:1.5rem;font-size:1.05rem">
        Vehicle Solution was founded on a simple premise: finding a reliable mechanic shouldn't be difficult. We provide a transparent platform where vehicle owners can discover top-rated workshops, and talented mechanics can grow their business.
      </p>
      <div class="row g-4 mt-2">
        <div class="col-sm-6">
          <div class="glass-card" style="padding:1.5rem;border-color:rgba(16,185,129,.3)">
            <i class="fas fa-bullseye" style="font-size:2rem;color:var(--accent);margin-bottom:1rem"></i>
            <h5 style="margin-bottom:.5rem">Our Mission</h5>
            <p style="font-size:.875rem;color:var(--text-muted);margin:0">To make vehicle maintenance transparent, accessible, and stress-free.</p>
          </div>
        </div>
        <div class="col-sm-6">
          <div class="glass-card" style="padding:1.5rem;border-color:rgba(14,165,233,.3)">
            <i class="fas fa-eye" style="font-size:2rem;color:var(--primary);margin-bottom:1rem"></i>
            <h5 style="margin-bottom:.5rem">Our Vision</h5>
            <p style="font-size:.875rem;color:var(--text-muted);margin:0">To be the #1 trusted digital hub for the automotive service industry.</p>
          </div>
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
</body>
</html>
