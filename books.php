<?php
session_start();
include "db.php";

?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Books Management</title>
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



  <!-- Main -->
  <main class="main">

    <h1>Books Management</h1>
    <p>Manage your library's book collection</p>

    <!-- Top Bar -->
    <div class="top-bar">
      <input type="text" id="search" placeholder="Search books by title, author, ISBN, or category...">
  <button class="add-btn" onclick="openModal('bookModal')">+ Add Book</button>


    </div>

    <!-- Table -->
    <div class="table-container">
      <table>
        <thead>
          <tr>
            <th>Title</th>
            <th>Author</th>
            <th>ISBN</th>
            <th>Category</th>
            <th>Copies</th>
            <th>Available</th>
            <th>Actions</th>
          </tr>
        </thead>

        <tbody id="bookTable">

          <?php
$result = $conn->query("SELECT * FROM books");

while($row = $result->fetch_assoc()) {
?>
<tr>
  <td class="book-info">
    <img src="<?php echo $row['image']; ?>">
    <div>
      <strong><?php echo $row['title']; ?></strong><br>
      <small><?php echo $row['author']; ?></small>
    </div>
  </td>

  <td><?php echo $row['author']; ?></td>
  <td><?php echo $row['isbn']; ?></td>
  <td><span class="tag"><?php echo $row['category']; ?></span></td>
  <td><?php echo $row['copies']; ?></td>
  <td class="green"><?php echo $row['available']; ?></td>

  <td>
    <a href="delete.php?id=<?php echo $row['id']; ?>">DELETE</a>
  </td>
</tr>

<?php } ?>

        </tbody>
      </table>
    </div>

  </main>
</div>

<div id="bookModal" class="modal">
  <div class="modal-content">
    <span class="close" onclick="closeModal('bookModal')">&times;</span>

    <h2>Add New Book</h2>

    <form action="add_book.php" method="POST" enctype="multipart/form-data">

      <input type="text" name="title" placeholder="Book Title" required>
      <input type="text" name="author" placeholder="Author" required>
      <input type="text" name="isbn" placeholder="ISBN">
      <input type="text" name="category" placeholder="Category">
      <input type="number" name="copies" placeholder="Copies">
      <input type="number" name="available" placeholder="Available">

      <input type="file" name="image">

      <button type="submit" class="submit-btn">Add Book</button>

    </form>
  </div>
</div>

<script src="script.js"></script>
</body>
</html>