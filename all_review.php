<?php
session_start();
include 'config.php';
if(strlen($_SESSION['username'])==0){ header("Location: index.php"); exit(); }
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Contact Messages — Vehicle Solution</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
  <link href="Css/css/modern.css" rel="stylesheet">
</head>
<body>
<div id="scroll-progress"></div>

<nav class="vs-navbar" id="navbar">
  <a href="adminhome.php" class="vs-brand"><i class="fas fa-car-side"></i> Vehicle Solution</a>
  <ul class="vs-nav-links" id="navLinks">
    <li><a href="adminhome.php">Dashboard</a></li>
    <li><a href="adminprofile.php">Profile</a></li>
    <li class="vs-dropdown">
      <a href="#" style="display:flex;align-items:center;gap:.4rem;" class="active">Reviews <i class="fas fa-chevron-down" style="font-size:.7rem"></i></a>
      <div class="vs-dropdown-menu">
        <a href="all_review.php" class="active"><i class="fas fa-envelope"></i> Contact Messages</a>
        <a href="shop_review.php"><i class="fas fa-star"></i> Customer Reviews</a>
      </div>
    </li>
    <li><a href="Homepage2.php" style="color:var(--danger)"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
  </ul>
  <button class="vs-mobile-toggle" id="mobileToggle"><i class="fas fa-bars"></i></button>
</nav>

<div class="page-header">
  <div class="container">
    <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:1rem">
      <div>
        <div class="section-label">Admin Panel</div>
        <h1>Contact <span style="background:linear-gradient(135deg,var(--primary),var(--accent));-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text">Messages</span></h1>
      </div>
      <a href="adminhome.php" class="btn-glass"><i class="fas fa-arrow-left"></i> Dashboard</a>
    </div>
  </div>
</div>

<div class="container vs-section" style="padding-top:1rem">
  <div class="row g-4">
    <?php
    $contacts = mysqli_query($conn,"SELECT * FROM contact ORDER BY id DESC");
    if(mysqli_num_rows($contacts) > 0):
        while($row = mysqli_fetch_assoc($contacts)):
    ?>
    <div class="col-md-6 fade-in-up">
      <div class="glass-card h-100" style="display:flex;flex-direction:column;border-left:4px solid var(--primary)">
        <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:1rem">
          <div style="display:flex;align-items:center;gap:.75rem">
            <div style="width:40px;height:40px;border-radius:50%;background:linear-gradient(135deg,var(--primary),var(--accent));display:flex;align-items:center;justify-content:center;color:#fff"><i class="fas fa-envelope"></i></div>
            <div>
              <h6 style="margin:0;color:var(--text-primary)"><?= htmlspecialchars($row['name']) ?></h6>
              <span style="font-size:.75rem;color:var(--text-muted)"><i class="fas fa-envelope me-1"></i><?= htmlspecialchars($row['email']) ?></span>
            </div>
          </div>
        </div>
        <div style="margin-bottom:.75rem">
          <span style="font-size:.85rem;color:var(--text-secondary)"><i class="fas fa-comment-alt" style="color:var(--primary);margin-right:.4rem"></i><strong>Subject:</strong> <?= htmlspecialchars($row['subject']) ?></span>
        </div>
        <div style="background:rgba(255,255,255,.03);border-radius:8px;padding:1rem;flex:1">
          <p style="margin:0;font-size:.95rem;color:var(--text-secondary);white-space:pre-wrap"><?= htmlspecialchars($row['message']) ?></p>
        </div>
        <div style="margin-top:1rem;text-align:right">
          <a href="mailto:<?= htmlspecialchars($row['email']) ?>" class="btn-primary-vs" style="padding:.4rem 1rem;font-size:.85rem;border-radius:6px"><i class="fas fa-reply"></i> Reply</a>
        </div>
      </div>
    </div>
    <?php 
        endwhile;
    else:
    ?>
    <div class="col-12 text-center fade-in-up">
      <div class="glass-card" style="padding:4rem 2rem">
        <i class="fas fa-envelope-open" style="font-size:3rem;color:var(--text-muted);margin-bottom:1rem;display:block"></i>
        <h4 style="margin-bottom:.5rem">Inbox empty</h4>
        <p style="color:var(--text-secondary)">There are no contact messages at this time.</p>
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
