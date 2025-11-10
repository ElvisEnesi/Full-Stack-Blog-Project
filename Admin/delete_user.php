<?php
 require 'Confi/database.php';

 if (isset($_GET['id'])) {
    $id = filter_var($_GET['id'], FILTER_SANITIZE_NUMBER_INT);

    // fetch users from database
    $query_delete_user = "SELECT * FROM Users WHERE Id=$id";
    $result_delete_user = mysqli_query($conn, $query_delete_user);
    $delete_user =  mysqli_fetch_assoc($result_delete_user);

    // make sure we got back only one user
    if (mysqli_num_rows($result_delete_user) == 1) {
        $avatar_name = $delete_user['Avatar'];
        $avatar_path = '../images/' . $avatar_name;
        // delete image if available
        if ($avatar_path) {
            unlink($avatar_path);
        }
    }

    //for later
    // fetch all thumbnails of user's post and delete
    $thumbnails_query = "SELECT Thumbnail FROM Posts WHERE Author_Id=$id";
    $thumbnails_result = mysqli_query($conn, $thumbnails_query);
    if (mysqli_num_rows($thumbnails_result) > 0) {
        while ($thumbnail = mysqli_fetch_assoc($thumbnails_result)) {
            $thumbnail_path = '../images/' . $thumbnail['Thumbnail'];
            // delete thumbnail from images folder if it exit
            if ($thumbnail_path) {
                unlink($thumbnail_path);
            }
        }
    }





    // delete user from database
    $delete_user_query = "DELETE FROM Users WHERE Id=$id";
    $delete_user_result = mysqli_query($conn, $delete_user_query);
    if (mysqli_errno($conn)) {
        $_SESSION['delete_user'] = "Couldn't '{$query_delete_user['Firstname']} '{$query_delete_user['Lastname']}'";
    } else {
        $_SESSION['delete_user-success'] = "User deleted successfully!";
    }
 }

 header('location: ' . ROOT_URL . 'Admin/manage_user.php');
 die();