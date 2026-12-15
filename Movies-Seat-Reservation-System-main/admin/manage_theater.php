<?php 
include 'db_connect.php';
$meta = array();
if(isset($_GET['id']) && $conn && method_exists($conn, 'query')){
	$mov = $conn->query("SELECT * FROM theater where id =".(int)$_GET['id']);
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
		<form id="manage-theater">
			<div class="form-group">
				<input type="hidden" name="id" value="<?php echo isset($_GET['id']) ? htmlspecialchars($_GET['id']) : '' ?>">
				<label for="" class="control-label">Theater Name</label>
				<input type="text" name="name" required="" class="form-control" value="<?php echo isset($meta['name']) ? htmlspecialchars($meta['name']) : '' ?>">
			</div>
			
		</form>
	</div>
</div>

<script>
	$('#manage-theater').submit(function(e){
		e.preventDefault()
		start_load()
		$.ajax({
			url:'ajax.php?action=save_theater',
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
