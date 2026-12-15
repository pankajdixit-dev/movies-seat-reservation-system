<?php 
include_once 'db_connect.php';
$meta = array();
if(isset($_GET['id']) && $conn && method_exists($conn, 'query')){
    $user = $conn->query("SELECT * FROM users WHERE id =".(int)$_GET['id']);
    if($user && is_object($user) && method_exists($user, 'fetch_array')){
        $row = $user->fetch_array();
        if ($row) {
            foreach($row as $k => $v){
                $meta[$k] = $v;
            }
        }
    }
}
?>
<div class="container-fluid">
    <form id="manage-user">
        <input type="hidden" name="id" value="<?php echo isset($meta['id']) ? $meta['id'] : '' ?>">
        <div class="form-group">
            <label for="name" class="control-label font-weight-bold">Full Name</label>
            <input type="text" name="name" id="name" class="form-control" value="<?php echo isset($meta['name']) ? htmlspecialchars($meta['name']) : '' ?>" placeholder="e.g. Administrator" required>
        </div>
        <div class="form-group">
            <label for="username" class="control-label font-weight-bold">Username</label>
            <input type="text" name="username" id="username" class="form-control" value="<?php echo isset($meta['username']) ? htmlspecialchars($meta['username']) : '' ?>" placeholder="e.g. admin" required>
        </div>
        <div class="form-group">
            <label for="password" class="control-label font-weight-bold">Password</label>
            <div class="input-group">
                <input type="text" name="password" id="password" class="form-control" value="<?php echo isset($meta['password']) ? htmlspecialchars($meta['password']) : '' ?>" placeholder="Enter new password" required>
            </div>
            <small class="text-muted"><i class="fa fa-info-circle mr-1"></i> You can view or change the admin password here.</small>
        </div>
    </form>
</div>
<script>
    $('#manage-user').submit(function(e){
        e.preventDefault();
        start_load();
        $.ajax({
            url:'ajax.php?action=save_user',
            method:'POST',
            data:$(this).serialize(),
            success:function(resp){
                if(resp == 1){
                    alert_toast("User credentials successfully saved",'success');
                    setTimeout(function(){
                        location.reload();
                    }, 1200);
                } else {
                    alert_toast("Error saving user data",'danger');
                    end_load();
                }
            }
        });
    });
</script>
