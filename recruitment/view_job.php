<?php
include 'admin/db_connect.php';
$job_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$stmt = $conn->prepare("SELECT * FROM vacancy WHERE id = ?");
$stmt->bind_param("i", $job_id);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows == 0) {
    echo '<div class="alert alert-danger">Job not found.</div>';
    exit;
}
$job = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($job['position']); ?> - Job Portal</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        .job-details {
            background: #fff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            margin: 50px auto;
            max-width: 800px;
        }
        .job-details h2 {
            color: #007bff;
        }
    </style>
</head>
<body>
<?php include 'navbar.php'; ?>
<?php include 'preloader.php'; ?>
<div class="job-details">
    <h2><?php echo htmlspecialchars($job['position']); ?></h2>
    <p><strong>Availability:</strong> <?php echo htmlspecialchars($job['availability']); ?></p>
    <p><strong>Description:</strong></p>
    <div><?php echo html_entity_decode($job['description']); ?></div>
    <?php if (isset($_SESSION['login_id']) && $_SESSION['login_type'] == 3): ?>
        <a href="index.php?page=apply&position_id=<?php echo $job['id']; ?>" class="btn btn-primary mt-3">Apply Now</a>
    <?php else: ?>
        <a href="index.php?page=login" class="btn btn-primary mt-3">Login to Apply</a>
    <?php endif; ?>
</div>
<?php include 'footer.php'; ?>
<script src="https://code.jquery.com/jquery-3.5.1.min.js" integrity="sha256-9/aliU8dGd2tb6OSsuzixeV4y/faTqgFtohetphbbj0=" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>