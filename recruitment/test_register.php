<?php
include 'admin/db_connect.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $conn->real_escape_string($_POST['name']);
    $lastname = $conn->real_escape_string($_POST['lastname']);
    $email = $conn->real_escape_string($_POST['email']);
    $password = md5($conn->real_escape_string($_POST['password']));
    $contact = $conn->real_escape_string($_POST['contact']);

    $chk = $conn->query("SELECT * FROM jobseeker WHERE email = '$email'")->num_rows;
    if ($chk > 0) {
        echo '2'; 
        exit;
    }
    $save = $conn->query("INSERT INTO jobseeker (name, lastname, email, password, contact) VALUES ('$name', '$lastname', '$email', '$password', '$contact')");
    echo $save ? '1' : '0'; 
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test Register</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        .register-container { max-width: 500px; margin: 50px auto; padding: 30px; background: #fff; border-radius: 10px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        .error { color: red; font-size: 0.9em; }
    </style>
</head>
<body>
<div class="register-container">
    <form id="test-register-form">
        <div class="form-group">
            <label>First Name *</label>
            <input type="text" class="form-control" id="name" name="name" required>
            <div class="error" id="name-error"></div>
        </div>
        <div class="form-group">
            <label>Last Name *</label>
            <input type="text" class="form-control" id="lastname" name="lastname" required>
            <div class="error" id="lastname-error"></div>
        </div>
        <div class="form-group">
            <label>Email ID *</label>
            <input type="email" class="form-control" id="email" name="email" required>
            <div class="error" id="email-error"></div>
        </div>
        <div class="form-group">
            <label>Password *</label>
            <input type="password" class="form-control" id="password" name="password" required>
            <div class="error" id="password-error"></div>
        </div>
        <div class="form-group">
            <label>Contact Number *</label>
            <input type="text" class="form-control" id="contact" name="contact" required>
            <div class="error" id="contact-error"></div>
        </div>
        <div class="form-group text-center">
            <button type="submit" class="btn btn-primary">Register</button>
        </div>
    </form>
</div>
<script src="https://code.jquery.com/jquery-3.5.1.min.js" integrity="sha256-9/aliU8dGd2tb6OSsuzixeV4y/faTqgFtohetphbbj0=" crossorigin="anonymous"></script>
<script>
    $(document).ready(function(){
        $('#test-register-form').submit(function(e){
            e.preventDefault();
            let isValid = true;
            const name = $('#name').val().trim();
            const lastname = $('#lastname').val().trim();
            const email = $('#email').val().trim();
            const password = $('#password').val();
            const contact = $('#contact').val().trim();
            $('.error').text('');
            if (!name || name.length < 2) { $('#name-error').text('First Name must be at least 2 characters.'); isValid = false; }
            if (!lastname) { $('#lastname-error').text('Last Name is required.'); isValid = false; }
            if (!email || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) { $('#email-error').text('Enter a valid email address.'); isValid = false; }
            if (!password || password.length < 6) { $('#password-error').text('Password must be at least 6 characters.'); isValid = false; }
            if (!contact || !/^\d{9,15}$/.test(contact)) { $('#contact-error').text('Enter a valid contact number (9-15 digits).'); isValid = false; }
            if (!isValid) return;
            console.log('Test form submitted:', $(this).serialize());
            $.ajax({
                url: 'test_register.php',
                method: 'POST',
                data: $(this).serialize(),
                timeout: 10000,
                error: function(xhr, status, error) {
                    console.error('Test AJAX Error:', { status, error, responseText: xhr.responseText, statusCode: xhr.status });
                    alert('Registration failed: ' + (xhr.status === 404 ? 'Endpoint not found.' : xhr.status === 500 ? 'Server error.' : status === 'timeout' ? 'Request timed out.' : 'Unknown error.'));
                },
                success: function(resp) {
                    console.log('Test response:', resp);
                    if (resp == '1') {
                        alert('Registration successful! Redirecting...');
                        window.location.href = 'index.php?page=home';
                    } else if (resp == '2') {
                        alert('Email already exists.');
                    } else {
                        alert('Registration failed. Please try again.');
                    }
                }
            });
        });
    });
</script>
</body>
</html>