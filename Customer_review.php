<?php
session_start();
include 'config.php';
if(strlen($_SESSION['customeremail'])==0){ header("Location: index.php"); exit(); }
$cemail = $_SESSION['customeremail'];
$customer = mysqli_fetch_assoc(mysqli_query($conn,"SELECT name FROM customer WHERE email='$cemail'"));
$cname = $customer['name'];

if(isset($_POST['submit_review'])){
    $shopname = mysqli_real_escape_string($conn, $_POST['shopname']);
    $review_text = mysqli_real_escape_string($conn, $_POST['review']);
    
    // Get ownerNID for this shop
    $owner_query = mysqli_query($conn,"SELECT ownerNID FROM owner WHERE shopname='$shopname' LIMIT 1");
    if(mysqli_num_rows($owner_query) > 0) {
        $owner_row = mysqli_fetch_assoc($owner_query);
        $ownerNID = $owner_row['ownerNID'];
        
        $sql = mysqli_query($conn, "INSERT INTO review (customeremail, customername, shopname, ownerNID, review) VALUES ('$cemail', '$cname', '$shopname', '$ownerNID', '$review_text')");
        if($sql){
            $success = "Review submitted successfully! Thank you for your feedback.";
        } else {
            $err = "Failed to submit review. Please try again.";
        }
    } else {
        $err = "Shop not found. Please select a valid workshop.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Leave Review — Vehicle Solution</title>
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
        <div class="section-label">Feedback</div>
        <h1>Rate a <span style="background:linear-gradient(135deg,#f59e0b,#d97706);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text">Workshop</span></h1>
        <p style="font-size:.9rem;margin-top:.25rem">Share your experience to help other customers.</p>
      </div>
      <a href="customer_see_review.php" class="btn-glass"><i class="fas fa-list"></i> My Reviews</a>
    </div>
  </div>
</div>

<div class="container vs-section" style="padding-top:1rem">
  <div class="row justify-content-center">
    <div class="col-lg-8 fade-in-up">
      <div class="glass-card">
        <div class="auth-icon" style="background:linear-gradient(135deg,#f59e0b,#d97706);box-shadow:0 12px 30px rgba(245,158,11,.35);margin:0 auto 2rem;width:80px;height:80px;font-size:2.5rem">
          <i class="fas fa-star"></i>
        </div>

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

        <form method="POST">
          <div class="row g-4">
            <div class="col-12 form-group-vs mb-0">
              <label class="form-label-vs"><i class="fas fa-store" style="color:var(--primary);margin-right:.4rem"></i>Select Workshop</label>
              <select name="shopname" class="form-control-vs" required style="padding:1rem">
                <option value="" disabled selected>Choose a workshop from the list</option>
                <?php
                $shops = mysqli_query($conn,"SELECT shopname FROM owner WHERE status='active' ORDER BY shopname ASC");
                while($shop = mysqli_fetch_assoc($shops)):
                ?>
                <option value="<?= htmlspecialchars($shop['shopname']) ?>"><?= htmlspecialchars($shop['shopname']) ?></option>
                <?php endwhile; ?>
              </select>
            </div>
            
            <div class="col-12 form-group-vs mb-0">
              <label class="form-label-vs"><i class="fas fa-comment-dots" style="color:var(--accent);margin-right:.4rem"></i>Your Review</label>
              <textarea name="review" class="form-control-vs" placeholder="Describe your experience with this workshop..." rows="5" required style="padding:1rem"></textarea>
            </div>
          </div>
          <div style="margin-top:2.5rem;text-align:center">
            <button type="submit" name="submit_review" class="btn-success-vs" style="padding:1rem 3rem;font-size:1.1rem;border-radius:12px;background:linear-gradient(135deg,#f59e0b,#d97706);box-shadow:0 6px 20px rgba(245,158,11,.4)">
              <i class="fas fa-paper-plane"></i> Submit Review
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
