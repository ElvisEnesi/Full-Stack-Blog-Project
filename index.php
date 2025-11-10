<?php
 include 'Partials/header.php';
  // connect to the db
 $conn = new mysqli($servername, $username, $password, $dbname);

 // checking for successfull connection
 if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
 }
 

 // fetch featured posts from database
 $featured_query = "SELECT * FROM Posts WHERE Is_Featured=1";
 $featured_result = mysqli_query($conn, $featured_query);
 $featured = mysqli_fetch_assoc($featured_result);
 // fetch 9 posts from table
 $query = "SELECT * FROM Posts ORDER BY Date DESC LIMIT 9";
 $posts = mysqli_query($conn, $query);
?>
<!-- show if there are any featured posts -->
<?php if(mysqli_num_rows($featured_result) == 1) : ?>
<section class="featured ">
        <div class="container featured_container">
            <div class="post_thumbnail">
                <img src="./images/<?php echo $featured['Thumbnail']; ?>">
            </div>
            <?php
              // fetch category from categories table using Category_Id of post
              $Category_Id = $featured['Category_Id'];
              $category_query = "SELECT * FROM Categories WHERE Id=$Category_Id";
              $category_result = mysqli_query($conn, $category_query);
              $Category = mysqli_fetch_assoc($category_result);
            ?>
            <div class="post_info">
                <a href="<?php echo ROOT_URL; ?>category_posts.php?id=<?php echo $Category['Id']; ?>" class="category_button">
                    <?php echo $Category['Title']; ?>
                </a>
                <h2 class="post_title"><a href="<?php echo ROOT_URL; ?>post.php?id=<?php echo $featured['Id']; ?>">
                        <?php echo $featured['Title']; ?>
                    </a>
                </h2>
                <p class="post_body">
                    <?php echo substr($featured['Body'], 0, 200); ?>......
                </p>
                <div class="post_author">
                    <?php 
                      // fetch author from Users table using Author_Id
                      $Author_Id = $featured['Author_Id'];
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
                            <?php echo date("M d, Y - H:i", strtotime($featured['Date'])); ?>
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </section>
<?php endif ?>
    <!--======END OF FEATURED======-->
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
 include 'Partials/footer.php';
?>