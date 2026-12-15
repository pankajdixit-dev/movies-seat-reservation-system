<?php 
include 'db_connect.php';
$meta = array();
if(isset($_GET['id']) && $conn && method_exists($conn, 'query')){
	$mov = $conn->query("SELECT * FROM theater_settings where id =".(int)$_GET['id']);
	if($mov && is_object($mov) && method_exists($mov, 'fetch_array') && $mov->num_rows > 0){
		$row = $mov->fetch_array();
		if($row){
			foreach($row as $k => $v){
				$meta[$k] = $v;
			}
		}
	}
}

?>

<div class="container-fluid">
	<div class="col-lg-12">
		<form id="manage-seat">
			<div class="form-group">
				<input type="hidden" name="id" value="<?php echo isset($_GET['id']) ? htmlspecialchars($_GET['id']) : '' ?>">
				<label for="" class="control-label">Theater Name</label>
				<select name="theater_id" required="" class="custom-select browser-default" >
					<option value="">-- Select Theater --</option>
					<?php 
					if ($conn && method_exists($conn, 'query')):
						$theater = $conn->query("SELECT * FROM theater order by name asc");
						if ($theater && is_object($theater) && method_exists($theater, 'fetch_assoc')):
							while($row = $theater->fetch_assoc()):
					?>
					<option value="<?php echo $row['id'] ?>" <?php echo isset($meta['theater_id']) && $meta['theater_id'] == $row['id'] ? 'selected' :'' ?>><?php echo htmlspecialchars($row['name']) ?></option>
					<?php 
							endwhile;
						endif;
					endif;
					?>
				</select>
			</div>

			<div class="form-group">
				<label for="" class="control-label">Group Name</label>
				<input type="text" name="seat_group" class="form-control" required value="<?php echo isset($meta['seat_group']) ? htmlspecialchars($meta['seat_group']) : '' ?>">
			</div>
			<div class="form-group">
				<label for="" class="control-label">Seat Count</label>
				<input type="number" name="seat_count" min="1" class="form-control text-right" required value="<?php echo isset($meta['seat_count']) ? htmlspecialchars((string)$meta['seat_count']) : '' ?>">
			</div>
			
		</form>
	</div>
</div>

<script>
	$('#manage-seat').submit(function(e){
		e.preventDefault()
		start_load()
		$.ajax({
			url:'ajax.php?action=save_seat',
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
					alert_toast('Data successfully saved.','success')
					setTimeout(function(){
						location.reload()
					},1500)
				}
			}
		})

	})
</script>
