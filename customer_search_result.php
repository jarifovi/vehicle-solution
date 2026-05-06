<?php
session_start();
include 'config.php';
if(strlen($_SESSION['customeremail'])==0){ header("Location: index.php"); exit(); }
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Search Results — Vehicle Solution</title>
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
        <div class="section-label">Search Results</div>
        <h1>Available <span style="background:linear-gradient(135deg,#10b981,#059669);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text">Workshops</span></h1>
      </div>
      <a href="customer_search_for_workshop.php" class="btn-glass"><i class="fas fa-search"></i> New Search</a>
    </div>
  </div>
</div>

<div class="container vs-section" style="padding-top:1rem">
  <div class="row g-4">
    <?php
    if(isset($_POST['search'])){
        $type = mysqli_real_escape_string($conn, $_POST['type']);
        $location = mysqli_real_escape_string($conn, $_POST['location']);
        $query = mysqli_query($conn,"SELECT * FROM owner WHERE workshoptype='$type' AND shopaddress LIKE '%$location%' AND status='active'");
        
        if(mysqli_num_rows($query) > 0):
            while($row = mysqli_fetch_assoc($query)):
                $ownerNID = $row['ownerNID'];
                $img_query = mysqli_query($conn,"SELECT image FROM shopimage WHERE ownerNID='$ownerNID' LIMIT 1");
                $img_row = mysqli_fetch_assoc($img_query);
                $shop_img = $img_row ? 'shop_img/'.htmlspecialchars($img_row['image']) : 'img/ulogo.jpg'; // fallback
    ?>
    <div class="col-md-6 col-lg-4 fade-in-up">
      <div class="glass-card" style="padding:0;overflow:hidden;display:flex;flex-direction:column;height:100%">
        <div style="position:relative;padding-bottom:60%">
          <img src="<?= $shop_img ?>" style="position:absolute;top:0;left:0;width:100%;height:100%;object-fit:cover" alt="Shop image">
          <div style="position:absolute;top:1rem;right:1rem">
            <span class="badge-vs badge-active" style="background:rgba(16,185,129,.9);color:#fff;border:none"><i class="fas fa-check-circle me-1"></i> Verified</span>
          </div>
        </div>
        <div style="padding:1.5rem;flex:1;display:flex;flex-direction:column">
          <h4 style="margin-bottom:.5rem;color:var(--text-primary)"><?= htmlspecialchars($row['shopname']) ?></h4>
          <p style="font-size:.85rem;color:var(--text-muted);margin-bottom:1rem;display:flex;align-items:center;gap:.4rem"><i class="fas fa-user"></i> <?= htmlspecialchars($row['ownername']) ?></p>
          
          <div style="margin-bottom:1.5rem;flex:1">
            <p style="margin-bottom:.5rem;font-size:.875rem"><i class="fas fa-car" style="color:var(--primary);margin-right:.5rem;width:16px"></i> <?= htmlspecialchars($row['workshoptype']) ?></p>
            <p style="margin-bottom:.5rem;font-size:.875rem"><i class="fas fa-phone" style="color:var(--success);margin-right:.5rem;width:16px"></i> <?= htmlspecialchars($row['workshopnumber']) ?></p>
            <p style="margin-bottom:.5rem;font-size:.875rem"><i class="fas fa-map-marker-alt" style="color:var(--accent);margin-right:.5rem;width:16px"></i> <?= htmlspecialchars($row['shopaddress']) ?></p>
            <p style="margin-bottom:0;font-size:.875rem"><i class="fas fa-tools" style="color:var(--warning);margin-right:.5rem;width:16px"></i> <?= htmlspecialchars($row['workshopservice']) ?></p>
          </div>
          
          <a href="Customer_review.php" class="btn-success-vs" style="width:100%;justify-content:center;border-radius:8px;padding:.8rem"><i class="fas fa-star"></i> Leave Review</a>
        </div>
      </div>
    </div>
    <?php 
            endwhile;
        else:
    ?>
    <div class="col-12 text-center fade-in-up">
      <div class="glass-card" style="padding:4rem 2rem">
        <i class="fas fa-search-minus" style="font-size:3rem;color:var(--text-muted);margin-bottom:1rem;display:block"></i>
        <h4 style="margin-bottom:.5rem">No workshops found</h4>
        <p style="color:var(--text-secondary)">We couldn't find any active <?= htmlspecialchars($type) ?> workshops in "<?= htmlspecialchars($location) ?>".</p>
        <a href="customer_search_for_workshop.php" class="btn-glass mt-3"><i class="fas fa-search"></i> Try another search</a>
      </div>
    </div>
    <?php 
        endif;
    } else {
        echo '<script>window.location.href="customer_search_for_workshop.php";</script>';
    }
    ?>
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
