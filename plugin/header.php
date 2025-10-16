<nav class="navbar navbar-expand-lg navbar-dark " style="background-color: #A90000">
    <img src="../img/org_logo.png" alt="CTEAS-SSC Logo" class="rounded-circle" width="60" height="60" style="box-shadow: 0 0 10px #F4BC06;">
    <a class="navbar-brand ml-2" style="font-size: 1.5rem;">Attendance System</a>
    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarSupportedContent">
        <ul class="navbar-nav mr-auto">
            <!-- Home Dropdown -->
            <li class="nav-item dropdown active">
                <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    Scan
                </a>
                <div class="dropdown-menu" aria-labelledby="navbarDropdown" style="min-width: 150px;">
                    <a class="dropdown-item" href="../admin/attendance.php" style="display: flex; align-items: center;">
                        <img src="https://cdn-icons-png.flaticon.com/512/1341/1341632.png" alt="" width="16" style="margin-right: 8px;">
                        Attendance
                    </a>
                    <a class="dropdown-item" href="../admin/points.php" style="display: flex; align-items: center;">
                        <img src="https://cdn-icons-png.flaticon.com/512/1341/1341632.png" alt="" width="16" style="margin-right: 8px;">
                        Points
                    </a>
                </div>
            </li>
        </ul>
        <ul class="navbar-nav ml-auto">
            <!-- Administrator Dropdown -->
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" id="adminDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <img src="../img/admin_log.png" alt="Administrator" class="rounded-circle" width="40" height="40" style="box-shadow: 0 4px 8px blue;">
                </a>
                <div class="dropdown-menu dropdown-menu-right" aria-labelledby="adminDropdown" style="width: 250px; padding: 0; border: none; box-shadow: 0 2px 10px rgba(0,0,0,0.2);">
                    <div style="display: flex; flex-direction: column; align-items: center; padding: 10px; border-bottom: 1px solid #ddd;">
                        <br>
                        <img src="../img/admin_log.png" alt="Administrator" class="rounded-circle admin-logo" width="60" height="60" style="margin-bottom: 10px;">
                        <span style="font-size: 1rem;">Administrator</span>
                    </div>
                    <div style="padding: 10px;">
                        <a href="../admin/masterlist.php" style="display: flex; align-items: center; text-decoration: none; color: #333; padding: 5px;">
                            <img src="../img/list.png" alt="Masterlist" width="24" height="24" style="margin-right: 10px;">
                            Masterlist
                        </a>
                        <a href="../admin/points.php" style="display: flex; align-items: center; text-decoration: none; color: #333; padding: 5px;">
                            <img src="../img/bullet-point.png" alt="Points" width="24" height="24" style="margin-right: 10px;">
                            Points
                        </a>
                    </div>
                    <div style="display: flex; justify-content: space-between; padding: 10px; border-top: 1px solid #ddd; margin-top: 5px;">
                        <a href="../admin/settings.php" style="display: flex; align-items: center; text-decoration: none; color: gray; flex: 1; justify-content: center; padding: 5px; transition: color 0.3s, background-color 0.3s; box-shadow: 0 2px 5px rgba(0,0,0,0.1);">
                            <img src="../img/info_system.png" alt="System" width="24" height="24" style="margin-right: 10px;">
                            System
                        </a>
                        <a href="../endpoint/logout.php" style="display: flex; align-items: center; text-decoration: none; color: gray; flex: 1; justify-content: center; padding: 5px; transition: color 0.3s, background-color 0.3s; box-shadow: 0 2px 5px rgba(0,0,0,0.1);">
                            <img src="../img/logout.png" alt="Logout" width="24" height="24" style="margin-right: 10px;">
                            Logout
                        </a>
                    </div>
                </div>
            </li>
        </ul>
    </div>
</nav>

<!-- Inline CSS for Glow Effect -->
<style>
@keyframes glow {
    from {
        box-shadow: 0 0 5px #D00000;
    }
    to {
        box-shadow: 0 0 20px #D00000;
    }
}

.admin-logo {
    animation: glow 1.5s infinite alternate;
}

.footer-item:hover {
    color: white;
    background-color: rgba(255, 255, 255, 0.2); /* Slight background color on hover for better contrast */
}
</style>
