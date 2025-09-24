<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include 'admin/db_connect.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Job Portal - Home</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        .job-card {
            background: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }
        .job-card h4 {
            color: #007bff;
        }
        .job-card .btn {
            margin-top: 10px;
        }
    </style>
</head>
<body>
<?php include 'navbar.php'; ?>
<div class="container my-5">
    <h2 class="text-center mb-4">Available Jobs</h2>
    <div class="row">
        <?php
        $qry = $conn->query("SELECT * FROM vacancy WHERE status = 1");
        if ($qry === false) {
            echo '<div class="col-12"><div class="alert alert-danger">Error fetching vacancies: ' . htmlspecialchars($conn->error) . '</div></div>';
        } elseif ($qry->num_rows == 0) {
            echo '<div class="col-12"><div class="alert alert-info">No vacancies available.</div></div>';
        } else {
            while ($row = $qry->fetch_assoc()):
        ?>
        <div class="col-md-4">
            <div class="job-card">
                <h4><?php echo htmlspecialchars($row['position']); ?></h4>
                <p><strong>Availability:</strong> <?php echo htmlspecialchars($row['availability']); ?></p>
                <p><?php echo html_entity_decode($row['description']); ?></p>
                <?php if (isset($_SESSION['login_id'])): ?>
                <a href="index.php?page=apply&position_id=<?php echo $row['id']; ?>" class="btn btn-primary">Apply Now</a>
                <?php else: ?>
                <a href="index.php?page=login" class="btn btn-primary">Login to Apply</a>
                <?php endif; ?>
            </div>
        </div>
        <?php
            endwhile;
        }
        ?>
    </div>
</div>
<?php include 'footer.php'; ?>
<script src="https://code.jquery.com/jquery-3.5.1.min.js" integrity="sha256-9/aliU8dGd2tb6OSsuzixeV4y/faTqgFtohetphbbj0=" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>