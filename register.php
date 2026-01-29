<?php
 require 'db.php';

  // To check if the database is connected or not
  if(mysqli_connect_error()) {
    exit('Error connecting to the database' . mysqli_connect_error());
  }

  // To check if any variable is empty or not
  if(!isset($_POST['username'], $_POST['password'], $_POST['email'])) {
    exit('Empty Field(s)');
  }

  // To check validation
  if(empty($_POST['username'] || empty($_POST['password']) || empty($_POST['email']))) {
    exit('Values Empty');
  }

  // To check if the username entered exist or not, if does display error if new enter it the database
  // writing an sql command that will select id, password from users that is in the table to check the username if it exist or not
  if($stmt = $con->prepare('SELECT id, password FROM users WHERE username = ?')) {
    $stmt->bind_param('s', $_POST['username']);
    $stmt->execute();
    $stmt->store_result();

    if($stmt->num_rows>0) {
      echo 'Username Already Exist. Try Again';
    }
    else {
      // Let's send our input to the database
      if($stmt = $con->prepare('INSERT INTO users (username, password, email) VALUES (?, ?, ?)')) {
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $stmt->bind_param('sss', $_POST['username'], $password, $_POST['email']);
        $stmt->execute();
        // connecting successful registration to another php page
        header("Location: user_list.php");
      }
      else {
        // display an error message
        echo 'Error Occurred';
      }
    }
    // Now, let's end our statement
    $stmt->close();
  }
  else {

    echo 'Error Occurred';
  }
  $con->close();

?>