<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['login_id']) || !in_array($_SESSION['login_type'], [1, 2])) {
    header("Location: login.php");
    exit;
}
include 'db_connect.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Job Portal</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        .card {
            border: none;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        .card-header {
            background: #007bff;
            color: #fff;
            border-radius: 10px 10px 0 0;
        }
        .card-body h3 {
            color: #007bff;
        }
    </style>
</head>
<body>
<?php include 'navbar.php'; ?>
<?php include 'preloader.php'; ?>
<div class="container my-5">
    <h2 class="text-center mb-4">Admin Dashboard</h2>
    <div class="row">
        <div class="col-md-4">
            <div class="card">
                <div class="card-header">Users</div>
                <div class="card-body">
                    <?php
                    $stmt = $conn->prepare("SELECT COUNT(*) as total FROM users WHERE type IN (1,2)");
                    $stmt->execute();
                    $user_count = $stmt->get_result()->fetch_assoc()['total'];
                    ?>
                    <h3><?php echo $user_count; ?></h3>
                    <p>Total Admin/Staff Users</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card">
                <div class="card-header">Vacancies</div>
                <div class="card-body">
                    <?php
                    $stmt = $conn->prepare("SELECT COUNT(*) as total FROM vacancy WHERE status = 1");
                    $stmt->execute();
                    $vacancy_count = $stmt->get_result()->fetch_assoc()['total'];
                    ?>
                    <h3><?php echo $vacancy_count; ?></h3>
                    <p>Active Job Vacancies</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card">
                <div class="card-header">Applications</div>
                <div class="card-body">
                    <?php
                    $stmt = $conn->prepare("SELECT COUNT(*) as total FROM application");
                    $stmt->execute();
                    $application_count = $stmt->get_result()->fetch_assoc()['total'];
                    ?>
                    <h3><?php echo $application_count; ?></h3>
                    <p>Total Job Applications</p>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="https://code.jquery.com/jquery-3.5.1.min.js" integrity="sha256-9/aliU8dGd2tb6OSsuzixeV4y/faTqgFtohetphbbj0=" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>