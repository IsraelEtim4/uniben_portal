<?php

  // Create our database to connect our code
  $DATABASE_HOST = 'localhost';
  $DATABASE_USER = 'root';
  $DATABASE_PASS = 'root';
  $DATABASE_NAME = 'uniben';
  $DATABASE_PORT = '8889';
  

  // Create a variable con to connect our database with our code
  $con = mysqli_connect($DATABASE_HOST, $DATABASE_USER, $DATABASE_PASS, $DATABASE_NAME);

?>