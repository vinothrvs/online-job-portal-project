<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include 'db_connect.php';
include 'navbar.php';

if (!isset($_GET['id']) || empty($_GET['id'])) {
    echo "<div class='alert alert-danger m-4'>Invalid application ID.</div>";
    exit;
}

$id = intval($_GET['id']);
$qry = $conn->query("SELECT a.*, v.position FROM application a LEFT JOIN vacancy v ON a.position_id = v.id WHERE a.id = $id");

if ($qry->num_rows === 0) {
    echo "<div class='alert alert-warning m-4'>Application not found.</div>";
    exit;
}

$row = $qry->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Application Details</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        .card {
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        .card-header {
            background-color: #007bff;
            color: #fff;
            border-radius: 10px 10px 0 0;
        }
        .label {
            font-weight: bold;
        }
        .btn-back {
            margin-top: 20px;
        }
    </style>
</head>
<body>
<div class="container my-5">
    <div class="card">
        <div class="card-header">
            <h4 class="mb-0">Application Details</h4>
        </div>
        <div class="card-body">
            <p><span class="label">Applied for:</span> <?php echo htmlspecialchars($row['position']); ?></p>
            <p><span class="label">Name:</span> <?php echo htmlspecialchars($row['lastname'] . ', ' . $row['firstname']); ?></p>
            <p><span class="label">Gender:</span> <?php echo htmlspecialchars($row['gender']); ?></p>
            <p><span class="label">Address:</span> <?php echo htmlspecialchars($row['address']); ?></p>
            <p><span class="label">Email:</span> <?php echo htmlspecialchars($row['email']); ?></p>

            <hr>
            <h5>Cover Letter:</h5>
            <p><?php echo nl2br(htmlspecialchars($row['cover_letter'])); ?></p>

            <h5>Resume:</h5>
            <?php if (!empty($row['resume_path']) && file_exists($row['resume_path'])): ?>
                <a href="<?php echo htmlspecialchars($row['resume_path']); ?>" target="_blank">Download Resume</a>
            <?php else: ?>
                <p>No resume uploaded.</p>
            <?php endif; ?>

            <a href="manage_application.php" class="btn btn-secondary btn-back">← Back to Applications</a>
        </div>
    </div>
</div>
</body>
</html>
