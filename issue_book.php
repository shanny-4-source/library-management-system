<?php
include "db.php";

$book_id = $_POST['book_id'];
$member_id = $_POST['member_id'];
$borrow_date = $_POST['borrow_date'];
$due_date = $_POST['due_date'];

// Insert transaction
$conn->query("
INSERT INTO transactions (book_id, member_id, borrow_date, due_date, status)
VALUES ('$book_id', '$member_id', '$borrow_date', '$due_date', 'Borrowed')
");

// Reduce available books
$conn->query("
UPDATE books 
SET available = available - 1 
WHERE id = $book_id
");

header("Location: trans.php");
?>