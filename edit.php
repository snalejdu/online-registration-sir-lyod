<?php
include 'db.php';
$pageTitle = 'Edit Registration — EventHub';

$id = (int)($_GET['id'] ?? 0);
// fetch current registration with related user/event
$sql = "SELECT r.*, u.name AS user_name, e.event_name AS event_title
    FROM registrations r
    JOIN users u ON r.user_id = u.id
    JOIN events e ON r.event_id = e.id
    WHERE r.id = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$id]);
$row = $stmt->fetch();

if (!$row) {
  header('Location: index.php');
  exit;
}

if(isset($_POST['update'])) {
  $user_id = (int)$_POST['user_id'];
  $event_id = (int)$_POST['event_id'];
  $phone = $_POST['phone'];

  $upd = $pdo->prepare("UPDATE registrations SET user_id=?, event_id=?, phone=? WHERE id=?");
  $upd->execute([$user_id, $event_id, $phone, $id]);

  header("Location: index.php?updated=1");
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
  <h1>✏ Edit Registration</h1>

  <form method="POST">
    <label>Select User</label>
    <select name="user_id" required>
    <?php
    $users = $pdo->query("SELECT id,name FROM users ORDER BY name")->fetchAll();
    foreach ($users as $u) {
      $sel = $u['id'] == $row['user_id'] ? ' selected' : '';
      echo "<option value='" . (int)$u['id'] . "'{$sel}>" . htmlspecialchars($u['name']) . "</option>";
    }
    ?>
    </select>

    <label>Select Event</label>
    <select name="event_id" required>
    <?php
    $events = $pdo->query("SELECT id,event_name FROM events ORDER BY event_date")->fetchAll();
    foreach ($events as $e) {
      $sel = $e['id'] == $row['event_id'] ? ' selected' : '';
      echo "<option value='" . (int)$e['id'] . "'{$sel}>" . htmlspecialchars($e['event_name']) . "</option>";
    }
    ?>
    </select>

    <label>Phone</label>
    <input type="text" name="phone" value="<?= htmlspecialchars($row['phone']); ?>" required>

    <button type="submit" name="update">Update</button>
  </form>

  <p><a href="index.php">← Back to List</a></p>
</div>

<footer style="text-align:center;margin:2rem 0;">
    &copy; <?= date('Y') ?> EventHub
</footer>
</body>
</html>