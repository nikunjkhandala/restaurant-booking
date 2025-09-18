<div class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <a href="dashboard.php" class="brand-link">
            <img src="assets/admin_avatar.png" alt="Admin Icon" class="admin-icon">
            <span class="brand-text">RTBS | Admin</span>
        </a>
    </div>

    <ul class="sidebar-menu">
        <li>
            <a href="dashboard.php" class="menu-item active">
                <i class="fas fa-tachometer-alt fa-fw"></i><span>Dashboard</span>
            </a>
        </li>
        <li class="has-submenu">
            <a href="#" class="menu-item submenu-toggle">
                <i class="fas fa-users-cog fa-fw"></i><span>Sub-Admins</span><i class="fas fa-chevron-left arrow"></i>
            </a>
            <ul class="submenu">
                <li><a href="add-subadmin.php">Add</a></li>
                <li><a href="manage-subadmins.php">Manage</a></li>
            </ul>
        </li>
        <li class="has-submenu">
            <a href="#" class="menu-item submenu-toggle">
                <i class="fas fa-chair fa-fw"></i><span>Tables</span><i class="fas fa-chevron-left arrow"></i>
            </a>
            <ul class="submenu">
                <li><a href="add-table.php">Add Table</a></li>
                <li><a href="manage-tables.php">Manage Tables</a></li>
            </ul>
        </li>
        <li class="has-submenu">
            <a href="#" class="menu-item submenu-toggle">
                <i class="fas fa-book-open fa-fw"></i><span>Bookings</span><i class="fas fa-chevron-left arrow"></i>
            </a>
            <ul class="submenu">
                <li><a href="new-bookings.php">New Bookings</a></li>
                <li><a href="accepted-bookings.php">Accepted Bookings</a></li>
                <li><a href="rejected-bookings.php">Rejected Bookings</a></li>
                <li><a href="all-bookings.php">All Bookings</a></li>
            </ul>
        </li>
        <li>
            <a href="b-w-dates-report.php" class="menu-item">
                <i class="fas fa-file-alt fa-fw"></i><span>B/w Dates Report</span>
            </a>
        </li>
        <li class="has-submenu">
            <a href="#" class="menu-item submenu-toggle">
                <i class="fas fa-cog fa-fw"></i><span>Account Settings</span><i class="fas fa-chevron-left arrow"></i>
            </a>
            <ul class="submenu">
                <li><a href="change-password.php">Change Password</a></li>
                <li><a href="admin-profile.php">Admin Profile</a></li>
            </ul>
        </li>
    </ul>
</div>