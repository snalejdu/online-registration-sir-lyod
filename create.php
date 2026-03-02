<?php
include 'db.php';

// Page title
$pageTitle = 'New Registration — EventHub';

// If form is submitted
if(isset($_POST['submit'])){

    // Insert data into registrations table
    $stmt = $pdo->prepare("INSERT INTO registrations (user_id, event_id, phone) VALUES (?, ?, ?)");
    $stmt->execute([
        $_POST['user_id'],
        $_POST['event_id'],
        $_POST['phone']
    ]);

    // Redirect after saving
    header("Location: index.php?created=1");
    exit;
}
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
  <h1>New Registration</h1>

  <!-- Registration form -->
  <form method="POST">

    <!-- Dropdown for users -->
    <label>Select User</label>
    <select name="user_id" required>
      <option value="">-- Choose User --</option>
      <?php
      // Get users from database
      $users = $pdo->query("SELECT id,name FROM users ORDER BY name")->fetchAll();
      foreach($users as $u){
        echo "<option value=\"" . (int)$u['id'] . "\">" . htmlspecialchars($u['name']) . "</option>";
      }
      ?>
    </select>

    <!-- Dropdown for events -->
    <label>Select Event</label>
    <select name="event_id" required>
      <option value="">-- Choose Event --</option>
      <?php
      // Get events from database
      $events = $pdo->query("SELECT id,event_name FROM events ORDER BY event_date")->fetchAll();
      foreach($events as $e){
        echo "<option value=\"" . (int)$e['id'] . "\">" . htmlspecialchars($e['event_name']) . "</option>";
      }
      ?>
    </select>

    <!-- Phone number input -->
    <label>Phone Number</label>
    <input type="text" name="phone" placeholder="Phone Number" required>

    <!-- Submit button -->
    <button type="submit" name="submit">Register</button>
  </form>
</div>

<footer style="text-align:center;margin:2rem 0;">
  &copy; <?= date('Y') ?> EventHub
</footer>

</body>
</html>