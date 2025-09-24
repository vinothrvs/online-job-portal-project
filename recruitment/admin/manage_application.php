<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include 'db_connect.php';
include 'navbar.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Applications - Job Portal</title>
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
        .table th, .table td {
            vertical-align: middle;
        }
        .btn-sm {
            padding: 5px 10px;
        }
        .status-0 { color: #ffc107; } /* Pending */
        .status-1 { color: #28a745; } /* Approved */
        .status-2 { color: #dc3545; } /* Rejected */
    </style>
</head>
<body>
<div class="container my-5">
    <div class="card">
        <div class="card-header">
            <h2 class="mb-0">Manage Applications</h2>
        </div>
        <div class="card-body">
            <table class="table table-bordered table-hover">
                <thead>
                    <tr>
                        <th>Applicant</th>
                        <th>Position</th>
                        <th>Email</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $qry = $conn->query("SELECT a.id, a.lastname, a.firstname, a.email, a.status, v.position FROM application a LEFT JOIN vacancy v ON a.position_id = v.id");
                    if ($qry === false) {
                        echo '<tr><td colspan="5" class="text-danger">Error fetching applications: ' . htmlspecialchars($conn->error) . '</td></tr>';
                    } elseif ($qry->num_rows == 0) {
                        echo '<tr><td colspan="5" class="text-center">No applications found.</td></tr>';
                    } else {
                        while ($row = $qry->fetch_assoc()):
                            $status_class = 'status-' . $row['status'];
                            $status_text = $row['status'] == 0 ? 'Pending' : ($row['status'] == 1 ? 'Approved' : 'Rejected');
                    ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['firstname'] . ' ' . $row['lastname']); ?></td>
                        <td><?php echo htmlspecialchars($row['position'] ?: 'Unknown Position'); ?></td>
                        <td><?php echo htmlspecialchars($row['email']); ?></td>
                        <td class="<?php echo $status_class; ?>"><?php echo $status_text; ?></td>
                        <td>
                            <a href="view_application.php?id=<?php echo $row['id']; ?>" class="btn btn-info btn-sm">View</a>
                            <?php if ($row['status'] != 1): ?>
                            <button class="btn btn-success btn-sm update-status" data-id="<?php echo $row['id']; ?>" data-status="1">Approve</button>
                            <?php endif; ?>
                            <?php if ($row['status'] != 2): ?>
                            <button class="btn btn-warning btn-sm update-status" data-id="<?php echo $row['id']; ?>" data-status="2">Reject</button>
                            <?php endif; ?>
                            <button class="btn btn-danger btn-sm delete-application" data-id="<?php echo $row['id']; ?>">Delete</button>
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

<!-- Scripts -->
<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
<script>
$(document).ready(function(){
    $('.update-status').click(function(){
        if (!confirm('Are you sure you want to update this application status?')) return;
        start_load();
        $.ajax({
            url: 'ajax.php?action=save_application',
            method: 'POST',
            data: { id: $(this).data('id'), status: $(this).data('status') },
            success: function(resp) {
                end_load();
                if (resp == 1) {
                    alert('Status updated successfully.');
                    location.reload();
                } else {
                    alert('Failed to update status. Server response: ' + resp);
                }
            },
            error: function(xhr, status, error) {
                end_load();
                alert('Error updating status: ' + error);
            }
        });
    });

    $('.delete-application').click(function(){
        if (!confirm('Are you sure you want to delete this application?')) return;
        start_load();
        $.ajax({
            url: 'ajax.php?action=delete_application',
            method: 'POST',
            data: { id: $(this).data('id') },
            success: function(resp) {
                end_load();
                if (resp == 1) {
                    alert('Application deleted successfully.');
                    location.reload();
                } else {
                    alert('Failed to delete application. Server response: ' + resp);
                }
            },
            error: function(xhr, status, error) {
                end_load();
                alert('Error deleting application: ' + error);
            }
        });
    });
});

function start_load() {
    // Optional: add loader UI
    console.log("Loading started...");
}

function end_load() {
    // Optional: remove loader UI
    console.log("Loading ended.");
}
</script>
</body>
</html>
