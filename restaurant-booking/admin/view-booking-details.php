<?php
// Includes the header, session checks, and database connection
include_once('includes/header.php');

// Get the booking ID from the URL
$booking_id = isset($_GET['bookingid']) ? intval($_GET['bookingid']) : 0;

// Fetch booking details from the database
$query = mysqli_query($con, "SELECT * FROM bookings WHERE ID = '$booking_id'");
$booking_details = mysqli_fetch_array($query);

// If no booking is found with that ID, redirect or show an error
if (!$booking_details) {
    echo "<p>Booking not found!</p>";
    // Optional: Redirect back to the bookings list
    // echo "<script>window.location.href='all-bookings.php'</script>";
} else {
?>

<h1 class="page-title">Booking Details</h1>

<div class="details-container">
    <div class="details-header">
        <h3 class="details-title">Booking Details</h3>
    </div>

    <table class="details-table">
        <tr>
            <th>Booking Number</th>
            <td><?php echo $booking_details['booking_no']; ?></td>
            <th>Email Id</th>
            <td><?php echo $booking_details['email']; ?></td>
        </tr>
        <tr>
            <th>Name</th>
            <td><?php echo $booking_details['name']; ?></td>
            <th>Mobile No</th>
            <td><?php echo $booking_details['phone']; ?></td>
        </tr>
        <tr>
            <th>No of Adults</th>
            <td><?php echo $booking_details['no_of_adults']; ?></td>
            <th>No of Children</th>
            <td><?php echo $booking_details['no_of_children']; ?></td>
        </tr>
        <tr>
            <th>Booking Date / Time</th>
            <td colspan="3">
                <?php echo date('d-m-Y', strtotime($booking_details['booking_date'])) . ' / ' . date('h:i A', strtotime($booking_details['booking_time'])); ?>
            </td>
        </tr>
        <tr>
            <th>Posting Date</th>
            <td colspan="3"><?php echo date('d-m-Y h:i A', strtotime($booking_details['posting_date'])); ?></td>
        </tr>

        <?php // Show status and remark only if the booking has been actioned
        if ($booking_details['status'] != 'New' && $booking_details['status'] != '') { ?>
        <tr>
            <th>Booking Status</th>
            <td><?php echo $booking_details['status']; ?></td>
            <th>Updation Date</th>
            <td><?php echo date('d-m-Y h:i A', strtotime($booking_details['updation_date'])); ?></td>
        </tr>
        <tr>
            <th>Remark</th>
            <td colspan="3"><?php echo $booking_details['remark']; ?></td>
        </tr>
        <?php } ?>
    </table>

    <?php // Only show "Take Action" button if the booking is new
    if ($booking_details['status'] == 'New' || $booking_details['status'] == '') {
    ?>
    <div class="action-footer">
        <button class="btn-action" onclick="showActionModal()">Take Action</button>
    </div>
    <?php } ?>
</div>

<div id="actionModal" class="modal">
    <div class="modal-content">
        <span class="close-btn" onclick="closeActionModal()">&times;</span>
        <h2>Take Action on Booking</h2>
        <form method="post" action="take-action.php">
            <input type="hidden" name="booking_id" value="<?php echo $booking_id; ?>">
            <div class="form-group">
                <label for="status">Status</label>
                <select name="status" id="status" required>
                    <option value="">Choose Status</option>
                    <option value="Accepted">Accepted</option>
                    <option value="Rejected">Rejected</option>
                </select>
            </div>
            <div class="form-group">
                <label for="remark">Remark</label>
                <textarea name="remark" id="remark" rows="4" placeholder="Add a remark..."></textarea>
            </div>
            <button type="submit" name="submit" class="btn-submit">Submit</button>
        </form>
    </div>
</div>

<?php
} // End of the 'else' block for when a booking is found
include_once('includes/footer.php');
?>