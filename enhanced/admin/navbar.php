<?php
// admin/navbar.php
?>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
        <a class="navbar-brand" href="dashboard.php">
            <img src="../images/school-logo.png" alt="Logo" height="30" class="d-inline-block align-text-top">
            Padapada NHS Admin
        </a>
        <div class="navbar-nav ms-auto">
            <span class="navbar-text me-3">
                Welcome, <?php echo $_SESSION['admin_username']; ?>
            </span>
            <a href="dashboard.php" class="nav-link">Dashboard</a>
            <a href="logout.php" class="btn btn-outline-light btn-sm">Logout</a>
        </div>
    </div>
</nav>