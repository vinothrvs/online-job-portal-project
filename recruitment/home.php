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
            cursor: pointer;
            text-align: center;
            transition: transform 0.2s;
        }
        .job-card:hover {
            transform: scale(1.05);
            background: #f8f9fa;
        }
        .job-card h4 {
            color: #007bff;
            margin: 0;
            font-size: 1.5rem;
        }
        .modal-content {
            border-radius: 10px;
        }
        .modal-header {
            background: #007bff;
            color: #fff;
            border-radius: 10px 10px 0 0;
        }
        .modal-body p {
            margin-bottom: 15px;
        }
        .btn-primary {
            background: #007bff;
            border: none;
        }
        .btn-primary:hover {
            background: #0056b3;
        }
    </style>
</head>
<body>
<?php include 'navbar.php'; ?>
<?php include 'preloader.php'; ?>
<div class="container my-5">
    <h2 class="text-center mb-4">Available Jobs</h2>
    <div class="row" id="job-list">
        <?php
        $stmt = $conn->prepare("SELECT * FROM vacancy WHERE status = 1");
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result->num_rows == 0) {
            echo '<div class="col-12"><div class="alert alert-info">No vacancies available.</div></div>';
        } else {
            while ($row = $result->fetch_assoc()):
        ?>
        <div class="col-md-4">
            <div class="job-card" data-toggle="modal" data-target="#jobModal-<?php echo $row['id']; ?>">
                <h4><?php echo htmlspecialchars($row['position']); ?></h4>
            </div>
        </div>

        <!-- Modal for Job Details -->
        <div class="modal fade" id="jobModal-<?php echo $row['id']; ?>" tabindex="-1" role="dialog" aria-labelledby="jobModalLabel-<?php echo $row['id']; ?>" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="jobModalLabel-<?php echo $row['id']; ?>"><?php echo htmlspecialchars($row['position']); ?></h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <p><strong>Availability:</strong> <?php echo htmlspecialchars($row['availability']); ?></p>
                        <p><strong>Description:</strong> <?php echo html_entity_decode($row['description']); ?></p>
                        <?php if (isset($_SESSION['login_id'])): ?>
                            <a href="index.php?page=apply&position_id=<?php echo $row['id']; ?>" class="btn btn-primary">Apply Now</a>
                        <?php else: ?>
                            <a href="index.php?page=login" class="btn btn-primary">Login to Apply</a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
        <?php
            endwhile;
        }
        $stmt->close();
        ?>
    </div>
</div>
<?php include 'footer.php'; ?>
<script src="https://code.jquery.com/jquery-3.5.1.min.js" integrity="sha256-9/aliU8dGd2tb6OSsuzixeV4y/faTqgFtohetphbbj0=" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>