<?php
  require 'db.php';

  if (mysqli_connect_error()) {
    exit('Error connecting to the database');
  }

  // Added created_at to the SELECT query
  $sql = "SELECT username, email, created_at FROM users ORDER BY created_at DESC";
  $result = $con->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>User List</title>
  <style>
    .container {display: flex; align-items: center; flex-direction: column; }
    .resgister {color:rgb(9, 91, 178); }
    body { font-family: sans-serif; }
    table { width: 70%; border-collapse: collapse; margin: 20px 0; }
    th, td { padding: 12px; border: 1px solid #ddd; text-align: left; }
    th { background-color: #007bff; color: white; }
    tr:nth-child(even) { background-color: #f2f2f2; }
  </style>
</head>
<body>
  <div class="container">
  <h2 class="resgister">Registered Users</h2>

  <table>
    <thead>
      <tr>
        <th>Username</th>
        <th>Email</th>
        <th>Registration Date</th>
      </tr>
      </thead>
    <tbody>
      <?php
        if ($result->num_rows > 0) {
          while($row = $result->fetch_assoc()) {
            // format the date for better readability
            $date = date("M d, Y - h:i A", strtotime($row["created_at"]));
            
            echo "<tr>
                    <td>" . htmlspecialchars($row["username"]) . "</td>
                    <td>" . htmlspecialchars($row["email"]) . "</td>
                    <td>" . $date . "</td>
                  </tr>";
          }
        } else {
          echo "<tr><td colspan='4'>No users found</td></tr>";
        }
      ?>
    </tbody>
  </table>
  </div>
</body>
</html>
<?php $con->close(); ?>