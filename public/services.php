<?php
require "../config/db.php";
include "../includes/header.php";
$services = $conn->query("SELECT * FROM services ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
?>

<h2 class="fw-bold">Services</h2>
<div class="row g-3 mt-1">
  <?php foreach($services as $s): ?>
    <div class="col-md-4">
      <div class="card h-100 shadow-sm">
        <div class="card-body">
          <h5 class="fw-bold"><?php echo htmlspecialchars($s['title']); ?></h5>
          <p class="text-muted"><?php echo htmlspecialchars($s['description']); ?></p>
          <div class="fw-bold mb-3">Rs. <?php echo number_format((float)$s['price'], 2); ?></div>
          <a class="btn btn-dark btn-sm" href="appointment.php?service_id=<?php echo (int)$s['id']; ?>">
            Book for this service
          </a>
        </div>
      </div>
    </div>
  <?php endforeach; ?>
</div>

<?php include "../includes/footer.php"; ?>