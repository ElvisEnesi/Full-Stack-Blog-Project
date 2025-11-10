<?php

 require 'Confi/database.php';

 if (isset($_GET['id'])) {
    $id = filter_var($_GET['id'], FILTER_SANITIZE_NUMBER_INT);

    // for later
    // update category_id of posts that belong to this category to id of uncategorized category
    $update_query = "UPDATE Posts SET Category_Id=9 WHERE Category_Id=$id";
    $update_result = mysqli_query($conn, $update_query);
    if (!mysqli_errno($conn)) {
    // delete category
    $delete_query = "DELETE FROM Categories WHERE Id=$id LIMIT 1";
    $delete_result = mysqli_query($conn, $delete_query);
    $_SESSION['delete_category-success'] = "Category deleted successfully!";
    }



   }
 header('location: ' . ROOT_URL . 'Admin/manage_categories.php');
 die();
 