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
      box-sizing: border-box;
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

    .success-msg {
      background-color: #d4edda;
      color: #155724;
      padding: 12px;
      border: 1px solid #c3e6cb;
      border-radius: 4px;
      margin-bottom: 20px;
      text-align: center;
      font-size: 14px;
    }

    .error-text {
      color: #dc3545;
      font-size: 12px;
      margin-top: 5px;
      display: block;
    }

    input.error-border {
      border-color: #dc3545;
    }
  </style>
</head>
<body>
  <div class="container">
    <h2>Create Account</h2>

    <?php if (isset($_GET['success'])): ?>
      <div class="success-msg">Account created successfully!</div>
    <?php endif; ?>

    <form action="register.php" method="post">
      <div class="name">
        <label for="username">Full Name:</label>
        <input type="text" name="username" id="username" class="<?= (isset($_GET['error']) && ($_GET['error'] == 'user_empty' || $_GET['error'] == 'user_exists')) ? 'error-border' : '' ?>">
        <?php if (isset($_GET['error']) && ($_GET['error'] == 'user_empty' || $_GET['error'] == 'user_exists')): ?>
          <span class="error-text">
            <?= ($_GET['error'] == 'user_exists') ? "Username already taken" : "Name is required" ?>
          </span>
        <?php endif; ?>
      </div>

      <div class="email">
        <label for="email">Email Address:</label>
        <input type="email" name="email" id="email" class="<?= (isset($_GET['error']) && $_GET['error'] == 'email_empty') ? 'error-border' : '' ?>">
        <?php if (isset($_GET['error']) && $_GET['error'] == 'email_empty'): ?>
          <span class="error-text">Email is required</span>
        <?php endif; ?>
      </div>

      <div class="password">
        <label for="password">Password:</label>
        <input type="password" name="password" id="password" class="<?= (isset($_GET['error']) && $_GET['error'] == 'pass_empty') ? 'error-border' : '' ?>">
        <?php if (isset($_GET['error']) && $_GET['error'] == 'pass_empty'): ?>
          <span class="error-text">Password is required</span>
        <?php endif; ?>
      </div>

      <input class="button" type="submit" value="Register">
    </form>
  </div>
</body>
</html>