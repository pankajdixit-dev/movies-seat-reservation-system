<!-- Cinema Hero Section -->
<section class="cinema-hero">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <span class="badge badge-danger px-3 py-2 text-uppercase mb-3" style="letter-spacing:1px; font-weight:600;">
                    <i class="fas fa-ticket-alt mr-1"></i> Online Seat Reservation
                </span>
                <h1>EXPERIENCE CINEMA<br><span>LIKE NEVER BEFORE</span></h1>
                <p class="lead">
                    Immerse yourself in breathtaking 4K Laser projection, thunderous Dolby Atmos surround sound, and ultra-comfortable VIP recliners.
                </p>
                <div class="d-flex flex-wrap gap-3">
                    <a href="#now-showing" class="btn btn-danger btn-lg font-weight-bold px-4 py-3 mr-3 mb-2 shadow" style="border-radius: 10px;">
                        <i class="fas fa-play mr-2"></i> Book Tickets Now
                    </a>
                    <a href="index.php?page=movies" class="btn btn-outline-light btn-lg font-weight-bold px-4 py-3 mb-2" style="border-radius: 10px;">
                        <i class="fas fa-film mr-2"></i> View All Movies
                    </a>
                </div>

                <div class="hero-badges">
                    <div class="hero-badge-item">
                        <i class="fas fa-volume-up"></i> Dolby Atmos 7.1
                    </div>
                    <div class="hero-badge-item">
                        <i class="fas fa-tv"></i> 4K Laser IMAX
                    </div>
                    <div class="hero-badge-item">
                        <i class="fas fa-couch"></i> Luxury Recliners
                    </div>
                    <div class="hero-badge-item">
                        <i class="fas fa-bolt"></i> Instant E-Tickets
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Now Showing Movies Section -->
<section id="now-showing" class="py-5">
    <div class="container">
        <?php include 'movie_carousel.php'; ?>
    </div>
</section>

<!-- Cinema Features Section -->
<section class="features-section">
    <div class="container">
        <div class="section-header text-center">
            <span class="tagline">World-Class Entertainment</span>
            <h2>Why Reserve With CineReserve?</h2>
        </div>
        <div class="row">
            <div class="col-md-3 col-sm-6 mb-4">
                <div class="feature-box">
                    <div class="icon"><i class="fas fa-chair"></i></div>
                    <h5>Choose Your Seat</h5>
                    <p>Interactive seat layouts allow you to select Box 1, Box 2, or Balcony seats with live availability.</p>
                </div>
            </div>
            <div class="col-md-3 col-sm-6 mb-4">
                <div class="feature-box">
                    <div class="icon"><i class="fas fa-shield-alt"></i></div>
                    <h5>Instant Confirmation</h5>
                    <p>Guaranteed reservations with zero waiting lines. Show your confirmation at the gate and walk right in.</p>
                </div>
            </div>
            <div class="col-md-3 col-sm-6 mb-4">
                <div class="feature-box">
                    <div class="icon"><i class="fas fa-film"></i></div>
                    <h5>Latest Blockbusters</h5>
                    <p>Hollywood, Bollywood, and international premieres showing across multiple modern theater screens daily.</p>
                </div>
            </div>
            <div class="col-md-3 col-sm-6 mb-4">
                <div class="feature-box">
                    <div class="icon"><i class="fas fa-utensils"></i></div>
                    <h5>Gourmet Snacks</h5>
                    <p>Enjoy hot buttery popcorn, nachos, refreshing drinks, and artisan snacks delivered right to your seat.</p>
                </div>
            </div>
        </div>
    </div>
</section>
