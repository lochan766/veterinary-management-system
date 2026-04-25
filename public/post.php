<?php
require "../config/db.php";
include "../includes/header.php";

$id = (int)($_GET['id'] ?? 0);
$stmt = $conn->prepare("SELECT * FROM posts WHERE id=?");
$stmt->execute([$id]);
$post = $stmt->fetch(PDO::FETCH_ASSOC);

if(!$post){
  echo "<div class='alert alert-danger'>Post not found.</div>";
  include "../includes/footer.php";
  exit;
}
?>

<h2 class="fw-bold"><?php echo htmlspecialchars($post['title']); ?></h2>
<p class="text-muted small">Posted on: <?php echo htmlspecialchars($post['created_at']); ?></p>
<div class="card shadow-sm">
  <div class="card-body">
    <p><?php echo nl2br(htmlspecialchars($post['content'])); ?></p>
  </div>
</div>

<?php include "../includes/footer.php"; ?>