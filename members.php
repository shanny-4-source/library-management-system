<?php
include "db.php";
session_start();


$result = $conn->query("SELECT * FROM members ORDER BY 'name' DESC");


?>



<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Members Management</title>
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


</div>
    <div class="logo">Agatha's  <span>Library</span></div>
</header>

  <!-- Main -->
  <main class="main">

    <h1>Members Management</h1>
    <p>Manage library member registrations</p>

    <!-- Top Bar -->
    <div class="top-bar">
      <input type="text" id="search" placeholder="Search members by name, email, ID, or phone...">
      <button class="add-btn" onclick="openModal('memberModal')">+ Add Member</button>
    </div>

    <!-- Table -->
    <div class="table-container">
      <table>
        <thead>
          <tr>
            <th>Member ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Type</th>
            <th>Status</th>
            <th>Join Date</th>
            <th>Actions</th>
          </tr>
        </thead>

        <tbody id="memberTable">

         <?php
$result = $conn->query("SELECT * FROM members");

while($row = $result->fetch_assoc()) {
?>
<tr>
  <td><?php echo $row['member_id']; ?></td>
  <td><?php echo $row['name']; ?></td>
  <td><?php echo $row['email']; ?></td>
  <td><?php echo $row['phone']; ?></td>
  <td><?php echo $row['type']; ?></td>
  <td><?php echo $row['status']; ?></td>
  <td><?php echo $row['join_date']; ?></td>

  <td>
    <a href="deleteM.php?id=<?php echo $row['name']; ?>" 
   onclick="return confirm('Are you sure you want to delete this member?');">
   DELETE
</a>
  </td>
</tr>
<?php } ?> 

        </tbody>
      </table>
    </div>

  </main>
</div>

<div id="memberModal" class="modal">
  <div class="modal-content">
    <span onclick="closeModal('memberModal')">&times;</span>

    <h2>Add Member</h2>

    <form action="addm.php" method="POST">

      <input type="text" name="member_id" placeholder="Member ID (e.g. MEM004)" required>
      <input type="text" name="name" placeholder="Full Name" required>
      <input type="email" name="email" placeholder="Email">
      <input type="text" name="phone" placeholder="Phone">
      
      <select name="type">
        <option>Student</option>
        <option>Faculty</option>
      </select>

      <button type="submit">Add Member</button>

    </form>
  </div>
</div>

<script src="script.js"></script>
</body>
</html>