<?php
include('includes/db.php');
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Results - RTBS</title>
    <link rel="stylesheet" href="admin/assets/style.css">
</head>

<body>
    <div class="search-results-wrapper">
        <?php
        if (isset($_POST['search'])) {
            $sdata = $_POST['searchdata'];
        ?>
        <h2 class="results-header">Search Results against '<?php echo $sdata; ?>'</h2>
        <div class="results-container">
            <table class="results-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Booking No</th>
                        <th>Name</th>
                        <th>Booking Date/Time</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        $query = mysqli_query($con, "select * from bookings where booking_no like '%$sdata%' || phone like '%$sdata%'");
                        $num = mysqli_num_rows($query);
                        if ($num > 0) {
                            $cnt = 1;
                            while ($row = mysqli_fetch_array($query)) {
                        ?>
                    <tr>
                        <td><?php echo $cnt; ?></td>
                        <td><?php echo $row['booking_no']; ?></td>
                        <td><?php echo $row['name']; ?></td>
                        <td><?php echo $row['booking_date'] . ' / ' . $row['booking_time']; ?></td>
                        <td>
                            <?php
                                        if ($row['status'] == 'New' || $row['status'] == '') {
                                            echo "Pending";
                                        } else {
                                            echo $row['status'];
                                        }
                                        ?>
                        </td>
                    </tr>
                    <?php
                                $cnt = $cnt + 1;
                            }
                        } else {
                        ?>
                    <tr>
                        <td colspan="5" style="text-align:center; color:red;">No record found against this search</td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
        <?php } ?>
    </div>
</body>

</html>