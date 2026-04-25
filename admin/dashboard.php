<?php
require "../config/db.php";
require "../config/auth.php";
require_admin();

$services = $conn->query("SELECT COUNT(*) FROM services")->fetchColumn();
$posts = $conn->query("SELECT COUNT(*) FROM posts")->fetchColumn();
$pending = $conn->query("SELECT COUNT(*) FROM appointments WHERE status='pending'")->fetchColumn();
$contacts = $conn->query("SELECT COUNT(*) FROM contacts")->fetchColumn();
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="../assets/css/admin.css" rel="stylesheet">
</head>

<body class="admin-body">
<div class="container py-4">

  <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
    <div>
      <h3 class="fw-bold mb-0">Dashboard</h3>
      <div class="text-muted2 small">Welcome, <?php echo htmlspecialchars($_SESSION['admin_name'] ?? "Admin"); ?></div>
    </div>
    <div class="d-flex gap-2 flex-wrap">
      <a class="btn btn-light btn-explore" href="../public/index.php">Explore Website</a>
      <a class="btn btn-outline-light" href="logout.php">Logout</a>
    </div>
  </div>

  <div class="moving-line"></div>

  <div class="row g-3">
    <div class="col-md-3">
      <div class="glass-card glow-hover p-3">
        <div class="text-muted2">Services</div>
        <div class="display-6 fw-bold"><?php echo (int)$services; ?></div>
      </div>
    </div>
    <div class="col-md-3">
      <div class="glass-card glow-hover p-3">
        <div class="text-muted2">Posts</div>
        <div class="display-6 fw-bold"><?php echo (int)$posts; ?></div>
      </div>
    </div>
    <div class="col-md-3">
      <div class="glass-card glow-hover p-3">
        <div class="text-muted2">Pending Appointments</div>
        <div class="display-6 fw-bold"><?php echo (int)$pending; ?></div>
      </div>
    </div>
    <div class="col-md-3">
      <div class="glass-card glow-hover p-3">
        <div class="text-muted2">Contact Messages</div>
        <div class="display-6 fw-bold"><?php echo (int)$contacts; ?></div>
      </div>
    </div>
  </div>

  <div class="row g-3 mt-1">
    <div class="col-lg-6">
      <div class="glass-card p-3">
        <h5 class="fw-bold mb-1">Quick Actions</h5>
        <div class="text-muted2 small mb-3">Manage your website quickly</div>

        <div class="action-wrap d-flex gap-2 flex-wrap">
          <a class="btn btn-light btn-explore" href="services.php">Manage Services</a>
          <a class="btn btn-light btn-explore" href="posts.php">Manage Posts</a>
          <a class="btn btn-light btn-explore" href="appointments.php">Appointments</a>
          <a class="btn btn-light btn-explore" href="contacts.php">Contacts</a>
        </div>
      </div>
    </div>

    <div class="col-lg-6">
      <div class="glass-card p-3">
        <h5 class="fw-bold mb-1">Tips (Read more)</h5>
        <div class="text-muted2 small" data-morewrap="tips">
          Keep UI clean, check appointments daily<span class="dots">...</span>
          <span class="more-text">
            Use services & posts to build trust. Add testimonials and gallery later.
            Always use prepared statements and password hashing.
          </span>
        </div>
        <button class="read-more-btn mt-2" type="button" data-readmore="tips">Read more</button>
      </div>
    </div>
  </div>

</div>

<script src="../assets/js/admin.js"></script>
</body>
</html>