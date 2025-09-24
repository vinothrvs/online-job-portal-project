<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include 'admin/db_connect.php';
if (empty($_SESSION['setting_email']) || empty($_SESSION['setting_contact'])) {
    $stmt = $conn->prepare("SELECT email, contact FROM system_settings LIMIT 1");
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        $settings = $result->fetch_assoc();
        $_SESSION['setting_email'] = $settings['email'];
        $_SESSION['setting_contact'] = $settings['contact'];
    }
}
$email = $_SESSION['setting_email'] ?? 'info@jobportal.com';
$contact = $_SESSION['setting_contact'] ?? '+1234567890';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - Job Portal</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        .contact-card {
            background: #fff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            margin: 50px auto;
            max-width: 500px;
        }
        .contact-card h2 {
            color: #007bff;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
<?php include 'navbar.php'; ?>
<?php include 'preloader.php'; ?>
<div class="container my-5">
    <div class="contact-card">
        <h2 class="text-center">Contact Us</h2>
        <p><strong>Email:</strong> <?php echo htmlspecialchars($email); ?></p>
        <p><strong>Contact Number:</strong> <?php echo htmlspecialchars($contact); ?></p>
    </div>
</div>
<?php include 'footer.php'; ?>
<script src="https://code.jquery.com/jquery-3.5.1.min.js" integrity="sha256-9/aliU8dGd2tb6OSsuzixeV4y/faTqgFtohetphbbj0=" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>