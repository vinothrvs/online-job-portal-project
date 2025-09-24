<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<nav class="navbar navbar-expand-lg navbar-dark">
    <a class="navbar-brand" href="index.php?page=home">Job Portal</a>
    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav mr-auto">
            <li class="nav-item">
                <a class="nav-link" href="index.php?page=home">Home</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="index.php?page=about">About</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="index.php?page=contact">Contact</a>
            </li>
        </ul>
        <ul class="navbar-nav">
            <?php if (!isset($_SESSION['login_id'])): ?>
            <li class="nav-item">
                <a class="nav-link" href="index.php?page=login">Login</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="index.php?page=register">Register</a>
            </li>
            <?php else: ?>
            <li class="nav-item">
                <a class="nav-link" href="javascript:void(0)" id="logout">Logout</a>
            </li>
            <?php endif; ?>
        </ul>
    </div>
</nav>
<style>
    .navbar {
        background: #007bff;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }
    .navbar-brand, .nav-link {
        color: #fff !important;
    }
    .nav-link:hover {
        background: rgba(255,255,255,0.1);
        border-radius: 4px;
    }
</style>
<?php include 'preloader.php'; ?>
<script src="https://code.jquery.com/jquery-3.5.1.min.js" integrity="sha256-9/aliU8dGd2tb6OSsuzixeV4y/faTqgFtohetphbbj0=" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
<script>
$(document).ready(function(){
    $('#logout').click(function(e){
        e.preventDefault();
        start_load();
        $.ajax({
            url: 'admin/ajax.php?action=logout2',
            method: 'POST',
            success: function(resp) {
                end_load();
                try {
                    resp = JSON.parse(resp);
                    if (resp.status === 1) {
                        window.location.href = 'index.php?page=login';
                    } else {
                        alert(resp.msg || 'Failed to logout.');
                    }
                } catch (e) {
                    alert('Server response error. Please try again.');
                    console.error('Invalid response:', resp);
                }
            },
            error: function(xhr, status, error) {
                end_load();
                alert('Error logging out: ' + error);
            }
        });
    });
});
</script>