<?php
require "../config/db.php";
include "../includes/header.php";
$posts = $conn->query("SELECT * FROM posts ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
?>

<h2 class="fw-bold">Blog / Health Tips</h2>
<div class="row g-3 mt-1">
  <?php foreach($posts as $p): ?>
    <div class="col-md-6">
      <div class="card shadow-sm">
        <div class="card-body">
          <h5 class="fw-bold"><?php echo htmlspecialchars($p['title']); ?></h5>
          <p class="text-muted"><?php echo htmlspecialchars(mb_strimwidth($p['content'], 0, 180, "...")); ?></p>
          <a class="btn btn-outline-dark btn-sm" href="post.php?id=<?php echo (int)$p['id']; ?>">Read</a>
        </div>
      </div>
    </div>
  <?php endforeach; ?>
</div>

<?php include "../includes/footer.php"; ?>