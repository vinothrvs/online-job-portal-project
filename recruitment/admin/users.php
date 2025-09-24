<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include 'db_connect.php';
include 'admin_class.php';
$action = new Action($conn);

if (!isset($_SESSION['login_id']) || !in_array($_SESSION['login_type'], [1, 2])) {
    header("location:login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Users - Job Portal</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        body {
            background: #f4f7fc;
        }
        .navbar {
            background: #007bff;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .navbar-brand, .nav-link {
            color: #fff !important;
        }
        .nav-link:hover {
            background: rgba(255,255,255,0.1);
            border-radius: 4px;
        }
        .card {
            border: none;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }
        .card-header {
            background: #007bff;
            color: #fff;
            border-radius: 10px 10px 0 0;
        }
        .table {
            background: #fff;
            border-radius: 10px;
        }
        #preloader {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(255,255,255,0.8);
            z-index: 99999;
            display: none;
            justify-content: center;
            align-items: center;
        }
        #preloader:after {
            content: '';
            width: 40px;
            height: 40px;
            border: 5px solid #007bff;
            border-top: 5px solid transparent;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
    </style>
</head>
<body>
<?php include 'navbar.php'; ?>
<div class="container-fluid mt-5">
    <h2 class="mb-4">Manage Users</h2>
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4>User List</h4>
                    <button class="btn btn-primary btn-sm float-right" data-toggle="modal" data-target="#userModal" onclick="clearForm()">Add User</button>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Username</th>
                                    <th>Type</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $i = 1;
                                $qry = $conn->query("SELECT id, username, type FROM users ORDER BY id DESC");
                                if ($qry === false) {
                                    echo '<tr><td colspan="4" class="text-danger">Error fetching users: ' . htmlspecialchars($conn->error) . '</td></tr>';
                                } elseif ($qry->num_rows == 0) {
                                    echo '<tr><td colspan="4" class="text-info">No users found.</td></tr>';
                                } else {
                                    while ($row = $qry->fetch_assoc()):
                                ?>
                                <tr>
                                    <td><?php echo $i++; ?></td>
                                    <td><?php echo htmlspecialchars($row['username']); ?></td>
                                    <td><?php echo $row['type'] == 1 ? 'Admin' : 'Staff'; ?></td>
                                    <td>
                                        <button class="btn btn-sm btn-primary edit_user" data-id="<?php echo $row['id']; ?>" data-username="<?php echo htmlspecialchars($row['username']); ?>" data-type="<?php echo $row['type']; ?>">Edit</button>
                                        <button class="btn btn-sm btn-danger delete_user" data-id="<?php echo $row['id']; ?>">Delete</button>
                                    </td>
                                </tr>
                                <?php
                                    endwhile;
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- User Modal -->
<div class="modal fade" id="userModal" tabindex="-1" role="dialog" aria-labelledby="userModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="userModalLabel">User Form</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="user_form">
                    <input type="hidden" name="id" id="user_id">
                    <div class="form-group">
                        <label for="username">Username</label>
                        <input type="text" class="form-control" name="username" id="username" required>
                    </div>
                    <div class="form-group">
                        <label for="password">Password</label>
                        <input type="password" class="form-control" name="password" id="password">
                    </div>
                    <div class="form-group">
                        <label for="type">Type</label>
                        <select class="form-control" name="type" id="type" required>
                            <option value="1">Admin</option>
                            <option value="2">Staff</option>
                        </select>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary" id="save_user">Save</button>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.5.1.min.js" integrity="sha256-9/aliU8dGd2tb6OSsuzixeV4y/faTqgFtohetphbbj0=" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
<script>
$(document).ready(function(){
    $('.edit_user').click(function(){
        $('#userModal').modal('show');
        $('#user_id').val($(this).data('id'));
        $('#username').val($(this).data('username'));
        $('#type').val($(this).data('type'));
        $('#password').val('');
        $('#userModalLabel').text('Edit User');
    });

    $('#save_user').click(function(){
        start_load();
        $.ajax({
            url: 'ajax.php?action=save_user',
            method: 'POST',
            data: $('#user_form').serialize(),
            success: function(resp) {
                end_load();
                if (resp == 1) {
                    alert('User saved successfully.');
                    location.reload();
                } else {
                    alert('Failed to save user. Server response: ' + resp);
                }
            },
            error: function(xhr, status, error) {
                end_load();
                alert('Error saving user: ' + error);
            }
        });
    });

    $('.delete_user').click(function(){
        if (confirm('Are you sure to delete this user?')) {
            start_load();
            $.ajax({
                url: 'ajax.php?action=delete_user',
                method: 'POST',
                data: {id: $(this).data('id')},
                success: function(resp) {
                    end_load();
                    if (resp == 1) {
                        alert('User deleted successfully.');
                        location.reload();
                    } else {
                        alert('Failed to delete user. Server response: ' + resp);
                    }
                },
                error: function(xhr, status, error) {
                    end_load();
                    alert('Error deleting user: ' + error);
                }
            });
        }
    });
});

function clearForm() {
    $('#user_form')[0].reset();
    $('#user_id').val('');
    $('#userModalLabel').text('Add User');
}

function start_load() {
    $('#preloader').show();
}

function end_load() {
    $('#preloader').hide();
}
</script>
<div id="preloader"></div>
</body>
</html>