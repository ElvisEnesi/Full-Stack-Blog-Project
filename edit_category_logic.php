<?php

 require 'Confi/database.php';

 if (isset($_POST['sumbit'])) {
    $id = filter_var($_POST['id'], FILTER_SANITIZE_NUMBER_INT);
    $title = filter_var($_POST['Title'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $desc = filter_var($_POST['Desc'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);

    if (!$desc || !$title) {
        $_SESSION['edit_category'] = "Fill all spaces!";
    } else {
        $edit_query = "UPDATE Categories SET Title='$title', description='$desc' WHERE Id=$id LIMIT 1";
        $edit_result = mysqli_query($conn, $edit_query);
        if (!mysqli_errno($conn)) {
            $_SESSION['edit_category-success'] = "Category $title updated succssfully!";
        } else {
            $_SESSION['edit_category'] = "Failed to update category";
        }
    }
 }
 header('location: ' . ROOT_URL . 'Admin/manage_categories.php');
 die();