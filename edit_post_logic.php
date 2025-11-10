<?php

 require 'Confi/database.php';

 // work on edit post
 if (isset($_POST['submit'])) {
    // declare variables
    $title = filter_var($_POST['Title'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $body = filter_var($_POST['Body'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $id = filter_var($_POST['Id'], FILTER_SANITIZE_NUMBER_INT);
    $category = filter_var($_POST['Category'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $thumbnail = $_FILES['Thumbnail'];
    $previous_thumbnail_name = filter_var($_POST['previous_thumbnail_name'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $is_featured = filter_var($_POST['is_featured'], FILTER_SANITIZE_NUMBER_INT);
    // set is_featured to 0 if it was unchecked
    $is_featured = $is_featured == 1 ?: 0;
    // check and validate input values
    if (!$body || !$title || !$category) {
        $_SESSION['edit_post'] = "Fill all spaces!!";
    } else {
        // delete existing thumbnail if new thumbail is available
        if ($thumbnail['name']) {
            $previous_thumbnail_path = '../images/' . $previous_thumbnail_name;
            if ($previous_thumbnail_path) {
                unlink($previous_thumbnail_path);
            }
            //  work on new thumbnail
            //  rename image
            $time = time();
            $thumbnail_name = $time . $thumbnail['name'];
            $thumbnail_tmp_name = $thumbnail['tmp_name'];
            $thumbnail_destination_path = '../images/' . $thumbnail_tmp_name;
            // make sure file is an image
            $allowed_files = ['png', 'jpg', 'jpeg'];
            $extension = explode('.', $thumbnail_name);
            $extension = end($extension);
            if (in_array($extension, $allowed_files)) {
                // make sure avatar is not too large
                if ($thumbnail['size'] < 2_000_000) {
                    // upload avatar
                    move_uploaded_file($thumbnail_tmp_name, $thumbnail_destination_path);
                } else {
                    $_SESSION['edit_post'] = "Image should be less than 2mb!!";
                }
            } else {
                $_SESSION['edit_post'] = "Image should be png, jpg or jpeg!";
            }
        }
    }
    // redirect back to edit post with form data if any error
    if ($_SESSION['edit_post']) {
        header('location: ' . ROOT_URL . 'Admin/edit_post.php');
        die();
    } else {
         // set is_featured of all posts to 0 if is_featured for this post is 1
         if ($is_featured == 1) {
            $zero_all_is_featured_query = "UPDATE Posts SET is_featured=0";
            $zero_all_is_featured_result = mysqli_query($conn, $zero_all_is_featured_query);
         }
         // set thumbnail name if a new one was uploaded, else keep old thumbnail name
         $thumbnail_to_insert = $thumbnail_name ?? $previous_thumbnail_name;
         // update post
         $query = "UPDATE Posts SET Title='$title', Body='$body',  Thumbnail='$thumbnail_to_insert', Category_Id=$category, Is_Featured=$is_featured WHERE Id=$id LIMIT 1";
         $result = mysqli_query($conn, $query);
    }
    if (!mysqli_errno($conn)) {
        $_SESSION['edit_post-success'] = "Post updated successully";
    }
 }

 header('location: ' . ROOT_URL . 'Admin/');
 die();
 