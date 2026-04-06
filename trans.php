<?php 
session_start();
include "db.php";

$conn->query("UPDATE transactions SET status='Overdue'WHERE status='Borrowed' AND due_date < CURDATE()");

if(!isset($_SESSION['name']) || !isset($_SESSION['role'])){
    header("Location: login.php");
    exit();
}

?>



<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Transactions</title>
<link rel="stylesheet" href="mng.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body>

    <header class="navbar">
    <div class="menu-icon" onclick="openMenu()">
<i class="fa fa-bars"></i>
</div>
<div class="user-info">
   <?php echo isset($_SESSION['name']) ? $_SESSION['name'] : 'Guest'; ?> 
  (<?php echo isset($_SESSION['role']) ? $_SESSION['role'] : 'None'; ?>)
</div>

<!-- SIDEBAR MENU -->
<div id="sideMenu" class="side-menu">

<div class="menu-header">
<h2>AGATHA'S LIBRARY</h2>
<span class="close-btn" onclick="closeMenu()">×</span>


</div>

<a href="index.php">Dashboard</a>

<!-- Admin only -->
<?php if($_SESSION['role'] == 'admin'){ ?>
  <a href="books.php">Books</a>
  <a href="members.php">Members</a>
  <a href="trans.php">Transactions</a>
  <a href="repo.php">Reports</a>
<?php } ?>

<!-- User only -->
<?php if($_SESSION['role'] == 'user'){ ?>
  <a href="books_user.php">View Books</a>
  <a href="my_books.php">My Borrowed Books</a>
<?php } ?>

<a href="logout.php">Logout</a>

</div>
    <div class="logo">Agatha's <span>Library</span></div>
</header>



  <!-- MAIN CONTENT -->
  <main class="main">

    <h1>Transactions</h1>
    <p>Track book borrowing and returns</p>

    <!-- TOP BAR -->
    <div class="top-bar">
      <input type="text" placeholder="Search by book title or member name...">

      <select>
        <option>All Status</option>
        <option>Returned</option>
        <option>Overdue</option>
      </select>

      <button class="issue-btn" onclick="openModal('issueModal')">+ Issue Book</button>
    </div>

    <!-- TABLE -->
    <div class="table-container">
      <table>
        <thead>
          <tr>
            <th>Book Title</th>
            <th>Member</th>
            <th>Borrow Date</th>
            <th>Due Date</th>
            <th>Return Date</th>
            <th>Status</th>
            <th>Fine</th>
            <th>Actions</th>
          </tr>
        </thead>

        <tbody>

        <?php
$query = "
SELECT t.*, b.title, m.name, m.member_id 
FROM transactions t
JOIN books b ON t.book_id = b.id
JOIN members m ON t.member_id = m.member_id
ORDER BY t.id DESC
";

$result = $conn->query($query);

while($row = $result->fetch_assoc()) {

  // Dates
  $today = date("Y-m-d");
  $due = $row['due_date'];
  $return = $row['return_date'];

  // AUTO STATUS CHECK
  if($row['status'] != 'Returned' && $due < $today){
      $status = "Overdue";
  } else {
      $status = $row['status'];
  }

  // FINE CALCULATION (KSH or $)
  $fine = 0;
  if($status == "Overdue"){
      $days_late = (strtotime($today) - strtotime($due)) / (60*60*24);
      $fine = max(0, $days_late * 20); // 20 per day
  }

?>
<tr>

<td><strong><?php echo $row['title']; ?></strong></td>

<td>
  <?php echo $row['name']; ?><br>
  <small><?php echo $row['member_id']; ?></small>
</td>

<td><?php echo $row['borrow_date']; ?></td>
<td><?php echo $due; ?></td>

<td><?php echo $return ? $return : "-"; ?></td>

<td>
  <span class="status <?php echo strtolower($status); ?>">
    <?php echo $status; ?>
  </span>
</td>

<td class="fine">
  <?php echo $fine > 0 ? "KSh " . $fine : "-"; ?>
</td>

<td>
<?php if($status != 'Returned') { ?>
  <a href="return_book.php?id=<?php echo $row['id']; ?>">✔ Return</a>
<?php } else { echo "-"; } ?>
</td>

</tr>
<?php } ?>
          
        </tbody>
      </table>
    </div>

  </main>

</div>

<div id="issueModal" class="modal">


  <div class="modal-content">
    <span class="close" onclick="closeModal('issueModal')">&times;</span>

    <h2>Issue Book</h2>

    <form action="issue_book.php" method="POST">

      <!-- Select Book -->
      <label>Book</label>
      <select name="book_id" required>
        <option value="">Select Book</option>
        <?php
        $books = $conn->query("SELECT * FROM books WHERE available > 0");
        while($b = $books->fetch_assoc()){
          echo "<option value='{$b['id']}'>{$b['title']} ({$b['available']} available)</option>";
        }
        ?>
      </select>
      <br></br>

      <!-- Select Member -->
     
      <label>Member</label>
      <select name="member_id" required>
        <option value="">Select Member</option>
        <?php
        $members = $conn->query("SELECT * FROM members");
        while($m = $members->fetch_assoc()){
          echo "<option value='{$m['member_id']}'>{$m['name']}</option>";
        }
        ?>
      </select>

      <br></br>

      <!-- Dates -->
      <label>Borrow Date</label>
      <input type="hidden" name="borrow_date" value="<?php echo date('Y-m-d'); ?>">

      <label>Due Date</label>
      <input type="date" name="due_date" required min="<?php echo date('Y-m-d', strtotime('+3 day')); ?>">

      <button type="submit" class="submit-btn">Issue Book</button>

    </form>
  </div>
</div>
<script src="script.js"></script>

</body>
</html>
