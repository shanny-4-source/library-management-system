<?php
session_start();
include "db.php";

if(isset($_POST['login'])) {

    $email = $_POST['email'];
    $password = $_POST['password'];

    $result = $conn->query("
      SELECT * FROM users 
      WHERE email='$email'
      ");

    if($result && $result->num_rows > 0){

        $user = $result->fetch_assoc();

        if(password_verify($password, $user['password'])){

            // SET SESSION
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['name'] = $user['name'];
            $_SESSION['role'] = $user['role'];

            //  REDIRECT
            if($user['role'] == 'admin'){
                header("Location: index.php");
            } else {
                header("Location: mybooks.php");
            }

            exit();

        } else {
            $error = "Wrong password!";
        }

    } else {
        $error = "User not found!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Login</title>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>

/* BACKGROUND */
body{
  font-family: Arial;
  background: linear-gradient(to right, #dbeafe, #e0f2fe);
  display:flex;
  justify-content:center;
  align-items:center;
  height:100vh;
  margin:0;
}

/* CONTAINER */
.login-container{
  text-align:center;
}

/* TITLE */
.login-container h1{
  margin-bottom:5px;
}

.login-container p{
  color:#555;
  margin-bottom:20px;
}

/* CARD */
.login-box{
  background:white;
  padding:30px;
  border-radius:15px;
  width:350px;
  text-align:left;
  box-shadow:0 10px 25px rgba(0,0,0,0.1);
}

/* LABEL */
label{
  font-weight:600;
  display:block;
  margin-top:10px;
}

/* INPUT */
.input-group{
  position:relative;
  margin-top:5px;
}

.input-group input{
  width:90%;
  padding:10px 10px 10px 35px;
  border-radius:10px;
  border:1px solid #ddd;
}

/* BUTTON */
.login-box button{
  width:100%;
  padding:10px;
  background:#3b82f6;
  color:white;
  border:none;
  border-radius:5px;
  margin-top:20px;
  cursor:pointer;
}

/* ERROR */
.error{
  color:red;
  text-align:center;
  margin-bottom:10px;
}

/* DEMO */
.demo{
  margin-top:20px;
  font-size:14px;
}

.demo-box{
  padding:10px;
  border-radius:10px;
  margin-top:10px;
}



</style>

</head>

<body>

<div class="login-container">

<h1>Welcome Back Agatha's Library</h1>
<p>Log in in to access your account</p>

<div class="login-box">

<?php if(isset($error)) echo "<div class='error'>$error</div>"; ?>

<form method="POST">
  <div class="input-group">
   <label>Email</label>
  <input type="email" name="email" placeholder="Email" required>
  <label>Password</label>
  <input type="password" name="password" placeholder="Password" required>
  <button type="submit" name="login">Log In</button>
</div>
</form>

</div>
<p>Don't have an account? <a href="signup.php">Sign up</a></p>
</div>
</body>
</html>