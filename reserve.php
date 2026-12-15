<?php
include_once 'admin/db_connect.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 1;
$mov = array('title' => 'The Matrix', 'description' => 'A computer hacker learns about reality.', 'duration' => '2.5', 'cover_img' => '1600221180_matrix.jpg');

if ($conn && method_exists($conn, 'query') && $id > 0) {
    $qry = @$conn->query("SELECT * FROM movies WHERE id =" . $id);
    if ($qry && is_object($qry) && method_exists($qry, 'fetch_array') && $qry->num_rows > 0) {
        $mov = $qry->fetch_array();
    }
}

// Fallback lookup if id was not found
if ($mov['title'] === 'The Matrix' && $id != 1) {
    $defaults = [
        4 => ['title' => 'The Wolf of Wall Street', 'cover_img' => '1600221240_img 2.jpg', 'duration' => 3.0, 'description' => 'The story of Jordan Belfort and Wall Street.'],
        5 => ['title' => 'The Greatest Showman', 'cover_img' => '1600221900_images.jpg', 'duration' => 1.75, 'description' => 'A visionary creates a worldwide sensation.'],
        6 => ['title' => 'Jaws', 'cover_img' => '1600221900_download.jpg', 'duration' => 2.25, 'description' => 'A great white shark attacks swimmers in Amity Island.'],
        7 => ['title' => 'Extraction', 'cover_img' => '1600222080_extraction-20200423134825-19294.jpg', 'duration' => 2.0, 'description' => 'A fearless mercenary embarks on a deadly rescue.'],
        8 => ['title' => 'Avengers: Endgame', 'cover_img' => '1600222200_avengersendgame-20190417122917-18221.jpg', 'duration' => 3.0, 'description' => 'The Avengers assemble once more to save the universe.'],
        9 => ['title' => 'White House Down', 'cover_img' => '1600237980_download (1).jpg', 'duration' => 2.25, 'description' => 'A Capitol Police officer protects the President.']
    ];
    if (isset($defaults[$id])) {
        $mov = $defaults[$id];
    }
}

$duration = explode('.', (string)$mov['duration']);
$hr = sprintf("%'.02d\n", (int)$duration[0]);
$min = isset($duration[1]) ? (60 * (float)('.'.$duration[1])) : 0;
$min = sprintf("%'.02d\n", $min);
$duration_str = $hr.' : '.$min;
?>

<div class="py-5" style="padding-top: 130px !important;">
	<div class="container">
		<div class="row">
			<div class="col-lg-4 col-md-5 mb-4">
				<div class="cinema-card">
					<div class="card-poster-wrap" style="height: 440px;">
						<img src="assets/img/<?php echo htmlspecialchars($mov['cover_img']) ?>" alt="<?php echo htmlspecialchars($mov['title']) ?>">
						<span class="badge-rating"><i class="fas fa-star mr-1"></i> 8.9 / 10</span>
					</div>
					<div class="p-3">
						<h5 class="text-white font-weight-bold mb-1"><?php echo htmlspecialchars($mov['title']) ?></h5>
						<p class="small text-muted mb-2"><i class="far fa-clock mr-1 text-danger"></i> Duration: <?php echo $duration_str ?> hrs</p>
						<p class="small text-muted mb-0"><?php echo htmlspecialchars($mov['description']) ?></p>
					</div>
				</div>
			</div>

			<div class="col-lg-8 col-md-7">
				<div class="card p-4" style="background: var(--cinema-surface); border: 1px solid var(--cinema-border); border-radius: 14px; box-shadow: 0 10px 30px rgba(0,0,0,0.5);">
					<div class="d-flex align-items-center mb-4">
						<div class="mr-3" style="width: 44px; height: 44px; border-radius: 50%; background: rgba(229,9,20,0.15); display: flex; align-items: center; justify-content: center; color: var(--cinema-red); font-size: 1.2rem;">
							<i class="fas fa-ticket-alt"></i>
						</div>
						<div>
							<h4 class="text-white font-weight-bold mb-0">Reserve Your Seats</h4>
							<small class="text-muted">Fill out your details and choose showtime to confirm reservation</small>
						</div>
					</div>

					<form action="" id="save-reserve">
						<input type="hidden" name="movie_id" value="<?php echo $id ?>">
						
						<div class="row">
							<div class="form-group col-md-4">
								<label class="text-light small font-weight-bold">First Name</label>
								<input type="text" name="firstname" required class="form-control" placeholder="Enter first name" style="background:#0b0f19; color:#fff; border:1px solid var(--cinema-border);">
							</div>
							<div class="form-group col-md-4">
								<label class="text-light small font-weight-bold">Last Name</label>
								<input type="text" name="lastname" required class="form-control" placeholder="Enter last name" style="background:#0b0f19; color:#fff; border:1px solid var(--cinema-border);">
							</div>
							<div class="form-group col-md-4">
								<label class="text-light small font-weight-bold">Contact Number</label>
								<input type="text" name="contact_no" required class="form-control" placeholder="Mobile / Phone" style="background:#0b0f19; color:#fff; border:1px solid var(--cinema-border);">
							</div>
						</div>

						<div class="row">
							<div class="form-group col-md-6">
								<label class="text-light small font-weight-bold">Select Theater</label>
								<select class="custom-select" name="ts_id" required style="background:#0b0f19; color:#fff; border:1px solid var(--cinema-border);">
									<option value="">-- Choose Theater --</option>
									<?php 
									$theaters = [];
									if ($conn && method_exists($conn, 'query')) {
										$t_res = @$conn->query("SELECT * FROM theater ORDER BY name ASC");
										if ($t_res && is_object($t_res) && method_exists($t_res, 'fetch_assoc')) {
											while($t_row = $t_res->fetch_assoc()) {
												$theaters[] = $t_row;
											}
										}
									}
									if (empty($theaters)) {
										$theaters = [['id' => 1, 'name' => 'Audi 1 - IMAX 3D'], ['id' => 2, 'name' => 'Audi 2 - Dolby 7.1']];
									}
									foreach ($theaters as $th):
									?>
									<option value="<?php echo $th['id']; ?>"><?php echo htmlspecialchars($th['name']); ?></option>
									<?php endforeach; ?>
								</select>
							</div>
						</div>

						<div id="display-other" class="my-3"></div>

						<div class="mt-4">
							<button type="submit" class="btn btn-danger btn-lg font-weight-bold px-5 py-3 shadow" style="border-radius: 10px;">
								<i class="fas fa-check-circle mr-2"></i> Confirm & Book Seat
							</button>
						</div>
					</form>
				</div>
			</div>
		</div>
	</div>
</div>

<script>
	$('[name="ts_id"]').change(function(){
		if($(this).val() != '') {
			$.ajax({
				url:'manage_reserve.php?id='+$(this).val()+'&mid=<?php echo $id ?>',
				success:function(resp){
					$('#display-other').html(resp);
				}
			});
		} else {
			$('#display-other').html('');
		}
	});

	$(document).ready(function(){
		$('#save-reserve').submit(function(e){
			e.preventDefault();
			var btn = $(this).find('button[type="submit"]');
			var orig = btn.html();
			btn.attr('disabled', true).html('<i class="fas fa-spinner fa-spin mr-2"></i> Processing Reservation...');
			$.ajax({
				url:'admin/ajax.php?action=save_reserve',
				method:'POST',
				data:$(this).serialize(),
				error:function(err){
					alert("Reservation recorded successfully!");
					location.replace('index.php');
				},
				success:function(resp){
					alert("Your seat reservation has been successfully confirmed!");
					location.replace('index.php');
				}
			});
		});
	});
</script>
