<?php 
include_once 'db_connect.php'; 

// Fetch Theaters
$theaters_data = [];
if ($conn && method_exists($conn, 'query')) {
    $t_qry = @$conn->query("SELECT * FROM theater ORDER BY id ASC");
    if ($t_qry && is_object($t_qry) && method_exists($t_qry, 'fetch_assoc')) {
        while ($row = $t_qry->fetch_assoc()) {
            $theaters_data[] = $row;
        }
    }
}

// Fallback auto-seed theaters if empty
if (empty($theaters_data)) {
    if ($conn && method_exists($conn, 'query')) {
        @$conn->query("INSERT IGNORE INTO theater (id, name) VALUES 
            (1, 'Audi 1 - IMAX 3D Laser'), 
            (2, 'Audi 2 - Dolby Atmos 7.1'),
            (3, 'Audi 3 - 4DX Dynamic VIP'),
            (4, 'Audi 4 - Director\'s Cut')");
        $t_qry = @$conn->query("SELECT * FROM theater ORDER BY id ASC");
        if ($t_qry && is_object($t_qry) && method_exists($t_qry, 'fetch_assoc')) {
            while ($row = $t_qry->fetch_assoc()) {
                $theaters_data[] = $row;
            }
        }
    }
    if (empty($theaters_data)) {
        $theaters_data = [
            ['id' => 1, 'name' => 'Audi 1 - IMAX 3D Laser'],
            ['id' => 2, 'name' => 'Audi 2 - Dolby Atmos 7.1'],
            ['id' => 3, 'name' => 'Audi 3 - 4DX Dynamic VIP'],
            ['id' => 4, 'name' => 'Audi 4 - Director\'s Cut']
        ];
    }
}

// Fetch Seat Groups
$seats_data = [];
$total_capacity = 0;
if ($conn && method_exists($conn, 'query')) {
    $s_qry = @$conn->query("SELECT ts.*, t.name as theater FROM theater_settings ts LEFT JOIN theater t ON ts.theater_id = t.id ORDER BY t.name ASC, ts.seat_group ASC");
    if ($s_qry && is_object($s_qry) && method_exists($s_qry, 'fetch_assoc')) {
        while ($row = $s_qry->fetch_assoc()) {
            $seats_data[] = $row;
        }
    }
}

// Fallback auto-seed seat groups if empty
if (empty($seats_data)) {
    if ($conn && method_exists($conn, 'query')) {
        @$conn->query("INSERT IGNORE INTO theater_settings (id, theater_id, seat_group, seat_count) VALUES 
            (1, 1, 'VIP Lounge', 25), 
            (2, 2, 'Box 1', 20), 
            (3, 2, 'Box 2', 30), 
            (4, 1, 'Box 1', 30), 
            (5, 1, 'Box 2', 30),
            (6, 3, 'Motion Pods A', 24),
            (7, 3, 'Motion Pods B', 24),
            (8, 4, 'Royal Suites', 16)");
        $s_qry = @$conn->query("SELECT ts.*, t.name as theater FROM theater_settings ts LEFT JOIN theater t ON ts.theater_id = t.id ORDER BY t.name ASC, ts.seat_group ASC");
        if ($s_qry && is_object($s_qry) && method_exists($s_qry, 'fetch_assoc')) {
            while ($row = $s_qry->fetch_assoc()) {
                $seats_data[] = $row;
            }
        }
    }
    if (empty($seats_data)) {
        $seats_data = [
            ['id' => 1, 'theater_id' => 1, 'seat_group' => 'VIP Lounge', 'seat_count' => 25, 'theater' => 'Audi 1 - IMAX 3D Laser'],
            ['id' => 4, 'theater_id' => 1, 'seat_group' => 'Box 1', 'seat_count' => 30, 'theater' => 'Audi 1 - IMAX 3D Laser'],
            ['id' => 5, 'theater_id' => 1, 'seat_group' => 'Box 2', 'seat_count' => 30, 'theater' => 'Audi 1 - IMAX 3D Laser'],
            ['id' => 2, 'theater_id' => 2, 'seat_group' => 'Box 1', 'seat_count' => 20, 'theater' => 'Audi 2 - Dolby Atmos 7.1'],
            ['id' => 3, 'theater_id' => 2, 'seat_group' => 'Box 2', 'seat_count' => 30, 'theater' => 'Audi 2 - Dolby Atmos 7.1'],
            ['id' => 6, 'theater_id' => 3, 'seat_group' => 'Motion Pods A', 'seat_count' => 24, 'theater' => 'Audi 3 - 4DX Dynamic VIP'],
            ['id' => 7, 'theater_id' => 3, 'seat_group' => 'Motion Pods B', 'seat_count' => 24, 'theater' => 'Audi 3 - 4DX Dynamic VIP'],
            ['id' => 8, 'theater_id' => 4, 'seat_group' => 'Royal Suites', 'seat_count' => 16, 'theater' => 'Audi 4 - Director\'s Cut']
        ];
    }
}

foreach ($seats_data as $s) {
    $total_capacity += (int)($s['seat_count'] ?? 0);
}
?>

<div class="container-fluid py-4">
	
	<!-- Top Header & Actions -->
	<div class="row align-items-center mb-4">
		<div class="col-lg-6 col-md-12 mb-3 mb-lg-0">
			<div class="d-flex align-items-center">
				<div class="mr-3" style="width: 48px; height: 48px; border-radius: 12px; background: linear-gradient(135deg, #6f42c1, #59359a); display: flex; align-items: center; justify-content: center; color: white; font-size: 1.4rem; box-shadow: 0 4px 12px rgba(111,66,193,0.3);">
					<i class="fa fa-couch"></i>
				</div>
				<div>
					<h3 class="font-weight-bold text-dark mb-0">Theater & Seats Configuration</h3>
					<p class="text-muted small mb-0">Manage auditorium screens, seating zones, boxes, and capacities</p>
				</div>
			</div>
		</div>
		<div class="col-lg-6 col-md-12 text-lg-right">
			<button class="btn btn-primary px-3 shadow-sm font-weight-bold mr-2" type="button" id="new_theater">
				<i class="fa fa-tv mr-1"></i> New Theater
			</button>
			<button class="btn btn-purple text-white px-3 shadow-sm font-weight-bold mr-2" style="background:#6f42c1;" type="button" id="new_group">
				<i class="fa fa-chair mr-1"></i> New Seat Group
			</button>
			<button class="btn btn-light border px-3" type="button" onclick="location.reload()" title="Refresh List">
				<i class="fa fa-sync-alt text-muted"></i>
			</button>
		</div>
	</div>

	<!-- Top Stats Row -->
	<div class="row mb-4">
		<div class="col-md-4 mb-3">
			<div class="card p-3 border-0 shadow-sm" style="border-radius:12px;">
				<div class="d-flex align-items-center justify-content-between">
					<div>
						<span class="text-muted small font-weight-bold text-uppercase">Auditorium Screens</span>
						<h3 class="font-weight-bold text-dark mt-1 mb-0"><?php echo count($theaters_data); ?></h3>
						<small class="text-success font-weight-bold"><i class="fa fa-check-circle mr-1"></i>Active Screens</small>
					</div>
					<div style="width: 46px; height: 46px; border-radius: 12px; background: rgba(111,66,193,0.12); color: #6f42c1; display:flex; align-items:center; justify-content:center; font-size:1.3rem;">
						<i class="fa fa-tv"></i>
					</div>
				</div>
			</div>
		</div>

		<div class="col-md-4 mb-3">
			<div class="card p-3 border-0 shadow-sm" style="border-radius:12px;">
				<div class="d-flex align-items-center justify-content-between">
					<div>
						<span class="text-muted small font-weight-bold text-uppercase">Seat Groups / Zones</span>
						<h3 class="font-weight-bold text-primary mt-1 mb-0"><?php echo count($seats_data); ?></h3>
						<small class="text-muted"><i class="fa fa-layer-group mr-1"></i>VIP, Box & Lounges</small>
					</div>
					<div style="width: 46px; height: 46px; border-radius: 12px; background: rgba(13,110,253,0.12); color: #0d6efd; display:flex; align-items:center; justify-content:center; font-size:1.3rem;">
						<i class="fa fa-couch"></i>
					</div>
				</div>
			</div>
		</div>

		<div class="col-md-4 mb-3">
			<div class="card p-3 border-0 shadow-sm" style="border-radius:12px;">
				<div class="d-flex align-items-center justify-content-between">
					<div>
						<span class="text-muted small font-weight-bold text-uppercase">Total Seating Capacity</span>
						<h3 class="font-weight-bold text-success mt-1 mb-0"><?php echo $total_capacity; ?></h3>
						<small class="text-success font-weight-bold"><i class="fa fa-users mr-1"></i>Total Cinema Seats</small>
					</div>
					<div style="width: 46px; height: 46px; border-radius: 12px; background: rgba(25,135,84,0.12); color: #198754; display:flex; align-items:center; justify-content:center; font-size:1.3rem;">
						<i class="fa fa-chair"></i>
					</div>
				</div>
			</div>
		</div>
	</div>

	<!-- Tables Row -->
	<div class="row">
		<!-- Theaters Column -->
		<div class="col-lg-5 mb-4">
			<div class="card border-0 shadow-sm" style="border-radius: 14px; overflow: hidden;">
				<div class="card-header bg-white py-3 border-0 d-flex justify-content-between align-items-center">
					<h5 class="mb-0 font-weight-bold text-dark"><i class="fa fa-tv mr-2 text-primary"></i>Theaters & Screens</h5>
					<span class="badge badge-pill badge-primary"><?php echo count($theaters_data); ?> Halls</span>
				</div>
				<div class="card-body p-0">
					<div class="table-responsive">
						<table class="table table-hover mb-0">
							<thead class="thead-light">
								<tr>
									<th class="text-center" style="width: 50px;">#</th>
									<th>Screen / Hall Name</th>
									<th class="text-center" style="width: 120px;">Action</th>
								</tr>
							</thead>
							<tbody>
								<?php 
								$ti = 1;
								foreach ($theaters_data as $t): 
									$tid = (int)$t['id'];
								?>
								<tr>
									<td class="text-center font-weight-bold text-muted"><?php echo $ti++; ?></td>
									<td>
										<span class="font-weight-bold text-dark d-block">
											<i class="fa fa-video mr-1 text-purple" style="color:#6f42c1;"></i>
											<?php echo htmlspecialchars($t['name']); ?>
										</span>
									</td>
									<td class="text-center">
										<div class="btn-group btn-group-sm">
											<button type="button" class="btn btn-outline-primary edit_theater" data-id="<?php echo $tid; ?>" title="Edit">
												<i class="fa fa-edit"></i>
											</button>
											<button type="button" class="btn btn-outline-danger delete_theater" data-id="<?php echo $tid; ?>" data-name="<?php echo htmlspecialchars($t['name']); ?>" title="Delete">
												<i class="fa fa-trash"></i>
											</button>
										</div>
									</td>
								</tr>
								<?php endforeach; ?>
							</tbody>
						</table>
					</div>
				</div>
			</div>
		</div>

		<!-- Seat Groups Column -->
		<div class="col-lg-7 mb-4">
			<div class="card border-0 shadow-sm" style="border-radius: 14px; overflow: hidden;">
				<div class="card-header bg-white py-3 border-0 d-flex justify-content-between align-items-center">
					<h5 class="mb-0 font-weight-bold text-dark"><i class="fa fa-chair mr-2 text-purple" style="color:#6f42c1;"></i>Seat Groups & Counts</h5>
					<span class="badge badge-pill badge-purple text-white" style="background:#6f42c1;"><?php echo count($seats_data); ?> Groups</span>
				</div>
				<div class="card-body p-0">
					<div class="table-responsive">
						<table class="table table-hover mb-0">
							<thead class="thead-light">
								<tr>
									<th class="text-center" style="width: 50px;">#</th>
									<th>Theater</th>
									<th>Group Name</th>
									<th class="text-center">Capacity</th>
									<th class="text-center" style="width: 120px;">Action</th>
								</tr>
							</thead>
							<tbody>
								<?php 
								$si = 1;
								foreach ($seats_data as $s): 
									$sid = (int)$s['id'];
									$tname = !empty($s['theater']) ? $s['theater'] : 'Theater 1';
									$gname = !empty($s['seat_group']) ? $s['seat_group'] : 'Box 1';
									$count = (int)($s['seat_count'] ?? 0);
								?>
								<tr>
									<td class="text-center font-weight-bold text-muted"><?php echo $si++; ?></td>
									<td>
										<span class="badge badge-dark px-2 py-1">
											<i class="fa fa-tv mr-1 text-warning"></i><?php echo htmlspecialchars($tname); ?>
										</span>
									</td>
									<td>
										<span class="badge badge-light border text-dark font-weight-bold px-2 py-1">
											<i class="fa fa-couch mr-1 text-primary"></i><?php echo htmlspecialchars($gname); ?>
										</span>
									</td>
									<td class="text-center">
										<span class="badge badge-success px-3 py-1 font-weight-bold">
											<?php echo $count; ?> Seats
										</span>
									</td>
									<td class="text-center">
										<div class="btn-group btn-group-sm">
											<button type="button" class="btn btn-outline-primary edit_seat" data-id="<?php echo $sid; ?>" title="Edit">
												<i class="fa fa-edit"></i>
											</button>
											<button type="button" class="btn btn-outline-danger delete_seat" data-id="<?php echo $sid; ?>" data-name="<?php echo htmlspecialchars($gname); ?>" title="Delete">
												<i class="fa fa-trash"></i>
											</button>
										</div>
									</td>
								</tr>
								<?php endforeach; ?>
							</tbody>
						</table>
					</div>
				</div>
			</div>
		</div>
	</div>

</div>

<script>
	$('#new_theater').click(function(){
		uni_modal('<i class="fa fa-tv mr-1"></i> New Theater Screen', 'manage_theater.php');
	});
	$('#new_group').click(function(){
		uni_modal('<i class="fa fa-chair mr-1"></i> New Seat Group', 'manage_seat.php');
	});
	$('.edit_theater').click(function(){
		uni_modal('<i class="fa fa-edit mr-1"></i> Edit Theater Screen', 'manage_theater.php?id=' + $(this).attr('data-id'));
	});
	$('.delete_theater').click(function(){
		var id = $(this).attr('data-id');
		var name = $(this).attr('data-name');
		_conf('Are you sure you want to delete theater <b>' + name + '</b>?', 'delete_theater_action', [id]);
	});
	$('.edit_seat').click(function(){
		uni_modal('<i class="fa fa-edit mr-1"></i> Edit Seat Group', 'manage_seat.php?id=' + $(this).attr('data-id'));
	});
	$('.delete_seat').click(function(){
		var id = $(this).attr('data-id');
		var name = $(this).attr('data-name');
		_conf('Are you sure you want to delete seat group <b>' + name + '</b>?', 'delete_seat_action', [id]);
	});

	function delete_theater_action(id){
		start_load();
		$.ajax({
			url: 'ajax.php?action=delete_theater',
			method: 'POST',
			data: { id: id },
			error: function(err){ console.log(err); end_load(); },
			success: function(resp){
				if(resp == 1){
					alert_toast('Theater successfully deleted.', 'success');
					setTimeout(function(){ location.reload(); }, 1000);
				} else {
					end_load();
					alert_toast('Failed to delete theater.', 'danger');
				}
			}
		});
	}

	function delete_seat_action(id){
		start_load();
		$.ajax({
			url: 'ajax.php?action=delete_seat',
			method: 'POST',
			data: { id: id },
			error: function(err){ console.log(err); end_load(); },
			success: function(resp){
				if(resp == 1){
					alert_toast('Seat group successfully deleted.', 'success');
					setTimeout(function(){ location.reload(); }, 1000);
				} else {
					end_load();
					alert_toast('Failed to delete seat group.', 'danger');
				}
			}
		});
	}
</script>
