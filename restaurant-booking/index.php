<!DOCTYPE html>
<html>

<head>
    <title>Table Booking Form</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <div class="booking-container">
        <div class="booking-form">
            <h2>TABLE BOOKING FORM</h2>
            <form action="index.php" method="post" id="bookingForm">
                <input type="text" name="name" placeholder="Name" required>
                <input type="email" name="email" placeholder="Email" required>
                <input type="text" name="phone" placeholder="Phone Number" required>
                <input type="date" name="booking_date" min="<?php echo date('Y-m-d'); ?>" required>
                <input type="time" name="booking_time" required>
                <select name="adults" required>
                    <option value="">Number of Adults</option>
                    <option value="1">1</option>
                    <option value="2">2</option>
                    <option value="3">3</option>
                    <option value="4">4+</option>
                </select>
                <select name="children">
                    <option value="0">Number of Children</option>
                    <option value="1">1</option>
                    <option value="2">2</option>
                    <option value="3">3+</option>
                </select>
                <button type="submit" name="submit">RESERVE A TABLE</button>
            </form>
            <a href="check-status.php">Check Booking Status</a>
            <a href="admin/">Admin Panel Login here</a>
        </div>
    </div>
    <script src="js/script.js"></script>
</body>

</html>

<?php
include('includes/db.php');

if (isset($_POST['submit'])) {
    $booking_no = mt_rand(100000000, 999999999);
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $booking_date = $_POST['booking_date'];
    $booking_time = $_POST['booking_time'];
    $adults = $_POST['adults'];
    $children = $_POST['children'];
    $status = 'New'; // Default status for new bookings

    // Prepared statement to avoid SQL injection
    $stmt = $con->prepare("INSERT INTO bookings (booking_no, name, email, phone, booking_date, booking_time, no_of_adults, no_of_children, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("issssssss", $booking_no, $name, $email, $phone, $booking_date, $booking_time, $adults, $children, $status);

    if ($stmt->execute()) {
        echo "<script>alert('Your booking has been sent successfully. Your Booking Number is " . $booking_no . "');</script>";
        echo "<script>window.location.href='index.php'</script>";
    } else {
        echo "<script>alert('Something Went Wrong. Please try again.');</script>";
    }

    $stmt->close();
}
?>