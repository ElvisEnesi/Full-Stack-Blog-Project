<?php
 include 'Partials/header.php';

 // db variables
 $servername = 'localhost';
 $username = 'bloguser';
 $password = 'Blog@12345?';
 $dbname = 'Blog';

 // connect database
 $conn = new mysqli($servername, $username, $password, $dbname);

 // checking for successfull connection
 if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
 }


 // fetch categories from database
 $cate_query = "SELECT * FROM Categories ORDER BY Title ASC";
 $categories = mysqli_query($conn, $cate_query);
?>


<section class="dashboard">
   <?php 
      if (isset($_SESSION['add_category-success'])) {
            echo "<div class = 'alert_message success container'>";
            echo "<p>" . $_SESSION['add_category-success'] . "</p>";
            echo "</div>";
        }
    ?>
   <?php 
      if (isset($_SESSION['edit_category-success'])) {
            echo "<div class = 'alert_message success container'>";
            echo "<p>" . $_SESSION['edit_category-success'] . "</p>";
            echo "</div>";
        }
    ?>   
    <?php 
      if (isset($_SESSION['edit_category'])) {
            echo "<div class = 'alert_message error container'>";
            echo "<p>" . $_SESSION['edit_category'] . "</p>";
            echo "</div>";
        }
    ?>
    <?php 
      if (isset($_SESSION['delete_category-success'])) {
            echo "<div class = 'alert_message success container'>";
            echo "<p>" . $_SESSION['delete_category-success'] . "</p>";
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
                <li><a href="<?php echo ROOT_URL; ?>Admin/index.php"><ion-icon name="book-outline"></ion-icon>
                      <h5>Manage post</h5>
                    </a>
                </li>
                <?php if (isset($_SESSION['user_is_admin'])): ?>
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
                <li><a href="<?php echo ROOT_URL; ?>Admin/manage_categories.php" class="active"><ion-icon name="copy-outline"></ion-icon>
                      <h5>Manage category</h5>
                    </a>
                </li>
                <?php endif ?>
            </ul>
        </aside>
        <main>
            <h2>Manage Categories</h2>
            <?php if(mysqli_num_rows($categories) > 0) : ?>
            <table>
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Edit</th>
                        <th>Delete</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($category = mysqli_fetch_assoc($categories)) : ?>
                    <tr>
                        <td><?php echo $category['Title']; ?></td>
                        <td><a href="<?php echo ROOT_URL; ?>Admin/edit_category.php?id=<?php echo $category['Id']; ?>" class="btn sm">Edit</a></td>
                        <td><a href="<?php echo ROOT_URL; ?>Admin/delete_category.php?id=<?php echo $category['Id']; ?>" class="btn sm danger">Delete</a></td>
                    </tr>
                    <?php endwhile ?>
                </tbody>
            </table>
            <?php else : ?>
                <div class="alert_message error">
                    <?php echo "No such category found!!"; ?>
                </div>
            <?php endif ?>
        </main>
    </div>
</section>


<?php
 include '../Partials/footer.php';
?>