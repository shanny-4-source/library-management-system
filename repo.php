<?php
session_start();


include "db.php";
?>

<?php

// Total Books
$total_books = $conn->query("SELECT COUNT(*) as total FROM books")->fetch_assoc()['total'];

// Available Books
$available_books = $conn->query("SELECT SUM(available) as total FROM books")->fetch_assoc()['total'];

// Books on Loan
$on_loan = $conn->query("SELECT COUNT(*) as total FROM transactions WHERE status='Borrowed'")
                ->fetch_assoc()['total'];

// Total Members
$total_members = $conn->query("SELECT COUNT(*) as total FROM members")->fetch_assoc()['total'];

// Active Members (who borrowed books)
$active_members = $conn->query("SELECT COUNT(DISTINCT member_id) as total FROM transactions WHERE status='Borrowed'")
                       ->fetch_assoc()['total'];

// Total Fines (calculate overdue)
$total_fines = 0;

$fine_query = $conn->query("SELECT due_date FROM transactions WHERE status='Overdue'");
while($row = $fine_query->fetch_assoc()){
    $days = (strtotime(date('Y-m-d')) - strtotime($row['due_date'])) / (60*60*24);
    if($days > 0){
        $total_fines += $days * 10; // 10 per day
    }
}

// Books by Category
$categories = $conn->query("
SELECT category, COUNT(*) as total 
FROM books 
GROUP BY category
");

?>


<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Reports</title>
<link rel="stylesheet" href="mng.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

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

<a href="index.php">Dashboard</a>
  <a href="books.php">Books</a>
  <a href="members.php">Members</a>
  <a href="trans.php">Transactions</a>
  <a href="repo.php">Reports</a>



<a href="logout.php">Logout</a>

</div>
    <div class="logo">Agatha's  <span>Library</span></div>
</header>


<style>
.main{
    flex:1;
    padding:30px;
}

/* HEADER */
.header h1{
    margin-bottom:5px;
}

.header p{
    color:#666;
    margin-bottom:20px;
}

/* TABS */
.tabs{
    display:flex;
    gap:10px;
    margin-bottom:20px;
}

.tabs button{
    padding:8px 15px;
    border:none;
    background:#eee;
    border-radius:20px;
    cursor:pointer;
}

.tabs button.active{
    background:#ddd;
}

/* CARDS */
.container{
    display:flex;
    gap:20px;
}

.card{
    background:#fff;
    padding:20px;
    border-radius:12px;
    flex:1;
    box-shadow:0 2px 5px rgba(0,0,0,0.05);
}

/* BOOK CATEGORY */
.category{
    margin-top:15px;
}

.category p{
    margin-bottom:5px;
}

.bar{
    height:8px;
    background:#ddd;
    border-radius:10px;
    overflow:hidden;
}

.fill{
    height:100%;
    background:#2f5bff;
}

/* STATS */
.stat{
    display:flex;
    justify-content:space-between;
    padding:10px 0;
    border-bottom:1px solid #eee;
}

.stat:last-child{
    border:none;
}

.green{
    color:green;
}

.red{
    color:red;
}

.blue{
    color:#2f5bff;
}

</style>
<!-- MAIN CONTENT -->
<main class="main">

        <h1>Reports</h1>
        <p>Generate and view library reports and analytics</p>


    <!-- TABS -->
    <div class="tabs">
        <button onclick="showTab('overview')">Overview</button>
        <button onclick="showTab('overdue')">Overdue Books</button>
        <button onclick="showTab('popular')">Popular Books</button>
        <button onclick="showTab('members')">Member Activity</button>
       
    </div>

    <!-- OVERVIEW -->
<div id="overview" class="tab-content">
  <h2>Library Statistics</h2>
  <!-- your current overview content -->
</div>

<!-- OVERDUE -->
<div id="overdue" class="tab-content" style="display:none;">
  <h2>Overdue Books</h2>
  <?php
  $overdue = $conn->query("
    SELECT b.title, u.name, t.due_date
    FROM transactions t
    JOIN books b ON t.book_id = b.id
    JOIN users u ON t.member_id = u.id
    WHERE t.status='Overdue'
  ");

  while($row = $overdue->fetch_assoc()){
      echo "<p>{$row['title']} - {$row['name']} (Due: {$row['due_date']})</p>";
  }
  ?>
</div>

<!-- POPULAR -->
<div id="popular" class="tab-content" style="display:none;">
  <h2>Popular Books</h2>
  <?php
  $popular = $conn->query("
    SELECT b.title, COUNT(*) as total
    FROM transactions t
    JOIN books b ON t.book_id = b.id
    GROUP BY t.book_id
    ORDER BY total DESC
    LIMIT 5
  ");

  while($row = $popular->fetch_assoc()){
      echo "<p>{$row['title']} - Borrowed {$row['total']} times</p>";
  }
  ?>
</div>

<!-- MEMBERS -->
<div id="members" class="tab-content" style="display:none;">
  <h2>Member Activity</h2>
  <?php
  $members = $conn->query("
    SELECT u.name, COUNT(t.id) as books
    FROM users u
    LEFT JOIN transactions t ON u.id = t.member_id
    WHERE u.role='user'
    GROUP BY u.id
  ");

  while($row = $members->fetch_assoc()){
      echo "<p>{$row['name']} - Borrowed {$row['books']} books</p>";
  }
  ?>
</div>



     
    <!-- CONTENT -->
    <div class="container">

        <!-- BOOK CATEGORY -->
        <?php while($cat = $categories->fetch_assoc()) { 
    $percent = ($total_books > 0) ? ($cat['total'] / $total_books) * 100 : 0;
?>
<div class="category">
    <p><?php echo $cat['category']; ?></p>
    <div class="bar">
        <div class="fill" style="width: <?php echo $percent; ?>%"></div>
    </div>
    <small><?php echo $cat['total']; ?></small>
</div>
<?php } ?>

        <!-- STATISTICS -->
        <div class="card">
            <h3>Library Statistics</h3>

           <div class="stat">
    <span>Total Books</span>
    <strong><?php echo $total_books; ?></strong>
</div>

<div class="stat">
    <span>Available Books</span>
    <strong class="green"><?php echo $available_books; ?></strong>
</div>

<div class="stat">
    <span>Books on Loan</span>
    <strong class="blue"><?php echo $on_loan; ?></strong>
</div>

<div class="stat">
    <span>Total Members</span>
    <strong><?php echo $total_members; ?></strong>
</div>

<div class="stat">
    <span>Active Members</span>
    <strong class="green"><?php echo $active_members; ?></strong>
</div>

<div class="stat">
    <span>Total Fines</span>
    <strong class="red">KSh <?php echo $total_fines; ?></strong>
</div>
    </div>

</main>

<script>
function showTab(tabId){

    let tabs = document.querySelectorAll('.tab-content');
    tabs.forEach(tab => tab.style.display = 'none');

    document.getElementById(tabId).style.display = 'block';
}
</script>
<script src="script.js"></script>
</body>
</html>