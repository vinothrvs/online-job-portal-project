<?php include('db_connect.php'); ?>

<?php
    
    $positions = [];
    $stmt = $conn->prepare("SELECT id, position FROM vacancy");
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $positions[$row['id']] = $row['position'];
    }

   
    $position_id = isset($_GET['position_id']) && $_GET['position_id'] >= 0 ? $_GET['position_id'] : 'all';

    
    $awhere = '';
    if ($position_id !== 'all') {
        $awhere = " WHERE a.position_id = ?";
    }

    $query = "SELECT a.*, v.position FROM application a INNER JOIN vacancy v ON v.id = a.position_id" . $awhere . " ORDER BY a.id ASC";
    $stmt = $conn->prepare($query);
    if ($position_id !== 'all') {
        $stmt->bind_param("i", $position_id);
    }
    $stmt->execute();
    $application_result = $stmt->get_result();
?>

<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header">
                    <div class="row">
                        <div class="col-lg-12">
                            <span><large><b>Application List</b></large></span>
                            <button class="btn btn-sm btn-block btn-primary col-md-2 float-right" type="button" id="new_application"><i class="fa fa-plus"></i> New Applicant</button>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-lg-12">
                            <div class="row align-items-center">
                                <div class="col-md-2 text-right">Position:</div>
                                <div class="col-md-5">
                                    <select name="" class="custom-select browser-default select2" id="position_filter">
                                        <option value="all" <?php echo $position_id == 'all' ? 'selected' : ''; ?>>All</option>
                                        <?php foreach ($positions as $id => $position): ?>
                                            <option value="<?php echo $id; ?>" <?php echo $position_id == $id ? 'selected' : ''; ?>><?php echo htmlspecialchars($position); ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                    <table class="table table-bordered table-hover">
                        <colgroup>
                            <col width="5%">
                            <col width="50%">
                            <col width="45%">
                        </colgroup>
                        <thead>
                            <tr>
                                <th class="text-center">#</th>
                                <th class="text-center">Applicant Information</th>
                                <th class="text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $i = 1;
                            while ($row = $application_result->fetch_assoc()):
                            ?>
                                <tr>
                                    <td class="text-center"><?php echo $i++; ?></td>
                                    <td>
                                        <p><b>Name:</b> <?php echo ucwords(htmlspecialchars($row['lastname'] . ', ' . $row['firstname'] . ' ' . $row['middlename'])); ?></p>
                                        <p><b>Applied for:</b> <?php echo htmlspecialchars($row['position']); ?></p>
                                    </td>
                                    <td class="text-center">
                                        <button class="btn btn-sm btn-primary view_application" type="button" data-id="<?php echo $row['id']; ?>">View</button>
                                        <button class="btn btn-sm btn-primary edit_application" type="button" data-id="<?php echo $row['id']; ?>">Edit</button>
                                        <button class="btn btn-sm btn-danger delete_application" type="button" data-id="<?php echo $row['id']; ?>">Delete</button>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    td {
        vertical-align: middle !important;
    }
    td p {
        margin: unset;
    }
    img {
        max-width: 100px;
        max-height: 150px;
    }
    .table {
        width: 100%;
        table-layout: auto;
    }
    .table th, .table td {
        padding: 12px;
        text-align: center;
    }
    .select2-container {
        width: 100% !important;
    }
</style>

<script>
    $(document).ready(function() {
        $('table').DataTable({
            "paging": true,
            "lengthChange": true,
            "searching": true,
            "ordering": true,
            "info": true,
            "autoWidth": false,
            "responsive": true
        });

        $("#new_application").click(function() {
            uni_modal("New Application", "manage_application.php", "mid-large");
        });

        $(".edit_application").click(function() {
            uni_modal("Edit Application", "manage_application.php?id=" + $(this).attr('data-id'), "mid-large");
        });

        $(".view_application").click(function() {
            uni_modal("", "view_application.php?id=" + $(this).attr('data-id'), "mid-large");
        });

        $('.delete_application').click(function() {
            _conf("Are you sure to delete this Applicant?", "delete_application", [$(this).attr('data-id')]);
        });

        $('#position_filter').change(function() {
            location.href = "index.php?page=applications&position_id=" + $(this).val();
        });
    });

    function delete_application(id) {
        start_load();
        $.ajax({
            url: 'ajax.php?action=delete_application',
            method: 'POST',
            data: { id: id },
            success: function(resp) {
                if (resp == 1) {
                    alert_toast("Data successfully deleted", 'success');
                    setTimeout(function() {
                        location.reload();
                    }, 1500);
                }
            }
        });
    }
</script>