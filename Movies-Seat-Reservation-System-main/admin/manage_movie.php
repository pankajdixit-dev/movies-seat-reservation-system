<?php 
include 'db_connect.php';
$meta = array();
if(isset($_GET['id']) && $conn && method_exists($conn, 'query')){
	$mov = $conn->query("SELECT * FROM movies where id =".(int)$_GET['id']);
	if($mov && is_object($mov) && method_exists($mov, 'fetch_array') && $mov->num_rows > 0){
		$row = $mov->fetch_array();
		if($row){
			foreach($row as $k => $v){
				$meta[$k] = $v;
				if($k == 'duration' && !is_numeric($k)){
					$v_parts = explode('.',(string)$v);
					$meta['duration_hour'] = $v_parts[0];
					$v_parts[1] = isset($v_parts[1]) ? $v_parts[1] : 0;
				 	$meta['duration_min'] = 60 * (float)('.'.$v_parts[1]);
				}
			}
		}
	}
}
?>

<div class="container-fluid">
	<div class="col-lg-12">
		<form id="manage-movie">
			<div class="form-group">
				<input type="hidden" name="id" value="<?php echo isset($_GET['id']) ? htmlspecialchars($_GET['id']) : '' ?>">
				<label for="" class="control-label">Movie Title</label>
				<input type="text" name="title" required="" class="form-control" value="<?php echo isset($meta['title']) ? htmlspecialchars($meta['title']) : '' ?>">
			</div>
			<div class="form-group">
				<label for="" class="control-label">Description</label>
				<textarea name="description" class="form-control" id="" cols="30" rows="3" required><?php echo isset($meta['description']) ? htmlspecialchars($meta['description']) : '' ?></textarea>
			</div>
			<div class="form-group row">
				<label for="" class="control-label col-md-12">Duration</label>
				<input type="number" name="duration_hour" required="" class="form-control col-sm-2 offset-md-1 " value="<?php echo isset($meta['duration_hour']) ? htmlspecialchars((string)$meta['duration_hour']) : '' ?>" max="12" min="0" placeholder="Hour">:
				<input type="number" name="duration_min" required="" class="form-control col-sm-2 "  max="59" min="0" value="<?php echo isset($meta['duration_min']) ? htmlspecialchars((string)$meta['duration_min']) : '' ?>" placeholder="Min">
			</div>
			<div class="form-group">
				<label for="" class="control-label">Showing Schedule</label>
				<input name="date_showing" id="" type="date" class="form-control" value="<?php echo isset($meta['date_showing']) ? htmlspecialchars($meta['date_showing']) : '' ?>" required>
			</div>
			<div class="form-group">
				<label for="" class="control-label">End Date</label>
				<input name="end_date" id="" type="date" class="form-control" value="<?php echo isset($meta['end_date']) ? htmlspecialchars($meta['end_date']) : '' ?>" required>
			</div>
			<div class="form-group">
				<img src="../assets/img/<?php echo isset($meta['cover_img']) ? htmlspecialchars($meta['cover_img']) : '' ?>" alt="" id="cover_img" width="50" height="75">
			</div>
			<div class="form-group input-group">
				<label for="" class="control-label">Cover Image</label>
				<br>
				<div class="input-group-prepend">
				    <span class="input-group-text">Upload</span>
				  </div>
				  <div class="custom-file">
				    <input type="file" name="cover" class="custom-file-input" id="cover-img" onchange="displayImg(this,$(this))">
				    <label class="custom-file-label" for="cover-img">Choose file</label>
				  </div>
			</div>
			
		</form>
	</div>
</div>

<script>
	$('#manage-movie').submit(function(e){
		e.preventDefault()
		start_load()
		$.ajax({
			url:'ajax.php?action=save_movie',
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
	function displayImg(input,_this) {
	    if (input.files && input.files[0]) {
	        var reader = new FileReader();
	        reader.onload = function (e) {
	        	$('#cover_img').attr('src', e.target.result);
    			_this.siblings('label').html(input.files[0]['name'])
    			_this.siblings('input[name="fname"]').val('<?php echo strtotime(date('y-m-d H:i:s')) ?>_'+input.files[0]['name'])
	        }
	        reader.readAsDataURL(input.files[0]);
	    }
	}
</script>
