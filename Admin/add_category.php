<?php
 include 'Partials/header.php';

 $title = $_SESSION['add_category-data']['Title'] ?? null;
 $desc = $_SESSION['add_category-data']['Desc'] ?? null;
  
  // delete add_category-data session
  unset($_SESSION['add_category-data']);

?>  
    <section class="form_section">
        <div class="container form_section_container">
            <h2>Add Category</h2>
            <?php 
              if (isset($_SESSION['add_category'])) {
                echo "<div class = 'alert_message error'>";
                echo "<p>" . $_SESSION['add_category'] . "</p>";
                echo "</div>";
              }
            ?>
            <form action="<?php echo ROOT_URL ?>Admin/add_category_logic.php" method="POST">
                <input type="text" placeholder="Title" name="Title" id="">
                <textarea name="Desc" id="" rows="4" placeholder="Description"></textarea>
                <button type="submit" name="submit" class="btn">Add Category</button>
            </form>
        </div>
    </section>

<?php
 include '../Partials/footer.php';
?>