<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (isset($_SESSION['login_id']) && in_array($_SESSION['login_type'], [1, 2])) {
    header("Location: index.php");
    exit;
}
include 'db_connect.php';
$csrf_token = bin2hex(random_bytes(32));
$_SESSION['csrf_token'] = $csrf_token;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - Job Portal</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        body {
            background: #f4f7fc;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .login-container {
            max-width: 400px;
            width: 100%;
        }
        .card {
            border: none;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        .card-header {
            background: #007bff;
            color: #fff;
            border-radius: 10px 10px 0 0;
            text-align: center;
        }
        .btn-primary {
            background: #007bff;
            border: none;
            border-radius: 5px;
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
<?php include '../preloader.php'; ?>
<div class="login-container">
    <div class="card">
        <div class="card-header">
            <h4 class="mb-0">Admin Login</h4>
        </div>
        <div class="card-body">
            <form id="login_form">
                <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" class="form-control" name="username" id="username" required>
                    <span id="username-error" class="error"></span>
                </div>
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" class="form-control" name="password" id="password" required>
                    <span id="password-error" class="error"></span>
                </div>
                <button type="submit" class="btn btn-primary btn-block">Login</button>
            </form>
        </div>
    </div>
</div>
<script src="https://code.jquery.com/jquery-3.5.1.min.js" integrity="sha256-9/aliU8dGd2tb6OSsuzixeV4y/faTqgFtohetphbbj0=" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
<script>
$(document).ready(function(){
    $('#login_form').submit(function(e){
        e.preventDefault();
        let isValid = true;
        const username = $('#username').val().trim();
        const password = $('#password').val();
        $('.error').text('');
        if (!username) {
            $('#username-error').text('Username is required.');
            isValid = false;
        }
        if (!password || password.length < 6) {
            $('#password-error').text('Password must be at least 6 characters.');
            isValid = false;
        }
        if (!isValid) return;
        start_load();
        $.ajax({
            url: 'ajax.php?action=login',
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
                        window.location.href = 'index.php';
                    } else {
                        alert(resp.msg || 'Invalid username or password.');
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