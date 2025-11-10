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

 if (isset($_GET['id'])) {
    $id = filter_var($_GET['id'], FILTER_SANITIZE_NUMBER_INT);
    // fetch category from database
    $query = "SELECT * FROM Categories WHERE Id=$id";
    $result = mysqli_query($conn, $query);
    if (mysqli_num_rows($result) == 1) {
        $category = mysqli_fetch_assoc($result);
    }
 } else {
    header('location: ' . ROOT_URL . 'Admin/manage_categories.php');
    die();
 }



?>   
    <section class="form_section">
        <div class="container form_section_container">
            <h2>Edit Category</h2>
            <form action="<?php echo ROOT_URL ?>Admin/edit_category_logic.php" method="POST">
                <input type="hidden" name="id" value="<?php echo $category['Id']; ?>">
                <input type="text" value="<?php echo $category['Title']; ?>" placeholder="Title" name="Title" id="">
                <textarea name="Desc" <?php echo $category['description']; ?> id="" rows="4" placeholder="Description"></textarea>
                <button type="submit" name="submit" class="btn">Update Category</button>
            </form>
        </div>
    </section>

<?php
 include '../Partials/footer.php';
?>