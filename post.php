<?php
 include 'Partials/header.php';
 // fetch post from database if id is set
 if (isset($_GET['id'])) {
    $id = filter_var($_GET['id'], FILTER_SANITIZE_NUMBER_INT);
    $query = "SELECT * FROM Posts WHERE Id=$id";
    $result = mysqli_query($conn, $query);
    $post = mysqli_fetch_assoc($result);
 } else {
    header('location: ' . ROOT_URL . 'blog.php');
    die();
 }
?>

<section class="singlepost">
        <div class="container singlepost_container">
            <h2><?php echo $post['Title']; ?></h2>
            <div class="post_author">
                    <?php 
                      // fetch author from Users table using Author_Id
                      $Author_Id = $post['Author_Id'];
                      $Author_query = "SELECT * FROM Users WHERE Id=$Author_Id";
                      $Author_result = mysqli_query($conn, $Author_query);
                      $Author = mysqli_fetch_assoc($Author_result);
                    ?>
                <div class="post_author_avatar">
                    <img src="/images/<?php echo $Author['Avatar']; ?>" alt="">
                 </div>
                <div class="post_author_info">
                    <h5>By: <?php echo "{$Author['Firstname']} {$Author['Lastname']}"; ?></h5>
                    <small>
                       <?php echo date("M d, Y - H:i", strtotime($post['Date'])); ?>
                    </small>
                </div>
            </div>
            <div class="singlepost_thumbnail">
                <img src="./images/<?php echo $post['Thumbnail']; ?>" alt="">
            </div>
            <p><?php echo $post['Body']; ?></p>
        </div>
    </section>
    <!--======END OF SINGLE POST======-->
<?php
 include 'Partials/footer.php' 
?>
