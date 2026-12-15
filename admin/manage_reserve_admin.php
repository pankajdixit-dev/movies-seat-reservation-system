<?php 
include 'db_connect.php'; 
?>
<div class="container-fluid">
	<form action="" id="manage-reserve-admin">
		<input type="hidden" name="id" value="">
		
		<div class="row">
			<div class="col-md-6 form-group">
				<label class="control-label font-weight-bold"><i class="fa fa-film text-danger mr-1"></i> Select Movie</label>
				<select name="movie_id" id="movie_id" class="custom-select custom-select-sm" required>
					<option value="">-- Choose Movie --</option>
					<?php 
					$m_res = ($conn && method_exists($conn, 'query')) ? $conn->query("SELECT id, title, duration FROM movies ORDER BY title ASC") : false;
					$has_movies = false;
					if ($m_res && is_object($m_res) && method_exists($m_res, 'fetch_assoc')) {
						while($m_row = $m_res->fetch_assoc()) {
							$has_movies = true;
							echo '<option value="'.$m_row['id'].'">'.htmlspecialchars($m_row['title']).' ('.$m_row['duration'].' hrs)</option>';
						}
					}
					if (!$has_movies) {
						$fallback_movies = [
							1 => 'The Matrix (2.5 hrs)',
							4 => 'The Wolf of Wall Street (3.75 hrs)',
							5 => 'Greatest Showman (3.0 hrs)',
							6 => 'Jaws (2.75 hrs)',
							7 => 'Extractions (3.0 hrs)',
							8 => 'Avengers End Game (3.0 hrs)',
							9 => 'White House Down (3.0 hrs)'
						];
						foreach ($fallback_movies as $f_id => $f_title) {
							echo '<option value="'.$f_id.'">'.htmlspecialchars($f_title).'</option>';
						}
					}
					?>
				</select>
			</div>

			<div class="col-md-6 form-group">
				<label class="control-label font-weight-bold"><i class="fa fa-couch text-primary mr-1"></i> Theater & Seat Group</label>
				<select name="seat_group" id="seat_group" class="custom-select custom-select-sm" required>
					<option value="">-- Choose Theater / Group --</option>
					<?php 
					$ts_res = ($conn && method_exists($conn, 'query')) ? $conn->query("SELECT ts.id, ts.seat_group, ts.seat_count, t.name as theater FROM theater_settings ts LEFT JOIN theater t ON t.id = ts.theater_id ORDER BY t.name ASC, ts.seat_group ASC") : false;
					$has_ts = false;
					if ($ts_res && is_object($ts_res) && method_exists($ts_res, 'fetch_assoc')) {
						while($ts_row = $ts_res->fetch_assoc()) {
							$has_ts = true;
							$tname = !empty($ts_row['theater']) ? $ts_row['theater'] : 'Theater 1';
							echo '<option value="'.$ts_row['id'].'">'.htmlspecialchars($tname.' - '.$ts_row['seat_group'].' ('.$ts_row['seat_count'].' seats)').'</option>';
						}
					}
					if (!$has_ts) {
						echo '<option value="4">3D - Box 1 (30 seats)</option>';
						echo '<option value="5">3D - Box 2 (30 seats)</option>';
						echo '<option value="2">Theater 1 - Box 1 (20 seats)</option>';
						echo '<option value="3">Theater 1 - Box 2 (30 seats)</option>';
						echo '<option value="1">3D - VIP Lounge (25 seats)</option>';
					}
					?>
				</select>
			</div>
		</div>

		<div class="row">
			<div class="col-md-6 form-group">
				<label class="control-label font-weight-bold">First Name</label>
				<input type="text" name="firstname" class="form-control form-control-sm" placeholder="e.g. Rahul" required>
			</div>
			<div class="col-md-6 form-group">
				<label class="control-label font-weight-bold">Last Name</label>
				<input type="text" name="lastname" class="form-control form-control-sm" placeholder="e.g. Sharma" required>
			</div>
		</div>

		<div class="row">
			<div class="col-md-6 form-group">
				<label class="control-label font-weight-bold">Contact Number</label>
				<input type="text" name="contact_no" class="form-control form-control-sm" placeholder="+91 98765 43210" required>
			</div>
			<div class="col-md-6 form-group">
				<label class="control-label font-weight-bold">Number of Seats (Qty)</label>
				<input type="number" name="qty" class="form-control form-control-sm" min="1" max="15" value="2" required>
			</div>
		</div>

		<div class="row">
			<div class="col-md-6 form-group">
				<label class="control-label font-weight-bold"><i class="fa fa-calendar-alt text-info mr-1"></i> Show Date</label>
				<input type="date" name="date" class="form-control form-control-sm" value="<?php echo date('Y-m-d') ?>" required>
			</div>
			<div class="col-md-6 form-group">
				<label class="control-label font-weight-bold"><i class="fa fa-clock text-warning mr-1"></i> Show Time</label>
				<input type="time" name="time" class="form-control form-control-sm" value="<?php echo date('H:i', strtotime('+1 hour')) ?>" required>
			</div>
		</div>
		
		<div id="msg" class="form-group mb-0"></div>
	</form>
</div>

<script>
	$('#manage-reserve-admin').submit(function(e){
		e.preventDefault();
		$('#msg').html('');
		start_load();
		$.ajax({
			url: 'ajax.php?action=save_reserve',
			method: 'POST',
			data: $(this).serialize(),
			error: function(err){
				console.log(err);
				end_load();
				alert_toast("An error occurred. Please try again.", "danger");
			},
			success: function(resp){
				if(resp == 1){
					alert_toast("Reservation successfully confirmed!", "success");
					setTimeout(function(){
						location.reload();
					}, 1000);
				} else {
					$('#msg').html('<div class="alert alert-danger py-2 px-3 small"><i class="fa fa-exclamation-triangle mr-1"></i> Failed to save reservation. Check fields.</div>');
					end_load();
				}
			}
		});
	});
</script>
