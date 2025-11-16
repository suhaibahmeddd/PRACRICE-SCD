<?php
session_start();
if(!isset($_SESSION['email'])){
    header("Location: login.php");
    exit;
}
include "db.php";

// Handle search safely
$search = "";
if(isset($_GET['search'])){
    $search = $conn->real_escape_string($_GET['search']);
    $sql = "SELECT * FROM members 
            WHERE First_Name LIKE '%$search%' 
            OR Last_Name LIKE '%$search%' 
            OR Email LIKE '%$search%'";
} else {
    $sql = "SELECT * FROM members";
}

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manage Members</title>
<style>
body{
    font-family:'Poppins',sans-serif;
    background: linear-gradient(135deg,#667eea,#764ba2);
    margin:0;
    padding:20px;
}
.container{
    max-width:1100px;
    margin:auto;
    background:white;
    padding:25px;
    border-radius:12px;
    box-shadow:0 15px 35px rgba(0,0,0,0.1);
}
h2{text-align:center;color:#333;margin-bottom:20px;}
form{
    text-align:center;
    margin-bottom:20px;
}
input[type="text"]{
    padding:8px;
    width:250px;
    border:1px solid #ddd;
    border-radius:6px;
}
button{
    padding:9px 15px;
    border:none;
    background:linear-gradient(135deg,#667eea,#764ba2);
    color:white;
    border-radius:6px;
    cursor:pointer;
    font-weight:600;
}
button:hover{
    transform:translateY(-2px);
    box-shadow:0 5px 15px rgba(102,126,234,0.4);
}
table{
    width:100%;
    border-collapse:collapse;
    margin-top:15px;
}
th, td{
    padding:12px;
    text-align:left;
    border-bottom:1px solid #ddd;
}
th{
    background:#f8f9fa;
    color:#333;
}
tr:hover{
    background:#f1f1f1;
}
.actions a{
    padding:6px 12px;
    border-radius:4px;
    text-decoration:none;
    margin-right:5px;
    font-size:14px;
    transition:.25s;
}
.edit{
    background:#ffc107;
    color:#333;
}
.edit:hover{
    background:#e0a800;
}
.delete{
    background:#dc3545;
    color:white;
}
.delete:hover{
    background:#c82333;
}
</style>
</head>
<body>

<div class="container">
<h2>📋 Manage Members</h2>

<form method="GET">
    <input type="text" name="search" placeholder="Search by Name or Email" value="<?= htmlspecialchars($search); ?>">
    <button type="submit">Search</button>
</form>

<table>
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Gender</th>
    <th>DOB</th>
    <th>Email</th>
    <th>Contact</th>
    <th>Membership</th>
    <th>Status</th>
    <th>Actions</th>
</tr>

<?php
if($result->num_rows > 0){
    while($row = $result->fetch_assoc()){
        echo "<tr>
            <td>{$row['Member_ID']}</td>
            <td>{$row['First_Name']} {$row['Last_Name']}</td>
            <td>{$row['Gender']}</td>
            <td>{$row['DOB']}</td>
            <td>{$row['Email']}</td>
            <td>{$row['Contact']}</td>
            <td>{$row['Membership_Type']}</td>
            <td>{$row['Status']}</td>
            <td class='actions'>
                <a href='edit_member.php?id={$row['Member_ID']}' class='edit'>✏️ Edit</a>
                <a href='delete_member.php?id={$row['Member_ID']}' class='delete' onclick='return confirm(\"Are you sure?\")'>🗑️ Delete</a>
            </td>
        </tr>";
    }
} else {
    echo "<tr><td colspan='9' style='text-align:center;font-style:italic;color:#666;'>No members found.</td></tr>";
}
?>
</table>

</div>

</body>
</html>
