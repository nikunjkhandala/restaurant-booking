<?php
// Includes the header, session checks, and database connection
include_once('includes/header.php');
?>

<h1 class="page-title">New Bookings</h1>

<div class="table-container">
    <div class="table-header">
        <h3 class="table-title">Bookings Details</h3>
        <div class="table-actions">
            <button class="action-btn">Copy</button>
            <button class="action-btn">CSV</button>
            <button class="action-btn">Excel</button>
            <button class="action-btn">PDF</button>
            <button class="action-btn">Print</button>
        </div>
    </div>

    <table class="data-table">
        <thead>
            <tr>
                <th>#</th>
                <th>Booking No</th>
                <th>Name</th>
                <th>Mobile No</th>
                <th>Booking Date</th>
                <th>Booking Time</th>
                <th>Posting Date</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php
            // Query to select all bookings that are new or have no status set
            $query = mysqli_query($con, "select * from bookings where status='New' or status is NULL or status='' order by posting_date desc");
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
                <td><?php echo date('d-m-Y', strtotime($row['booking_date'])); ?></td>
                <td><?php echo date('h:i A', strtotime($row['booking_time'])); ?></td>
                <td><?php echo date('d-m-Y h:i A', strtotime($row['posting_date'])); ?></td>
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
                <td colspan="8" class="no-data">No new bookings found.</td>
            </tr>
            <?php } ?>
        </tbody>
    </table>

    <div class="table-footer">
        <span>Showing <?php echo $num_rows > 0 ? '1' : '0'; ?> to <?php echo $num_rows; ?> of <?php echo $num_rows; ?>
            entries</span>
        <div class="pagination">
            <button disabled>Previous</button>
            <button class="active">1</button>
            <button>Next</button>
        </div>
    </div>
</div>

<?php
// Includes the footer and closes the HTML structure
include_once('includes/footer.php');
?>