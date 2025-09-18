<?php
session_start();
include('includes/db.php');

$message = '';

if (isset($_POST['submit'])) {
    $email = $_POST['email'];
    $mobile = $_POST['mobile'];

    $query = mysqli_query($con, "SELECT ID FROM admin WHERE Email='$email' and MobileNumber='$mobile'");
    $ret = mysqli_fetch_array($query);

    if ($ret) {
        // For now, we will just show a success message.
        // A full implementation would send a password reset email here.
        $_SESSION['user_id_for_reset'] = $ret['ID']; // Store user ID for the next step
        $message = "User found. You can now proceed to reset your password.";
        // In a real application, you would redirect to a page like: reset-password.php?token=...
    } else {
        $message = "Invalid details. Please try again.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password - Admin Panel</title>
    <link rel="stylesheet" href="assets/style.css">
</head>

<body class="login-body">

    <div class="login-container">
        <div class="login-header">
            <h2>Reset Password</h2>
            <p>Enter your email and mobile number to reset.</p>
        </div>

        <?php if (!empty($message)): ?>
        <p class="error-message" style="background-color: #d4edda; color: #155724; border-color: #c3e6cb;">
            <?php echo $message; ?></p>
        <?php endif; ?>

        <form class="login-form" method="post">
            <div class="form-group">
                <input type="email" name="email" class="form-control" placeholder="Email" required>
            </div>
            <div class="form-group">
                <input type="text" name="mobile" class="form-control" placeholder="Mobile Number" required>
            </div>
            <button type="submit" name="submit" class="btn-login">Request Reset</button>
        </form>
        <a href="index.php" class="forgot-password">Back to Login</a>
    </div>

</body>

</html>