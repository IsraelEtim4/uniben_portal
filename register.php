<?php
require 'db.php';

if (mysqli_connect_error()) {
    exit('Error connecting to the database: ' . mysqli_connect_error());
}

// 1. Validate if fields are empty and redirect with specific error codes
if (empty($_POST['username'])) {
  header("Location: index.php?error=user_empty");
  exit();
}
if (empty($_POST['email'])) {
  header("Location: index.php?error=email_empty");
  exit();
}
if (empty($_POST['password'])) {
  header("Location: index.php?error=pass_empty");
  exit();
}

// 2. Check if the username already exists
if ($stmt = $con->prepare('SELECT id FROM users WHERE username = ?')) {
  $stmt->bind_param('s', $_POST['username']);
  $stmt->execute();
  $stmt->store_result();

  if ($stmt->num_rows > 0) {
    header("Location: index.php?error=user_exists");
    exit();
  } else {
    // 3. Insert new user
    if ($stmt = $con->prepare('INSERT INTO users (username, password, email) VALUES (?, ?, ?)')) {
      $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
      $stmt->bind_param('sss', $_POST['username'], $password, $_POST['email']);
      $stmt->execute();
      
      // Redirect to a user list or success page
      header("Location: index.php?success=1");
    } else {
      echo 'Error: Could not prepare statement.';
    }
  }
  $stmt->close();
}
$con->close();
?>