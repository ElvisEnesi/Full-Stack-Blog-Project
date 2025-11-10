 <?php 
require 'Confi/database.php';


// get signup form data if signup button was clicked
if (isset($_POST['submit'])) {
    // declare variables
    $first_name = filter_var($_POST['Firstname'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $last_name = filter_var($_POST['Lastname'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $user_name = filter_var($_POST['Username'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $email = filter_var($_POST['Email'], FILTER_SANITIZE_EMAIL);
    $createpassword = filter_var($_POST['Createpassword'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $confirmpassword = filter_var($_POST['Confirmpassword'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $select_role = filter_var($_POST['select_role'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $avatar = $_FILES['avatar'];

    // validate inputs
    if (!$first_name || !$last_name || !$email || !$user_name) {
        $_SESSION['add_user'] = "Please enter valid inputs for all spaces";
    } elseif (strlen($createpassword) < 4 || strlen($confirmpassword) < 4) {
        $_SESSION['add_user'] = "Passwords should be 4+ characters";
    } elseif (!$avatar['name']) {
        $_SESSION['add_user'] = "Please add an avatar image";
    } else {
        // check if password doesn't match
        if ($createpassword !== $confirmpassword) {
            $_SESSION['add_user'] = "Passwords do not match";
        } else {
            // hash passwords
            $hashed_password = password_hash($createpassword, PASSWORD_DEFAULT);
            // check if username or email is taken
            $user_check_query = "SELECT * FROM Users WHERE Username='$user_name' OR Email='$email'";
            $user_check_result = mysqli_query($conn, $user_check_query);
            if (mysqli_num_rows($user_check_result) > 0) {
                $_SESSION['add_user'] = "Username or Email already exists";
            } else {
                // work on avatar
                // rename avatar
                $time = time(); // make each image unique using current timestamp
                $avatar_name = $time . $avatar['name'];
                $avatar_tmp_name = $avatar['tmp_name'];
                $avatar_destination_path = '../images/' . $avatar_name;
                // make sure file is an image
                $allowed_files = ['png', 'jpg', 'jpeg'];
                $extention = explode('.', $avatar_name);
                $extention = end($extention);
                if (in_array($extention, $allowed_files)) {
                    // make sure file isn't large (1mb+)
                    if ($avatar['size'] < 1000000) {
                        // upload file
                        move_uploaded_file($avatar_tmp_name, $avatar_destination_path);
                    } else {
                        $_SESSION['add_user'] = "Image should not be more than 1mb";
                    }
                } else {
                    $_SESSION['add_user'] = "File should be png, jpg or jpeg";
                }
            }
        }
    }
    // redirect bact to add_user page if there is a problem
    if (isset($_SESSION['add_user'])) {
        // pass form data back to add_user page
        $_SESSION['add_user-data'] = $_POST;
        header('location: ' . ROOT_URL . 'Admin/add_user.php');
        die();
    } else {
        // insert new user into Users table
        $insert_user_query = "INSERT INTO Users SET Firstname='$first_name', Lastname='$last_name', Username='$user_name', Email='$email', Password='$hashed_password', Avatar='$avatar_name', Is_admin='$select_role'";
        $insert_user_result = mysqli_query($conn, $insert_user_query);
        if (!mysqli_errno($conn)) {
            // redirect to login page with success message
            $_SESSION['add_user-success'] = "New user succcessfully added!";
            header('location: ' . ROOT_URL . 'Admin/manage_user.php');
            die();
        }
    }
    
} else {
    // if button wasn't clicked, bounce back to add_user page
    header('location: ' . ROOT_URL . 'Admin/add_user.php');
    die();
}


?>