<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<footer class="bg-dark text-white text-center py-3">
    <div class="container">
        <p class="mb-2">Online Job Portal</p>
        <a href="index.php?page=contact" class="text-white">Contact us</a>
    </div>
</footer>
<style>
    footer {
        background: #343a40;
    }
    footer a {
        color: #fff;
        text-decoration: underline;
    }
    footer a:hover {
        color: #007bff;
        text-decoration: none;
    }
</style>