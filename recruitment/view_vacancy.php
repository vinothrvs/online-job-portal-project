<?php
include 'admin/db_connect.php';
$vacancyId = isset($_GET['id']) ? intval($_GET['id']) : 0;
$stmt = $conn->prepare("SELECT * FROM vacancy WHERE id = ?");
$stmt->bind_param("i", $vacancyId);
$stmt->execute();
$result = $stmt->get_result();
$vacancy = $result->fetch_assoc();
if (!$vacancy) {
    die("Vacancy not found.");
}
extract($vacancy);
?>
<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12">
            <p><b>Position:</b> <h4><?php echo htmlspecialchars($position); ?></h4></p>
            <p><b>Availability:</b> <h4><?php echo htmlspecialchars($availability); ?></h4></p>
        </div>
    </div>
    <hr>
    <div class="row">
        <div class="col-lg-12">
            <?php echo html_entity_decode($description); ?>
        </div>
    </div>
    <hr>
    <div class="row">
        <div class="col-lg-12 text-right">
            <button class="btn btn-primary btn-sm" type="button" data-dismiss="modal">Close</button>
        </div>
    </div>
</div>
<style>
    #uni_modal .modal-footer {
        display: none;
    }
    .container-fluid {
        padding: 20px;
    }
    .row {
        margin-bottom: 20px;
    }
    p {
        margin: 0;
    }
    h4 {
        display: inline;
        margin-left: 10px;
    }
    .text-right {
        text-align: right;
    }
</style>
<?php include 'preloader.php'; ?>
<script src="https://code.jquery.com/jquery-3.5.1.min.js" integrity="sha256-9/aliU8dGd2tb6OSsuzixeV4y/faTqgFtohetphbbj0=" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>