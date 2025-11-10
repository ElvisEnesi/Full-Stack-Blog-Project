<?php
  require 'Confi/database.php';

  if (isset($_POST['submit'])) {
    // get form data
    $username_email = filter_var($_POST['Username_Email'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $password_login = filter_var($_POST['real_password'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);

    if (!$username_email) {
        $_SESSION['signin'] = "Username or Email required";
    } elseif (!$password_login) {
        $_SESSION['signin'] = "Password required";
    } else {
        $fetch_user_query = "SELECT * FROM Users WHERE Username='$username_email' OR Email='$username_email'";
        $fetch_user_result = mysqli_query($conn, $fetch_user_query);

        if (mysqli_num_rows($fetch_user_result) == 1) {
            // convert the record into assoc array
            $user_record = mysqli_fetch_assoc($fetch_user_result);
            $db_password = $user_record['Password'];
            // compare form password with db password
            if (password_verify($password_login, $db_password)) {
                // set session for access control
                $_SESSION['user-id'] = $user_record['Id'];
                // set session if user is an admin
                if($user_record['Is_admin'] == 1) {
                    $_SESSION['user_is_admin'] = true;
                }
                // log user in
                header('location: ' . ROOT_URL . 'Admin/');
            } else {
                $_SESSION['signin'] = "Please check your inputs";
            }
        } else {
            $_SESSION['signin'] = "User not found";
        }
    }

    // if there is any problem, redirect to signin
    if (isset($_SESSION['signin'])) {
        $_SESSION['signin-data'] = $_POST;
        header('location: ' . ROOT_URL . 'signin.php');
        die();
    }


  } else {
    // redirect back to signin page if button wasn't clicked
    header('location: ' . ROOT_URL . 'signin.php');
    die();
  }




























?>