<?php
session_start();
include 'config.php';
if(strlen($_SESSION['customeremail'])==0){ header("Location: index.php"); exit(); }
$cemail = $_SESSION['customeremail'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>My Reviews — Vehicle Solution</title>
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
    <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:1rem">
      <div>
        <div class="section-label">History</div>
        <h1>My <span style="background:linear-gradient(135deg,#10b981,#059669);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text">Reviews</span></h1>
      </div>
      <a href="Customer_review.php" class="btn-success-vs"><i class="fas fa-plus"></i> Write Review</a>
    </div>
  </div>
</div>

<div class="container vs-section" style="padding-top:1rem">
  <div class="row g-4">
    <?php
    $reviews = mysqli_query($conn,"SELECT * FROM review WHERE customeremail='$cemail' ORDER BY id DESC");
    if(mysqli_num_rows($reviews) > 0):
        while($row = mysqli_fetch_assoc($reviews)):
    ?>
    <div class="col-md-6 fade-in-up">
      <div class="glass-card h-100" style="display:flex;flex-direction:column">
        <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:1rem">
          <div>
            <h5 style="margin:0;color:var(--text-primary)"><i class="fas fa-store" style="color:var(--accent);margin-right:.5rem;font-size:1rem"></i><?= htmlspecialchars($row['shopname']) ?></h5>
          </div>
          <div style="color:#f59e0b;font-size:.85rem">
            <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
          </div>
        </div>
        <div style="background:rgba(255,255,255,.03);border-radius:8px;padding:1rem;flex:1">
          <p style="margin:0;font-size:.95rem;color:var(--text-secondary);font-style:italic">"<?= htmlspecialchars($row['review']) ?>"</p>
        </div>
      </div>
    </div>
    <?php 
        endwhile;
    else:
    ?>
    <div class="col-12 text-center fade-in-up">
      <div class="glass-card" style="padding:4rem 2rem">
        <i class="fas fa-comment-slash" style="font-size:3rem;color:var(--text-muted);margin-bottom:1rem;display:block"></i>
        <h4 style="margin-bottom:.5rem">No reviews yet</h4>
        <p style="color:var(--text-secondary)">You haven't written any workshop reviews.</p>
        <a href="Customer_review.php" class="btn-glass mt-3"><i class="fas fa-edit"></i> Write your first review</a>
      </div>
    </div>
    <?php endif; ?>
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
