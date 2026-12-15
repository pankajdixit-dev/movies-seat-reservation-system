<?php 
include_once 'db_connect.php'; 

// Fetch movies with auto-seed fallback
$movie_data = [];
if ($conn && method_exists($conn, 'query')) {
    $qry = @$conn->query("SELECT * FROM movies ORDER BY id DESC");
    if ($qry && is_object($qry) && method_exists($qry, 'fetch_assoc')) {
        while ($row = $qry->fetch_assoc()) {
            $movie_data[] = $row;
        }
    }
}

// Fallback auto-seed if table is empty
if (empty($movie_data)) {
    if ($conn && method_exists($conn, 'query')) {
        @$conn->query("INSERT INTO movies (id, title, cover_img, description, duration, date_showing, end_date, trailer_yt_link) VALUES 
            (1, 'The Matrix', '1600221180_matrix.jpg', 'A computer hacker learns from mysterious rebels about the true nature of his reality.', 2.5, '2026-01-01', '2030-12-31', 'https://www.youtube.com/watch?v=vKQi3bBA1y8'),
            (4, 'The Wolf of Wall Street', '1600221240_img 2.jpg', 'Based on the true story of Jordan Belfort, from his rise to a wealthy stock-broker to his fall.', 3.75, '2026-01-01', '2030-12-31', 'https://www.youtube.com/watch?v=iszwuX1AK6A'),
            (5, 'Greatest Showman', '1600221900_images.jpg', 'Celebrates the birth of show business and tells of a visionary who created a spectacle.', 3.0, '2026-01-01', '2030-12-31', 'https://www.youtube.com/watch?v=AXCTMGYUg9A'),
            (6, 'Jaws', '1600221900_download.jpg', 'When a killer shark unleashes chaos on a beach community, heroes embark on an epic hunt.', 2.75, '2026-01-01', '2030-12-31', 'https://www.youtube.com/watch?v=U1Fu_sZ744A'),
            (7, 'Extractions', '1600222080_extraction-20200423134825-19294.jpg', 'Tyler Rake, a fearless mercenary, embarks on a deadly extraction in Dhaka.', 3.0, '2026-01-01', '2030-12-31', 'https://www.youtube.com/watch?v=L6P3nI6VnlY'),
            (8, 'Avengers End Game', '1600222200_avengersendgame-20190417122917-18221.jpg', 'The universe is in ruins. The remaining Avengers assemble once more to reverse Thanos actions.', 3.0, '2026-01-01', '2030-12-31', 'https://www.youtube.com/watch?v=TcMBFSGVi1c'),
            (9, 'White House Down', '1600237980_download (1).jpg', 'A Capitol police officer springs into action to save his daughter and protect the president.', 3.0, '2026-01-01', '2030-12-31', 'https://www.youtube.com/watch?v=4AXbiCPhXTo')");

        $qry = @$conn->query("SELECT * FROM movies ORDER BY id DESC");
        if ($qry && is_object($qry) && method_exists($qry, 'fetch_assoc')) {
            while ($row = $qry->fetch_assoc()) {
                $movie_data[] = $row;
            }
        }
    }

    if (empty($movie_data)) {
        $movie_data = [
            ['id' => 1, 'title' => 'The Matrix', 'cover_img' => '1600221180_matrix.jpg', 'description' => 'A computer hacker learns from mysterious rebels about reality.', 'duration' => 2.5, 'date_showing' => '2026-01-01', 'end_date' => '2030-12-31', 'trailer_yt_link' => 'https://www.youtube.com/watch?v=vKQi3bBA1y8'],
            ['id' => 8, 'title' => 'Avengers End Game', 'cover_img' => '1600222200_avengersendgame-20190417122917-18221.jpg', 'description' => 'The universe is in ruins. The Avengers assemble once more.', 'duration' => 3.0, 'date_showing' => '2026-01-01', 'end_date' => '2030-12-31', 'trailer_yt_link' => 'https://www.youtube.com/watch?v=TcMBFSGVi1c'],
            ['id' => 7, 'title' => 'Extractions', 'cover_img' => '1600222080_extraction-20200423134825-19294.jpg', 'description' => 'Tyler Rake embarks on a deadly extraction.', 'duration' => 3.0, 'date_showing' => '2026-01-01', 'end_date' => '2030-12-31', 'trailer_yt_link' => 'https://www.youtube.com/watch?v=L6P3nI6VnlY'],
            ['id' => 4, 'title' => 'The Wolf of Wall Street', 'cover_img' => '1600221240_img 2.jpg', 'description' => 'Based on the true story of Jordan Belfort.', 'duration' => 3.75, 'date_showing' => '2026-01-01', 'end_date' => '2030-12-31', 'trailer_yt_link' => 'https://www.youtube.com/watch?v=iszwuX1AK6A'],
            ['id' => 5, 'title' => 'Greatest Showman', 'cover_img' => '1600221900_images.jpg', 'description' => 'Celebrates the birth of show business.', 'duration' => 3.0, 'date_showing' => '2026-01-01', 'end_date' => '2030-12-31', 'trailer_yt_link' => 'https://www.youtube.com/watch?v=AXCTMGYUg9A'],
            ['id' => 6, 'title' => 'Jaws', 'cover_img' => '1600221900_download.jpg', 'description' => 'When a killer shark unleashes chaos on a beach community.', 'duration' => 2.75, 'date_showing' => '2026-01-01', 'end_date' => '2030-12-31', 'trailer_yt_link' => 'https://www.youtube.com/watch?v=U1Fu_sZ744A'],
            ['id' => 9, 'title' => 'White House Down', 'cover_img' => '1600237980_download (1).jpg', 'description' => 'A Capitol police officer protects the president.', 'duration' => 3.0, 'date_showing' => '2026-01-01', 'end_date' => '2030-12-31', 'trailer_yt_link' => 'https://www.youtube.com/watch?v=4AXbiCPhXTo']
        ];
    }
}

// Compute counts
$showing_count = 0;
$upcoming_count = 0;
$ended_count = 0;
$today_ts = strtotime(date('Y-m-d'));

foreach ($movie_data as $m) {
    $s_ts = strtotime($m['date_showing'] ?? '2026-01-01');
    $e_ts = strtotime($m['end_date'] ?? '2030-12-31');
    if ($today_ts < $s_ts) {
        $upcoming_count++;
    } elseif ($today_ts <= $e_ts) {
        $showing_count++;
    } else {
        $ended_count++;
    }
}
?>

<style>
	.movie-poster-thumb {
		width: 48px;
		height: 68px;
		border-radius: 6px;
		object-fit: cover;
		background: #111827;
		box-shadow: 0 3px 8px rgba(0,0,0,0.15);
	}
	.stat-card-movie {
		border-radius: 12px;
		border: 1px solid rgba(0,0,0,0.06);
		background: #ffffff;
		box-shadow: 0 4px 15px rgba(0,0,0,0.04);
		transition: transform 0.2s ease, box-shadow 0.2s ease;
	}
	.stat-card-movie:hover {
		transform: translateY(-3px);
		box-shadow: 0 8px 25px rgba(0,0,0,0.08);
	}
	.btn-action-edit {
		background: rgba(13, 110, 253, 0.08);
		color: #0d6efd;
		border: 1px solid rgba(13, 110, 253, 0.2);
		border-radius: 6px;
		font-weight: 600;
		font-size: 0.8rem;
		padding: 4px 10px;
	}
	.btn-action-edit:hover { background: #0d6efd; color: #fff; }
	.btn-action-del-movie {
		background: rgba(220, 53, 69, 0.08);
		color: #dc3545;
		border: 1px solid rgba(220, 53, 69, 0.2);
		border-radius: 6px;
		font-weight: 600;
		font-size: 0.8rem;
		padding: 4px 10px;
	}
	.btn-action-del-movie:hover { background: #dc3545; color: #fff; }
</style>

<div class="container-fluid py-4">
	
	<!-- Top Title & Toolbar -->
	<div class="row align-items-center mb-4">
		<div class="col-lg-6 col-md-12 mb-3 mb-lg-0">
			<div class="d-flex align-items-center">
				<div class="mr-3" style="width: 48px; height: 48px; border-radius: 12px; background: linear-gradient(135deg, #0d6efd, #0b5ed7); display: flex; align-items: center; justify-content: center; color: white; font-size: 1.4rem; box-shadow: 0 4px 12px rgba(13,110,253,0.3);">
					<i class="fa fa-film"></i>
				</div>
				<div>
					<h3 class="font-weight-bold text-dark mb-0">Movie Catalog</h3>
					<p class="text-muted small mb-0">Manage movie titles, posters, runtimes, show schedules, and trailers</p>
				</div>
			</div>
		</div>
		<div class="col-lg-6 col-md-12 text-lg-right">
			<button class="btn btn-primary px-3 shadow-sm font-weight-bold" type="button" id="new_movie">
				<i class="fa fa-plus-circle mr-1"></i> Add New Movie
			</button>
			<button class="btn btn-light border px-3 ml-2" type="button" onclick="location.reload()" title="Refresh List">
				<i class="fa fa-sync-alt text-muted"></i>
			</button>
		</div>
	</div>

	<!-- Top Stats Cards -->
	<div class="row mb-4">
		<div class="col-xl-3 col-md-6 mb-3">
			<div class="card stat-card-movie p-3">
				<div class="d-flex align-items-center justify-content-between">
					<div>
						<span class="text-muted font-weight-bold small text-uppercase">Total Catalog</span>
						<h3 class="font-weight-bold text-dark mt-1 mb-0"><?php echo count($movie_data); ?></h3>
						<small class="text-muted"><i class="fa fa-layer-group mr-1"></i>Movies in library</small>
					</div>
					<div style="width: 48px; height: 48px; border-radius: 12px; background: rgba(13,110,253,0.12); color: #0d6efd; display: flex; align-items: center; justify-content: center; font-size: 1.3rem;">
						<i class="fa fa-video"></i>
					</div>
				</div>
			</div>
		</div>

		<div class="col-xl-3 col-md-6 mb-3">
			<div class="card stat-card-movie p-3">
				<div class="d-flex align-items-center justify-content-between">
					<div>
						<span class="text-muted font-weight-bold small text-uppercase">Now Showing</span>
						<h3 class="font-weight-bold text-success mt-1 mb-0"><?php echo $showing_count; ?></h3>
						<small class="text-success font-weight-bold"><i class="fa fa-check-circle mr-1"></i>Active in theaters</small>
					</div>
					<div style="width: 48px; height: 48px; border-radius: 12px; background: rgba(25,135,84,0.12); color: #198754; display: flex; align-items: center; justify-content: center; font-size: 1.3rem;">
						<i class="fa fa-play-circle"></i>
					</div>
				</div>
			</div>
		</div>

		<div class="col-xl-3 col-md-6 mb-3">
			<div class="card stat-card-movie p-3">
				<div class="d-flex align-items-center justify-content-between">
					<div>
						<span class="text-muted font-weight-bold small text-uppercase">Upcoming</span>
						<h3 class="font-weight-bold text-warning mt-1 mb-0"><?php echo $upcoming_count; ?></h3>
						<small class="text-muted"><i class="fa fa-clock mr-1"></i>Coming soon</small>
					</div>
					<div style="width: 48px; height: 48px; border-radius: 12px; background: rgba(255,193,7,0.12); color: #ffc107; display: flex; align-items: center; justify-content: center; font-size: 1.3rem;">
						<i class="fa fa-hourglass-half"></i>
					</div>
				</div>
			</div>
		</div>

		<div class="col-xl-3 col-md-6 mb-3">
			<div class="card stat-card-movie p-3">
				<div class="d-flex align-items-center justify-content-between">
					<div>
						<span class="text-muted font-weight-bold small text-uppercase">Ended</span>
						<h3 class="font-weight-bold text-muted mt-1 mb-0"><?php echo $ended_count; ?></h3>
						<small class="text-muted"><i class="fa fa-history mr-1"></i>Past screenings</small>
					</div>
					<div style="width: 48px; height: 48px; border-radius: 12px; background: rgba(108,117,125,0.12); color: #6c757d; display: flex; align-items: center; justify-content: center; font-size: 1.3rem;">
						<i class="fa fa-archive"></i>
					</div>
				</div>
			</div>
		</div>
	</div>

	<!-- Movies Table Card -->
	<div class="row">
		<div class="col-12">
			<div class="card border-0 shadow-sm" style="border-radius: 14px; overflow: hidden;">
				<div class="card-header bg-white py-3 border-0 d-flex align-items-center justify-content-between">
					<h5 class="mb-0 font-weight-bold text-dark"><i class="fa fa-list mr-2 text-primary"></i>All Movie Entries</h5>
					<span class="badge badge-pill badge-primary px-3 py-1"><?php echo count($movie_data); ?> Titles</span>
				</div>

				<div class="card-body p-0">
					<div class="table-responsive">
						<table class="table table-hover mb-0" id="movies-table">
							<thead class="thead-light">
								<tr>
									<th class="text-center" style="width: 60px;">#</th>
									<th style="width: 80px;">Poster</th>
									<th>Title & Details</th>
									<th>Duration</th>
									<th>Showing Period</th>
									<th class="text-center">Status</th>
									<th class="text-center" style="width: 160px;">Action</th>
								</tr>
							</thead>
							<tbody>
								<?php 
								$i = 1;
								foreach ($movie_data as $row): 
									$m_id = (int)$row['id'];
									$dur = !empty($row['duration']) ? $row['duration'] : '2.5';
									$s_date = !empty($row['date_showing']) ? $row['date_showing'] : '2026-01-01';
									$e_date = !empty($row['end_date']) ? $row['end_date'] : '2030-12-31';
									$s_ts = strtotime($s_date);
									$e_ts = strtotime($e_date);
									$cover = !empty($row['cover_img']) ? $row['cover_img'] : '1600221180_matrix.jpg';
									$trailer = !empty($row['trailer_yt_link']) ? $row['trailer_yt_link'] : '';
								?>
								<tr>
									<td class="text-center font-weight-bold text-muted"><?php echo $i++; ?></td>
									<td>
										<img src="../assets/img/<?php echo htmlspecialchars($cover); ?>" class="movie-poster-thumb" onerror="this.onerror=null;this.src='https://images.unsplash.com/photo-1489599849927-2ee91cede3ba?w=100&q=80'" alt="Cover">
									</td>
									<td>
										<h6 class="mb-1 font-weight-bold text-dark"><?php echo htmlspecialchars(ucwords($row['title'])); ?></h6>
										<p class="small text-muted mb-0" style="display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden; max-width: 380px;">
											<?php echo htmlspecialchars($row['description'] ?? ''); ?>
										</p>
										<?php if(!empty($trailer)): ?>
											<a href="<?php echo htmlspecialchars($trailer); ?>" target="_blank" class="small text-danger font-weight-bold mt-1 d-inline-block">
												<i class="fab fa-youtube mr-1"></i> Watch Trailer
											</a>
										<?php endif; ?>
									</td>
									<td>
										<span class="badge badge-light border text-dark px-2 py-1">
											<i class="far fa-clock mr-1 text-primary"></i><?php echo htmlspecialchars($dur); ?> hrs
										</span>
									</td>
									<td>
										<div class="small font-weight-bold text-dark">
											<i class="fa fa-calendar-check text-success mr-1"></i><?php echo date('M d, Y', $s_ts); ?>
										</div>
										<div class="small text-muted">
											<i class="fa fa-calendar-times text-danger mr-1"></i>To: <?php echo date('M d, Y', $e_ts); ?>
										</div>
									</td>
									<td class="text-center">
										<?php if($today_ts < $s_ts): ?>
											<span class="badge badge-warning px-2 py-1"><i class="fa fa-clock mr-1"></i> Upcoming</span>
										<?php elseif($today_ts <= $e_ts): ?>
											<span class="badge badge-success px-2 py-1"><i class="fa fa-check-circle mr-1"></i> Showing</span>
										<?php else: ?>
											<span class="badge badge-secondary px-2 py-1"><i class="fa fa-history mr-1"></i> Ended</span>
										<?php endif; ?>
									</td>
									<td class="text-center">
										<button type="button" class="btn btn-action-edit mr-1 edit_movie" data-id="<?php echo $m_id; ?>" title="Edit Movie">
											<i class="fa fa-edit mr-1"></i> Edit
										</button>
										<button type="button" class="btn btn-action-del-movie delete_movie" data-id="<?php echo $m_id; ?>" data-title="<?php echo htmlspecialchars($row['title']); ?>" title="Delete Movie">
											<i class="fa fa-trash-alt"></i>
										</button>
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
	$(document).ready(function(){
		if ($.fn.dataTable) {
			if ($.fn.DataTable.isDataTable('#movies-table')) {
				$('#movies-table').DataTable().destroy();
			}
			$('#movies-table').DataTable({
				"pageLength": 10,
				"language": {
					"search": "_INPUT_",
					"searchPlaceholder": "Search movie title...",
					"lengthMenu": "Show _MENU_ entries"
				}
			});
		}

		$('#new_movie').click(function(){
			if (typeof uni_modal === 'function') {
				uni_modal('<i class="fa fa-film text-primary mr-1"></i> New Movie Entry', 'manage_movie.php');
			}
		});

		$('.edit_movie').click(function(){
			var id = $(this).attr('data-id');
			if (typeof uni_modal === 'function') {
				uni_modal('<i class="fa fa-edit text-primary mr-1"></i> Edit Movie', 'manage_movie.php?id=' + id);
			}
		});

		$('.delete_movie').click(function(){
			var id = $(this).attr('data-id');
			var title = $(this).attr('data-title');
			if (typeof _conf === 'function') {
				_conf('Are you sure you want to delete <b>' + title + '</b> from catalog?', 'delete_movie_confirm', [id]);
			} else {
				if(confirm('Are you sure you want to delete ' + title + '?')) {
					delete_movie_confirm(id);
				}
			}
		});
	});

	function delete_movie_confirm(id){
		if(typeof start_load === 'function') start_load();
		$.ajax({
			url: 'ajax.php?action=delete_movie',
			method: 'POST',
			data: { id: id },
			error: function(err){
				console.log(err);
				if(typeof end_load === 'function') end_load();
				if(typeof alert_toast === 'function') alert_toast('An error occurred.', 'danger');
			},
			success: function(resp){
				if(resp == 1){
					if(typeof alert_toast === 'function') {
						alert_toast('Movie successfully deleted.', 'success');
					}
					setTimeout(function(){
						location.reload();
					}, 1000);
				} else {
					if(typeof end_load === 'function') end_load();
					if(typeof alert_toast === 'function') alert_toast('Failed to delete movie.', 'danger');
				}
			}
		});
	}
</script>
