<?php
include_once('includes/header.php');

$message = ''; // To store success or error message

if (isset($_POST['submit'])) {
    $table_no = $_POST['tableno'];

    // Check if table number already exists
    $check_query = mysqli_query($con, "SELECT table_no FROM tables WHERE table_no='$table_no'");
    $count = mysqli_num_rows($check_query);

    if ($count > 0) {
        $message = "<div class='message error'>Table Number '$table_no' already exists. Please choose another one.</div>";
    } else {
        // Insert new table into the database
        $insert_query = mysqli_query($con, "INSERT INTO tables(table_no) VALUES('$table_no')");
        if ($insert_query) {
            $message = "<div class='message success'>Table '$table_no' has been added successfully.</div>";
        } else {
            $message = "<div class='message error'>Something went wrong. Please try again.</div>";
        }
    }
}
?>

<h1 class="page-title">Add Table</h1>

<div class="form-container">
    <div class="form-header">
        <h3 class="form-title">Table Details</h3>
    </div>

    <?php echo $message; // Display success or error message ?>

    <form method="post" class="styled-form">
        <div class="form-group">
            <label for="tableno">Table No</label>
            <input type="text" id="tableno" name="tableno" placeholder="Enter Table Number" required>
        </div>
        <div class="form-footer">
            <button type="submit" name="submit" class="btn-submit-form">Submit</button>
        </div>
    </form>
</div>

<?php
include_once('includes/footer.php');
?>