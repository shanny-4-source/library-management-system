<?php include "db.php";

$member_id = $_POST['member_id'];
$name = $_POST['name'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$type = $_POST['type'];
$status = "Active";
$join_date = date("Y-m-d");

$sql = "INSERT INTO members (member_id, name, email, phone, type, status, join_date)
VALUES ('$member_id','$name','$email','$phone','$type','$status','$join_date')";

$conn->query($sql);

header("Location: members.php");


$result = $conn->query("SELECT COUNT(*) as total FROM members");
$data = $result->fetch_assoc();
$count = $data['total'] + 1;

$member_id = "MEM" . str_pad($count, 3, "0", STR_PAD_LEFT);
?>

