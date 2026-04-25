<?php
require "../config/db.php";
include "../includes/header.php";

$services = $conn->query("SELECT id,title FROM services ORDER BY title ASC")->fetchAll(PDO::FETCH_ASSOC);

$success = "";
$error = "";

if($_SERVER['REQUEST_METHOD'] === 'POST'){
  $name = trim($_POST['name'] ?? "");
  $phone = trim($_POST['phone'] ?? "");
  $service_id = (int)($_POST['service_id'] ?? 0);
  $pet_type = trim($_POST['pet_type'] ?? "");
  $visit_date = $_POST['visit_date'] ?? "";
  $message = trim($_POST['message'] ?? "");

  if($name === "" || $phone === "" || $visit_date === ""){
    $error = "Please fill required fields (Name, Phone, Visit date).";
  } else {
    $stmt = $conn->prepare("INSERT INTO appointments(name,phone,service_id,pet_type,visit_date,message) VALUES(?,?,?,?,?,?)");
    $stmt->execute([$name, $phone, $service_id ?: null, $pet_type, $visit_date, $message]);
    $success = "Appointment booked! Status: pending. Admin will approve.";
  }
}

$prefillService = (int)($_GET['service_id'] ?? 0);
?>

<h2 class="fw-bold">Book Appointment</h2>

<?php if($success): ?><div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div><?php endif; ?>
<?php if($error): ?><div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>

<div class="card shadow-sm">
  <div class="card-body">
    <form method="post">
      <div class="row g-3">
        <div class="col-md-6">
          <label class="form-label">Full Name *</label>
          <input class="form-control" name="name" required>
        </div>
        <div class="col-md-6">
          <label class="form-label">Phone *</label>
          <input class="form-control" name="phone" required>
        </div>

        <div class="col-md-6">
          <label class="form-label">Service</label>
          <select class="form-select" name="service_id">
            <option value="0">-- Select (optional) --</option>
            <?php foreach($services as $s): ?>
              <option value="<?php echo (int)$s['id']; ?>" <?php echo ($prefillService===$s['id'])?'selected':''; ?>>
                <?php echo htmlspecialchars($s['title']); ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="col-md-6">
          <label class="form-label">Pet Type</label>
          <input class="form-control" name="pet_type" placeholder="Dog / Cat / Birds / Farm">
        </div>

        <div class="col-md-6">
          <label class="form-label">Visit Date *</label>
          <input type="date" class="form-control" name="visit_date" required>
        </div>

        <div class="col-12">
          <label class="form-label">Message</label>
          <textarea class="form-control" name="message" rows="3"></textarea>
        </div>

        <div class="col-12">
          <button class="btn btn-dark">
            <i class="bi bi-check2-circle"></i> Submit
          </button>
        </div>
      </div>
    </form>
  </div>
</div>

<?php include "../includes/footer.php"; ?>