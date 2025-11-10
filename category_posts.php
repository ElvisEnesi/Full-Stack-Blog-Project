<?php
 include 'Partials/header.php';
 if (isset($_GET['id'])) {
    $id = filter_var($_GET['id'], FILTER_SANITIZE_NUMBER_INT);
    $query = "SELECT * FROM Posts WHERE Category_Id=$id ORDER BY Date DESC";
    $posts = mysqli_query($conn, $query);
 } else {
    header('location: '. ROOT_URL . 'blog.php');
    die();
 }
?>

    <header class="category_title">
                <?php
                   // fetch category from categories table using Category_Id of post
                   $Category_Id = $id;
                   $category_query = "SELECT * FROM Categories WHERE Id=$id";
                   $category_result = mysqli_query($conn, $category_query);
                   $Category = mysqli_fetch_assoc($category_result);
                 ?>
                <h2><?php echo $Category['Title']; ?></h2>
    </header>
    <!--======END OF HEADER======-->
    <?php if(mysqli_num_rows($posts) > 0) : ?>
    <section class="posts">
        <div class="container posts_container">
        <?php while($post = mysqli_fetch_assoc($posts)) : ?>
            <article class="post">
                <div class="post_thumbnail">
                    <img src="./images/<?php echo $post['Thumbnail']; ?>">
                </div>
                <div class="post_info">
                    <h3 class="post_title">
                        <a href="<?php echo ROOT_URL; ?>post.php?id=<?php echo $post['Id']; ?>">
                            <?php echo $post['Title']; ?>
                        </a>
                    </h3>
                    <p class="post_body">
                        <?php echo substr($post['Body'], 0, 150); ?>
                    </p>
                    <div class="post_author">
                    <?php 
                      // fetch author from Users table using Author_Id
                      $Author_Id = $post['Author_Id'];
                      $Author_query = "SELECT * FROM Users WHERE Id=$Author_Id";
                      $Author_result = mysqli_query($conn, $Author_query);
                      $Author = mysqli_fetch_assoc($Author_result);
                    ?>
                        <div class="post_author_avatar">
                            <img src="./images/<?php echo $Author['Avatar']; ?>" alt="">
                        </div>
                        <div class="post_author_info">
                            <h5>By: <?php echo "{$Author['Firstname']}  {$Author['Lastname']}"; ?></h5>
                            <small>
                              <?php echo date("M d, Y - H:i", strtotime($post['Date'])); ?>
                            </small>
                        </div>
                    </div>
                </div>
            </article>
        <?php endwhile ?>
        </div>
    </section>
    <?php else : ?>
    <div class="alert_message error lg">
        <p>No posts for this category!!!</p>
    </div>
    <?php endif ?>f
   
    <!--======END OR ARTICLE======-->
    <section class="category_buttons">
        <div class="container category_buttons-container">
            <?php
              $all_cate_query = "SELECT * FROM Categories";
              $all_cate = mysqli_query($conn, $all_cate_query); 
            ?>
            <?php while($cate = mysqli_fetch_assoc($all_cate)) : ?>
            <a href="<?php echo ROOT_URL; ?>category_posts.php?id=<?php echo $cate['Id']; ?>" class="category_button"><?php echo $cate['Title']; ?></a>
            <?php endwhile ?>
        </div>
    </section>
    <!--END OF BUTTONS-->

    <!--END OF BUTTONS-->
<?php
 include 'Partials/footer.php' 
?>
