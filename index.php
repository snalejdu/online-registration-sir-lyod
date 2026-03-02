<?php
include 'db.php';
$pageTitle = 'Registrations — EventHub';

// Fetch registrations with user and event info
$sql = "SELECT registrations.id,
               users.name AS user_name,
               users.email,
               events.event_name,
               events.event_date,
               registrations.phone,
               registrations.created_at
        FROM registrations
        INNER JOIN users ON registrations.user_id = users.id
        INNER JOIN events ON registrations.event_id = events.id
        ORDER BY registrations.created_at DESC";

$stmt = $pdo->query($sql);
$rows = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title><?= $pageTitle ?></title>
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

  <h1 class="page-title">All <em>Registrations</em></h1>

  <p>
    <a href="create.php" class="btn">+ New Registration</a>
    <a href="add_user.php" class="btn btn-ghost">+ Add User</a>
    <a href="add_event.php" class="btn btn-ghost">+ Add Event</a>
  </p>

  <p class="page-subtitle">
    Manage event sign-ups, edit details, or remove entries below.
  </p>

  <!-- Success Messages -->
  <?php if (isset($_GET['deleted'])): ?>
    <div class="alert alert-success">✓ Registration deleted successfully.</div>
  <?php endif; ?>

  <?php if (isset($_GET['created'])): ?>
    <div class="alert alert-success">✓ Registration added.</div>
  <?php endif; ?>

  <?php if (isset($_GET['updated'])): ?>
    <div class="alert alert-success">✓ Registration updated.</div>
  <?php endif; ?>

  <div class="card">

    <?php if ($rows && count($rows) > 0): ?>

      <div class="table-wrap">
        <table>
          <thead>
            <tr>
              <th>#</th>
              <th>User</th>
              <th>Email</th>
              <th>Event</th>
              <th>Event Date</th>
              <th>Phone</th>
              <th>Registered</th>
              <th>Actions</th>
            </tr>
          </thead>

          <tbody>
          <?php $i = 1; foreach ($rows as $row): ?>
            <tr>
              <td><?= $i++ ?></td>
              <td><strong><?= htmlspecialchars($row['user_name']) ?></strong></td>
              <td><?= htmlspecialchars($row['email']) ?></td>
              <td>
                <span class="badge">
                  <?= htmlspecialchars($row['event_name']) ?>
                </span>
              </td>
              <td>
                <?= date('M j, Y', strtotime($row['event_date'])) ?>
              </td>
              <td><?= htmlspecialchars($row['phone']) ?></td>
              <td>
                <?= date('M j, Y', strtotime($row['created_at'])) ?>
              </td>
              <td>
                <a href="edit.php?id=<?= (int)$row['id'] ?>" class="btn btn-ghost btn-sm">✏ Edit</a>

                <form method="POST"
                      action="delete.php"
                      onsubmit="return confirm('Delete this registration? This cannot be undone.');"
                      style="display:inline;">
                  <input type="hidden" name="id" value="<?= (int)$row['id'] ?>">
                  <button type="submit" class="btn btn-danger">✕ Delete</button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
          </tbody>

        </table>
      </div>

    <?php else: ?>

      <div class="empty">
        <p>
          No registrations yet.
          <a href="create.php" style="color:var(--accent);">
            Register the first participant →
          </a>
        </p>
      </div>

    <?php endif; ?>

  </div>

  <footer style="text-align:center;margin:2rem 0;">
    &copy; <?= date('Y') ?> EventHub
  </footer>

</div>

</body>
</html>