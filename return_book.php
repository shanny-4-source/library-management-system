<?php
session_start();
include "db.php";

if($_SERVER['REQUEST_METHOD'] == 'POST'){

    $transaction_id = $_POST['transaction_id'];
    $book_id = $_POST['book_id'];

    // Update transaction
    $conn->query("
        UPDATE transactions 
        SET status='Returned', return_date=CURDATE()
        WHERE id=$transaction_id
    ");

    // Increase book stock
    $conn->query("
        UPDATE books 
        SET available = available + 1 
        WHERE id=$book_id
    ");

    // Redirect back
    header("Location: mybooks.php");
    exit();
}
?>