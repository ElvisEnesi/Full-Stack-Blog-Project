<?php 
  require 'Confi/constants.php'; 

  // get back form data if there was a registration error
  $first_name = $_SESSION['signup-data']['Firstname'] ?? null;
  $last_name = $_SESSION['signup-data']['Lastname'] ?? null;
  $user_name = $_SESSION['signup-data']['Username'] ?? null;
  $email = $_SESSION['signup-data']['Email'] ?? null;
  $createpassword = $_SESSION['signup-data']['Createpassword'] ?? null;
  $confirmpassword = $_SESSION['signup-data']['Confirmpassword'] ?? null;
  
  // delete signup data session
  unset($_SESSION['signup-data']);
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
            <h2>Sign Up</h2>
            <?php 
              if (isset($_SESSION['signup'])) {
                echo "<div class = 'alert_message error'>";
                echo "<p>" . $_SESSION['signup'] . "</p>";
                echo "</div>";
              }
            ?>
            <form action="<?php ROOT_URL ?>signup_logic.php" enctype="multipart/form-data" method="POST">
                <input type="text" placeholder="First Name" name="Firstname" value="<?php $first_name ?>">
                <input type="text" placeholder="Last Name" name="Lastname" value="<?php $last_name ?>">
                <input type="text" placeholder="Username" name="Username" value="<?php $user_name ?>">
                <input type="email" placeholder="Email" name="Email" value="<?php $email ?>">
                <input type="password" placeholder="Create Password" name="Createpassword" value="<?php $createpassword ?>">
                <input type="password" placeholder="Confirm Password" name="Confirmpassword" value="<?php $confirmpassword ?>">
                <div class="form_control">
                    <label for="avatar">Use Avatar</label>
                    <input type="file" name="avatar" id="avatar">
                </div>
                <button type="submit" name="submit" class="btn">Sign Up</button>
                <small>Already have an account? <a href="signin.php">Sign In</a></small>
            </form>
        </div>
    </section>
</body>
</html>