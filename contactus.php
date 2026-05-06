<?php
include 'config.php';
if(isset($_POST['send'])){
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $subject = mysqli_real_escape_string($conn, $_POST['subject']);
    $message = mysqli_real_escape_string($conn, $_POST['message']);

    $sql = "INSERT INTO contact(name, email, subject, message) VALUES ('$name', '$email', '$subject', '$message')";
    $res = mysqli_query($conn, $sql);
    if($res){
        $success = "Message sent successfully! We will get back to you soon.";
    }else{
        $err = "Something went wrong. Please try again later.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Contact Us — Vehicle Solution</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
  <link href="Css/css/modern.css" rel="stylesheet">
</head>
<body>

<div id="scroll-progress"></div>

<!-- NAVBAR -->
<nav class="vs-navbar" id="navbar">
  <a href="index.php" class="vs-brand"><i class="fas fa-car-side me-2"></i>Vehicle Solution</a>
  <ul class="vs-nav-links" id="navLinks">
    <li><a href="index.php">Home</a></li>
    <li><a href="aboutus.php">About</a></li>
    <li class="vs-dropdown">
      <a href="#" style="display:flex;align-items:center;gap:.4rem;">Login <i class="fas fa-chevron-down" style="font-size:.7rem;"></i></a>
      <div class="vs-dropdown-menu">
        <a href="adminlogin.php"><i class="fas fa-shield-alt"></i> Admin</a>
        <a href="owner_login.php"><i class="fas fa-wrench"></i> Workshop</a>
        <a href="customer_login.php"><i class="fas fa-user"></i> Customer</a>
      </div>
    </li>
    <li><a href="contactus.php" class="active">Contact</a></li>
  </ul>
  <button class="vs-mobile-toggle" id="mobileToggle"><i class="fas fa-bars"></i></button>
</nav>

<div class="page-header">
  <div class="container text-center">
    <div class="section-label" style="margin:0 auto 1rem">Get in Touch</div>
    <h1>Contact <span style="background:linear-gradient(135deg,var(--primary),var(--accent));-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text">Us</span></h1>
    <p style="margin:0 auto;max-width:600px;font-size:1.05rem">Have a question or need support? Send us a message and our team will be happy to help.</p>
  </div>
</div>

<div class="container vs-section" style="padding-top:2rem">
  <div class="row g-5">
    <div class="col-lg-5 fade-in-up">
      <div class="glass-card h-100" style="background:linear-gradient(135deg,rgba(108,99,255,0.1),rgba(0,212,255,0.05))">
        <h4 style="margin-bottom:1.5rem">Contact Information</h4>
        <p style="color:var(--text-secondary);margin-bottom:2rem">Fill out the form and our team will get back to you within 24 hours.</p>
        
        <div style="display:flex;align-items:flex-start;gap:1rem;margin-bottom:1.5rem">
          <div style="width:40px;height:40px;border-radius:10px;background:rgba(108,99,255,0.1);color:var(--primary);display:flex;align-items:center;justify-content:center;font-size:1.2rem;flex-shrink:0"><i class="fas fa-phone"></i></div>
          <div>
            <h6 style="margin:0 0 .25rem;color:var(--text-primary)">Phone</h6>
            <p style="margin:0;color:var(--text-muted);font-size:.9rem">+880 1234 567890</p>
          </div>
        </div>
        
        <div style="display:flex;align-items:flex-start;gap:1rem;margin-bottom:1.5rem">
          <div style="width:40px;height:40px;border-radius:10px;background:rgba(16,185,129,0.1);color:var(--success);display:flex;align-items:center;justify-content:center;font-size:1.2rem;flex-shrink:0"><i class="fas fa-envelope"></i></div>
          <div>
            <h6 style="margin:0 0 .25rem;color:var(--text-primary)">Email</h6>
            <p style="margin:0;color:var(--text-muted);font-size:.9rem">vehicalsolution@gmail.com</p>
          </div>
        </div>
        
        <div style="display:flex;align-items:flex-start;gap:1rem">
          <div style="width:40px;height:40px;border-radius:10px;background:rgba(0,212,255,0.1);color:var(--accent);display:flex;align-items:center;justify-content:center;font-size:1.2rem;flex-shrink:0"><i class="fas fa-map-marker-alt"></i></div>
          <div>
            <h6 style="margin:0 0 .25rem;color:var(--text-primary)">Location</h6>
            <p style="margin:0;color:var(--text-muted);font-size:.9rem">Dhaka, Bangladesh</p>
          </div>
        </div>
      </div>
    </div>
    
    <div class="col-lg-7 fade-in-up" style="transition-delay:.1s">
      <div class="glass-card">
        <h4 style="margin-bottom:1.5rem">Send Message</h4>
        
        <?php if(isset($err)): ?>
        <div style="background:rgba(239,68,68,.1);border:1px solid rgba(239,68,68,.3);border-radius:10px;padding:.875rem 1rem;margin-bottom:1.25rem;color:#ef4444;font-size:.875rem;display:flex;align-items:center;gap:.5rem">
          <i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($err) ?>
        </div>
        <?php endif; ?>
        <?php if(isset($success)): ?>
        <div style="background:rgba(16,185,129,.1);border:1px solid rgba(16,185,129,.3);border-radius:10px;padding:.875rem 1rem;margin-bottom:1.25rem;color:var(--success);font-size:.875rem;display:flex;align-items:center;gap:.5rem">
          <i class="fas fa-check-circle"></i> <?= htmlspecialchars($success) ?>
        </div>
        <?php endif; ?>

        <form method="post">
          <div class="row g-3">
            <div class="col-md-6 form-group-vs">
              <label class="form-label-vs">Your Name</label>
              <input type="text" name="name" class="form-control-vs" placeholder="John Doe" required>
            </div>
            <div class="col-md-6 form-group-vs">
              <label class="form-label-vs">Your Email</label>
              <input type="email" name="email" class="form-control-vs" placeholder="john@example.com" required>
            </div>
            <div class="col-12 form-group-vs">
              <label class="form-label-vs">Subject</label>
              <input type="text" name="subject" class="form-control-vs" placeholder="How can we help you?" required>
            </div>
            <div class="col-12 form-group-vs">
              <label class="form-label-vs">Message</label>
              <textarea name="message" class="form-control-vs" rows="5" placeholder="Write your message here..." required></textarea>
            </div>
          </div>
          <div style="margin-top:1.5rem;text-align:right">
            <button type="submit" name="send" class="btn-primary-vs"><i class="fas fa-paper-plane"></i> Send Message</button>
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