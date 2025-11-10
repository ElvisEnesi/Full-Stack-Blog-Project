<?php 
  require 'Partials/header.php';
   // connect to the db
 $conn = new mysqli($servername, $username, $password, $dbname);

 // checking for successfull connection
 if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
 }
 


  // fetch current user's posts from database
  $current_user_id = $_SESSION['user-id'];
  $query_user = "SELECT Id, Title, Category_Id FROM Posts WHERE Author_Id = $current_user_id ORDER BY Id DESC";
  $posts = mysqli_query($conn, $query_user);
?>


<section class="dashboard">
    <?php 
        if (isset($_SESSION['add_post-success'])) {
            echo "<div class = 'alert_message success container'>";
            echo "<p>" . $_SESSION['add_post-success'] . "</p>";
            echo "</div>";
        }
    ?>
    <?php 
        if (isset($_SESSION['delete_post-success'])) {
            echo "<div class = 'alert_message success container'>";
            echo "<p>" . $_SESSION['delete_post-success'] . "</p>";
            echo "</div>";
        }
    ?>
    <?php 
        if (isset($_SESSION['edit_post-success'])) {
            echo "<div class = 'alert_message success container'>";
            echo "<p>" . $_SESSION['edit_post-success'] . "</p>";
            echo "</div>";
        }
    ?>
    <?php 
        if (isset($_SESSION['edit_post'])) {
            echo "<div class = 'alert_message error container'>";
            echo "<p>" . $_SESSION['edit_post'] . "</p>";
            echo "</div>";
        }
    ?>
    <div class="container dashboard_container">
        <button id="show_sidebar_btn" class="sidebar_toggle"><ion-icon name="chevron-forward-outline"></ion-icon></button>
        <button id="hide_sidebar_btn" class="sidebar_toggle"><ion-icon name="chevron-back-outline"></ion-icon></button>
        <aside>
            <ul>
                <li><a href="<?php echo ROOT_URL; ?>Admin/add_post.php"><ion-icon name="create-outline"></ion-icon>
                      <h5>Add post</h5>
                    </a>
                </li>
                <li><a href="<?php echo ROOT_URL; ?>Admin/index.php" class="active"><ion-icon name="book-outline"></ion-icon>
                      <h5>Manage post</h5>
                    </a>
                </li>
                <?php if (isset($_SESSION['user_is_admin'])) : ?>
                <li><a href="<?php echo ROOT_URL; ?>Admin/add_user.php"><ion-icon name="person-add-outline"></ion-icon>
                      <h5>Add user</h5>
                    </a>
                </li>
                <li><a href="<?php echo ROOT_URL; ?>Admin/manage_user.php"><ion-icon name="people-outline"></ion-icon>
                      <h5>Manage users</h5>
                   </a>
                </li>
                <li><a href="<?php echo ROOT_URL; ?>Admin/add_category.php"><ion-icon name="duplicate-outline"></ion-icon>
                      <h5>Add category</h5>
                    </a>
                </li>
                <li><a href="<?php echo ROOT_URL; ?>Admin/manage_categories.php"><ion-icon name="copy-outline"></ion-icon>
                      <h5>Manage category</h5>
                    </a>
                </li>
                <?php endif ?>
            </ul>
        </aside>
        <main>
            <h2>Manage Posts</h2>
            <?php if(mysqli_num_rows($posts) > 0) : ?>
            <table>
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Category</th>
                        <th>Edit</th>
                        <th>Delete</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($post = mysqli_fetch_assoc($posts)) : ?>
                    <?php
                      // get category title of each post from category
                      $category_id = $post['Category_Id'];
                      $category_query = "SELECT Title FROM Categories WHERE Id=$category_id";
                      $category_result = mysqli_query($conn, $category_query);
                      $category = mysqli_fetch_assoc($category_result);
                     ?>
                    <tr>
                        <td><?php echo $post['Title']; ?></td>
                        <td><?php echo $category['Title']; ?></td>
                        <td><a href="<?php echo ROOT_URL; ?>Admin/edit_post.php?id=<?php echo $post['Id'] ?>" class="btn sm">Edit</a></td>
                        <td><a href="<?php echo ROOT_URL; ?>Admin/delete_post.php?id=<?php echo $post['Id'] ?>" class="btn sm danger">Delete</a></td>
                    </tr>
                    <?php endwhile ?>
                </tbody>
            </table>
            <?php else : ?>
              <div class="alert_message error">
                <?php echo "No posts found!!"; ?>
              </div>
            <?php endif ?>
        </main>
    </div>
</section>



<?php
 include '../Partials/footer.php';
?>