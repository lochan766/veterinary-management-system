<?php
require "../config/db.php";
require "../config/auth.php";
require_admin();

function dayBadgeClass(string $date): string {
  $day = date('D', strtotime($date)); // Sun, Mon, Tue...
  return match($day){
    'Sun' => 'day-sun',
    'Mon' => 'day-mon',
    'Tue' => 'day-tue',
    'Wed' => 'day-wed',
    'Thu' => 'day-thu',
    'Fri' => 'day-fri',
    'Sat' => 'day-sat',
    default => 'day-mon'
  };
}

function dayName(string $date): string {
  return date('l', strtotime($date)); // Sunday, Monday...
}

if(isset($_GET['set']) && isset($_GET['id'])){
  $id=(int)$_GET['id'];
  $set=$_GET['set'];
  $allowed=['pending','approved','completed','cancelled'];
  if(in_array($set,$allowed,true)){
    $stmt=$conn->prepare("UPDATE appointments SET status=? WHERE id=?");
    $stmt->execute([$set,$id]);
  }
  header("Location: appointments.php"); exit;
}

$sql = "SELECT a.*, s.title AS service_title
        FROM appointments a
        LEFT JOIN services s ON s.id=a.service_id
        ORDER BY a.id DESC";
$rows = $conn->query($sql)->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Appointments</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="../assets/css/admin.css" rel="stylesheet">
</head>
<body class="admin-body">
<div class="container py-4">

  <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
    <h4 class="fw-bold mb-0">Manage Appointments</h4>
    <a class="btn btn-outline-light" href="dashboard.php">Back</a>
  </div>

  <div class="moving-line"></div>

  <div class="table-darkish">
    <div class="table-responsive">
      <table class="table table-borderless align-middle">
        <thead>
          <tr class="text-muted2">
            <th>ID</th><th>Name</th><th>Phone</th><th>Service</th>
            <th>Date</th><th>Day</th><th>Status</th><th>Message</th><th>Actions</th>
          </tr>
        </thead>
        <tbody>
        <?php foreach($rows as $r): 
          $date = $r['visit_date'];
          $dayClass = dayBadgeClass($date);
          $wrapId = "msg".$r['id'];
          $msg = trim($r['message'] ?? "");
          $short = mb_strimwidth($msg, 0, 40, "");
          $rest  = (mb_strlen($msg) > 40) ? mb_substr($msg, 40) : "";
        ?>
          <tr>
            <td><?php echo (int)$r['id']; ?></td>
            <td><?php echo htmlspecialchars($r['name']); ?></td>
            <td><?php echo htmlspecialchars($r['phone']); ?></td>
            <td><?php echo htmlspecialchars($r['service_title'] ?? ""); ?></td>

            <td><?php echo htmlspecialchars($date); ?></td>
            <td>
              <span class="badge badge-day <?php echo $dayClass; ?>">
                <?php echo htmlspecialchars(dayName($date)); ?>
              </span>
            </td>

            <td>
              <span class="badge bg-secondary"><?php echo htmlspecialchars($r['status']); ?></span>
            </td>

            <td style="max-width:260px;">
              <?php if($msg===""): ?>
                <span class="text-muted2">-</span>
              <?php else: ?>
                <div data-morewrap="<?php echo $wrapId; ?>">
                  <?php echo htmlspecialchars($short); ?>
                  <?php if($rest!==""): ?>
                    <span class="dots">...</span>
                    <span class="more-text"><?php echo htmlspecialchars($rest); ?></span>
                  <?php endif; ?>
                </div>
                <?php if($rest!==""): ?>
                  <button class="read-more-btn mt-2" type="button" data-readmore="<?php echo $wrapId; ?>">Read more</button>
                <?php endif; ?>
              <?php endif; ?>
            </td>

            <td class="action-wrap">
              <a class="btn btn-sm btn-light btn-explore" href="?set=approved&id=<?php echo (int)$r['id']; ?>">Approve</a>
              <a class="btn btn-sm btn-light btn-explore" href="?set=completed&id=<?php echo (int)$r['id']; ?>">Completed</a>
              <a class="btn btn-sm btn-outline-light" href="?set=cancelled&id=<?php echo (int)$r['id']; ?>">Cancel</a>
            </td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>

</div>

<script src="../assets/js/admin.js"></script>
</body>
</html>