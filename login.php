<?php
include('db/connection.php');
session_start();

if(isset($_POST['login'])){ 
  $email = $_POST['email'];
  $password = $_POST['password'];

  $stmt = $con->prepare("SELECT id, name, email, password, status FROM members WHERE email = ? AND password = ?");
  $stmt->bind_param("ss", $email, $password);
  $stmt->execute();
  $result = $stmt->get_result();

  if($result->num_rows > 0){
    $data = $result->fetch_assoc();
    $_SESSION['user_id'] = $data['id']; 
    $_SESSION['user_name'] = $data['name'];
    $_SESSION['user_email'] = $data['email'];

    if($data['status'] == 'pending'){
      echo "<script>
        alert('Your account is not activated');
        window.location.href = 'index.php';
      </script>";
    } else {
      echo "<script>
        alert('Member login successfully!');
        window.location.href = 'user/index.php';
      </script>";
    }
  } else {
    echo "<script>
      alert('Invalid login credentials!');
      window.location.href = 'index.php';
    </script>";
  }
}
?>


<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>GymWeb | Login</title>
  <link rel="stylesheet" href="css/login.css">
</head>
<body>
  <div class="wrapper">
    <form action="#" method="POST">
      <h2>Login</h2>
        <div class="input-field">
        <input type="email" name="email" required>
        <label>Enter your email</label>
      </div>
      <div class="input-field">
        <input type="password" name="password" required>
        <label>Enter your password</label>
      </div>
      <div class="forget">
        <label for="remember">
          <input type="checkbox" id="remember">
          <p>Remember me</p>
        </label>
        <a href="#">Forgot password?</a>
      </div>
      <button type="submit" name="login">Log In</button>
      <div class="register">
        <p>Don't have an account? <a href="#">Register</a></p>
      </div>
    </form>
  </div>
</body>
</html>