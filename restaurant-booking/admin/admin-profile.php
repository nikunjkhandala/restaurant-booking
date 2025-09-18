<?php
include_once('includes/header.php');

$message = ''; // To store success or error message
$admin_id = $_SESSION['rtbsaid'];

// Handle form submission for updating the profile
if (isset($_POST['submit'])) {
    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $mobile = $_POST['mobile'];

    // Prepare and execute the update query
    $stmt = $con->prepare("UPDATE admin SET AdminName = ?, Email = ?, MobileNumber = ? WHERE ID = ?");
    $stmt->bind_param("sssi", $fullname, $email, $mobile, $admin_id);
    
    if ($stmt->execute()) {
        $message = "<div class='message success'>Your profile has been updated successfully.</div>";
    } else {
        $message = "<div class='message error'>Something went wrong. Please try again.</div>";
    }
    $stmt->close();
}

// Fetch the current admin's data to display in the form
$query = mysqli_query($con, "SELECT * FROM admin WHERE ID='$admin_id'");
$admin_data = mysqli_fetch_array($query);
?>

<h1 class="page-title">My Profile</h1>

<div class="form-container">
    <div class="form-header">
        <h3 class="form-title">Update the info</h3>
    </div>

    <?php echo $message; // Display success or error message ?>

    <form method="post" class="styled-form">
        <div class="form-group">
            <label for="username">Username (used for login)</label>
            <input type="text" id="username" name="username" value="<?php echo $admin_data['UserName']; ?>" readonly>
        </div>
        <div class="form-group">
            <label for="fullname">Full Name</label>
            <input type="text" id="fullname" name="fullname" value="<?php echo $admin_data['AdminName']; ?>" required>
        </div>
        <div class="form-group">
            <label for="email">Email address</label>
            <input type="email" id="email" name="email" value="<?php echo $admin_data['Email']; ?>" required>
        </div>
        <div class="form-group">
            <label for="mobile">Mobile Number</label>
            <input type="text" id="mobile" name="mobile" value="<?php echo $admin_data['MobileNumber']; ?>" required>
        </div>
        <div class="form-group">
            <label for="regdate">Registration Date</label>
            <input type="text" id="regdate" name="regdate"
                value="<?php echo date('d-m-Y H:i:s', strtotime($admin_data['AdminRegdate'])); ?>" readonly>
        </div>
        <div class="form-footer">
            <button type="submit" name="submit" class="btn-submit-form">Update</button>
        </div>
    </form>
</div>

<?php
include_once('includes/footer.php');
?>