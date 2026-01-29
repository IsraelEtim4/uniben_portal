<!DOCTYPE html>
<html lang="en">
<head>
  <title>UNIBEN PORTAL</title>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <style>
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background-color: #f4f7f6;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      margin: 0;
    }
  
    .container {
      background: #ffffff;
      padding: 30px;
      border-radius: 8px;
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
      width: 100%;
      max-width: 400px;
    }
  
    h2 {
      text-align: center;
      color: rgb(9, 91, 178);
      margin-bottom: 20px;
    }
  
    .container div {
      margin-bottom: 15px;
    }
  
    label {
      display: block;
      margin-bottom: 5px;
      font-weight: 600;
      color: #555;
    }
  
    input[type="text"],
    input[type="email"],
    input[type="password"] {
      width: 100%;
      padding: 12px;
      border: 1px solid #dddddd;
      border-radius: 4px;
      box-sizing: border-box; /* Ensures padding doesn't affect width */
      font-size: 14px;
    }
  
    input:focus {
      border-color: #007bff;
      outline: none;
      box-shadow: 0 0 5px rgba(0, 123, 255, 0.2);
    }
  
    .button {
      width: 100%;
      background-color: #007bff;
      color: white;
      padding: 12px;
      border: none;
      border-radius: 4px;
      font-size: 16px;
      font-weight: bold;
      cursor: pointer;
      transition: background-color 0.3s;
    }
  
    .button:hover {
      background-color: #0056b3;
    }
  </style>
</head>
<body>

  <form action="register.php" method="post">
    <div class="container">
      <h2>Create Account</h2>
      
      <div class="name">
        <label for="username">Full Name:</label>
        <input type="text" name="username" placeholder="Israel" id="username" required>
      </div>

      <div class="email">
        <label for="email">Email Address:</label>
        <input type="email" name="email" placeholder="Israel@gmail.com" id="email" required>
      </div>

      <div class="password">
        <label for="password">Password:</label>
        <input type="password" name="password" placeholder="22@gh!_dg" id="password" required>
      </div>

      <input class="button" type="submit" value="Register">
    </div>
  </form>

</body>
</html>