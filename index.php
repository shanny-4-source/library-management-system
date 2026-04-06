<?php include "db.php";

session_start();
if($_SESSION['role'] != 'admin'){
    header("Location: login.php");
    exit();
}


?>


<?php
// Total Books
$total_books = $conn->query("SELECT COUNT(*) as total FROM books")->fetch_assoc()['total'];

// Total Members
$total_members = $conn->query("SELECT COUNT(*) as total FROM members")->fetch_assoc()['total'];

// Borrowed
$borrowed = $conn->query("SELECT COUNT(*) as total FROM transactions WHERE status='Borrowed'")
                 ->fetch_assoc()['total'];

// Overdue
$overdue = $conn->query("SELECT COUNT(*) as total FROM transactions WHERE status='Overdue'")
                ->fetch_assoc()['total'];

// Activity calculations
$in_use = $borrowed;
$percentage = ($total_books > 0) ? ($in_use / $total_books) * 100 : 0;

$total_transactions = $conn->query("SELECT COUNT(*) as total FROM transactions")->fetch_assoc()['total'];
$overdue_rate = ($total_transactions > 0) ? ($overdue / $total_transactions) * 100 : 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard</title>

<link rel="stylesheet" href="style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

</head>
<body>

<header class="navbar">
    <div class="menu-icon" onclick="openMenu()">
<i class="fa fa-bars"></i>
</div>

<div id="sideMenu" class="side-menu">

<div class="menu-header">
<h2>AGATHA'S LIBRARY</h2>
<span class="close-btn" onclick="closeMenu()">×</span>
</div>

<a href="index.php">Dashboard</a>

  <a href="books.php">Books</a>
  <a href="members.php">Members</a>
  <a href="trans.php">Transactions</a>
  <a href="repo.php">Reports</a>



<a href="logout.php">Logout</a>

</div>
    <div class="logo">Agatha's  <span>Library</span></div>
</header>

<main class="main">

<h1>Dashboard</h1>
<p>Welcome to the Library Management System</p>

<style>
  .main {
  flex: 1;
  padding: 30px;
  background: #f5f7fb;
}

.cards {
  display: flex;
  gap: 20px;
  margin: 20px 0;
}

.card {
  background: white;
  padding: 20px;
  border-radius: 10px;
  flex: 1;
}
</style>
<div class="cards">

  <div class="card">
    <h4>Total Books</h4>
    <h2><?php echo $total_books; ?></h2>
  </div>

  <div class="card">
    <h4>Total Members</h4>
    <h2><?php echo $total_members; ?></h2>
  </div>

  <div class="card">
    <h4>Currently Borrowed</h4>
    <h2><?php echo $borrowed; ?></h2>
  </div>

  <div class="card">
    <h4>Overdue Books</h4>
    <h2><?php echo $overdue; ?></h2>
  </div>

</div>

<!-- Bottom Section -->
<div class="bottom">

  <!-- ✅ REAL RECENT TRANSACTIONS -->
  <div class="transactions">
    <h3>Recent Transactions</h3>

    <?php
    $recent = $conn->query("
      SELECT t.*, b.title 
      FROM transactions t
      JOIN books b ON t.book_id = b.id
      ORDER BY t.id DESC LIMIT 3
    ");

    while($row = $recent->fetch_assoc()) {
    ?>
      <div class="item">
        <span><?php echo $row['title']; ?></span>

        <span class="<?php echo strtolower($row['status']); ?>">
          <?php echo $row['status']; ?>
        </span>
      </div>
    <?php } ?>

  </div>

  <!-- ✅ DYNAMIC ACTIVITY -->
  <div class="activity">
    <h3>Library Activity</h3>

    <p>Books in Circulation (<?php echo $in_use . "/" . $total_books; ?>)</p>
    <div class="bar">
      <div class="fill blue" style="width: <?php echo $percentage; ?>%"></div>
    </div>

    <p>Overdue Rate (<?php echo round($overdue_rate); ?>%)</p>
    <div class="bar">
      <div class="fill red" style="width: <?php echo $overdue_rate; ?>%"></div>
    </div>

    <p><?php echo date("l, F j, Y"); ?></p>

  </div>

</div>

</main>

<script src="script.js"></script>
</body>
</html>