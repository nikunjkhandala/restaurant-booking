<?php
include_once('includes/header.php');

// Logic for deleting a table
if (isset($_GET['delid'])) {
    $id_to_delete = intval($_GET['delid']);
    $delete_query = mysqli_query($con, "DELETE FROM tables WHERE ID='$id_to_delete'");
    if ($delete_query) {
        echo "<script>alert('Table deleted successfully.');</script>";
        echo "<script>window.location.href='manage-tables.php'</script>";
    }
}
?>

<h1 class="page-title">Manage Tables</h1>

<div class="table-container">
    <div class="table-header">
        <h3 class="table-title">Table Details</h3>
    </div>

    <table class="data-table">
        <thead>
            <tr>
                <th>#</th>
                <th>Table No</th>
                <th>Added By</th>
                <th>Creation Date</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php
            // Query to select all records from the tables table
            $query = mysqli_query($con, "SELECT * FROM tables");
            $count = 1;
            $num_rows = mysqli_num_rows($query);

            if ($num_rows > 0) {
                while ($row = mysqli_fetch_array($query)) {
            ?>
            <tr>
                <td><?php echo $count; ?></td>
                <td><?php echo $row['table_no']; ?></td>
                <td><?php echo $row['added_by']; ?></td>
                <td><?php echo date('d-m-Y H:i:s', strtotime($row['creation_date'])); ?></td>
                <td class="action-icons">
                    <a href="manage-tables.php?delid=<?php echo $row['ID']; ?>" title="Delete"
                        onclick="return confirm('Do you really want to delete this table?');">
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
                <td colspan="5" class="no-data">No tables found. Please add a table first.</td>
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