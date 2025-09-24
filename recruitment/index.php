<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
    session_regenerate_id(true);
}
include 'admin/db_connect.php';

$lock_file = sys_get_temp_dir() . '/job_portal_index.lock';
$lock_handle = fopen($lock_file, 'w');
if (!flock($lock_handle, LOCK_EX | LOCK_NB)) {
    error_log("index.php: Already executing, aborted.");
    exit;
}
header('X-Processed: JobPortal');

$allowed_pages = ['home', 'login', 'apply', 'view_job', 'view_vacancy', 'about', 'register', 'contact'];
$page = isset($_GET['page']) ? filter_input(INPUT_GET, 'page', FILTER_SANITIZE_STRING) : 'home';

if (!in_array($page, $allowed_pages)) {
    error_log("index.php: Invalid page '$page', defaulting to home.");
    $page = 'home';
}

$page_path = $page . '.php';
if (file_exists($page_path)) {
    include_once $page_path;
} else {
    error_log("index.php: Page not found: $page_path, loading home.php.");
    include_once 'home.php';
}

flock($lock_handle, LOCK_UN);
fclose($lock_handle);
exit;
?>