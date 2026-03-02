<?php
include 'db.php';
$pageTitle = 'Add Event — EventHub';

if(isset($_POST['submit'])){
    $stmt = $pdo->prepare("INSERT INTO events (event_name, event_date) VALUES (?, ?)");
    $stmt->execute([$_POST['event_name'], $_POST['event_date']]);
    header("Location: index.php?event_added=1");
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
  <h1>Add Event</h1>

  <form method="POST">
    <label>Event Name</label>
    <input type="text" name="event_name" required>
    <label>Date</label>
    <input type="date" name="event_date" required>
    <button name="submit">Add Event</button>
  </form>
  <!-- Events table under the form -->
  <?php $events = $pdo->query("SELECT id,event_name,event_date FROM events ORDER BY event_date")->fetchAll(); ?>
  <div class="card">
    <h2>All Events</h2>
    <?php if ($events && count($events) > 0): ?>
      <div class="table-wrap">
        <table>
          <thead><tr><th>#</th><th>Event</th><th>Date</th><th>Actions</th></tr></thead>
          <tbody>
            <?php $ei = 1; foreach ($events as $e): ?>
              <tr>
                <td><?= $ei++ ?></td>
                <td><?= htmlspecialchars($e['event_name']) ?></td>
                <td><?= htmlspecialchars(date('M j, Y', strtotime($e['event_date']))) ?></td>
                <td>
                  <a href="edit_event.php?id=<?= (int)$e['id'] ?>" class="btn btn-ghost btn-sm">✏ Edit</a>
                  <form method="POST" action="delete_event.php" onsubmit="return confirm('Delete this event? This cannot be undone.');" style="display:inline;">
                    <input type="hidden" name="id" value="<?= (int)$e['id'] ?>">
                    <button type="submit" class="btn btn-danger">✕ Delete</button>
                  </form>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php else: ?>
      <p>No events yet.</p>
    <?php endif; ?>
  </div>
</div>

<footer style="text-align:center;margin:2rem 0;">
  &copy; <?= date('Y') ?> EventHub
</footer>
</body>
</html>