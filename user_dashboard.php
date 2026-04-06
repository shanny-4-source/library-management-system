<?php 
session_start();



include "db.php";

// STATS
$total_books = $conn->query("SELECT COUNT(*) as total FROM books")->fetch_assoc()['total'];
$total_members = $conn->query("SELECT COUNT(*) as total FROM members")->fetch_assoc()['total'];
$borrowed = $conn->query("SELECT COUNT(*) as total FROM transactions WHERE status='Borrowed'")->fetch_assoc()['total'];
$overdue = $conn->query("SELECT COUNT(*) as total FROM transactions WHERE status='Overdue'")->fetch_assoc()['total'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>User Dashboard</title>
<link rel="stylesheet" href="mng.css">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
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

<?php if($_SESSION['role'] == 'admin'){ ?>
  <a href="books.php">Books</a>
  <a href="members.php">Members</a>
  <a href="trans.php">Transactions</a>
  <a href="repo.php">Reports</a>
<?php } ?>

<?php if($_SESSION['role'] == 'user'){ ?>
  <a href="mybooks.php">My Books</a>
<?php } ?>

<a href="logout.php">Logout</a>

</div>
  
  <div class="logo">Agatha's <span>Library</span></div>

  <div class="user-box">
      
      <div>
        <strong><?php echo $_SESSION['name']; ?></strong><br>
        <small>User</small>
      </div>
    </div>

 
</header>

<style>
    .user-box {
  display: flex;
  align-items: center;
  gap: 10px;
  margin: 20px 0;
}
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

.icon {
  font-size: 24px;
}

.blue { color: blue; }
.green { color: green; }
.purple { color: purple; }
.red { color: red; }

.table-container {
  background: white;
  padding: 20px;
  border-radius: 10px;
}
</style>


  <!-- MAIN -->
  <main class="main">

    <h1>Dashboard</h1>
    <p>Welcome to the Library Management System</p>

    <!-- CARDS -->
    <div class="cards">

      <div class="card">
        
        <p>Borrowed</p>
        <h2><?php echo $borrowed; ?></h2>
      </div>

      <div class="card">
        
        <p>Overdue</p>
        <h2><?php echo $overdue; ?></h2>
      </div>

    </div>

    <!-- RECENT TRANSACTIONS -->
    <div class="table-container">
      <h3>My Recent Books</h3>

      <table>
        <tr>
          <th>Book</th>
          <th>Due Date</th>
          <th>Status</th>
        </tr>

        <?php
        $user = $_SESSION['name'];

        $query = "
        SELECT b.title, t.due_date, t.status
        FROM transactions t
        JOIN books b ON t.book_id = b.id
        JOIN members m ON t.member_id = m.id
        WHERE m.name = '$user'
        ORDER BY t.id DESC LIMIT 5
        ";

        $result = $conn->query($query);

        while($row = $result->fetch_assoc()){
        ?>
        <tr>
          <td><?php echo $row['title']; ?></td>
          <td><?php echo $row['due_date']; ?></td>
          <td><?php echo $row['status']; ?></td>
        </tr>
        <?php } ?>

      </table>
    </div>

  </main>

</div>

<script src="script.js"></script>
</body>
</html>
