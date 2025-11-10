<?php
 include 'Partials/header.php';
  // connect to the db
 $conn = new mysqli($servername, $username, $password, $dbname);

 // checking for successfull connection
 if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
 }

 // fetch categories from db
 $category_query = "SELECT * FROM Categories";
 $category_result = mysqli_query($conn, $category_query);

 // fetch post data from database if id is set
 if (isset($_GET['id'])) {
    $id = filter_var($_GET['id'], FILTER_SANITIZE_NUMBER_INT);
    $query = "SELECT * FROM Posts WHERE Id=$id";
    $result = mysqli_query($conn, $query);
    $post = mysqli_fetch_assoc($result);
 } else {
    header('location: ' . ROOT_URL . 'Admin/');
    die();
 }
?>



    <section class="form_section inside">
        <div class="container form_section_container">
            <h2>Edit Posts</h2>
            <form action="<?php echo ROOT_URL ?>Admin/edit_post_logic.php" enctype="multipart/form-data" method="POST">
                <input type="hidden" name="id" value="<?php echo $post['Id'] ?>">
                <input type="hidden" name="previous_thumbnail_name" value="<?php echo $post['Thumbnail'] ?>">
                <input type="text" placeholder="Title" name="Title" value="<?php echo $post['Title'] ?>" id="">
                <select name="Category" id="">
                    <?php while($category = mysqli_fetch_assoc($category_result)) : ?>
                    <option value="<?php echo $category['Id'] ?>"><?php echo $category['Title'] ?></option>
                    <?php endwhile ?>
                </select>
                <textarea name="Body" value="<?php echo $post['Body']; ?>" rows="10" placeholder="Description"></textarea>
                <?php if(isset($_SESSION['user_is_admin'])) : ?>
                <div class="form_control inline">
                    <input type="checkbox" name="is_featured" value="1" id="is_featured" checked>
                    <label for="is_featured">Featured</label>
                </div>
                <?php endif ?>
                <div class="form_control">
                    <label for="thumbnail">Change thumbnail</label>
                    <input type="file" name="Thumbnail" id="thumbnail">
                </div>
                <button type="submit" name="submit" class="btn">Update Post</button>
            </form>
        </div>
    </section>

    



<?php
 include '../Partials/footer.php';
?>