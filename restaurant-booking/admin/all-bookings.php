<?php
// Includes the header, session checks, and database connection
include_once('includes/header.php');
?>

<h1 class="page-title">All Bookings</h1>

<div class="table-container">
    <div class="table-header">
        <h3 class="table-title">All Bookings Details</h3>
    </div>

    <table class="data-table">
        <thead>
            <tr>
                <th>#</th>
                <th>Booking No</th>
                <th>Name</th>
                <th>Mobile No</th>
                <th>Booking Date/Time</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php
            // Query to select all bookings, ordered from newest to oldest
            $query = mysqli_query($con, "SELECT * FROM bookings ORDER BY posting_date DESC");
            $count = 1;
            $num_rows = mysqli_num_rows($query);

            if ($num_rows > 0) {
                while ($row = mysqli_fetch_array($query)) {
            ?>
            <tr>
                <td><?php echo $count; ?></td>
                <td><?php echo $row['booking_no']; ?></td>
                <td><?php echo $row['name']; ?></td>
                <td><?php echo $row['phone']; ?></td>
                <td><?php echo date('d-m-Y', strtotime($row['booking_date'])) . ' / ' . date('h:i A', strtotime($row['booking_time'])); ?>
                </td>
                <td>
                    <?php
                            // Display the status, or "Pending" if it's new/empty
                            if ($row['status'] == 'New' || $row['status'] == '') {
                                echo "Pending";
                            } else {
                                echo $row['status'];
                            }
                            ?>
                </td>
                <td>
                    <a href="view-booking-details.php?bookingid=<?php echo $row['ID']; ?>" class="btn-view">View
                        Details</a>
                </td>
            </tr>
            <?php
                    $count++;
                }
            } else {
            ?>
            <tr>
                <td colspan="7" class="no-data">No bookings found in the system.</td>
            </tr>
            <?php } ?>
        </tbody>
    </table>

    <div class="table-footer">
        <span>Showing <?php echo $num_rows > 0 ? '1' : '0'; ?> to <?php echo $num_rows; ?> of <?php echo $num_rows; ?>
            entries</span>
    </div>
</div>

<?php
// Includes the footer and closes the HTML structure
include_once('includes/footer.php');
?>