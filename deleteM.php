<?php
include "db.php";

$member_id = $_GET['member_id'];

$conn->query("DELETE FROM members WHERE 'member_id'='$member_id'");

header("Location: members.php");
?>