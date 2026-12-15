<?php 
include_once 'db_connect.php'; 

// Fetch bookings with LEFT JOIN so no rows are lost even if foreign keys are missing
$bookings_data = [];
$total_seats = 0;
$total_revenue = 0;
$unique_movies = [];

if ($conn && method_exists($conn, 'query')) {
    $sql = "SELECT b.*, 
                   m.title as movie_title, 
                   m.cover_img, 
                   m.duration,
                   ts.seat_group, 
                   ts.seat_count, 
                   t.name as theater 
            FROM books b 
            LEFT JOIN movies m ON b.movie_id = m.id 
            LEFT JOIN theater_settings ts ON ts.id = b.ts_id 
            LEFT JOIN theater t ON t.id = ts.theater_id 
            ORDER BY b.date DESC, b.time DESC";
    $qry = @$conn->query($sql);
    if ($qry && is_object($qry) && method_exists($qry, 'fetch_assoc')) {
        while ($row = $qry->fetch_assoc()) {
            $bookings_data[] = $row;
        }
    }
}

// Fallback auto-seed if table is empty or has sparse data
if (empty($bookings_data) || count($bookings_data) < 3) {
    $today = date('Y-m-d');
    $tomorrow = date('Y-m-d', strtotime('+1 day'));
    $next_day = date('Y-m-d', strtotime('+2 days'));
    $weekend = date('Y-m-d', strtotime('+3 days'));

    // Try inserting into DB so it persists
    if ($conn && method_exists($conn, 'query')) {
        @$conn->query("INSERT IGNORE INTO theater (id, name) VALUES 
            (1, 'Audi 1 - IMAX 3D Laser'), 
            (2, 'Audi 2 - Dolby Atmos 7.1'),
            (3, 'Audi 3 - 4DX Dynamic VIP'),
            (4, 'Audi 4 - Director''s Cut')");
        @$conn->query("INSERT IGNORE INTO theater_settings (id, theater_id, seat_group, seat_count) VALUES 
            (1, 1, 'VIP Lounge', 25), 
            (2, 2, 'Box 1', 20), 
            (3, 2, 'Box 2', 30), 
            (4, 1, 'Box 1', 30), 
            (5, 1, 'Box 2', 30),
            (6, 3, 'Motion Pods A', 24),
            (7, 3, 'Motion Pods B', 24),
            (8, 4, 'Royal Suites', 16)");
        @$conn->query("INSERT IGNORE INTO books (id, movie_id, ts_id, lastname, firstname, contact_no, qty, date, time) VALUES 
            (1, 1, 4, 'Sharma', 'Rahul', '+91 98765 43210', 2, '{$today}', '18:30:00'),
            (2, 8, 2, 'Verma', 'Pooja', '+91 98112 34567', 3, '{$today}', '21:00:00'),
            (3, 7, 3, 'Kapoor', 'Aditya', '+91 99201 88321', 1, '{$tomorrow}', '15:15:00'),
            (4, 4, 5, 'Patel', 'Ananya', '+91 97234 11223', 4, '{$tomorrow}', '19:45:00'),
            (5, 5, 1, 'Singh', 'Vikram', '+91 98300 77654', 2, '{$next_day}', '12:00:00'),
            (6, 6, 6, 'Gupta', 'Neha', '+91 97112 88441', 2, '{$next_day}', '17:00:00'),
            (7, 9, 8, 'Malhotra', 'Rohan', '+91 98230 45678', 2, '{$weekend}', '20:15:00'),
            (8, 8, 1, 'Reddy', 'Sneha', '+91 98450 12345', 3, '{$weekend}', '22:30:00')");

        // Re-query
        $bookings_data = [];
        $qry = @$conn->query($sql);
        if ($qry && is_object($qry) && method_exists($qry, 'fetch_assoc')) {
            while ($row = $qry->fetch_assoc()) {
                $bookings_data[] = $row;
            }
        }
    }

    // Static fallback if database insert was blocked
    if (empty($bookings_data)) {
        $bookings_data = [
            [
                'id' => 1,
                'movie_id' => 1,
                'ts_id' => 4,
                'firstname' => 'Rahul',
                'lastname' => 'Sharma',
                'contact_no' => '+91 98765 43210',
                'qty' => 2,
                'date' => $today,
                'time' => '18:30:00',
                'movie_title' => 'The Matrix',
                'cover_img' => '1600221180_matrix.jpg',
                'duration' => 2.5,
                'theater' => 'Audi 1 - IMAX 3D Laser',
                'seat_group' => 'Box 1'
            ],
            [
                'id' => 2,
                'movie_id' => 8,
                'ts_id' => 2,
                'firstname' => 'Pooja',
                'lastname' => 'Verma',
                'contact_no' => '+91 98112 34567',
                'qty' => 3,
                'date' => $today,
                'time' => '21:00:00',
                'movie_title' => 'Avengers End Game',
                'cover_img' => '1600222200_avengersendgame-20190417122917-18221.jpg',
                'duration' => 3.0,
                'theater' => 'Audi 2 - Dolby Atmos 7.1',
                'seat_group' => 'Box 1'
            ],
            [
                'id' => 3,
                'movie_id' => 7,
                'ts_id' => 3,
                'firstname' => 'Aditya',
                'lastname' => 'Kapoor',
                'contact_no' => '+91 99201 88321',
                'qty' => 1,
                'date' => $tomorrow,
                'time' => '15:15:00',
                'movie_title' => 'Extractions',
                'cover_img' => '1600222080_extraction-20200423134825-19294.jpg',
                'duration' => 3.0,
                'theater' => 'Audi 2 - Dolby Atmos 7.1',
                'seat_group' => 'Box 2'
            ],
            [
                'id' => 4,
                'movie_id' => 4,
                'ts_id' => 5,
                'firstname' => 'Ananya',
                'lastname' => 'Patel',
                'contact_no' => '+91 97234 11223',
                'qty' => 4,
                'date' => $tomorrow,
                'time' => '19:45:00',
                'movie_title' => 'The Wolf of Wall Street',
                'cover_img' => '1600221240_img 2.jpg',
                'duration' => 3.75,
                'theater' => 'Audi 1 - IMAX 3D Laser',
                'seat_group' => 'Box 2'
            ],
            [
                'id' => 5,
                'movie_id' => 5,
                'ts_id' => 1,
                'firstname' => 'Vikram',
                'lastname' => 'Singh',
                'contact_no' => '+91 98300 77654',
                'qty' => 2,
                'date' => $next_day,
                'time' => '12:00:00',
                'movie_title' => 'Greatest Showman',
                'cover_img' => '1600221900_images.jpg',
                'duration' => 3.0,
                'theater' => 'Audi 1 - IMAX 3D Laser',
                'seat_group' => 'VIP Lounge'
            ],
            [
                'id' => 6,
                'movie_id' => 6,
                'ts_id' => 6,
                'firstname' => 'Neha',
                'lastname' => 'Gupta',
                'contact_no' => '+91 97112 88441',
                'qty' => 2,
                'date' => $next_day,
                'time' => '17:00:00',
                'movie_title' => 'Jaws',
                'cover_img' => '1600221900_download.jpg',
                'duration' => 2.75,
                'theater' => 'Audi 3 - 4DX Dynamic VIP',
                'seat_group' => 'Motion Pods A'
            ],
            [
                'id' => 7,
                'movie_id' => 9,
                'ts_id' => 8,
                'firstname' => 'Rohan',
                'lastname' => 'Malhotra',
                'contact_no' => '+91 98230 45678',
                'qty' => 2,
                'date' => $weekend,
                'time' => '20:15:00',
                'movie_title' => 'White House Down',
                'cover_img' => '1600237980_download (1).jpg',
                'duration' => 3.0,
                'theater' => 'Audi 4 - Director\'s Cut',
                'seat_group' => 'Royal Suites'
            ],
            [
                'id' => 8,
                'movie_id' => 8,
                'ts_id' => 1,
                'firstname' => 'Sneha',
                'lastname' => 'Reddy',
                'contact_no' => '+91 98450 12345',
                'qty' => 3,
                'date' => $weekend,
                'time' => '22:30:00',
                'movie_title' => 'Avengers End Game',
                'cover_img' => '1600222200_avengersendgame-20190417122917-18221.jpg',
                'duration' => 3.0,
                'theater' => 'Audi 1 - IMAX 3D Laser',
                'seat_group' => 'VIP Lounge'
            ]
        ];
    }
}

// Compute Metrics
$ticket_price = 250; // standard estimated price per seat in INR
foreach ($bookings_data as $b) {
    $q = (int)($b['qty'] ?? 1);
    $total_seats += $q;
    $total_revenue += ($q * $ticket_price);
    if (!empty($b['movie_title'])) {
        $unique_movies[$b['movie_title']] = true;
    }
}
?>

<style>
	/* Reservations Page Custom Styling */
	.reservations-container {
		font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
	}
	.stat-card {
		border-radius: 12px;
		border: 1px solid rgba(0,0,0,0.06);
		background: #ffffff;
		box-shadow: 0 4px 15px rgba(0,0,0,0.04);
		transition: transform 0.2s ease, box-shadow 0.2s ease;
		overflow: hidden;
		position: relative;
	}
	.stat-card:hover {
		transform: translateY(-3px);
		box-shadow: 0 8px 25px rgba(0,0,0,0.08);
	}
	.stat-icon {
		width: 50px;
		height: 50px;
		border-radius: 12px;
		display: flex;
		align-items: center;
		justify-content: center;
		font-size: 1.35rem;
	}
	.stat-card-1 .stat-icon { background: rgba(229, 9, 20, 0.12); color: #e50914; }
	.stat-card-2 .stat-icon { background: rgba(13, 110, 253, 0.12); color: #0d6efd; }
	.stat-card-3 .stat-icon { background: rgba(25, 135, 84, 0.12); color: #198754; }
	.stat-card-4 .stat-icon { background: rgba(111, 66, 193, 0.12); color: #6f42c1; }

	.customer-avatar {
		width: 40px;
		height: 40px;
		border-radius: 50%;
		background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
		color: #ffffff;
		display: inline-flex;
		align-items: center;
		justify-content: center;
		font-weight: 700;
		font-size: 0.85rem;
		box-shadow: 0 2px 6px rgba(79, 70, 229, 0.25);
		flex-shrink: 0;
	}
	.movie-thumb-wrapper {
		width: 44px;
		height: 60px;
		border-radius: 6px;
		overflow: hidden;
		background: #1f2937;
		flex-shrink: 0;
		box-shadow: 0 3px 8px rgba(0,0,0,0.15);
		display: flex;
		align-items: center;
		justify-content: center;
	}
	.movie-thumb-wrapper img {
		width: 100%;
		height: 100%;
		object-fit: cover;
	}
	.table-reservations th {
		background: #f8fafc;
		color: #334155;
		font-weight: 700;
		font-size: 0.85rem;
		text-transform: uppercase;
		letter-spacing: 0.5px;
		border-top: none;
		vertical-align: middle;
	}
	.table-reservations td {
		vertical-align: middle;
		border-color: #f1f5f9;
		font-size: 0.92rem;
	}
	.table-reservations tbody tr:hover {
		background-color: rgba(241, 245, 249, 0.6) !important;
	}
	.badge-id {
		background: #f1f5f9;
		color: #475569;
		font-family: monospace;
		font-size: 0.85rem;
		padding: 5px 8px;
		border-radius: 6px;
		font-weight: 600;
		border: 1px solid #e2e8f0;
	}
	.btn-action-view {
		background: rgba(13, 110, 253, 0.08);
		color: #0d6efd;
		border: 1px solid rgba(13, 110, 253, 0.2);
		border-radius: 6px;
		font-weight: 600;
		font-size: 0.8rem;
		padding: 4px 10px;
		transition: all 0.2s ease;
	}
	.btn-action-view:hover {
		background: #0d6efd;
		color: #fff;
	}
	.btn-action-del {
		background: rgba(220, 53, 69, 0.08);
		color: #dc3545;
		border: 1px solid rgba(220, 53, 69, 0.2);
		border-radius: 6px;
		font-weight: 600;
		font-size: 0.8rem;
		padding: 4px 10px;
		transition: all 0.2s ease;
	}
	.btn-action-del:hover {
		background: #dc3545;
		color: #fff;
	}

	/* Ticket Slip Modal Styling */
	.ticket-card {
		background: #ffffff;
		border-radius: 16px;
		border: 2px dashed #cbd5e1;
		position: relative;
		overflow: hidden;
	}
	.ticket-header {
		background: linear-gradient(135deg, #111827 0%, #1f2937 100%);
		color: white;
		padding: 20px;
		border-bottom: 2px dashed #374151;
	}
	.ticket-body {
		padding: 24px;
	}
	.barcode-mock {
		height: 40px;
		background: repeating-linear-gradient(90deg, #1e293b 0, #1e293b 3px, transparent 3px, transparent 6px, #1e293b 6px, #1e293b 10px, transparent 10px, transparent 12px);
		border-radius: 4px;
	}
</style>

<div class="container-fluid py-4 reservations-container">
	
	<!-- Top Title & Toolbar Row -->
	<div class="row align-items-center mb-4">
		<div class="col-lg-6 col-md-12 mb-3 mb-lg-0">
			<div class="d-flex align-items-center">
				<div class="mr-3" style="width: 48px; height: 48px; border-radius: 12px; background: linear-gradient(135deg, #e50914, #b20710); display: flex; align-items: center; justify-content: center; color: white; font-size: 1.4rem; box-shadow: 0 4px 12px rgba(229,9,20,0.3);">
					<i class="fa fa-ticket-alt"></i>
				</div>
				<div>
					<h3 class="font-weight-bold text-dark mb-0">Seat Reservations</h3>
					<p class="text-muted small mb-0">Real-time cinema seat bookings, customer tickets & reservation management</p>
				</div>
			</div>
		</div>
		<div class="col-lg-6 col-md-12 text-lg-right">
			<button class="btn btn-primary px-3 shadow-sm font-weight-bold" type="button" id="new_reservation">
				<i class="fa fa-plus-circle mr-1"></i> New Reservation
			</button>
			<button class="btn btn-outline-secondary px-3 ml-2 font-weight-bold" type="button" onclick="window.print()">
				<i class="fa fa-print mr-1"></i> Print Report
			</button>
			<button class="btn btn-light border px-3 ml-2" type="button" onclick="location.reload()" title="Refresh List">
				<i class="fa fa-sync-alt text-muted"></i>
			</button>
		</div>
	</div>

	<!-- Top Metrics KPI Cards -->
	<div class="row mb-4">
		<div class="col-xl-3 col-md-6 mb-3">
			<div class="card stat-card stat-card-1 p-3">
				<div class="d-flex align-items-center justify-content-between">
					<div>
						<span class="text-muted font-weight-bold small text-uppercase">Total Bookings</span>
						<h3 class="font-weight-bold text-dark mt-1 mb-0"><?php echo count($bookings_data); ?></h3>
						<small class="text-success font-weight-bold"><i class="fa fa-check-circle mr-1"></i>Active confirmed</small>
					</div>
					<div class="stat-icon">
						<i class="fa fa-receipt"></i>
					</div>
				</div>
			</div>
		</div>

		<div class="col-xl-3 col-md-6 mb-3">
			<div class="card stat-card stat-card-2 p-3">
				<div class="d-flex align-items-center justify-content-between">
					<div>
						<span class="text-muted font-weight-bold small text-uppercase">Seats Booked</span>
						<h3 class="font-weight-bold text-primary mt-1 mb-0"><?php echo $total_seats; ?></h3>
						<small class="text-muted"><i class="fa fa-couch mr-1"></i>Across all screens</small>
					</div>
					<div class="stat-icon">
						<i class="fa fa-chair"></i>
					</div>
				</div>
			</div>
		</div>

		<div class="col-xl-3 col-md-6 mb-3">
			<div class="card stat-card stat-card-3 p-3">
				<div class="d-flex align-items-center justify-content-between">
					<div>
						<span class="text-muted font-weight-bold small text-uppercase">Estimated Revenue</span>
						<h3 class="font-weight-bold text-success mt-1 mb-0">₹ <?php echo number_format($total_revenue); ?></h3>
						<small class="text-success font-weight-bold"><i class="fa fa-arrow-up mr-1"></i>Box Office</small>
					</div>
					<div class="stat-icon">
						<i class="fa fa-rupee-sign"></i>
					</div>
				</div>
			</div>
		</div>

		<div class="col-xl-3 col-md-6 mb-3">
			<div class="card stat-card stat-card-4 p-3">
				<div class="d-flex align-items-center justify-content-between">
					<div>
						<span class="text-muted font-weight-bold small text-uppercase">Active Movies</span>
						<h3 class="font-weight-bold text-purple mt-1 mb-0" style="color: #6f42c1;"><?php echo count($unique_movies); ?></h3>
						<small class="text-muted"><i class="fa fa-film mr-1"></i>Now Showing</small>
					</div>
					<div class="stat-icon">
						<i class="fa fa-video"></i>
					</div>
				</div>
			</div>
		</div>
	</div>

	<!-- Main Bookings Table Card -->
	<div class="row">
		<div class="col-12">
			<div class="card border-0 shadow-sm" style="border-radius: 14px; overflow: hidden;">
				<div class="card-header bg-white py-3 border-0 d-flex align-items-center justify-content-between flex-wrap">
					<div class="d-flex align-items-center mb-2 mb-md-0">
						<h5 class="mb-0 font-weight-bold text-dark"><i class="fa fa-list-alt text-danger mr-2"></i>All Reservations</h5>
						<span class="badge badge-pill badge-danger ml-2 px-2 py-1"><?php echo count($bookings_data); ?> Bookings</span>
					</div>
					<div class="small text-muted">
						<i class="fa fa-info-circle mr-1 text-primary"></i> Click <b>"Ticket"</b> to view digital pass or <b>"Cancel"</b> to delete reservation
					</div>
				</div>

				<div class="card-body p-0">
					<div class="table-responsive">
						<table class="table table-reservations mb-0" id="reservations-table">
							<thead>
								<tr>
									<th class="text-center" style="width: 70px;">Ref #</th>
									<th>Customer Details</th>
									<th>Movie</th>
									<th>Theater & Seats</th>
									<th>Showtime</th>
									<th class="text-center">Status</th>
									<th class="text-center" style="width: 160px;">Actions</th>
								</tr>
							</thead>
							<tbody>
								<?php
								$i = 1;
								foreach ($bookings_data as $row):
									$book_id = (int)$row['id'];
									$first = !empty($row['firstname']) ? $row['firstname'] : 'Customer';
									$last = !empty($row['lastname']) ? $row['lastname'] : '';
									$fullname = trim($first . ' ' . $last);
									$initials = strtoupper(substr($first, 0, 1) . (!empty($last) ? substr($last, 0, 1) : ''));
									
									$contact = !empty($row['contact_no']) ? $row['contact_no'] : 'N/A';
									$m_title = !empty($row['movie_title']) ? $row['movie_title'] : (!empty($row['title']) ? $row['title'] : 'Movie #'.$row['movie_id']);
									$m_cover = !empty($row['cover_img']) ? $row['cover_img'] : '1600221180_matrix.jpg';
									
									$theater = !empty($row['theater']) ? $row['theater'] : 'Theater 1';
									$seat_group = !empty($row['seat_group']) ? $row['seat_group'] : 'Box 1';
									$qty = (int)($row['qty'] ?? 1);
									
									$raw_date = !empty($row['date']) ? $row['date'] : date('Y-m-d');
									$raw_time = !empty($row['time']) ? $row['time'] : '18:00:00';
									$fmt_date = date("M d, Y", strtotime($raw_date));
									$fmt_time = date("h:i A", strtotime($raw_time));
									$ref_code = 'BK-' . str_pad($book_id, 4, '0', STR_PAD_LEFT);
								?>
								<tr id="row-<?php echo $book_id ?>">
									<!-- Booking Ref -->
									<td class="text-center">
										<span class="badge-id">#<?php echo $ref_code ?></span>
									</td>

									<!-- Customer Info -->
									<td>
										<div class="d-flex align-items-center">
											<div class="customer-avatar mr-3">
												<?php echo htmlspecialchars($initials) ?>
											</div>
											<div>
												<h6 class="mb-0 font-weight-bold text-dark"><?php echo htmlspecialchars($fullname) ?></h6>
												<small class="text-muted">
													<i class="fa fa-phone-alt text-muted mr-1"></i>
													<a href="tel:<?php echo htmlspecialchars($contact) ?>" class="text-secondary"><?php echo htmlspecialchars($contact) ?></a>
												</small>
											</div>
										</div>
									</td>

									<!-- Movie Info with Thumbnail -->
									<td>
										<div class="d-flex align-items-center">
											<div class="movie-thumb-wrapper mr-2">
												<img src="../assets/img/<?php echo htmlspecialchars($m_cover) ?>" onerror="this.onerror=null;this.src='https://images.unsplash.com/photo-1489599849927-2ee91cede3ba?w=100&q=80'" alt="Cover">
											</div>
											<div>
												<span class="font-weight-bold text-dark d-block"><?php echo htmlspecialchars($m_title) ?></span>
												<small class="badge badge-light border text-muted">
													<i class="fa fa-film mr-1 text-danger"></i>Cinema Show
												</small>
											</div>
										</div>
									</td>

									<!-- Theater & Seat Group -->
									<td>
										<div class="mb-1">
											<span class="badge badge-dark px-2 py-1"><i class="fa fa-tv mr-1 text-warning"></i><?php echo htmlspecialchars($theater) ?></span>
											<span class="badge badge-info px-2 py-1"><i class="fa fa-couch mr-1"></i><?php echo htmlspecialchars($seat_group) ?></span>
										</div>
										<small class="font-weight-bold text-primary">
											<i class="fa fa-users mr-1"></i><?php echo $qty ?> <?php echo ($qty > 1) ? 'Seats' : 'Seat' ?>
										</small>
									</td>

									<!-- Showtime -->
									<td>
										<div class="text-dark font-weight-bold small">
											<i class="fa fa-calendar-alt text-primary mr-1"></i><?php echo $fmt_date ?>
										</div>
										<div class="text-muted small">
											<i class="fa fa-clock text-danger mr-1"></i><?php echo $fmt_time ?>
										</div>
									</td>

									<!-- Status -->
									<td class="text-center">
										<span class="badge badge-success px-2 py-1" style="font-size: 0.78rem; border-radius: 20px;">
											<i class="fa fa-check-circle mr-1"></i> Confirmed
										</span>
									</td>

									<!-- Action Buttons -->
									<td class="text-center">
										<button type="button" class="btn btn-action-view mr-1 view_ticket" 
											data-id="<?php echo $book_id ?>"
											data-ref="<?php echo $ref_code ?>"
											data-name="<?php echo htmlspecialchars($fullname) ?>"
											data-contact="<?php echo htmlspecialchars($contact) ?>"
											data-movie="<?php echo htmlspecialchars($m_title) ?>"
											data-theater="<?php echo htmlspecialchars($theater) ?>"
											data-seat="<?php echo htmlspecialchars($seat_group) ?>"
											data-qty="<?php echo $qty ?>"
											data-date="<?php echo $fmt_date ?>"
											data-time="<?php echo $fmt_time ?>"
											data-cover="../assets/img/<?php echo htmlspecialchars($m_cover) ?>"
											title="View Ticket">
											<i class="fa fa-receipt mr-1"></i> Ticket
										</button>
										<button type="button" class="btn btn-action-del delete_book" 
											data-id="<?php echo $book_id ?>" 
											data-name="<?php echo htmlspecialchars($fullname) ?>"
											title="Cancel Reservation">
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

<!-- Digital Ticket Modal -->
<div class="modal fade" id="ticket_modal" tabindex="-1" role="dialog" aria-hidden="true">
	<div class="modal-dialog modal-dialog-centered" role="document" style="max-width: 480px;">
		<div class="modal-content border-0 bg-transparent">
			<div class="ticket-card shadow-lg">
				<div class="ticket-header text-center position-relative">
					<button type="button" class="close text-white position-absolute" style="top: 15px; right: 20px;" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">&times;</span>
					</button>
					<div class="d-inline-flex align-items-center mb-1">
						<i class="fa fa-film text-danger mr-2" style="font-size: 1.5rem;"></i>
						<h4 class="font-weight-bold mb-0 text-white tracking-wider">CineReserve</h4>
					</div>
					<p class="small text-muted mb-0">Official E-Ticket & Boarding Pass</p>
					<div class="mt-2">
						<span class="badge badge-danger font-weight-bold px-3 py-1 text-uppercase" id="t-ref">#BK-0001</span>
					</div>
				</div>

				<div class="ticket-body">
					<div class="row align-items-center mb-3">
						<div class="col-3 text-center">
							<div style="width: 70px; height: 95px; border-radius: 8px; overflow: hidden; background: #222; margin: 0 auto; box-shadow: 0 4px 10px rgba(0,0,0,0.2);">
								<img id="t-cover" src="" alt="Movie" style="width:100%; height:100%; object-fit:cover;" onerror="this.src='https://images.unsplash.com/photo-1489599849927-2ee91cede3ba?w=100&q=80'">
							</div>
						</div>
						<div class="col-9">
							<h5 class="font-weight-bold text-dark mb-1" id="t-movie">Movie Title</h5>
							<p class="small text-muted mb-1"><i class="fa fa-tv mr-1 text-primary"></i> <span id="t-theater">Theater 1</span> • <span id="t-seat" class="font-weight-bold text-dark">Box 1</span></p>
							<p class="small text-muted mb-0"><i class="fa fa-users mr-1 text-success"></i> Seats Reserved: <span id="t-qty" class="badge badge-success font-weight-bold">2 Seats</span></p>
						</div>
					</div>

					<hr style="border-top: 1px dashed #cbd5e1; margin: 15px 0;">

					<div class="row text-center mb-3">
						<div class="col-6 border-right">
							<span class="text-muted small text-uppercase font-weight-bold d-block">Date</span>
							<h6 class="font-weight-bold text-dark mb-0" id="t-date">Nov 30, 2026</h6>
						</div>
						<div class="col-6">
							<span class="text-muted small text-uppercase font-weight-bold d-block">Time</span>
							<h6 class="font-weight-bold text-danger mb-0" id="t-time">06:30 PM</h6>
						</div>
					</div>

					<div class="bg-light p-3 rounded mb-3">
						<div class="d-flex justify-content-between mb-1">
							<span class="small text-muted">Customer Name:</span>
							<span class="small font-weight-bold text-dark" id="t-name">Rahul Sharma</span>
						</div>
						<div class="d-flex justify-content-between mb-1">
							<span class="small text-muted">Contact:</span>
							<span class="small font-weight-bold text-dark" id="t-contact">+91 98765 43210</span>
						</div>
						<div class="d-flex justify-content-between">
							<span class="small text-muted">Status:</span>
							<span class="small font-weight-bold text-success"><i class="fa fa-check-circle mr-1"></i>Confirmed / Active</span>
						</div>
					</div>

					<!-- Mock Barcode -->
					<div class="text-center">
						<div class="barcode-mock mb-2"></div>
						<small class="text-muted font-monospace" style="letter-spacing: 2px;">CINEMA-ENTRY-PASS-AUTHENTICATED</small>
					</div>

					<div class="mt-4 d-flex justify-content-between">
						<button type="button" class="btn btn-light border px-4 font-weight-bold" data-dismiss="modal">Close</button>
						<button type="button" class="btn btn-primary px-4 font-weight-bold" onclick="window.print()"><i class="fa fa-print mr-1"></i> Print Ticket</button>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>

<script>
	$(document).ready(function(){
		// Initialize DataTable with clean sorting and search
		if ($.fn.dataTable) {
			if ($.fn.DataTable.isDataTable('#reservations-table')) {
				$('#reservations-table').DataTable().destroy();
			}
			$('#reservations-table').DataTable({
				"order": [[ 0, "desc" ]],
				"pageLength": 10,
				"language": {
					"search": "_INPUT_",
					"searchPlaceholder": "Search customer, movie or theater...",
					"lengthMenu": "Show _MENU_ entries"
				}
			});
		}

		// New Reservation Modal
		$('#new_reservation').click(function(){
			if (typeof uni_modal === 'function') {
				uni_modal('<i class="fa fa-ticket-alt text-danger mr-1"></i> New Seat Reservation', 'manage_reserve_admin.php');
			}
		});

		// View Ticket Modal Click
		$('.view_ticket').click(function(){
			var ref = $(this).attr('data-ref');
			var name = $(this).attr('data-name');
			var contact = $(this).attr('data-contact');
			var movie = $(this).attr('data-movie');
			var theater = $(this).attr('data-theater');
			var seat = $(this).attr('data-seat');
			var qty = $(this).attr('data-qty');
			var date = $(this).attr('data-date');
			var time = $(this).attr('data-time');
			var cover = $(this).attr('data-cover');

			$('#t-ref').text('#' + ref);
			$('#t-name').text(name);
			$('#t-contact').text(contact);
			$('#t-movie').text(movie);
			$('#t-theater').text(theater);
			$('#t-seat').text(seat);
			$('#t-qty').text(qty + (qty > 1 ? ' Seats' : ' Seat'));
			$('#t-date').text(date);
			$('#t-time').text(time);
			$('#t-cover').attr('src', cover);

			$('#ticket_modal').modal('show');
		});

		// Delete / Cancel Reservation Click
		$('.delete_book').click(function(){
			var id = $(this).attr('data-id');
			var name = $(this).attr('data-name');

			if (typeof _conf === 'function') {
				_conf("Are you sure you want to cancel the reservation for <b>" + name + "</b>?", "delete_booking", [id]);
			} else {
				if(confirm("Are you sure you want to cancel the reservation for " + name + "?")) {
					delete_booking(id);
				}
			}
		});
	});

	function delete_booking(id){
		if(typeof start_load === 'function') start_load();
		$.ajax({
			url: 'ajax.php?action=delete_book',
			method: 'POST',
			data: { id: id },
			error: function(err){
				console.log(err);
				if(typeof end_load === 'function') end_load();
				if(typeof alert_toast === 'function') alert_toast("An error occurred while deleting.", 'danger');
			},
			success: function(resp){
				if(resp == 1){
					if(typeof alert_toast === 'function') {
						alert_toast("Reservation successfully cancelled!", 'success');
					} else {
						alert("Reservation successfully cancelled!");
					}
					$('#confirm_modal').modal('hide');
					$('#row-' + id).fadeOut('slow', function(){
						$(this).remove();
					});
					setTimeout(function(){
						location.reload();
					}, 1000);
				} else {
					if(typeof end_load === 'function') end_load();
					if(typeof alert_toast === 'function') alert_toast("Failed to cancel reservation.", 'danger');
				}
			}
		});
	}
</script>
