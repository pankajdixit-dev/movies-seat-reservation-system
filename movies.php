<?php 
include_once 'admin/db_connect.php';

$movie_list = [];
if ($conn && method_exists($conn, 'query')) {
    $res = @$conn->query("SELECT * FROM movies ORDER BY id DESC");
    if ($res && is_object($res) && method_exists($res, 'fetch_assoc')) {
        while ($row = $res->fetch_assoc()) {
            $movie_list[] = $row;
        }
    }
}

// Fallback if empty
if (empty($movie_list)) {
    $movie_list = [
        ['id' => 1, 'title' => 'The Matrix', 'cover_img' => '1600221180_matrix.jpg', 'duration' => 2.5, 'description' => 'A computer hacker learns about reality.'],
        ['id' => 8, 'title' => 'Avengers: Endgame', 'cover_img' => '1600222200_avengersendgame-20190417122917-18221.jpg', 'duration' => 3.0, 'description' => 'The Avengers assemble once more to save the universe.'],
        ['id' => 7, 'title' => 'Extraction', 'cover_img' => '1600222080_extraction-20200423134825-19294.jpg', 'duration' => 2.0, 'description' => 'A fearless mercenary embarks on a deadly rescue.'],
        ['id' => 4, 'title' => 'The Wolf of Wall Street', 'cover_img' => '1600221240_img 2.jpg', 'duration' => 3.0, 'description' => 'The story of Jordan Belfort and Wall Street.'],
        ['id' => 5, 'title' => 'The Greatest Showman', 'cover_img' => '1600221900_images.jpg', 'duration' => 1.75, 'description' => 'A visionary creates a spectacle that became a worldwide sensation.'],
        ['id' => 6, 'title' => 'Jaws', 'cover_img' => '1600221900_download.jpg', 'duration' => 2.25, 'description' => 'A great white shark attacks swimmers in Amity Island.'],
        ['id' => 9, 'title' => 'White House Down', 'cover_img' => '1600237980_download (1).jpg', 'duration' => 2.25, 'description' => 'A Capitol Police officer protects the President.']
    ];
}
?>

<div class="py-5" style="padding-top: 130px !important;">
    <div class="container">
        <div class="section-header text-center mb-5">
            <span class="tagline"><i class="fas fa-film mr-1 text-danger"></i> Complete Movie Catalog</span>
            <h2>All Movies & Showtimes</h2>
            <p class="text-muted mt-2">Select any movie below to view showtimes and book your seats.</p>
        </div>

        <div class="row">
            <?php foreach ($movie_list as $row): ?>
                <?php 
                    $cover = !empty($row['cover_img']) ? $row['cover_img'] : 'blank-bg.jpg';
                    $dur_parts = explode('.', (string)$row['duration']);
                    $hours = isset($dur_parts[0]) ? (int)$dur_parts[0] : 2;
                    $mins = isset($dur_parts[1]) ? (int)(60 * (float)('.'.$dur_parts[1])) : 0;
                    $dur_formatted = $hours . 'h ' . ($mins > 0 ? $mins . 'm' : '00m');
                ?>
                <div class="col-lg-3 col-md-4 col-sm-6 mb-4 d-flex">
                    <div class="cinema-card w-100">
                        <div class="card-poster-wrap">
                            <img src="assets/img/<?php echo htmlspecialchars($cover); ?>" alt="<?php echo htmlspecialchars($row['title']); ?>" loading="lazy">
                            <span class="badge-rating"><i class="fas fa-star mr-1"></i> 8.9</span>
                        </div>
                        <div class="card-movie-info">
                            <h5 class="movie-card-title" title="<?php echo htmlspecialchars($row['title']); ?>">
                                <?php echo htmlspecialchars($row['title']); ?>
                            </h5>
                            <div class="movie-card-meta">
                                <span><i class="far fa-clock mr-1"></i> <?php echo $dur_formatted; ?></span>
                                <span class="text-warning"><i class="fas fa-video mr-1"></i> 3D / 2D</span>
                            </div>
                            <p class="small text-muted mb-3" style="display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;">
                                <?php echo htmlspecialchars(isset($row['description']) ? $row['description'] : ''); ?>
                            </p>
                            <a href="index.php?page=reserve&id=<?php echo $row['id']; ?>" class="btn-reserve-movie mt-auto">
                                <i class="fas fa-ticket-alt mr-1"></i> Book Tickets
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>
