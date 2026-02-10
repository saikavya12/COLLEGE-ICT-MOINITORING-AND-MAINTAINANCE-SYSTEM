<?php

require_once './utils/conn.php';

$conn = connect();
$error = "";

session_start();

if (isset($_POST['submit'])) {

  $username = $_POST['username'];
  $password = $_POST['password'];

  $query = "SELECT * FROM users WHERE user_name = '$username'";

  $result = mysqli_query($conn, $query);
  $correctPassword = "";

  while ($row = mysqli_fetch_assoc($result)) {
    $correctPassword = $row['password'];
  }

  // Check if the user exists
  if (mysqli_num_rows($result) == 1) {
    if ($username == "Lavanya" && $password == $correctPassword) {
      $_SESSION['logged_in'] = true;
      $_SESSION['dept'] = 'MCA';
      header('location:/ICT_Project/ict/lab_incharge/incharge_login.html');
    } else {
      $error = "Please Check your password credentials !";
    }
    if ($username == "Vara_Prasad" && $password == $correctPassword) {
      $_SESSION['logged_in'] = true;
      $_SESSION['dept'] = 'MCA';
      header('location:/ICT_Project/ict/HOD/HOD_login.html');
    } else {
      $error = "Please Check your password credentials !";
    }
    if ($username == "Principal" && $password == $correctPassword) {
      $_SESSION['logged_in'] = true;
      header('location:/ICT_Project/ict/principal/principal_login.html');
    } else {
      $error = "Please Check your password credentials !";
    }
    if ($username == "ICT_Dean" && $password == $correctPassword) {
      $_SESSION['logged_in'] = true;
      header('location:/ICT_Project/ict/ICT_Dean/ICT_dean_login.html');
    } else {
      $error = "Please Check your password credentials !";
    }
    if ($username == "HWEngineer" && $password == $correctPassword) {
      $_SESSION['logged_in'] = true;
      header('location:/ICT_Project/ict/Hardware_Engineer/hw_eng_login.html');
    } else {
      $error = "Please Check your password credentials !";
    }
    if ($username == "CSE_Incharge" && $password == $correctPassword) {
      $_SESSION['logged_in'] = true;
      $_SESSION['dept'] = 'CSE';
      header('location:/ICT_Project/ict/lab_incharge/incharge_login.html');
    } else {
      $error = "Please Check your password credentials !";
    }
    if ($username == "ECE_Incharge" && $password == $correctPassword) {
      $_SESSION['logged_in'] = true;
      $_SESSION['dept'] = 'ECE';
      header('location:/ICT_Project/ict/lab_incharge/incharge_login.html');
    } else {
      $error = "Please Check your password credentials !";
    }
    if ($username == "EEE_Incharge" && $password == $correctPassword) {
      $_SESSION['logged_in'] = true;
      $_SESSION['dept'] = 'EEE';
      header('location:/ICT_Project/ict/lab_incharge/incharge_login.html');
    } else {
      $error = "Please Check your password credentials !";
    }
    if ($username == "MECH_Incharge" && $password == $correctPassword) {
      $_SESSION['logged_in'] = true;
      $_SESSION['dept'] = 'MECH';
      header('location:/ICT_Project/ict/lab_incharge/incharge_login.html');
    } else {
      $error = "Please Check your password credentials !";
    }
    if ($username == "CIVIL_Incharge" && $password == $correctPassword) {
      $_SESSION['logged_in'] = true;
      $_SESSION['dept'] = 'CIVIL';
      header('location:/ICT_Project/ict/lab_incharge/incharge_login.html');
    } else {
      $error = "Please Check your password credentials !";
    }
    if ($username == "MBA_Incharge" && $password == $correctPassword) {
      $_SESSION['logged_in'] = true;
      $_SESSION['dept'] = 'MBA';
      header('location:/ICT_Project/ict/lab_incharge/incharge_login.html');
    } else {
      $error = "Please Check your password credentials !";
    }
    if ($username == "CSE_HOD" && $password == $correctPassword) {
      $_SESSION['logged_in'] = true;
      $_SESSION['dept'] = 'CSE';
      header('location:/ICT_Project/ict/HOD/HOD_login.html');
    } else {
      $error = "Please Check your password credentials !";
    }
    if ($username == "ECE_HOD" && $password == $correctPassword) {
      $_SESSION['logged_in'] = true;
      $_SESSION['dept'] = 'ECE';
      header('location:/ICT_Project/ict/HOD/HOD_login.html');
    } else {
      $error = "Please Check your password credentials !";
    }
    if ($username == "EEE_HOD" && $password == $correctPassword) {
      $_SESSION['logged_in'] = true;
      $_SESSION['dept'] = 'EEE';
      header('location:/ICT_Project/ict/HOD/HOD_login.html');
    } else {
      $error = "Please Check your password credentials !";
    }
    if ($username == "MECH_HOD" && $password == $correctPassword) {
      $_SESSION['logged_in'] = true;
      $_SESSION['dept'] = 'MECH';
      header('location:/ICT_Project/ict/HOD/HOD_login.html');
    } else {
      $error = "Please Check your password credentials !";
    }
    if ($username == "CIVIL_HOD" && $password == $correctPassword) {
      $_SESSION['logged_in'] = true;
      $_SESSION['dept'] = 'CIVIL';
      header('location:/ICT_Project/ict/HOD/HOD_login.html');
    } else {
      $error = "Please Check your password credentials !";
    }
    if ($username == "MBA_HOD" && $password == $correctPassword) {
      $_SESSION['logged_in'] = true;
      $_SESSION['dept'] = 'MBA';
      header('location:/ICT_Project/ict/HOD/HOD_login.html');
    } else {
      $error = "Please Check your password credentials !";
    }
  } else {
    $error = "User not found in database";
  }
}

?>

<!DOCTYPE html>
<html>

<head>
    <title>Login Page</title>
    <link rel="stylesheet" type="text/css" href="style.css" />
    <link rel="stylesheet" href="index.css" />
</head>

<body>
    <br />
    <p>ICT Maintenance Portal</p>
    <div class="login-box">
        <h1>Login</h1>
        <form action="index.php" method="post">
            <label for="username">Username:</label>
            <input type="text" name="username" id="username" required />
            <label for="password">Password:</label>
            <input type="password" name="password" id="password" required />
            <p id="forpass">Forgot Password?</p>
            <input type="submit" name="submit" value="Login" />
        </form>
    </div>
</body>

</html>