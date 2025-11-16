<?php
session_start();
if(!isset($_SESSION['email'])){
    header("Location: login.php");
    exit;
}
include "db.php";

$total_fee = "";
$selected_member = "";

if($_SERVER['REQUEST_METHOD']=="POST"){
    $member_id = $_POST['member_id'];
    $selected_member = $member_id;

    // Get member data
    $m = $conn->query("SELECT * FROM members WHERE Member_ID='$member_id'");
    $member = $m->fetch_assoc();

    // Get membership fee
    $mem_type = $member['Membership_Type'];
    $mem_fee_res = $conn->query("SELECT Fee FROM membership_type WHERE Type_Name='$mem_type'");
    $mem_fee_row = $mem_fee_res->fetch_assoc();
    $mem_fee = $mem_fee_row ? $mem_fee_row['Fee'] : 0;

    // Get all sports fees for this member
    $booking_res = $conn->query("SELECT b.Sport_ID, s.Fee FROM booking b 
                                 JOIN sports s ON b.Sport_ID=s.Sport_ID 
                                 WHERE b.Member_ID='$member_id'");
    $sport_fee = 0;
    while($row = $booking_res->fetch_assoc()){
        $sport_fee += $row['Fee'];
    }

    $total_fee = $mem_fee + $sport_fee;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Calculate Fees</title>
<style>
body{
    font-family:'Segoe UI',sans-serif;
    background: linear-gradient(135deg,#667eea,#764ba2);
    margin:0;
    padding:20px;
}
.container{
    max-width:700px;
    margin:auto;
    background:white;
    padding:25px;
    border-radius:12px;
    box-shadow:0 15px 35px rgba(0,0,0,0.1);
}
h2{text-align:center;color:#333;margin-bottom:20px;}
select{
    width:100%;
    padding:10px;
    margin-bottom:15px;
    border-radius:6px;
    border:1px solid #ddd;
}
button{
    width:100%;
    padding:12px;
    background: linear-gradient(135deg,#667eea,#764ba2);
    color:white;
    border:0;
    border-radius:8px;
    font-size:16px;
    font-weight:600;
    cursor:pointer;
    transition:.25s;
}
button:hover{
    transform:translateY(-2px);
    box-shadow:0 5px 15px rgba(102,126,234,0.4);
}
.result{
    margin-top:20px;
    background:#f8f9fa;
    padding:15px;
    border-radius:8px;
    text-align:center;
    font-weight:bold;
    font-size:18px;
}
</style>
</head>
<body>

<div class="container">
<h2>💰 Calculate Member Fees</h2>

<form method="POST">
<select name="member_id" required>
    <option value="">Select Member</option>
    <?php
    $members = $conn->query("SELECT Member_ID, First_Name, Last_Name FROM members");
    while($m = $members->fetch_assoc()){
        $selected = ($m['Member_ID']==$selected_member)?'selected':'';
        echo "<option value='{$m['Member_ID']}' $selected>{$m['First_Name']} {$m['Last_Name']}</option>";
    }
    ?>
</select>
<button type="submit">Calculate Total Fee</button>
</form>

<?php if($total_fee!==""): ?>
<div class="result">
    🧾 Total Payable Amount for <?= $member['First_Name']." ".$member['Last_Name']; ?>: <span style="color:#667eea;">$<?= $total_fee; ?></span>
</div>
<?php endif; ?>

</div>
</body>
</html>
