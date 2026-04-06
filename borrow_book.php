<?php
session_start();
include "db.php";

// Only users allowed
if($_SESSION['role'] != 'user'){
    header("Location: login.php");
    exit();
}

// Fetch books
$books = $conn->query("SELECT * FROM books");
?>

<!DOCTYPE html>
<html>
<head>
<title>Borrow Book</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link rel="stylesheet" href="mng.css">

<style>
.book-grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
    gap:20px;
    margin-top:20px;
}

.book-card{
    background:#fff;
    padding:15px;
    border-radius:12px;
    box-shadow:0 2px 5px rgba(0,0,0,0.05);
}
.book-img{
    width:100%;
    height:300px;
    object-fit:cover;
    border-radius:8px;
}

.btn{
    margin-top:10px;
    background:#020617;
    color:#fff;
    padding:8px 12px;
    border:none;
    border-radius:8px;
    cursor:pointer;
}
</style>

</head>

<body>

<header class="navbar">
    <div class="menu-icon" onclick="openMenu()">
<i class="fa fa-bars"></i>
</div>

<!-- SIDEBAR MENU -->
<div id="sideMenu" class="side-menu">

<div class="menu-header">
<h2>AGATHA'S LIBRARY</h2>
<span class="close-btn" onclick="closeMenu()">×</span>
</div>

  <a href="mybooks.php">My Books</a>
  <a href="logout.php">Logout</a>

</div>
    <div class="logo">Agatha's  <span>Library</span></div>
</header>

<div class="main">

<h1>Borrow a Book</h1>

<div class="book-grid">

<?php while($row = $books->fetch_assoc()){ ?>

<div class="book-card">
    <img src="<?php echo $row['image']; ?>" class="book-img">

<h3><?php echo $row['title']; ?></h3>
<p><?php echo $row['author']; ?></p>
<p>Available: <?php echo $row['available']; ?></p>

<?php if($row['available'] > 0){ ?>

<a href="process_borrow.php?id=<?php echo $row['id']; ?>">
    <button class="btn">Borrow</button>
</a>

<?php } else { ?>

<button class="btn" disabled>No Copies</button>

<?php } ?>

</div>

<?php } ?>

</div>

</div>
<script src="script.js"></script>
</body>
</html>