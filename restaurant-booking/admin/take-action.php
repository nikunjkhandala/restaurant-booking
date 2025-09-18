<?php
session_start();
include('../includes/db.php');

if (isset($_POST['submit'])) {
    $booking_id = $_POST['booking_id'];
    $status = $_POST['status'];
    $remark = $_POST['remark'];

    // Update the booking in the database
    $query = mysqli_query($con, "UPDATE bookings SET status='$status', remark='$remark' WHERE ID='$booking_id'");

    if ($query) {
        // Redirect back to the details page to see the updated status
        header('location: view-booking-details.php?bookingid=' . $booking_id);
    } else {
        echo "<script>alert('Something went wrong. Please try again.');</script>";
        echo "<script>window.location.href='view-booking-details.php?bookingid=" . $booking_id . "'</script>";
    }
}
?>