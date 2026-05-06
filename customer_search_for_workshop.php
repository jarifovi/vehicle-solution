<?php
session_start();
include 'config.php';
if(strlen($_SESSION['customeremail'])==0){ header("Location: index.php"); exit(); }
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Find Workshop — Vehicle Solution</title>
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
    <li><a href="customerhome.php">Home</a></li>
    <li><a href="customer_about.php">About</a></li>
    <li><a href="customerprofile.php">Profile</a></li>
    <li><a href="customer_contact.php">Contact</a></li>
    <li><a href="Homepage2.php" style="color:var(--danger)"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
  </ul>
  <button class="vs-mobile-toggle" id="mobileToggle"><i class="fas fa-bars"></i></button>
</nav>

<div class="page-header">
  <div class="container">
    <div class="section-label">Search</div>
    <h1>Find a <span style="background:linear-gradient(135deg,#10b981,#059669);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text">Workshop</span></h1>
    <p style="font-size:.9rem;margin-top:.25rem">Search by vehicle type and location to find trusted workshops near you.</p>
  </div>
</div>

<div class="container vs-section" style="padding-top:1rem">
  <div class="row justify-content-center">
    <div class="col-lg-8 fade-in-up">
      <div class="glass-card">
        <div class="auth-icon" style="background:linear-gradient(135deg,#10b981,#059669);box-shadow:0 12px 30px rgba(16,185,129,.35);margin:0 auto 2rem;width:80px;height:80px;font-size:2.5rem">
          <i class="fas fa-search-location"></i>
        </div>
        <form action="customer_search_result.php" method="POST">
          <div class="row g-4">
            <div class="col-md-6 form-group-vs mb-0">
              <label class="form-label-vs"><i class="fas fa-car" style="color:var(--success);margin-right:.4rem"></i>Vehicle Type</label>
              <select name="type" class="form-control-vs" required style="padding:1rem">
                <option value="" disabled selected>Select vehicle type</option>
                <option value="Car">Car</option>
                <option value="Bike">Bike</option>
                <option value="Bus">Bus</option>
                <option value="Truck">Truck</option>
              </select>
            </div>
            <div class="col-md-6 form-group-vs mb-0">
              <label class="form-label-vs"><i class="fas fa-map-marker-alt" style="color:var(--accent);margin-right:.4rem"></i>Location Area</label>
              <input type="text" name="location" class="form-control-vs" placeholder="Enter city or area name" required style="padding:1rem">
            </div>
          </div>
          <div style="margin-top:2.5rem;text-align:center">
            <button type="submit" name="search" class="btn-success-vs" style="padding:1rem 3rem;font-size:1.1rem;border-radius:12px">
              <i class="fas fa-search"></i> Search Workshops
            </button>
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
</body>
</html>
