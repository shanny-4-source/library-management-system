<?php
session_start();
include "db.php";

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$book_id = $_GET['id'];

// Check if already borrowed (prevent duplicate)
$check = $conn->query("
SELECT * FROM transactions 
WHERE user_id=$user_id AND book_id=$book_id AND status='Borrowed'
");

if($check->num_rows > 0){
    die("You already borrowed this book.");
}

// Check availability
$book = $conn->query("SELECT available FROM books WHERE id=$book_id")->fetch_assoc();

if($book['available'] <= 0){
    die("Book not available.");
}

// Dates
$borrow_date = date("Y-m-d");
$due_date = date("Y-m-d", strtotime("+7 days"));

// Insert transaction
$conn->query("
INSERT INTO transactions (book_id, user_id, borrow_date, due_date, status)
VALUES ($book_id, $user_id, '$borrow_date', '$due_date', 'Borrowed')
");

// Reduce stock
$conn->query("
UPDATE books SET available = available - 1 WHERE id=$book_id
");

// Redirect
header("Location: mybooks.php?success=1");
?>