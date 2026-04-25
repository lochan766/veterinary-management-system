<?php
require "../config/db.php";
include "../includes/header.php";

$success=""; $error="";

if($_SERVER['REQUEST_METHOD']==='POST'){
  $name = trim($_POST['name'] ?? "");
  $email = trim($_POST['email'] ?? "");
  $message = trim($_POST['message'] ?? "");

  if($name==="" || $message===""){
    $error="Name and Message are required.";
  } else {
    $stmt = $conn->prepare("INSERT INTO contacts(name,email,message) VALUES(?,?,?)");
    $stmt->execute([$name,$email,$message]);
    $success="Message sent! Thank you.";
  }
}
?>

<h2 class="fw-bold">Contact</h2>

<?php if($success): ?><div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div><?php endif; ?>
<?php if($error): ?><div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>

<div class="row g-3">
  <div class="col-md-6">
    <div class="card shadow-sm">
      <div class="card-body">
        <form method="post">
          <div class="mb-3">
            <label class="form-label">Name *</label>
            <input class="form-control" name="name" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Email</label>
            <input class="form-control" name="email">
          </div>
          <div class="mb-3">
            <label class="form-label">Message *</label>
            <textarea class="form-control" name="message" rows="4" required></textarea>
          </div>
          <button class="btn btn-dark">Send</button>
        </form>
      </div>
    </div>
  </div>
<div class="col-md-6">
  <div class="card shadow-sm">
    <div class="card-body">
      <h5 class="fw-bold">Location</h5>
      <p class="text-muted mb-2">Bajura, Nepal • Kathmandu (Farm)</p>

      <div class="ratio ratio-16x9 bg-light rounded">
        <iframe 
          src="https://www.google.com/maps/embed?pb=YOUR_EMBED_CODE"
          width="100%" 
          height="100%" 
          style="border:0;" 
          allowfullscreen="" 
          loading="lazy">
        </iframe>
      </div>

    </div>
  </div>
</div>

<?php include "../includes/footer.php"; ?>