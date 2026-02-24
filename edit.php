<?php
include 'db.php';

$id = $_GET['id'];
$result = mysqli_query($conn, "SELECT * FROM registrations WHERE id=$id");
$row = mysqli_fetch_assoc($result);

if(isset($_POST['update'])) {
    $name = $_POST['full_name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $event = $_POST['event_name'];

    mysqli_query($conn, "UPDATE registrations SET 
        full_name='$name',
        email='$email',
        phone='$phone',
        event_name='$event'
        WHERE id=$id");

    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Registration</title>

<style>
body{
    font-family: Arial;
    background:#f4f6f9;
    margin:0;
    padding:20px;
}

.container{
    width:40%;
    margin:auto;
    background:white;
    padding:25px;
    border-radius:12px;
    box-shadow:0 2px 15px rgba(0,0,0,0.1);
}

h2{
    text-align:center;
    color:#333;
    margin-bottom:20px;
}

label{
    font-weight:bold;
    font-size:14px;
}

input{
    width:100%;
    padding:12px;
    margin:8px 0 15px 0;
    border-radius:6px;
    border:1px solid #ddd;
    font-size:14px;
}

button{
    width:100%;
    padding:12px;
    border:none;
    border-radius:6px;
    background:#2c3e50;
    color:white;
    font-size:16px;
    cursor:pointer;
}

button:hover{
    background:#34495e;
}

a{
    display:block;
    text-align:center;
    margin-top:15px;
    text-decoration:none;
    color:#3498db;
}
</style>

</head>

<body>

<div class="container">

<h2>✏ Edit Registration</h2>

<form method="POST">

<label>Full Name</label>
<input type="text" name="full_name" 
value="<?= $row['full_name']; ?>" required>

<label>Email</label>
<input type="email" name="email" 
value="<?= $row['email']; ?>" required>

<label>Phone</label>
<input type="text" name="phone" 
value="<?= $row['phone']; ?>" required>

<label>Event Name</label>
<input type="text" name="event_name" 
value="<?= $row['event_name']; ?>" required>

<button type="submit" name="update">Update</button>

<a href="index.php">← Back to List</a>

</form>

</div>

</body>
</html>