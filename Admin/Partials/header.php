<?php
 require 'Confi/database.php';
  // connect to the db
 $conn = new mysqli($servername, $username, $password, $dbname);

 // checking for successfull connection
 if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
 }
 

  // fetch current user from database
  if (isset($_SESSION['user-id'])) {
    
    $id = $_SESSION['user-id'];
    $query = "SELECT Avatar FROM Users WHERE Id=$id";
    $result = mysqli_query($conn, $query);
    $avatar = mysqli_fetch_assoc($result);
  } elseif (!isset($_SESSION['user-id'])) {
    header('location: ' . ROOT_URL . 'signin.php');
    die();
  }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blog</title>
    <link rel="stylesheet" href="<?php ROOT_URL ?>/Css/style.css">
</head>
<body>
    <nav>
        <div class="container nav_container">
            <a href="<?php echo ROOT_URL; ?>" class="nav_logo">BLOG</a>
            <ul class="nav_items">
                <li><a href="<?php echo ROOT_URL; ?>blog.php">Blog</a></li>
                <li><a href="<?php echo ROOT_URL; ?>about.php">About us</a></li>
                <li><a href="<?php echo ROOT_URL; ?>Services.php">Services</a></li>
                <li><a href="<?php echo ROOT_URL; ?>contact.php">Contact</a></li>
                <?php if (isset($_SESSION['user-id'])) : ?>
                <li class="nav_profile">
                    <div class="avatar">
                        <img src="<?php ROOT_URL . 'images/' . $avatar['avatar'] ?>">
                    </div>
                    <ul>
                        <li><a href="<?php echo ROOT_URL; ?>Admin/index.php">Dashboard</a></li>
                        <li><a href="<?php echo ROOT_URL;?>logout.php">Log out</a></li>
                    </ul>
                </li>
                <?php else : ?>
                <li><a href="<?php echo ROOT_URL; ?>signin.php">signin</a></li>
                <?php endif ?>
            </ul>
            <button id="open_nav_btn"><ion-icon name="menu-outline"></ion-icon></button>
            <button id="close_nav_btn"><ion-icon name="close-outline"></ion-icon></button>
        </div>
    </nav>
    <!--======END OF NAV======-->
 