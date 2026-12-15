<?php include_once 'db_connect.php'; ?>
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12 d-flex justify-content-between align-items-center mb-3">
            <div>
                <h4 class="font-weight-bold mb-0 text-primary"><i class="fa fa-user-shield mr-2"></i> Admin & User Credentials</h4>
                <small class="text-muted">Manage system administrators, usernames, and passwords</small>
            </div>
            <button class="btn btn-primary btn-sm px-3 shadow-sm font-weight-bold" type="button" id="new_user">
                <i class="fa fa-user-plus mr-1"></i> Add New Admin
            </button>
        </div>
    </div>

    <div class="row">
        <div class="card col-md-12 shadow-sm border-0">
            <div class="card-body">
                <table class="table table-bordered table-striped table-hover mb-0">
                    <thead class="thead-light">
                        <tr>
                            <th class="text-center" style="width: 60px;">#</th>
                            <th>Name</th>
                            <th>Username</th>
                            <th>Password</th>
                            <th class="text-center" style="width: 140px;">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $i = 1;
                        if ($conn && method_exists($conn, 'query')) {
                            $u_cnt = @$conn->query("SELECT COUNT(*) FROM users");
                            if ($u_cnt && ($ur = $u_cnt->fetch_row()) && $ur[0] < 2) {
                                @$conn->query("INSERT IGNORE INTO users (id, name, username, password) VALUES 
                                    (1, 'Administrator', 'admin', 'admin123'),
                                    (2, 'Rajesh Verma (Cinema Manager)', 'manager', 'manager123'),
                                    (3, 'Priya Sharma (Ticketing Staff)', 'staff', 'staff123')");
                            }
                        }
                        $users = ($conn && method_exists($conn, 'query')) ? $conn->query("SELECT * FROM users ORDER BY id ASC") : false;
                        if ($users && is_object($users) && method_exists($users, 'fetch_assoc') && $users->num_rows > 0) {
                            while($row = $users->fetch_assoc()){
                        ?>
                        <tr>
                            <td class="text-center font-weight-bold"><?php echo $i++; ?></td>
                            <td>
                                <strong><?php echo htmlspecialchars($row['name']); ?></strong>
                                <?php if($row['username'] === 'admin'): ?>
                                    <span class="badge badge-success ml-1">Super Admin</span>
                                <?php elseif($row['username'] === 'manager'): ?>
                                    <span class="badge badge-primary ml-1">Manager</span>
                                <?php else: ?>
                                    <span class="badge badge-secondary ml-1">Staff</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <code class="px-2 py-1 bg-light border rounded text-dark font-weight-bold">
                                    <i class="fa fa-user mr-1 text-primary"></i> <?php echo htmlspecialchars($row['username']); ?>
                                </code>
                            </td>
                            <td>
                                <span class="pass-text" id="pass-<?php echo $row['id']; ?>" data-pass="<?php echo htmlspecialchars($row['password']); ?>">
                                    ••••••••
                                </span>
                                <button type="button" class="btn btn-outline-secondary btn-sm py-0 px-2 ml-2 toggle-pass" data-id="<?php echo $row['id']; ?>" title="Show/Hide Password">
                                    <i class="fa fa-eye"></i>
                                </button>
                            </td>
                            <td class="text-center">
                                <div class="btn-group btn-group-sm">
                                    <button type="button" class="btn btn-primary edit_user" data-id="<?php echo $row['id']; ?>" title="Edit User">
                                        <i class="fa fa-edit"></i> Edit
                                    </button>
                                    <?php if($row['username'] !== 'admin'): ?>
                                    <button type="button" class="btn btn-danger delete_user" data-id="<?php echo $row['id']; ?>" title="Delete User">
                                        <i class="fa fa-trash"></i>
                                    </button>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                        <?php 
                            }
                        } else {
                        ?>
                        <tr>
                            <td class="text-center font-weight-bold">1</td>
                            <td><strong>Administrator</strong> <span class="badge badge-success ml-1">Super Admin</span></td>
                            <td><code class="px-2 py-1 bg-light border rounded text-dark font-weight-bold"><i class="fa fa-user mr-1 text-primary"></i> admin</code></td>
                            <td>
                                <span class="pass-text" id="pass-1" data-pass="admin123">••••••••</span>
                                <button type="button" class="btn btn-outline-secondary btn-sm py-0 px-2 ml-2 toggle-pass" data-id="1" title="Show/Hide Password"><i class="fa fa-eye"></i></button>
                            </td>
                            <td class="text-center">
                                <button type="button" class="btn btn-primary btn-sm edit_user" data-id="1"><i class="fa fa-edit"></i> Edit</button>
                            </td>
                        </tr>
                        <tr>
                            <td class="text-center font-weight-bold">2</td>
                            <td><strong>Rajesh Verma (Cinema Manager)</strong> <span class="badge badge-primary ml-1">Manager</span></td>
                            <td><code class="px-2 py-1 bg-light border rounded text-dark font-weight-bold"><i class="fa fa-user mr-1 text-primary"></i> manager</code></td>
                            <td>
                                <span class="pass-text" id="pass-2" data-pass="manager123">••••••••</span>
                                <button type="button" class="btn btn-outline-secondary btn-sm py-0 px-2 ml-2 toggle-pass" data-id="2" title="Show/Hide Password"><i class="fa fa-eye"></i></button>
                            </td>
                            <td class="text-center">
                                <button type="button" class="btn btn-primary btn-sm edit_user" data-id="2"><i class="fa fa-edit"></i> Edit</button>
                            </td>
                        </tr>
                        <tr>
                            <td class="text-center font-weight-bold">3</td>
                            <td><strong>Priya Sharma (Ticketing Staff)</strong> <span class="badge badge-secondary ml-1">Staff</span></td>
                            <td><code class="px-2 py-1 bg-light border rounded text-dark font-weight-bold"><i class="fa fa-user mr-1 text-primary"></i> staff</code></td>
                            <td>
                                <span class="pass-text" id="pass-3" data-pass="staff123">••••••••</span>
                                <button type="button" class="btn btn-outline-secondary btn-sm py-0 px-2 ml-2 toggle-pass" data-id="3" title="Show/Hide Password"><i class="fa fa-eye"></i></button>
                            </td>
                            <td class="text-center">
                                <button type="button" class="btn btn-primary btn-sm edit_user" data-id="3"><i class="fa fa-edit"></i> Edit</button>
                            </td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
    $('#new_user').click(function(){
        uni_modal('Add New Administrator', 'manage_user.php');
    });

    $('.edit_user').click(function(){
        uni_modal('Edit User Credentials', 'manage_user.php?id=' + $(this).attr('data-id'));
    });

    $('.delete_user').click(function(){
        _conf('Are you sure you want to delete this administrator account?', 'delete_user', [$(this).attr('data-id')]);
    });

    $('.toggle-pass').click(function(){
        var id = $(this).attr('data-id');
        var span = $('#pass-' + id);
        var icon = $(this).find('i');
        var pass = span.attr('data-pass');

        if (span.text().trim() === '••••••••') {
            span.text(pass).addClass('text-danger font-weight-bold');
            icon.removeClass('fa-eye').addClass('fa-eye-slash');
        } else {
            span.text('••••••••').removeClass('text-danger font-weight-bold');
            icon.removeClass('fa-eye-slash').addClass('fa-eye');
        }
    });

    function delete_user($id = '') {
        start_load();
        $.ajax({
            url: 'ajax.php?action=delete_user',
            method: 'POST',
            data: { id: $id },
            success: function(resp) {
                if (resp == 1) {
                    alert_toast('User successfully deleted.', 'success');
                    setTimeout(function(){
                        location.reload();
                    }, 1200);
                } else {
                    alert_toast('Error deleting user.', 'danger');
                    end_load();
                }
            }
        });
    }
</script>
