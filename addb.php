<?php
include "db.php";

$title = $_POST['title'];
$author = $_POST['author'];
$isbn = $_POST['isbn'];
$category = $_POST['category'];
$copies = $_POST['copies'];
$available = $_POST['available'];

/* IMAGE UPLOAD */
$image = $_FILES['image']['name'];
$temp = $_FILES['image']['tmp_name'];
move_uploaded_file($temp, "images/" . $image);

/* INSERT INTO DATABASE */
$sql = "INSERT INTO books (title, author, isbn, category, copies, available, image)
VALUES ('$title', '$author', '$isbn', '$category', '$copies', '$available', '$image')";

$conn->query($sql);

header("Location: books.php");
?>