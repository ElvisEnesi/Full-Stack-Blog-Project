<?php
 include 'Partials/header.php';

  $conn = new mysqli($servername, $username, $password, $dbname);

 // checking for successfull connection
 if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
 }
 

 // fetch categories form database
 $select_categories_query = "SELECT * FROM Categories";
 $show_categories_result = mysqli_query($conn, $select_categories_query);

 // get back form data if form was invalid
 $title = $_SESSION['add_post-data']['Title'] ?? null;
 $body = $_SESSION['add_post-data']['Body'] ?? null;
 // delete form data session
 unset($_SESSION['add_post-data']);

?>



    <section class="form_section inside">
        <div class="container form_section_container">
            <?php 
              if (isset($_SESSION['add_post'])) {
                echo "<div class = 'alert_message error'>";
                echo "<p>" . $_SESSION['add_post'] . "</p>";
                echo "</div>";
              }
            ?>
            <h2>Add Posts</h2>
            <form action="<?php echo ROOT_URL; ?>Admin/add_post_logic.php" enctype="multipart/form-data" method="POST">
                <input type="text" placeholder="Title" value="<?php echo $title; ?>" name="Title" id="">
                <select name="Category" id="">
                    <?php while($category_result = mysqli_fetch_assoc($show_categories_result)) : ?>
                    <option value="<?php echo $category_result['Id'] ?>"><?php echo $category_result['Title'] ?></option>
                    <?php endwhile ?>
                </select>
                <textarea name="Body" <?php echo $body; ?> id="" rows="10" placeholder="Description"></textarea>
                <?php if(isset($_SESSION['user_is_admin'])) : ?>
                <div class="form_control inline">
                    <input type="checkbox" name="is_featured" value="1" id="is_featured" checked>
                    <label for="is_featured">Featured</label>
                </div>
                <?php endif ?>
                <div class="form_control">
                    <label for="thumbnail">Add thumbnail</label>
                    <input type="file" name="Thumbnail" id="thumbnail">
                </div>
                <button type="submit" name="submit" class="btn">Add post</button>
            </form>
        </div>
    </section>

    



<?php
 include '../Partials/footer.php';
?>