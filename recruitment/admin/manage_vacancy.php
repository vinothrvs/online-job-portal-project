<?php
include 'db_connect.php';
session_start();
if (!isset($_SESSION['login_type']) || !in_array($_SESSION['login_type'], [1, 2])) {
    header('Location: login.php');
    exit;
}
$vacancy = ['id' => '', 'position' => '', 'availability' => '', 'description' => '', 'status' => 1];
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = intval($_GET['id']);
    $qry = $conn->query("SELECT * FROM vacancy WHERE id = $id");
    if ($qry === false) {
        error_log("Vacancy query failed: " . $conn->error);
        echo '<p class="text-danger">Error fetching vacancy: ' . htmlspecialchars($conn->error) . '</p>';
    } elseif ($qry->num_rows > 0) {
        $vacancy = $qry->fetch_assoc();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Vacancies</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        .form-container {
            background: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            margin-bottom: 20px;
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
<div class="container my-5">
    <h2 class="text-center mb-4">Manage Vacancies</h2>
    <div class="form-container">
        <form id="vacancy-form">
            <input type="hidden" name="id" value="<?php echo $vacancy['id']; ?>">
            <div class="form-group">
                <label for="position">Position</label>
                <input type="text" class="form-control" id="position" name="position" value="<?php echo htmlspecialchars($vacancy['position']); ?>" required>
            </div>
            <div class="form-group">
                <label for="availability">Availability</label>
                <input type="number" class="form-control" id="availability" name="availability" value="<?php echo $vacancy['availability']; ?>" required>
            </div>
            <div class="form-group">
                <label for="description">Description</label>
                <textarea class="form-control" id="description" name="description" required><?php echo htmlspecialchars($vacancy['description']); ?></textarea>
            </div>
            <div class="form-group">
                <label for="status">Status</label>
                <select class="form-control" id="status" name="status">
                    <option value="1" <?php echo $vacancy['status'] == 1 ? 'selected' : ''; ?>>Active</option>
                    <option value="0" <?php echo $vacancy['status'] == 0 ? 'selected' : ''; ?>>Inactive</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Save Vacancy</button>
        </form>
    </div>
    <h3>Existing Vacancies</h3>
    <?php
    // Check if created_at exists
    $has_created_at = false;
    $columns = $conn->query("SHOW COLUMNS FROM vacancy LIKE 'created_at'");
    if ($columns->num_rows > 0) {
        $has_created_at = true;
    }
    $order_by = $has_created_at ? 'created_at DESC' : 'id DESC';
    $qry = $conn->query("SELECT * FROM vacancy ORDER BY $order_by");
    if ($qry === false) {
        echo '<p class="text-danger">Error fetching vacancies: ' . htmlspecialchars($conn->error) . '</p>';
    } elseif ($qry->num_rows == 0) {
        echo '<p>No vacancies found.</p>';
    } else {
    ?>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Position</th>
                <th>Availability</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $qry->fetch_assoc()): ?>
            <tr>
                <td><?php echo htmlspecialchars($row['position']); ?></td>
                <td><?php echo $row['availability']; ?></td>
                <td><?php echo $row['status'] ? 'Active' : 'Inactive'; ?></td>
                <td>
                    <a href="manage_vacancy.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-primary">Edit</a>
                    <button class="btn btn-sm btn-danger delete-vacancy" data-id="<?php echo $row['id']; ?>">Delete</button>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
    <?php } ?>
</div>
<script src="https://code.jquery.com/jquery-3.5.1.min.js" integrity="sha256-9/aliU8dGd2tb6OSsuzixeV4y/faTqgFtohetphbbj0=" crossorigin="anonymous"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
<script>
$(document).ready(function(){
    $('#vacancy-form').submit(function(e){
        e.preventDefault();
        start_load();
        $.ajax({
            url: 'ajax.php?action=save_vacancy',
            method: 'POST',
            data: $(this).serialize(),
            success: function(resp) {
                end_load();
                if (resp == 1) {
                    alert('Vacancy saved successfully!');
                    window.location.href = 'manage_vacancy.php';
                } else {
                    alert('Failed to save vacancy. Server response: ' + resp);
                }
            },
            error: function(xhr, status, error) {
                end_load();
                alert('Error saving vacancy: ' + error);
            }
        });
    });
    $('.delete-vacancy').click(function(){
        if (confirm('Are you sure to delete this vacancy?')) {
            start_load();
            $.ajax({
                url: 'ajax.php?action=delete_vacancy',
                method: 'POST',
                data: { id: $(this).data('id') },
                success: function(resp) {
                    end_load();
                    if (resp == 1) {
                        alert('Vacancy deleted successfully!');
                        location.reload();
                    } else {
                        alert('Failed to delete vacancy.');
                    }
                }
            });
        }
    });
});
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