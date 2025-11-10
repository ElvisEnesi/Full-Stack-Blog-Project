<?php
 require 'Confi/database.php';
 
 // checking if submit was clicked
 if (isset($_POST['submit'])) {
    // get updated form data
    $id_edit = filter_var($_POST['id'], FILTER_SANITIZE_NUMBER_INT);
    $firstname = filter_var($_POST['Firstname'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $lastname = filter_var($_POST['Lastname'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $select_role = filter_var($_POST['select_role'], FILTER_SANITIZE_NUMBER_INT);
    // check for valid input
    if (!$firstname || !$lastname) {
        $_SESSION['edit_user'] = "Fill in the spaces";
    } else {
        // update user
        $query_user_edit = "UPDATE Users SET Firstname='$firstname', Lastname='$lastname', Is_admin=$select_role WHERE Id=$id_edit LIMIT 1";
        $edit_user_result = mysqli_query($conn, $query_user_edit);
        if (mysqli_errno($conn)) {
            $_SESSION['edit_user'] = "Failed to update user.";
        } else {
            $_SESSION['edit_user-success'] = "User $firstname $lastname updated successfully!!";
        }
    }
 }  


 header('location: ' . ROOT_URL . 'Admin/manage_user.php');
 die();
