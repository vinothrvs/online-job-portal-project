<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$is_admin = isset($_SESSION['login_type']) && $_SESSION['login_type'] == 1;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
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
        .dropdown-menu {
            border: none;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        .dropdown-item:hover {
            background: #007bff;
            color: #fff;
        }
    </style>
</head>
<body>
<?php include '../preloader.php'; ?>
<nav class="navbar navbar-expand-lg navbar-dark">
    <a class="navbar-brand" href="index.php">Job Portal Admin</a>
    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav mr-auto">
            <li class="nav-item">
                <a class="nav-link" href="index.php">Dashboard</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="vacancy.php">Vacancies</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="applications.php">Applications</a>
            </li>
            <?php if ($is_admin): ?>
            <li class="nav-item">
                <a class="nav-link" href="users.php">Users</a>
            </li>
            <?php endif; ?>
        </ul>
        <ul class="navbar-nav">
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <?php echo isset($_SESSION['login_name']) ? htmlspecialchars($_SESSION['login_name']) : 'User'; ?>
                </a>
                <div class="dropdown-menu dropdown-menu-right" aria-labelledby="userDropdown">
                    <a class="dropdown-item" href="javascript:void(0)" id="logout">Logout</a>
                </div>
            </li>
        </ul>
    </div>
</nav>
<script src="https://code.jquery.com/jquery-3.5.1.min.js" integrity="sha256-9/aliU8dGd2tb6OSsuzixeV4y/faTqgFtohetphbbj0=" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
<script>
$(document).ready(function(){
    $('.dropdown-toggle').dropdown();
    $('#logout').click(function(e){
        e.preventDefault();
        start_load();
        $.ajax({
            url: 'ajax.php?action=logout',
            method: 'POST',
            success: function(resp) {
                end_load();
                try {
                    resp = JSON.parse(resp);
                    if (resp.status === 1) {
                        window.location.href = 'login.php';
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
</body>
</html>