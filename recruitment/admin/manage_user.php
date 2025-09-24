<!-- manage_user.php (partial) -->
<form id="manage-user">
    <input type="hidden" name="id" value="<?php echo isset($id) ? $id : '' ?>">
    <div class="form-group">
        <label for="name">Name</label>
        <input type="text" name="name" id="name" class="form-control" value="<?php echo isset($name) ? $name : '' ?>">
    </div>
    <div class="form-group">
        <label for="username">Username</label>
        <input type="text" name="username" id="username" class="form-control" required value="<?php echo isset($username) ? $username : '' ?>">
    </div>
    <div class="form-group">
        <label for="password">Password</label>
        <input type="password" name="password" id="password" class="form-control" <?php echo isset($id) ? '' : 'required' ?>>
    </div>
    <div class="form-group">
        <label for="type">Type</label>
        <select name="type" id="type" class="form-control" required>
            <option value="1" <?php echo isset($type) && $type == 1 ? 'selected' : '' ?>>Admin</option>
            <option value="2" <?php echo isset($type) && $type == 2 ? 'selected' : '' ?>>Staff</option>
        </select>
    </div>
    <button type="submit" class="btn btn-primary">Save</button>
</form>
<script>
$(document).ready(function(){
    $('#manage-user').submit(function(e){
        e.preventDefault();
        start_load();
        $.ajax({
            url: 'ajax.php?action=save_user',
            method: 'POST',
            data: $(this).serialize(),
            success: function(resp){
                end_load();
                if(resp == 1){
                    alert('User successfully saved.');
                    location.reload();
                } else if(resp == 2){
                    alert('Username already exists.');
                } else if(resp == 3){
                    alert('Please fill all required fields.');
                } else {
                    alert('Failed to save user. Server response: ' + resp);
                }
            },
            error: function(xhr, status, error){
                end_load();
                alert('Error saving user: ' + error);
            }
        });
    });
});
</script>