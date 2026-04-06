<?php
include "db.php";

if($_SERVER["REQUEST_METHOD"] == "POST"){

    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // Insert into users
    $insertUser = $conn->query("
    INSERT INTO users (name, email, password, role)
    VALUES ('$name', '$email', '$password', 'user')
    ");

    if(!$insertUser){
        die("User Error: " . $conn->error);
    }

    // Get user ID
    $user_id = $conn->insert_id;

    // Generate member ID
    $member_id = "MEM" . str_pad($user_id, 3, "0", STR_PAD_LEFT);

      // INSERT MEMBER
    $insertMember = $conn->query("
    INSERT INTO members (name, email, phone, type, status, join_date, user_id)
    VALUES (
        '$name',
        '$email',
        NULL,
        'Student',
        'Active',
        CURDATE(),
        $user_id
    )
    ");

    if(!$insertMember){
        die("Member Error: " . $conn->error);
    }

    echo "SUCCESS"; // TEMP DEBUG

    header("Location: login.php");

}
?>



<!DOCTYPE html>
<html>
<head>
<title>Sign Up</title>
</head>
<style>
.body{
  font-family: Arial;
  background: #cbddcb;
  display:flex;
  justify-content:center;
  align-items:center;
  height:100vh;
  margin:0;
}   
.signup-container{
  text-align:center;
  margin-bottom:30px;
}

/* TITLE */
.signup-container h1{
  margin-bottom:5px;
}

.signup-container p{
  color:#555;
  margin-bottom:10px;
}
.signup-box{
  background:white;
  padding:30px;
  border-radius:15px;
  width:350px;
  margin-left:530px;
  text-align:left;
  box-shadow:0 10px 25px rgba(0,0,0,0.1);
}
.signup-box input{
  display:block;
  width:100%;
  padding:10px;
  margin-bottom:10px;
  border-radius:5px;
  border:1px solid #ddd;
}
.signup-box button{
  width:100%;
  padding:10px;
  background:#3b82f6;
  color:#fff;
  border:none;
  border-radius:5px;
  cursor:pointer;
}

</style>

<body>
    <div class="signup-container">
        <h1>Welcome To Agatha's Library</h1>
        <p>Create an account to access our collection</p>

    <div class="signup-box">

        <form method="POST">
            <input type="text" name="name" placeholder="Name" required>
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>
            <input type="hidden" name="role" value="user">
            <button type="submit">Register</button>
        </form>
        
    </div>
        <p>Already have an account? <a href="login.php">Login</a></p>
    </div>


</body>
</html>