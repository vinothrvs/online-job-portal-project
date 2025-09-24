<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<nav class="navbar navbar-light fixed-top bg-primary" style="padding: 0;">
    <div class="container-fluid d-flex justify-content-between align-items-center py-2">
        <div class="flex-grow-1 text-center">
            <large><b>Online Job Portal</b></large>
        </div>
        <?php if (isset($_SESSION['login_name'])): ?>
        <div class="text-white">
            <a href="ajax.php?action=logout" class="text-white"><?php echo htmlspecialchars($_SESSION['login_name']); ?> <i class="fa fa-power-off"></i></a>
        </div>
        <?php endif; ?>
    </div>
</nav>
<style>
    .navbar {
        background: #007bff;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }
    .navbar b {
        color: #fff;
        font-size: 1.2rem;
    }
    .navbar a {
        color: #fff;
        text-decoration: none;
    }
    .navbar a:hover {
        color: #e0e0e0;
    }
</style>
<?php include '../preloader.php'; ?>