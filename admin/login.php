<?php
require "../config/db.php";
if (session_status() === PHP_SESSION_NONE) session_start();

$error = "";

if($_SERVER['REQUEST_METHOD']==='POST'){
  $email = trim($_POST['email'] ?? "");
  $password = $_POST['password'] ?? "";

  $stmt = $conn->prepare("SELECT * FROM users WHERE email=? LIMIT 1");
  $stmt->execute([$email]);
  $user = $stmt->fetch(PDO::FETCH_ASSOC);

  if($user && password_verify($password, $user['password_hash'])){
    $_SESSION['admin_id'] = $user['id'];
    $_SESSION['admin_name'] = $user['full_name'];
    header("Location: dashboard.php"); exit;
  } else {
    $error = "Invalid email or password.";
  }
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin Login</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- ✅ Your premium combined css -->
  <link rel="stylesheet" href="../assets/css/app.css">
</head>

<body class="admin-body">

<div class="container py-5">
  <div class="row justify-content-center align-items-center" style="min-height: 80vh;">
    <div class="col-12 col-md-7 col-lg-5">

      <!-- ✅ Glass Card -->
      <div class="glass-card glow-hover p-4 p-md-4">

        <div class="d-flex align-items-center justify-content-between">
          <div>
            <h3 class="fw-bold mb-0">Admin Login</h3>
            <div class="text-muted2 small">Shakshyam Vet & Pet Care</div>
          </div>
          <div class="rounded-circle d-grid place-items-center"
               style="width:46px;height:46px;background:rgba(255,255,255,0.10);border:1px solid rgba(255,255,255,0.16);">
            <span style="font-size:20px;">🔒</span>
          </div>
        </div>

        <!-- ✅ Animated Line -->
        <div class="moving-line"></div>

        <?php if($error): ?>
          <div class="alert alert-danger mb-3">
            <?php echo htmlspecialchars($error); ?>
          </div>
        <?php endif; ?>

        <form method="post" autocomplete="off">
          <div class="mb-3">
            <label class="form-label text-muted2">Email</label>
            <input class="form-control"
                   name="email"
                   type="email"
                   placeholder="admin@vet.com"
                   required>
          </div>

          <div class="mb-2">
            <label class="form-label text-muted2">Password</label>
            <input class="form-control"
                   name="password"
                   type="password"
                   placeholder="Enter password"
                   required>
          </div>

          <div class="d-flex justify-content-between align-items-center mt-3">
            <a class="text-decoration-none text-muted2 small" href="../public/index.php">
              ← Back to website
            </a>
            <span class="text-muted2 small">Secure Login</span>
          </div>

          <button class="btn btn-light btn-explore w-100 mt-3">
            Login
          </button>

          <div class="text-muted2 small mt-3">
            Tip: Run <b>setup_admin.php</b> once to create admin.
          </div>
        </form>

      </div>

      <!-- small note -->
      <div class="text-center text-muted2 small mt-3">
        © <?php echo date("Y"); ?> Shakshyam Vet
      </div>

    </div>
  </div>
</div>

<!-- ✅ app js (readmore / smooth scroll etc.) -->
<script src="../assets/js/app.js"></script>
</body>
</html>