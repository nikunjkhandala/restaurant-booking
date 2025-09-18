<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Check Booking Status - RTBS</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <div class="status-background">
        <div class="status-container">
            <h2>RTBS | CHECK STATUS</h2>
            <form action="search-result.php" method="post" class="status-form">
                <input type="text" name="searchdata" placeholder="Search by booking no or contact no" required>
                <button type="submit" name="search">SEARCH</button>
            </form>
            <div class="status-links">
                <a href="index.php">Book a Table</a>
                <a href="admin/">Admin Panel Login</a>
            </div>
        </div>
    </div>
</body>

</html>