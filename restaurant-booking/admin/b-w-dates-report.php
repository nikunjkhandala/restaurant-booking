<?php
include_once('includes/header.php');
?>

<h1 class="page-title">B/w Dates Report</h1>

<div class="form-container">
    <div class="form-header">
        <h3 class="form-title">B/w Dates Booking Report</h3>
    </div>

    <form method="post" action="b-w-dates-report-details.php" class="styled-form">
        <div class="form-group">
            <label for="from_date">From Date</label>
            <input type="date" id="from_date" name="from_date" class="form-control" required>
        </div>
        <div class="form-group">
            <label for="to_date">To Date</label>
            <input type="date" id="to_date" name="to_date" class="form-control" required>
        </div>
        <div class="form-footer">
            <button type="submit" name="submit" class="btn-submit-form">Submit</button>
        </div>
    </form>
</div>

<?php
include_once('includes/footer.php');
?>