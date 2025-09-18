<?php
include_once('includes/header.php'); // Includes session start, DB connection, and opens HTML structure
?>

<h1 class="page-title">Dashboard</h1>

<div class="dashboard-cards">

    <div class="card teal">
        <?php
        // Placeholder: Assuming 1 for now as sub-admin management isn't fully built
        $sub_admins_count = 1;
        ?>
        <h3><?php echo $sub_admins_count; ?></h3>
        <p>Sub Admins</p>
        <a href="manage-subadmins.php" class="more-info">More info <i class="fas fa-arrow-circle-right"></i></a>
        <div class="card-icon"><i class="fas fa-users-cog"></i></div>
    </div>

    <div class="card blue">
        <?php
        $query_all = mysqli_query($con, "Select ID from bookings");
        $totalbookings = mysqli_num_rows($query_all);
        ?>
        <h3><?php echo $totalbookings; ?></h3>
        <p>All Bookings</p>
        <a href="all-bookings.php" class="more-info">More info <i class="fas fa-arrow-circle-right"></i></a>
        <div class="card-icon"><i class="fas fa-book-open"></i></div>
    </div>

    <div class="card yellow">
        <?php
        $query_new = mysqli_query($con, "Select ID from bookings where status='New' OR status IS NULL OR status=''");
        $newbookings = mysqli_num_rows($query_new);
        ?>
        <h3><?php echo $newbookings; ?></h3>
        <p>New Bookings</p>
        <a href="new-bookings.php" class="more-info">More info <i class="fas fa-plus"></i></a>
        <div class="card-icon"><i class="fas fa-calendar-plus"></i></div>
    </div>

    <div class="card green">
        <?php
        $query_accepted = mysqli_query($con, "Select ID from bookings where status='Accepted'");
        $accepted_bookings = mysqli_num_rows($query_accepted);
        ?>
        <h3><?php echo $accepted_bookings; ?></h3>
        <p>Accepted Bookings</p>
        <a href="accepted-bookings.php" class="more-info">More info <i class="fas fa-arrow-circle-right"></i></a>
        <div class="card-icon"><i class="fas fa-user-check"></i></div>
    </div>

    <div class="card red">
        <?php
        $query_rejected = mysqli_query($con, "Select ID from bookings where status='Rejected'");
        $rejected_bookings = mysqli_num_rows($query_rejected);
        ?>
        <h3><?php echo $rejected_bookings; ?></h3>
        <p>Rejected Bookings</p>
        <a href="rejected-bookings.php" class="more-info">More info <i class="fas fa-arrow-circle-right"></i></a>
        <div class="card-icon"><i class="fas fa-user-times"></i></div>
    </div>

</div>

<?php
include_once('includes/footer.php'); // Closes HTML structure and includes JS
?>