<?php
include 'db.php';

if(isset($_POST['submit'])) {
    $name = $_POST['full_name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $event = $_POST['event_name'];

    mysqli_query($conn, "INSERT INTO registrations 
    (full_name, email, phone, event_name) 
    VALUES ('$name', '$email', '$phone', '$event')");

    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Register Event</title>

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
<h2>🎟 Register Event</h2>

<form method="POST">
<label>Full Name</label>
<input type="text" name="full_name" required>

<label>Email</label>
<input type="email" name="email" required>

<label>Phone</label>
<input type="text" name="phone" required>

<label>Event Name</label>
<input type="text" name="event_name" required>

<button type="submit" name="submit">Register</button>

<a href="index.php">← Back to List</a>

</form>
</div>

</body>
</html>