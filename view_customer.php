<?php
session_start();
include 'config.php';
if(strlen($_SESSION['username'])==0){ header("Location: index.php"); exit(); }
$result = mysqli_query($conn,"SELECT * FROM customer ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Customer List — Vehicle Solution</title>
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
    <li><a href="view_owner.php">Workshops</a></li>
    <li><a href="view_customer.php" class="active">Customers</a></li>
    <li><a href="adminprofile.php">Profile</a></li>
    <li><a href="Homepage2.php" style="color:var(--danger)"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
  </ul>
  <button class="vs-mobile-toggle" id="mobileToggle"><i class="fas fa-bars"></i></button>
</nav>

<div class="page-header">
  <div class="container">
    <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:1rem">
      <div>
        <div class="section-label">Admin Panel</div>
        <h1>Customer <span style="background:linear-gradient(135deg,#10b981,#059669);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text">Management</span></h1>
        <p style="font-size:.9rem;margin-top:.25rem">View and manage all registered customers.</p>
      </div>
      <a href="adminhome.php" class="btn-glass"><i class="fas fa-arrow-left"></i> Back to Dashboard</a>
    </div>
  </div>
</div>

<div class="container vs-section" style="padding-top:2rem">
  <!-- Search bar -->
  <div style="margin-bottom:1.5rem">
    <input type="text" id="searchInput" class="form-control-vs" placeholder="🔍  Search customers by name, email, or phone..." style="max-width:500px" oninput="filterTable()">
  </div>

  <div class="vs-table-wrap fade-in-up">
    <table class="vs-table" id="customerTable">
      <thead>
        <tr>
          <th>#</th>
          <th>Name</th>
          <th>Email</th>
          <th>Phone</th>
          <th>Address</th>
          <th>Status</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php $i=1; while($row=mysqli_fetch_assoc($result)): ?>
        <tr>
          <td style="color:var(--text-muted)"><?= $i++ ?></td>
          <td style="font-weight:600;color:var(--text-primary)"><?= htmlspecialchars($row['name']) ?></td>
          <td><i class="fas fa-envelope" style="color:var(--primary);margin-right:.3rem;font-size:.8rem"></i> <?= htmlspecialchars($row['email']) ?></td>
          <td><i class="fas fa-phone" style="color:var(--success);margin-right:.3rem;font-size:.8rem"></i> <?= htmlspecialchars($row['number']) ?></td>
          <td><i class="fas fa-map-marker-alt" style="color:var(--accent);margin-right:.3rem;font-size:.8rem"></i> <?= htmlspecialchars($row['address']) ?></td>
          <td>
            <span class="badge-vs <?= $row['status']=='active'?'badge-active':($row['status']=='inactive'?'badge-inactive':'badge-pending') ?>">
              <?= ucfirst($row['status']??'pending') ?>
            </span>
          </td>
          <td>
            <a href="customer_edit.php?customeremail=<?= urlencode($row['email']) ?>" class="btn-primary-vs" style="padding:.4rem .9rem;font-size:.8rem;border-radius:8px">
              <i class="fas fa-edit"></i> Edit
            </a>
          </td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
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
function filterTable(){
  const q=document.getElementById('searchInput').value.toLowerCase();
  document.querySelectorAll('#customerTable tbody tr').forEach(row=>{
    row.style.display=row.textContent.toLowerCase().includes(q)?'':'none';
  });
}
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
