<?php 
 require 'Confi/database.php';


 if (isset($_POST['submit'])) {
    // get form data
    $title = filter_var($_POST['Title'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $desc = filter_var($_POST['Desc'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    // error notes
    if (!$title || !$desc) {
        $_SESSION['add_category'] = "Fill all fields!!";
    }
    // redirect back to addcategory page with for data if there was a problem
    if (isset($_SESSION['add_category'])) {
        $_SESSION['add_category-data'] = $_POST;
        header('location: ' . ROOT_URL . 'Admin/add_category.php');
        die();
    } else {
        // insert data into category table
        $category_query = "INSERT INTO Categories SET Title='$title', description='$desc'";
        $category_result = mysqli_query($conn,$category_query);
        if (!mysqli_errno($conn)) {
            $_SESSION['add_category-success'] = "Category $title successfully added!!";
            header('location: ' . ROOT_URL . 'Admin/manage_categories.php');
            die();
        } else {
            $_SESSION['add_category'] = "Couldn't add category";
            header('location: ' . ROOT_URL . 'Admin/add_category.php');
            die();
        }
    }
 }