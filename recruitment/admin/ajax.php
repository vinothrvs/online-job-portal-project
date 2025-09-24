<?php
ob_start();
include 'db_connect.php';
include 'admin_class.php';
$action = isset($_GET['action']) ? filter_input(INPUT_GET, 'action', FILTER_SANITIZE_STRING) : '';
$crud = new Action();

switch ($action) {
    case 'login':
        echo $crud->login();
        break;
    case 'login2':
        echo $crud->login2();
        break;
    case 'logout':
        echo $crud->logout();
        break;
    case 'logout2':
        echo $crud->logout2();
        break;
    case 'save_user':
        echo $crud->save_user();
        break;
    case 'delete_user':
        echo $crud->delete_user();
        break;
    case 'signup':
        echo $crud->signup();
        break;
    case 'save_settings':
        echo $crud->save_settings();
        break;
    case 'save_vacancy':
        echo $crud->save_vacancy();
        break;
    case 'delete_vacancy':
        echo $crud->delete_vacancy();
        break;
    case 'save_application':
        echo $crud->save_application();
        break;
    case 'delete_application':
        echo $crud->delete_application();
        break;
    default:
        echo json_encode(['status' => 0, 'msg' => 'Invalid action']);
        break;
}
ob_end_flush();
?>