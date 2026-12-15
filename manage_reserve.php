<?php
include_once 'admin/db_connect.php';

$theater_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$mid = isset($_GET['mid']) ? (int)$_GET['mid'] : 0;

$seat_group = array();
$seat_count = array();

if ($conn && method_exists($conn, 'query') && $theater_id > 0) {
    $ts = @$conn->query("SELECT * FROM theater_settings WHERE theater_id=" . $theater_id);
    if ($ts && is_object($ts) && method_exists($ts, 'fetch_assoc')) {
        while($row = $ts->fetch_assoc()){
            $seat_group[$row['id']] = $row['seat_group'];
            $seat_count[$row['id']] = $row['seat_count'];
        }
    }
}

// Fallback if empty
if (empty($seat_group)) {
    $seat_group = [1 => 'Box 1 (VIP Recliners)', 2 => 'Box 2 (Executive Lounge)', 3 => 'Balcony Prime'];
    $seat_count = [1 => 20, 2 => 30, 3 => 45];
}
?>

<div class="row">
	<div class="form-group col-md-5">
		<label class="text-light small font-weight-bold">Select Seat Category</label>
		<select name="seat_group" id="seat_group" class="custom-select" required style="background:#0b0f19; color:#fff; border:1px solid var(--cinema-border);">
			<option value="">-- Choose Category --</option>
			<?php foreach($seat_group as $k => $v): ?>
				<option value="<?php echo $k ?>" data-count="<?php echo $seat_count[$k] ?>"><?php echo htmlspecialchars($v) ?></option>
			<?php endforeach; ?>
		</select>
		<div id="display-count" class="mt-2 text-warning font-weight-bold small"></div>
	</div>

	<div class="form-group col-md-3">
		<label class="text-light small font-weight-bold">Tickets Count</label>
		<input type="number" name="qty" id="qty" class="form-control" min="1" max="10" value="1" required style="background:#0b0f19; color:#fff; border:1px solid var(--cinema-border);">
	</div>

	<div class="form-group col-md-4">
		<label class="text-light small font-weight-bold">Show Date</label>
		<select name="date" id="date" class="custom-select" style="background:#0b0f19; color:#fff; border:1px solid var(--cinema-border);">
			<?php 
				for($i = 0; $i < 7; $i++) {
					$curr = strtotime(date('Y-m-d').' +'.$i.' days');
					echo "<option value='".date('Y-m-d', $curr)."'>".date('D, M d, Y', $curr)."</option>";
				}
			?>
		</select>
	</div>
</div>

<div class="row">
	<div class="form-group col-md-6">
		<label class="text-light small font-weight-bold">Showtime</label>
		<select name="time" id="time" class="custom-select" style="background:#0b0f19; color:#fff; border:1px solid var(--cinema-border);">
			<option value="10:00:00">10:00 AM (Morning Show)</option>
			<option value="01:30:00" selected>01:30 PM (Matinee Show)</option>
			<option value="05:15:00">05:15 PM (Evening Show)</option>
			<option value="09:00:00">09:00 PM (Night Show)</option>
			<option value="11:45:00">11:45 PM (Late Night IMAX)</option>
		</select>
	</div>
</div>

<script>
	$('#seat_group').change(function(){
		var count = $(this).find('option[value="'+$(this).val()+'"]').attr('data-count');
		if(count !== undefined && count !== '') {
			$('#display-count').html('<i class="fas fa-couch mr-1"></i> ' + count + ' Seats Available in this section');
			$('#qty').removeAttr('max').attr('max', count);
		} else {
			$('#display-count').html('');
		}
	});
</script>
