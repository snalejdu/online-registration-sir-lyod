<?php
include 'db.php';

// always redirect back to list with a flag for UI feedback
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = intval($_POST['id']);
    if ($id) {
        $stmt = $pdo->prepare("DELETE FROM registrations WHERE id=?");
        $stmt->execute([$id]);
    }
}

header("Location: index.php?deleted=1");
exit;
?>