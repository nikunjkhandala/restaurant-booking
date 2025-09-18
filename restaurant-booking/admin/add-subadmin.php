<?php
include_once('includes/header.php');

$message = ''; // To store success or error message

if (isset($_POST['submit'])) {
    $username = $_POST['username'];
    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $mobile = $_POST['mobile'];
    $password = md5($_POST['password']); // Encrypt password with MD5

    // Check if username already exists
    $check_query = mysqli_query($con, "SELECT UserName FROM subadmin WHERE UserName='$username'");
    $count = mysqli_num_rows($check_query);

    if ($count > 0) {
        $message = "<div class='message error'>Username already exists. Please choose another one.</div>";
    } else {
        // Insert new sub-admin into the database
        $insert_query = mysqli_query($con, "INSERT INTO subadmin(UserName, AdminName, Email, MobileNumber, Password) VALUES('$username', '$fullname', '$email', '$mobile', '$password')");
        if ($insert_query) {
            $message = "<div class='message success'>Sub-admin created successfully.</div>";
        } else {
            $message = "<div class='message error'>Something went wrong. Please try again.</div>";
        }
    }
}
?>

<h1 class="page-title">Create Sub-Admin</h1>

<div class="form-container">
    <div class="form-header">
        <h3 class="form-title">Fill the info</h3>
    </div>

    <?php echo $message; // Display success or error message ?>

    <form method="post" class="styled-form">
        <div class="form-group">
            <label for="username">Username (used for login)</label>
            <input type="text" id="username" name="username" placeholder="Enter Sub-Admin Username" required>
        </div>
        <div class="form-group">
            <label for="fullname">Full Name</label>
            <input type="text" id="fullname" name="fullname" placeholder="Enter Sub-Admin Full Name" required>
        </div>
        <div class="form-group">
            <label for="email">Email address</label>
            <input type="email" id="email" name="email" placeholder="Enter email" required>
        </div>
        <div class="form-group">
            <label for="mobile">Mobile Number</label>
            <input type="text" id="mobile" name="mobile" placeholder="Enter mobile" required>
        </div>
        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" placeholder="Password" required>
        </div>
        <div class="form-footer">
            <button type="submit" name="submit" class="btn-submit-form">Submit</button>
        </div>
    </form>
</div>

<?php
include_once('includes/footer.php');
?>