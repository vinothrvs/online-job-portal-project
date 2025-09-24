<?php
include 'admin/db_connect.php';
if (!isset($_SESSION['login_id']) || $_SESSION['login_type'] != 3) {
    header("Location: index.php?page=login");
    exit;
}
$qry = $conn->query("SELECT * FROM vacancy where id=".$_GET['id'])->fetch_array();
foreach($qry as $k =>$v){
    $$k = $v;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Application Form</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .container-fluid {
            margin-top: 20px;
        }
        .form-group label {
            font-weight: bold;
        }
        .required-star {
            color: red;
            font-size: 1.2em;
        }
        .highlight-error {
            border-color: red;
        }
        .custom-file-label {
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }
    </style>
</head>
<body>
<div class="container-fluid">
    <form id="manage-application">
        <input type="hidden" name="id" value="">
        <input type="hidden" name="position_id" value="<?php echo $_GET['id'] ?>">
        <div class="col-md-12">
            <div class="row">
                <h3 class="text-center">Application Form for <?php echo $position ?></h3>
            </div>
            <hr>
            <div class="row form-group">
                <div class="col-md-4">
                    <label for="lastname" class="control-label">Last Name <span class="required-star">*</span></label>
                    <input type="text" class="form-control" name="lastname" id="lastname" required>
                </div>
                <div class="col-md-4">
                    <label for="firstname" class="control-label">First Name <span class="required-star">*</span></label>
                    <input type="text" class="form-control" name="firstname" id="firstname" required>
                </div>
                <div class="col-md-4">
                    <label for="middlename" class="control-label">Middle Name <span class="required-star">*</span></label>
                    <input type="text" class="form-control" name="middlename" id="middlename" required>
                </div>
            </div>
            <div class="row form-group">
                <div class="col-md-4">
                    <label for="gender" class="control-label">Gender <span class="required-star">*</span></label>
                    <select name="gender" id="gender" class="custom-select browser-default">
                        <option>Male</option>
                        <option>Female</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label for="email" class="control-label">Email <span class="required-star">*</span></label>
                    <input type="email" class="form-control" name="email" id="email" required>
                </div>
                <div class="col-md-4">
                    <label for="contact" class="control-label">Contact <span class="required-star">*</span></label>
                    <input type="text" class="form-control" name="contact" id="contact" required>
                </div>
            </div>
            <div class="row form-group">
                <div class="col-md-7">
                    <label for="address" class="control-label">Address <span class="required-star">*</span></label>
                    <textarea name="address" id="address" cols="30" rows="3" required class="form-control"></textarea>
                </div>
            </div>
            <div class="row form-group">
                <div class="col-md-7">
                    <label for="cover_letter" class="control-label">Cover Letter</label>
                    <textarea name="cover_letter" id="cover_letter" cols="30" rows="3" placeholder="(Optional)" class="form-control"></textarea>
                </div>
            </div>
            <div class="row form-group">
                <div class="input-group col-md-4 mb-3">
                    <div class="input-group-prepend">
                        <span class="input-group-text" id="">Resume <span class="required-star">*</span></span>
                    </div>
                    <div class="custom-file">
                        <input type="file" class="custom-file-input" id="resume" onchange="displayfname(this,$(this))" name="resume" accept="application/msword,text/plain, application/pdf">
                        <label class="custom-file-label" for="resume">Choose file</label>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12 text-center">
                    <button type="submit" class="btn btn-primary">Submit Application</button>
                </div>
            </div>
        </div>
    </form>
</div>

<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
<script>
    function displayfname(input,_this) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function (e) {
                console.log(input.files[0].name)
                _this.siblings('label').html(input.files[0].name);
            }
            reader.readAsDataURL(input.files[0]);
        }
    }

    function validateForm() {
        var lastname = $('input[name="lastname"]');
        var firstname = $('input[name="firstname"]');
        var middlename = $('input[name="middlename"]');
        var email = $('input[name="email"]');
        var contact = $('input[name="contact"]');
        var address = $('textarea[name="address"]');
        var resume = $('input[name="resume"]');

        var isValid = true;

        if (!lastname.val()) {
            lastname.addClass('highlight-error');
            isValid = false;
        } else {
            lastname.removeClass('highlight-error');
        }

        if (!firstname.val()) {
            firstname.addClass('highlight-error');
            isValid = false;
        } else {
            firstname.removeClass('highlight-error');
        }

        if (!middlename.val()) {
            middlename.addClass('highlight-error');
            isValid = false;
        } else {
            middlename.removeClass('highlight-error');
        }

        if (!email.val()) {
            email.addClass('highlight-error');
            isValid = false;
        } else {
            email.removeClass('highlight-error');
        }

        if (!contact.val()) {
            contact.addClass('highlight-error');
            isValid = false;
        } else {
            contact.removeClass('highlight-error');
        }

        if (!address.val()) {
            address.addClass('highlight-error');
            isValid = false;
        } else {
            address.removeClass('highlight-error');
        }

        if (!resume.val()) {
            resume.addClass('highlight-error');
            isValid = false;
        } else {
            resume.removeClass('highlight-error');
        }

        var namePattern = /^[a-zA-Z\s]+$/;
        if (!namePattern.test(lastname.val()) || !namePattern.test(firstname.val()) || !namePattern.test(middlename.val())) {
            alert('Names should not contain numbers or special characters.');
            return false;
        }

        var emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailPattern.test(email.val())) {
            alert('Please enter a valid email address.');
            return false;
        }

        var contactPattern = /^\d{10}$/;
        if (!contactPattern.test(contact.val())) {
            alert('Please enter a valid 10-digit contact number.');
            return false;
        }

        return isValid;
    }

    $(document).ready(function(){
        $('#manage-application').submit(function(e){
            e.preventDefault();
            if (!validateForm()) {
                return;
            }
            start_load();
            $.ajax({
                url:'admin/ajax.php?action=save_application',
                data: new FormData($(this)[0]),
                cache: false,
                contentType: false,
                processData: false,
                method: 'POST',
                type: 'POST',
                error:err=>{
                    console.log(err)
                },
                success:function(resp){
                    if(resp == 1){
                        alert_toast('Application successfully submitted.','success')
                        setTimeout(function(){
                            location.reload()
                        },1000)
                    }
                }
            })
        })
    })
</script>
</body>
</html>