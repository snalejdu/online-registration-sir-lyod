<?php
include 'db.php';
$pageTitle = 'Edit User — EventHub';

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) {
    header('Location: index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    if ($name === '' || $email === '') {
        $error = 'Name and email are required.';
    } else {
        try {
            $stmt = $pdo->prepare('UPDATE users SET name=?, email=? WHERE id=?');
            $stmt->execute([$name, $email, $id]);
            header('Location: add_user.php?user_updated=1');
            exit;
        } catch (PDOException $e) {
            if (strpos($e->getMessage(), '1062') !== false || $e->getCode() === '23000') {
                $error = 'A user with that email already exists.';
            } else {
                error_log('User update error: ' . $e->getMessage());
                $error = 'An unexpected error occurred.';
            }
        }
    }
}

$stmt = $pdo->prepare('SELECT id,name,email FROM users WHERE id = ?');
$stmt->execute([$id]);
$user = $stmt->fetch();
if (!$user) {
    header('Location: add_user.php');
    exit;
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
  <h1>Edit User</h1>
  <?php if (!empty($error)): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
  <?php endif; ?>

  <form method="POST">
    <label>User Name</label>
    <input type="text" name="name" value="<?= htmlspecialchars($user['name']) ?>" required>
    <label>Email</label>
    <input type="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" required>
    <button type="submit">Save</button>
  </form>

  <p><a href="add_user.php">← Back</a></p>
</div>

<footer style="text-align:center;margin:2rem 0;">
    &copy; <?= date('Y') ?> EventHub
</footer>
</body>
</html>
