<?php
 include 'Partials/header.php';

  // get back form data if there was a registration error
  $first_name = $_SESSION['add_user-data']['Firstname'] ?? null;
  $last_name = $_SESSION['add_user-data']['Lastname'] ?? null;
  $user_name = $_SESSION['add_user-data']['Username'] ?? null;
  $email = $_SESSION['add_user-data']['Email'] ?? null;
  $createpassword = $_SESSION['add_user-data']['Createpassword'] ?? null;
  $confirmpassword = $_SESSION['add_user-data']['Confirmpassword'] ?? null;
  
  // delete add_user data session
  unset($_SESSION['add_user-data']);

?>


    <section class="form_section inside">
        <div class="container form_section_container">
            <h2>Add User</h2>
            <?php 
              if (isset($_SESSION['add_user'])) {
                echo "<div class = 'alert_message error'>";
                echo "<p>" . $_SESSION['add_user'] . "</p>";
                echo "</div>";
              }
            ?>            
            <form action="<?php ROOT_URL ?>add_user_logic.php" enctype="multipart/form-data" method="POST">
                <input type="text" placeholder="First Name" name="Firstname" value="<?php $first_name ?>">
                <input type="text" placeholder="Last Name" name="Lastname" value="<?php $last_name ?>">
                <input type="text" placeholder="Username" name="Username" value="<?php $user_name ?>">
                <input type="email" placeholder="Email" name="Email" value="<?php $email ?>">
                <input type="password" placeholder="Create Password" name="Createpassword" value="<?php $createpassword ?>">
                <input type="password" placeholder="Confirm Password" name="Confirmpassword" value="<?php $confirmpassword ?>">
                <select name="select_role" id="">
                    <option value="0">Author</option>
                    <option value="1">Admin</option>
                </select>
                <div class="form_control">
                    <label for="avatar">Avatar</label>
                    <input type="file" name="avatar" id="avatar">
                </div>
                <button type="submit" name="submit" class="btn">Add User</button>
            </form>
        </div>
    </section>

    



<?php
 include '../Partials/footer.php';
?>