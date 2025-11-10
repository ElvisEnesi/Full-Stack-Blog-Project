<?php
 require 'Confi/database.php';

 if (isset($_GET['id'])) {
    $id = filter_var($_GET['id'], FILTER_SANITIZE_NUMBER_INT);
    // fetch post form database in order to delete thumbnail form images folder
    $query = "SELECT * FROM Posts WHERE Id=$id";
    $result = mysqli_query($conn, $query);
    // make sure only 1 record was fetched
    if (mysqli_num_rows($result) == 1) {
        $post = mysqli_fetch_assoc($result);
        $thumbnail_name = $post['Thumbnail'];
        $thumbnail_path = '../images/' . $thumbnail_name;
        if ($thumbnail_path) {
            unlink($thumbnail_path);
            // delete post froml database
            $delete_post_query = "DELETE FROM Posts WHERE Id=$id LIMIT 1";
            $delete_post_result = mysqli_query($conn, $delete_post_query);
            if (!mysqli_errno($conn)) {
                $_SESSION['delete_post-success'] = "Post deleted successfully!";
            }
        }
    }
 }
 header('location: ' . ROOT_URL . 'Admin/');
 die();