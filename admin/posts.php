<?php
require "../config/db.php";
require "../config/auth.php";
require_admin();

if(isset($_POST['create'])){
  $title=trim($_POST['title'] ?? "");
  $content=trim($_POST['content'] ?? "");
  $stmt=$conn->prepare("INSERT INTO posts(title,content) VALUES(?,?)");
  $stmt->execute([$title,$content]);
  header("Location: posts.php"); exit;
}

if(isset($_POST['update'])){
  $id=(int)$_POST['id'];
  $title=trim($_POST['title'] ?? "");
  $content=trim($_POST['content'] ?? "");
  $stmt=$conn->prepare("UPDATE posts SET title=?, content=? WHERE id=?");
  $stmt->execute([$title,$content,$id]);
  header("Location: posts.php"); exit;
}

if(isset($_GET['delete'])){
  $id=(int)$_GET['delete'];
  $stmt=$conn->prepare("DELETE FROM posts WHERE id=?");
  $stmt->execute([$id]);
  header("Location: posts.php"); exit;
}

$edit=null;
if(isset($_GET['edit'])){
  $id=(int)$_GET['edit'];
  $stmt=$conn->prepare("SELECT * FROM posts WHERE id=?");
  $stmt->execute([$id]);
  $edit=$stmt->fetch(PDO::FETCH_ASSOC);
}

$rows=$conn->query("SELECT * FROM posts ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Posts CRUD</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container py-4">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="fw-bold mb-0">Manage Blog Posts</h4>
    <a class="btn btn-outline-dark btn-sm" href="dashboard.php">Back</a>
  </div>

  <div class="card shadow-sm mb-3">
    <div class="card-body">
      <form method="post">
        <input type="hidden" name="id" value="<?php echo (int)($edit['id'] ?? 0); ?>">
        <div class="mb-2">
          <input class="form-control" name="title" placeholder="Post title" value="<?php echo htmlspecialchars($edit['title'] ?? ''); ?>" required>
        </div>
        <div class="mb-2">
          <textarea class="form-control" name="content" rows="4" placeholder="Post content" required><?php echo htmlspecialchars($edit['content'] ?? ''); ?></textarea>
        </div>
        <?php if($edit): ?>
          <button class="btn btn-dark" name="update">Update</button>
        <?php else: ?>
          <button class="btn btn-dark" name="create">Add</button>
        <?php endif; ?>
      </form>
    </div>
  </div>

  <div class="table-responsive">
    <table class="table table-bordered bg-white">
      <thead class="table-dark">
        <tr><th>ID</th><th>Title</th><th>Actions</th></tr>
      </thead>
      <tbody>
        <?php foreach($rows as $r): ?>
          <tr>
            <td><?php echo (int)$r['id']; ?></td>
            <td><?php echo htmlspecialchars($r['title']); ?></td>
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