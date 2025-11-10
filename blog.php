<?php
 include 'Partials/header.php';
 // fetch posts from table
 $query = "SELECT * FROM Posts ORDER BY Date DESC";
 $posts = mysqli_query($conn, $query);

?>

    <section class="search">
        <form action="<?php echo ROOT_URL; ?>search.php" class="container search_container" method="GET">
            <div>
                <ion-icon name="search-outline"></ion-icon>
                <input type="search" name="search" placeholder="Search" id="">
            </div>
            <button type="submit" name="submit" class="btn">Go</button>
        </form>
    </section>
    <!--======END OF SEARCH======-->
    <section class="posts <?php echo $featured ? '' : 'section_extra_margin'; ?>">
        <div class="container posts_container">
        <?php while($post = mysqli_fetch_assoc($posts)) : ?>
            <article class="post">
                <div class="post_thumbnail">
                    <img src="./images/<?php echo $post['Thumbnail']; ?>">
                </div>
                <div class="post_info">
                <?php
                   // fetch category from categories table using Category_Id of post
                   $Category_Id = $post['Category_Id'];
                   $category_query = "SELECT * FROM Categories WHERE Id=$Category_Id";
                   $category_result = mysqli_query($conn, $category_query);
                   $Category = mysqli_fetch_assoc($category_result);
                 ?>
                    <a href="<?php echo ROOT_URL; ?>category_posts.php?id=<?php echo $post['Category_Id']; ?>" class="category_button">
                        <?php echo $Category['Title']; ?>
                    </a>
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
<?php
 include 'Partials/footer.php' 
?>
