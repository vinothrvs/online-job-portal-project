<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include 'admin/db_connect.php';
$csrf_token = bin2hex(random_bytes(32));
$_SESSION['csrf_token'] = $csrf_token;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jobseeker Login</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        .login-container {
            background: #fff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            max-width: 400px;
            margin: 50px auto;
        }
        .form-group label {
            font-weight: bold;
        }
        .required-star {
            color: red;
            font-size: 1.2em;
        }
        .error {
            color: red;
            font-size: 0.9em;
        }
    </style>
</head>
<body>
<header class="masthead">
    <div class="container-fluid h-100">
        <div class="row h-100 align-items-center justify-content-center text-center">
            <div class="col-lg-8 align-self-end mb-4 page-title">
                <h3 class="text-white">Jobseeker Login</h3>
                <hr class="divider my-4" />
            </div>
        </div>
    </div>
</header>
<?php include 'preloader.php'; ?>
<div class="login-container">
    <form id="login-form">
        <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
        <div class="form-group">
            <label for="email">Email <span class="required-star">*</span></label>
            <input type="email" class="form-control" id="email" name="email" required>
            <span id="email-error" class="error"></span>
        </div>
        <div class="form-group">
            <label for="password">Password <span class="required-star">*</span></label>
            <input type="password" class="form-control" id="password" name="password" required>
            <span id="password-error" class="error"></span>
        </div>
        <button type="submit" class="btn btn-primary btn-block">Login</button>
    </form>
</div>
<script src="https://code.jquery.com/jquery-3.5.1.min.js" integrity="sha256-9/aliU8dGd2tb6OSsuzixeV4y/faTqgFtohetphbbj0=" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
<script>
$(document).ready(function(){ 
    $('#login-form').submit(function(e){
        e.preventDefault();
        let isValid = true;
        const email = $('#email').val().trim();
        const password = $('#password').val();
        $('.error').text('');
        if (!email || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
            $('#email-error').text('Enter a valid email address.');
            isValid = false;
        }
        if (!password || password.length < 6) {
            $('#password-error').text('Password must be at least 6 characters.');
            isValid = false;
        }
        if (!isValid) return;
        start_load();
        $.ajax({
            url: 'admin/ajax.php?action=login2',
            method: 'POST',
            data: $(this).serialize(),
            timeout: 10000,
            error: function(xhr, status, error) {
                end_load();
                let message = 'An error occurred.';
                if (xhr.status === 404) message = 'Server endpoint not found.';
                else if (xhr.status === 500) message = 'Server error. Please try again later.';
                else if (status === 'timeout') message = 'Request timed out.';
                alert(message);
                console.error('Login AJAX Error:', { status, error, responseText: xhr.responseText });
            },
            success: function(resp) {
                end_load();
                try {
                    resp = JSON.parse(resp);
                    if (resp.status === 1) {
                        alert('Login successful! Redirecting...');
                        window.location.href = 'index.php?page=home';
                    } else {
                        alert(resp.msg || 'Invalid email or password.');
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