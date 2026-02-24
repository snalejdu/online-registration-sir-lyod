<?php include 'db.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Event Registration System</title>
</head>
<body>

<h2>Event Registrations</h2>

<style>
body{
    font-family: Arial, sans-serif;
    background:#f4f6f9;
    margin:0;
    padding:20px;
}

.container{
    width:80%;
    margin:auto;
    background:white;
    padding:20px;
    border-radius:10px;
    box-shadow:0 2px 10px rgba(0,0,0,0.1);
}

h2{
    text-align:center;
    color:#333;
}

table{
    width:100%;
    border-collapse: collapse;
    margin-top:20px;
}

table, th, td{
    border:1px solid #ddd;
}

th, td{
    padding:12px;
    text-align:left;
}

th{
    background:#2c3e50;
    color:white;
}

a{
    text-decoration:none;
    color:#3498db;
}

button{
    padding:10px 15px;
    border:none;
    border-radius:5px;
    background:#2c3e50;
    color:white;
    cursor:pointer;
}

input{
    width:100%;
    padding:10px;
    margin:8px 0;
    border-radius:5px;
    border:1px solid #ddd;
}
</style>
<br><br>

<div class="container">

<h2>🎟 Event Registration List</h2>

<a href="create.php">
<button>Add New Participant</button>
</a>

<table>
<tr>
<th>Name</th>
<th>Email</th>
<th>Phone</th>
<th>Event</th>
<th>Action</th>
</tr>

<?php
$result = mysqli_query($conn, "SELECT * FROM registrations");

while($row = mysqli_fetch_assoc($result)){
?>

<tr>
<td><?= $row['full_name'] ?></td>
<td><?= $row['email'] ?></td>
<td><?= $row['phone'] ?></td>
<td><?= $row['event_name'] ?></td>
<td>
<a href="edit.php?id=<?= $row['id'] ?>">Edit</a> |
<a href="delete.php?id=<?= $row['id'] ?>" 
onclick="return confirm('Delete this record?')">Delete</a>
</td>
</tr>

<?php } ?>

</table>
</div>

</body>
</html>