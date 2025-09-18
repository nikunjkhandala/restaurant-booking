<?php
include_once('includes/header.php');

// Check if the form was submitted with a date range
if (isset($_POST['from_date']) && isset($_POST['to_date'])) {
    $from_date = $_POST['from_date'];
    $to_date = $_POST['to_date'];
?>

<h1 class="page-title">Report from <?php echo date('d-m-Y', strtotime($from_date)); ?> to
    <?php echo date('d-m-Y', strtotime($to_date)); ?></h1>

<div class="table-container">
    <div class="table-header">
        <h3 class="table-title">Report Details</h3>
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
            // Query to select bookings where the posting_date is within the specified date range
            $query = mysqli_query($con, "SELECT * FROM bookings WHERE date(posting_date) BETWEEN '$from_date' AND '$to_date'");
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
                            if ($row['status'] == '' || $row['status'] == 'New') {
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
                <td colspan="7" class="no-data">No records found for this date range.</td>
            </tr>
            <?php } ?>
        </tbody>
    </table>

    <div class="table-footer">
        <span>Total Records Found: <?php echo $num_rows; ?></span>
    </div>
</div>

<?php
} else {
    // If the page is accessed directly without submitting the form, guide the user back
    echo "<h1 class='page-title'>No Date Range Selected</h1>";
    echo "<div class='details-container'><p>Please go back to the report page and select a date range to view results.</p>";
    echo "<br><a href='b-w-dates-report.php' class='btn-view'>Go to Report Page</a></div>";
}
include_once('includes/footer.php');
?>