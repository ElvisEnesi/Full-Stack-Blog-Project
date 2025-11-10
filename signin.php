<?php
  require 'Confi/constants.php';

  $username_email = $_SESSION['signin-data']['Username_Email'] ?? null;
  $password_login = $_SESSION['signin-data']['real_password'] ?? null;

  unset($_SESSION['signin-data']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="<?php ROOT_URL ?>Css/style.css">
</head>
<body>
    <section class="form_section">
        <div class="container form_section_container">
            <h2>Sign In</h2>
            <?php 
              if (isset($_SESSION['signup-success'])) {
                echo "<div class = 'alert_message success'>";
                echo "<p>" . $_SESSION['signup-success'] . "</p>";
                echo "</div>";
              }
            ?>
            <?php 
              if (isset($_SESSION['signin'])) {
                echo "<div class = 'alert_message error'>";
                echo "<p>" . $_SESSION['signin'] . "</p>";
                echo "</div>";
              }
            ?>
            <form action="<?php ROOT_URL ?>signin_logic.php" method="POST">
                <input type="text" placeholder="Username or Email" name="Username_Email" value="<?php $username_email ?>">
                <input type="password" placeholder="Password" name="real_password" value="<?php $password_login ?>">
                <button type="submit" name="submit" class="btn">Sign In</button>
                <small>Don't have an account? <a href="signup.php">Sign Up</a></small>
            </form>
        </div>
    </section>
</body>
</html>