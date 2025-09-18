<?php
// Start output buffering to prevent "headers already sent" errors
ob_start();

// Enable error reporting for debugging
ini_set('display_errors', 1);
error_reporting(E_ALL);

session_start();
include('../includes/db.php'); // Include database connection

// Validate database connection
if (!$con) {
    die("Database connection failed: " . mysqli_connect_error());
}

// Use the correct database
mysqli_select_db($con, 'rtbs_db') OR die("Cannot select database: " . mysqli_error($con));

// Initialize error message
$error_msg = '';
if (isset($_SESSION['login_error'])) {
    $error_msg = $_SESSION['login_error'];
    unset($_SESSION['login_error']); // Clear after display
}

// Handle login form submission
if (isset($_POST['login'])) {
    $username = isset($_POST['username']) ? trim($_POST['username']) : '';
    $password = isset($_POST['password']) ? trim($_POST['password']) : '';

    // Validate input
    if (empty($username) || empty($password)) {
        $_SESSION['login_error'] = "Please enter both username and password.";
        header('Location: index.php');
        exit();
    }

    // Hash password using MD5 (⚠️ Note: MD5 is insecure — consider upgrading later)
    $password_hash = md5($password);

    // Prepare and execute query
    $stmt = $con->prepare("SELECT ID FROM admin WHERE UserName = ? AND Password = ?");
    if (!$stmt) {
        $_SESSION['login_error'] = "Query preparation failed: " . $con->error;
        header('Location: index.php');
        exit();
    }

    $stmt->bind_param("ss", $username, $password_hash);
    $stmt->execute();
    $stmt->store_result();

    // Debug: Log attempted login
    error_log("Login attempt - Username: '$username', Hash: '$password_hash', Rows: " . $stmt->num_rows);

    if ($stmt->num_rows === 1) {
        $stmt->bind_result($id);
        $stmt->fetch();
        $_SESSION['rtbsaid'] = $id;
        $stmt->close();

        // Redirect to dashboard
        header('Location: dashboard.php');
        exit();
    } else {
        $_SESSION['login_error'] = "Invalid Username or Password. Please try again.";
        $stmt->close();
        header('Location: index.php');
        exit();
    }
}

// Flush buffer and start HTML output
ob_end_flush();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Admin Login | RTBS</title>
    <link rel="stylesheet" href="assets/style.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" />
</head>

<body class="login-body">
    <div class="login-container">
        <div class="login-header">
            <h2>Admin | RTBS</h2>
            <p>Sign in to start your session</p>
        </div>

        <?php if (!empty($error_msg)): ?>
        <p class="error-message"><?= htmlspecialchars($error_msg) ?></p>
        <?php endif; ?>

        <form class="login-form" method="post" action="index.php">
            <div class="form-group">
                <input type="text" name="username" class="form-control" placeholder="Username" required />
                <span class="icon"><i class="fas fa-user"></i></span>
            </div>
            <div class="form-group">
                <input type="password" name="password" class="form-control" placeholder="Password" required />
                <span class="icon"><i class="fas fa-lock"></i></span>
            </div>
            <div class="form-row">
                <button type="submit" name="login" class="btn-login">Sign In</button>
            </div>
        </form>
        <a href="forgot-password.php" class="forgot-password">I forgot my password</a>
    </div>
</body>

</html>