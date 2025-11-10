<?php 
 require 'Confi/database.php';

 // once we submit
 if (isset($_POST['submit'])) {
    $author_id = $_SESSION['user-id'];
    $title = filter_var($_POST['Title'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $body = filter_var($_POST['Body'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $category_id = filter_var($_POST['Category'], FILTER_SANITIZE_NUMBER_INT);
    $is_featured = filter_var($_POST['is_featured'], FILTER_SANITIZE_NUMBER_INT);
    $thumbnail = $_FILES['Thumbnail'];
    // set is_featured to 0 if unchecked
    $is_featured = $is_featured == 1 ?: 0;
    // validate form data
    if (!$title || !$body || !$category_id || !$thumbnail['name']) {
        $_SESSION['add_post'] == "Fill all fields and images!!";
    } else {
        // work on thumbnail
        // rename the image
        $time = time();
        $thumbnail_name = $time . $thumbnail['name'];
        $thumbnail_tmp_name = $thumbnail['tmp_name'];
        $thumbnail_destination_path = '../images/' . $thumbnail_name;
        // make sure file is an image
        $allowed_files = ['png', 'jpg', 'jpeg'];
        $extention = explode('.', $thumbnail_name);
        $extention = end($extention);
        if (in_array($extention, $allowed_files)) {
            // make sure image is not big. (2mb)
            if ($thumbnail['size'] < 2_000_000) {
                // move file to folder
                move_uploaded_file($thumbnail_tmp_name , $thumbnail_destination_path);
            } else {
                $_SESSION['add_post'] = "Image is too big, not more than 2mb!";
            }
        } else {
            $_SESSION['add_post'] = "File should be jpg, png or jpeg!";
        }
    }
    // checking for any errors
    if (isset($_SESSION['add_post'])) {
        $_SESSION['add_post'] = $_POST;
        header('location: ' . ROOT_URL . 'Admin/add_post.php');
        die();
    } else {
        // set is_featured of all posts to 0 if is_featured for this post is 1
        if ($is_featured == 1) {
            $zero_all_is_featured_query = "UPDATE Posts SET Is_Featured=0";
            $zero_all_is_featured_result = mysqli_query($conn, $zero_all_is_featured_query);
        }
        // insert post into database
        $insert_post_query = "INSERT INTO Posts SET Title='$title', Body='$body', Thumbnail='$thumbnail_name', Category_Id=$category_id, Author_Id=$author_id, Is_Featured=$is_featured";
        $insert_post_result = mysqli_query($conn, $insert_post_query);
        // no insert errors
        if (!mysqli_errno($conn)) {
            $_SESSION['add_post-success'] = "Post successfully added!!";
            header('location: ' . ROOT_URL . 'Admin/');
            die();
        } else {
            $_SESSION['add_post'] = "Couldn't add post!!";
        }
    }
 }
