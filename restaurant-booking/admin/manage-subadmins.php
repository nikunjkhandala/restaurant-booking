<?php
include_once('includes/header.php');

// Logic for deleting a sub-admin
if (isset($_GET['delid'])) {
    $id_to_delete = intval($_GET['delid']);
    $delete_query = mysqli_query($con, "DELETE FROM subadmin WHERE ID='$id_to_delete'");
    if ($delete_query) {
        echo "<script>alert('Sub-admin deleted successfully.');</script>";
        echo "<script>window.location.href='manage-subadmins.php'</script>";
    }
}
?>

<h1 class="page-title">Manage Sub Admins</h1>

<div class="table-container">
    <div class="table-header">
        <h3 class="table-title">Sub Admin Details</h3>
    </div>

    <table class="data-table">
        <thead>
            <tr>
                <th>#</th>
                <th>Username</th>
                <th>Full Name</th>
                <th>Email ID</th>
                <th>Mobile Number</th>
                <th>Reg. Date</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php
            // Query to select all records from the subadmin table
            $query = mysqli_query($con, "SELECT * FROM subadmin");
            $count = 1;
            $num_rows = mysqli_num_rows($query);

            if ($num_rows > 0) {
                while ($row = mysqli_fetch_array($query)) {
            ?>
            <tr>
                <td><?php echo $count; ?></td>
                <td><?php echo $row['UserName']; ?></td>
                <td><?php echo $row['AdminName']; ?></td>
                <td><?php echo $row['Email']; ?></td>
                <td><?php echo $row['MobileNumber']; ?></td>
                <td><?php echo date('d-m-Y H:i', strtotime($row['CreationDate'])); ?></td>
                <td class="action-icons">
                    <a href="edit-subadmin.php?editid=<?php echo $row['ID']; ?>" title="Edit">
                        <i class="fas fa-edit"></i>
                    </a>
                    <a href="manage-subadmins.php?delid=<?php echo $row['ID']; ?>" title="Delete"
                        onclick="return confirm('Do you really want to delete this sub-admin?');">
                        <i class="fas fa-trash-alt"></i>
                    </a>
                </td>
            </tr>
            <?php
                    $count++;
                }
            } else {
            ?>
            <tr>
                <td colspan="7" class="no-data">No sub-admins found.</td>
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
include_once('includes/footer.php');
?>