<?php
require "../config/db.php";
require "../config/auth.php";
require_admin();

$err="";

if(isset($_POST['create'])){
  $title = trim($_POST['title'] ?? "");
  $desc  = trim($_POST['description'] ?? "");
  $price = (float)($_POST['price'] ?? 0);

  if($title==="" || $desc==="") $err="Title and Description required.";
  else {
    $stmt=$conn->prepare("INSERT INTO services(title,description,price) VALUES(?,?,?)");
    $stmt->execute([$title,$desc,$price]);
    header("Location: services.php"); exit;
  }
}

if(isset($_POST['update'])){
  $id    = (int)($_POST['id'] ?? 0);
  $title = trim($_POST['title'] ?? "");
  $desc  = trim($_POST['description'] ?? "");
  $price = (float)($_POST['price'] ?? 0);

  $stmt=$conn->prepare("UPDATE services SET title=?, description=?, price=? WHERE id=?");
  $stmt->execute([$title,$desc,$price,$id]);
  header("Location: services.php"); exit;
}

if(isset($_GET['delete'])){
  $id=(int)$_GET['delete'];
  $stmt=$conn->prepare("DELETE FROM services WHERE id=?");
  $stmt->execute([$id]);
  header("Location: services.php"); exit;
}

$edit=null;
if(isset($_GET['edit'])){
  $id=(int)$_GET['edit'];
  $stmt=$conn->prepare("SELECT * FROM services WHERE id=?");
  $stmt->execute([$id]);
  $edit=$stmt->fetch(PDO::FETCH_ASSOC);
}

$rows=$conn->query("SELECT * FROM services ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Services CRUD</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container py-4">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="fw-bold mb-0">Manage Services</h4>
    <a class="btn btn-outline-dark btn-sm" href="dashboard.php">Back</a>
  </div>

  <?php if($err): ?><div class="alert alert-danger"><?php echo htmlspecialchars($err); ?></div><?php endif; ?>

  <div class="card shadow-sm mb-3">
    <div class="card-body">
      <form method="post" class="row g-2">
        <input type="hidden" name="id" value="<?php echo (int)($edit['id'] ?? 0); ?>">
        <div class="col-md-4">
          <input class="form-control" name="title" placeholder="Service title" value="<?php echo htmlspecialchars($edit['title'] ?? ''); ?>" required>
        </div>
        <div class="col-md-4">
          <input class="form-control" name="description" placeholder="Description" value="<?php echo htmlspecialchars($edit['description'] ?? ''); ?>" required>
        </div>
        <div class="col-md-2">
          <input class="form-control" name="price" type="number" step="0.01" placeholder="Price" value="<?php echo htmlspecialchars($edit['price'] ?? '0'); ?>">
        </div>
        <div class="col-md-2 d-grid">
          <?php if($edit): ?>
            <button class="btn btn-dark" name="update">Update</button>
          <?php else: ?>
            <button class="btn btn-dark" name="create">Add</button>
          <?php endif; ?>
        </div>
      </form>
    </div>
  </div>

  <div class="table-responsive">
    <table class="table table-bordered bg-white">
      <thead class="table-dark">
        <tr><th>ID</th><th>Title</th><th>Price</th><th>Actions</th></tr>
      </thead>
      <tbody>
        <?php foreach($rows as $r): ?>
          <tr>
            <td><?php echo (int)$r['id']; ?></td>
            <td><?php echo htmlspecialchars($r['title']); ?></td>
            <td><?php echo number_format((float)$r['price'],2); ?></td>
            <td>
              <a class="btn btn-sm btn-outline-dark" href="?edit=<?php echo (int)$r['id']; ?>">Edit</a>
              <a class="btn btn-sm btn-outline-danger" href="?delete=<?php echo (int)$r['id']; ?>" onclick="return confirm('Delete?')">Delete</a>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
</body>
</html>