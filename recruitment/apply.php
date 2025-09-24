<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include 'admin/db_connect.php';
if (!isset($_SESSION['login_id']) || $_SESSION['login_type'] != 3) {
    header('Location: index.php?page=login');
    exit;
}
$position_id = isset($_GET['position_id']) ? intval($_GET['position_id']) : 0;
$stmt = $conn->prepare("SELECT position FROM vacancy WHERE id = ? AND status = 1");
$stmt->bind_param("i", $position_id);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows == 0) {
    echo '<div class="alert alert-danger">Invalid or inactive vacancy.</div>';
    exit;
}
$position = $result->fetch_assoc()['position'];
$csrf_token = bin2hex(random_bytes(32));
$_SESSION['csrf_token'] = $csrf_token;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Apply for <?php echo htmlspecialchars($position); ?> - Job Portal</title>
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
        .form-group label {
            font-weight: 600;
        }
        .btn-primary {
            background: #007bff;
            border: none;
        }
        .btn-primary:hover {
            background: #0056b3;
        }
        .error {
            color: red;
            font-size: 0.9em;
        }
    </style>
</head>
<body>
<?php include 'navbar.php'; ?>
<?php include 'preloader.php'; ?>
<div class="container my-5">
    <div class="card">
        <div class="card-header">
            <h2 class="mb-0">Apply for <?php echo htmlspecialchars($position); ?></h2>
        </div>
        <div class="card-body">
            <form id="application-form" enctype="multipart/form-data">
                <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                <input type="hidden" name="position_id" value="<?php echo $position_id; ?>">
                <div class="form-group">
                    <label for="firstname">First Name</label>
                    <input type="text" class="form-control" id="firstname" name="firstname" required value="<?php echo htmlspecialchars($_SESSION['login_name'] ?? ''); ?>">
                    <span id="firstname-error" class="error"></span>
                </div>
                <div class="form-group">
                    <label for="lastname">Last Name</label>
                    <input type="text" class="form-control" id="lastname" name="lastname" required value="<?php echo htmlspecialchars($_SESSION['login_lastname'] ?? ''); ?>">
                    <span id="lastname-error" class="error"></span>
                </div>
                <div class="form-group">
                    <label for="middlename">Middle Name (Optional)</label>
                    <input type="text" class="form-control" id="middlename" name="middlename">
                </div>
                <div class="form-group">
                    <label for="address">Address</label>
                    <textarea class="form-control" id="address" name="address" required><?php echo htmlspecialchars($_SESSION['login_address'] ?? ''); ?></textarea>
                    <span id="address-error" class="error"></span>
                </div>
                <div class="form-group">
                    <label for="contact">Contact Number</label>
                    <input type="text" class="form-control" id="contact" name="contact" required value="<?php echo htmlspecialchars($_SESSION['login_contact'] ?? ''); ?>">
                    <span id="contact-error" class="error"></span>
                </div>
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" class="form-control" id="email" name="email" required value="<?php echo htmlspecialchars($_SESSION['login_email'] ?? ''); ?>">
                    <span id="email-error" class="error"></span>
                </div>
                <div class="form-group">
                    <label for="gender">Gender</label>
                    <select class="form-control" id="gender" name="gender" required>
                        <option value="Male">Male</option>
                        <option value="Female">Female</option>
                        <option value="Other">Other</option>
                    </select>
                    <span id="gender-error" class="error"></span>
                </div>
                <div class="form-group">
                    <label for="cover_letter">Cover Letter</label>
                    <textarea class="form-control" id="cover_letter" name="cover_letter" required></textarea>
                    <span id="cover_letter-error" class="error"></span>
                </div>
                <div class="form-group">
                    <label for="resume">Resume (PDF)</label>
                    <input type="file" class="form-control-file" id="resume" name="resume" accept=".pdf">
                    <span id="resume-error" class="error"></span>
                </div>
                <button type="submit" class="btn btn-primary">Submit Application</button>
            </form>
        </div>
    </div>
</div>
<?php include 'footer.php'; ?>
<script src="https://code.jquery.com/jquery-3.5.1.min.js" integrity="sha256-9/aliU8dGd2tb6OSsuzixeV4y/faTqgFtohetphbbj0=" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
<script>
$(document).ready(function(){
    $('#application-form').submit(function(e){
        e.preventDefault();
        let isValid = true;
        $('.error').text('');
        const fields = [
            { id: 'firstname', label: 'First Name', required: true, pattern: /^[a-zA-Z\s]+$/ },
            { id: 'lastname', label: 'Last Name', required: true, pattern: /^[a-zA-Z\s]+$/ },
            { id: 'email', label: 'Email', required: true, pattern: /^[^\s@]+@[^\s@]+\.[^\s@]+$/ },
            { id: 'contact', label: 'Contact Number', required: true, pattern: /^\d{10}$/ },
            { id: 'address', label: 'Address', required: true },
            { id: 'gender', label: 'Gender', required: true },
            { id: 'cover_letter', label: 'Cover Letter', required: true }
        ];
        fields.forEach(field => {
            const value = $(`#${field.id}`).val().trim();
            if (field.required && !value) {
                $(`#${field.id}-error`).text(`${field.label} is required.`);
                isValid = false;
            } else if (field.pattern && !field.pattern.test(value)) {
                $(`#${field.id}-error`).text(`Enter a valid ${field.label.toLowerCase()}.`);
                isValid = false;
            }
        });
        const resume = $('#resume')[0].files[0];
        if (resume && !/\.pdf$/.test(resume.name)) {
            $('#resume-error').text('Please upload a PDF file.');
            isValid = false;
        }
        if (!isValid) return;
        start_load();
        var formData = new FormData(this);
        $.ajax({
            url: 'admin/ajax.php?action=save_application',
            method: 'POST',
            data: formData,
            contentType: false,
            processData: false,
            timeout: 10000,
            error: function(xhr, status, error) {
                end_load();
                let message = 'An error occurred.';
                if (xhr.status === 404) message = 'Server endpoint not found.';
                else if (xhr.status === 500) message = 'Server error. Please try again later.';
                else if (status === 'timeout') message = 'Request timed out.';
                alert(message);
                console.error('Application AJAX Error:', { status, error, responseText: xhr.responseText });
            },
            success: function(resp) {
                end_load();
                try {
                    resp = JSON.parse(resp);
                    if (resp.status === 1) {
                        alert('Application submitted successfully.');
                        window.location.href = 'index.php?page=home';
                    } else {
                        alert(resp.msg || 'Failed to submit application.');
                    }
                } catch (e) {
                    alert('Server response error. Please try again.');
                    console.error('Invalid response:', resp);
                }
            }
        });
    });
});
</script>
</body>
</html>