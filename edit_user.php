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
    $id_user = filter_var($_GET['id'], FILTER_SANITIZE_NUMBER_INT);
    $query_edit = "SELECT * FROM Users WHERE Id=$id_user";
    $result_edit = mysqli_query($conn, $query_edit);
    $user_edit = mysqli_fetch_assoc($result_edit);
 } else {
    header('location: ' . ROOT_URL . 'Admin/manage_user.php');
    die();
 }

?>
    <section class="form_section inside">
        <div class="container form_section_container">
            <h2>Edit User</h2>
            <?php 
              if (isset($_SESSION['edit_user'])) {
                echo "<div class = 'alert_message error'>";
                echo "<p>" . $_SESSION['edit_user'] . "</p>";
                echo "</div>";
              }
            ?>
            <form action="<?php echo ROOT_URL ?>Admin/edit_user_logic.php" method="POST">
                <input type="hidden" value="<?php echo $user_edit['id'] ?>" name="id" id="">
                <input type="text" value="<?php echo $user_edit['Firstname'] ?>" placeholder="First Name" name="Firstname" id="">
                <input type="text" value="<?php echo $user_edit['Lastname'] ?>" placeholder="Last Name" name="Lastname" id="">
                <select name="Select_role" id="">
                    <option value="0">Author</option>
                    <option value="1">Admin</option>
                </select>
                <button type="submit" name="submit" class="btn">Update User</button>
            </form>
        </div>
    </section>

    


<?php
 include '../Partials/footer.php';
?>