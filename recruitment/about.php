<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include 'admin/db_connect.php';
if (empty($_SESSION['setting_about_content'])) {
    $stmt = $conn->prepare("SELECT about_content FROM system_settings LIMIT 1");
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        $_SESSION['setting_about_content'] = $result->fetch_assoc()['about_content'];
    }
}
$default_about = "Welcome to Job Portal, your trusted platform for connecting talent with opportunity. We are dedicated to simplifying the job search and recruitment process by offering a seamless online experience for job seekers and employers alike. Our mission is to empower individuals to find meaningful careers and enable businesses to build exceptional teams. With a user-friendly interface, advanced job matching, and a commitment to excellence, Job Portal bridges the gap between aspiration and achievement. Join us today and take the next step toward your professional success!";
$about_content = isset($_SESSION['setting_about_content']) && !empty($_SESSION['setting_about_content']) ? html_entity_decode($_SESSION['setting_about_content']) : $default_about;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - Job Portal</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        body {
            background: #f4f7fc;
        }
        .about-card {
            background: #fff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }
        .about-card h2 {
            color: #007bff;
            margin-bottom: 20px;
        }
        .about-card p {
            font-size: 1.1rem;
            line-height: 1.6;
            color: #333;
        }
    </style>
</head>
<body>
<?php include 'navbar.php'; ?>
<?php include 'preloader.php'; ?>
<div class="container my-5">
    <div class="about-card">
        <h2 class="text-center">About Us</h2>
        <p><?php echo $about_content; ?></p>
    </div>
</div>
<?php include 'footer.php'; ?>
<script src="https://code.jquery.com/jquery-3.5.1.min.js" integrity="sha256-9/aliU8dGd2tb6OSsuzixeV4y/faTqgFtohetphbbj0=" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>