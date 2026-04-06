<?php
session_start();
include "db.php";

// Check login
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Get transactions for THIS USER
$query = "
SELECT t.*, b.title, b.author 
FROM transactions t
JOIN books b ON t.book_id = b.id
WHERE t.user_id = $user_id
ORDER BY t.id DESC
";

$result = $conn->query($query);

if(!$result){
    die("SQL ERROR: " . $conn->error);
}

// Stats
$current = 0;
$total = 0;
$overdue = 0;

$today = date("Y-m-d");
$data = [];

while($row = $result->fetch_assoc()){
    $total++;

    if($row['status'] != 'Returned'){
        $current++;
    }

    if($row['status'] != 'Returned' && $row['due_date'] < $today){
        $overdue++;
    }

    $data[] = $row;
}
?>
<!DOCTYPE html>
<html>
<head>
<title>My Books</title>
<link rel="stylesheet" href="mng.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>

/* HEADER */
.header h1{
    margin-bottom:5px;
}
.header p{
    color:#666;
}

/* CARDS */
.cards{
    display:flex;
    gap:20px;
    margin:20px 0;
}

.card{
    flex:1;
    background:#fff;
    padding:20px;
    border-radius:12px;
    box-shadow:0 2px 5px rgba(0,0,0,0.05);
    display:flex;
    justify-content:space-between;
    align-items:center;
}

.card h2{
    margin:5px 0;
}

/* BUTTON */
.btn{
    background:#020617;
    color:#fff;
    padding:10px 15px;
    border:none;
    border-radius:10px;
    cursor:pointer;
}

/* BOOK LIST */
.book-box{
    background:#fff;
    padding:20px;
    border-radius:12px;
}

.book-item{
    padding:20px 0;
    border-bottom:1px solid #eee;
}

.status{
    float:right;
    padding:5px 10px;
    border-radius:8px;
    font-size:12px;
}

.borrowed{ background:#dbeafe; color:#2563eb; }
.overdue{ background:#fee2e2; color:red; }

.fine{
    background:#fee2e2;
    color:red;
    display:inline-block;
    padding:5px 10px;
    border-radius:8px;
    margin-top:5px;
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

<div class="header">
<h1>My Books</h1>
<p>Manage your borrowed books and borrowing history</p>
</div>

<!-- CARDS -->
<div class="cards">

<div class="card">
  <div>
    <p>Currently Borrowed</p>
    <h2><?php echo $current; ?></h2>
  </div>
</div>

<div class="card">
  <div>
    <p>Total Borrowed</p>
    <h2><?php echo $total; ?></h2>
  </div>
</div>

<div class="card">
  <div>
    <p>Overdue Books</p>
    <h2 style="color:red;"><?php echo $overdue; ?></h2>
  </div>
</div>

</div>

<!-- BUTTON -->
<button class="btn" onclick="window.location='borrow_book.php'">
+ Borrow a Book
</button>

<?php if(isset($_GET['success'])){ ?>
<div style="background:lightgreen;padding:10px;border-radius:8px;">
    Book Borrowed Successfully!
</div>
<?php } ?>

<br><br>

<!-- BOOK LIST -->
<div class="book-box">

<h2>Currently Borrowed</h2>

<?php foreach($data as $row){ 

$today = date("Y-m-d");
$status = $row['status'];
$fine = 0;
$days = 0;

if($status != 'Returned' && $row['due_date'] < $today){
    $status = "Overdue";
    $days = (strtotime($today) - strtotime($row['due_date'])) / (60*60*24);
    $fine = $days * 1; // change fine rate here
}

?>

<?php if($row['status'] != 'Returned'){ ?>
    <form method="POST" action="return_book.php" style="margin-top:10px;">
        <input type="hidden" name="transaction_id" value="<?php echo $row['id']; ?>">
        <input type="hidden" name="book_id" value="<?php echo $row['book_id']; ?>">
        <button type="submit" class="btn">Return Book</button>
    </form>
<?php } ?>



<div class="book-item">

<span class="status <?php echo strtolower($status); ?>">
<?php echo $status; ?>
</span>

<h3><?php echo $row['title']; ?></h3>
<p>by <?php echo $row['author']; ?></p>

<p>
Borrowed: <?php echo $row['borrow_date']; ?> |
Due: <?php echo $row['due_date']; ?>

<?php if($status == "Overdue"){ ?>
<span style="color:red;">
(<?php echo $days; ?> days overdue)
</span>
<?php } ?>

</p>

<?php if($fine > 0){ ?>
<div class="fine">
Fine: $<?php echo $fine; ?>
</div>
<?php } ?>

</div>

<?php } ?>

</div>

</div>

<div id="bookModal" class="modal">
  <div class="modal-content">
    <span class="close" onclick="closeModal('bookModal')">&times;</span>

    <h2>Add New Book</h2>

    <form action="borrow_book.php" method="POST" enctype="multipart/form-data">

      <input type="text" name="title" placeholder="Book Title" required>
      <input type="text" name="author" placeholder="Author" required>
      <input type="text" name="isbn" placeholder="ISBN">
      <input type="text" name="category" placeholder="Category">
      <input type="number" name="copies" placeholder="Copies">
      <input type="number" name="available" placeholder="Available">

      <input type="file" name="image">

      <button type="submit" class="submit-btn">Borrow Book</button>

    </form>
  </div>
</div>





<script src="script.js"></script>
</body>
</html>