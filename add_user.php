<?php
include 'db.php';
$pageTitle = 'Add User — EventHub';
$error = '';

if(isset($_POST['submit'])){
    $name  = trim($_POST['name']);
    $email = trim($_POST['email']);
    if ($name === '' || $email === '') {
        $error = 'Name and email are required.';
    } else {
        try {
            $stmt = $pdo->prepare("INSERT INTO users (name, email) VALUES (?, ?)");
            $stmt->execute([$name, $email]);
            header("Location: index.php?user_added=1");
            exit;
        } catch (PDOException $e) {
            $msg = $e->getMessage();
            if (strpos($msg, '1062') !== false || $e->getCode() === '23000') {
                $error = 'A user with that email already exists.';
            } else {
                error_log("User insert error: " . $e->getMessage());
                $error = 'An unexpected error occurred.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title><?php echo isset($pageTitle) ? $pageTitle : 'EventHub'; ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header>
  <nav>
    <a href="index.php">Home</a>
    <a href="create.php">New Registration</a>
    <a href="add_user.php">Add User</a>
    <a href="add_event.php">Add Event</a>
  </nav>
</header>
<div class="page">
  <h1>Add User</h1>
  <?php if ($error): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
  <?php endif; ?>

  <form method="POST">
    <label>User Name</label>
    <input type="text" name="name" value="<?= isset($_POST['name']) ? htmlspecialchars($_POST['name']) : '' ?>" required>
    <label>Email</label>
    <input type="email" name="email" value="<?= isset($_POST['email']) ? htmlspecialchars($_POST['email']) : '' ?>" required>
    <button name="submit">Add User</button>
  </form>
  <!-- Users table under the form -->
  <?php $users = $pdo->query("SELECT id,name,email FROM users ORDER BY name")->fetchAll(); ?>
  <div class="card">
    <h2>All Users</h2>
    <?php if ($users && count($users) > 0): ?>
      <div class="table-wrap">
        <table>
          <thead><tr><th>#</th><th>Name</th><th>Email</th><th>Actions</th></tr></thead>
          <tbody>
            <?php $ui = 1; foreach ($users as $u): ?>
                <tr>
                  <td><?= $ui++ ?></td>
                  <td><?= htmlspecialchars($u['name']) ?></td>
                  <td><?= htmlspecialchars($u['email']) ?></td>
                  <td>
                    <a href="edit_user.php?id=<?= (int)$u['id'] ?>" class="btn btn-ghost btn-sm">✏ Edit</a>
                    <form method="POST" action="delete_user.php" onsubmit="return confirm('Delete this user? This cannot be undone.');" style="display:inline;">
                      <input type="hidden" name="id" value="<?= (int)$u['id'] ?>">
                      <button type="submit" class="btn btn-danger">✕ Delete</button>
                    </form>
                  </td>
                </tr>
              <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php else: ?>
      <p>No users yet.</p>
    <?php endif; ?>
  </div>
</div>

<footer style="text-align:center;margin:2rem 0;">
    &copy; <?= date('Y') ?> EventHub
</footer>
</body>
</html>