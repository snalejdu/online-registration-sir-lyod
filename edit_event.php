<?php
include 'db.php';
$pageTitle = 'Edit Event — EventHub';

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) {
    header('Location: index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['event_name'] ?? '');
    $date = trim($_POST['event_date'] ?? '');
    if ($name === '' || $date === '') {
        $error = 'Event name and date are required.';
    } else {
        try {
            $stmt = $pdo->prepare('UPDATE events SET event_name=?, event_date=? WHERE id=?');
            $stmt->execute([$name, $date, $id]);
            header('Location: add_event.php?event_updated=1');
            exit;
        } catch (PDOException $e) {
            error_log('Event update error: ' . $e->getMessage());
            $error = 'An unexpected error occurred.';
        }
    }
}

$stmt = $pdo->prepare('SELECT id,event_name,event_date FROM events WHERE id = ?');
$stmt->execute([$id]);
$event = $stmt->fetch();
if (!$event) {
    header('Location: add_event.php');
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
  <h1>Edit Event</h1>
  <?php if (!empty($error)): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
  <?php endif; ?>

  <form method="POST">
    <label>Event Name</label>
    <input type="text" name="event_name" value="<?= htmlspecialchars($event['event_name']) ?>" required>
    <label>Date</label>
    <input type="date" name="event_date" value="<?= htmlspecialchars($event['event_date']) ?>" required>
    <button type="submit">Save</button>
  </form>

  <p><a href="add_event.php">← Back</a></p>
</div>

<footer style="text-align:center;margin:2rem 0;">
    &copy; <?= date('Y') ?> EventHub
</footer>
</body>
</html>
