<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <meta name="description" content="Premium Movie Theater Seat Reservation System" />
        <title>Cinema | Movie Theater Seat Reservation</title>
        
        <!-- FontAwesome & Google Fonts -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" />
        <link rel="stylesheet" href="admin/assets/font-awesome/css/all.min.css" />
        <script src="admin/assets/vendor/jquery/jquery.min.js"></script>
        <script src="admin/assets/font-awesome/js/all.js"></script>
       
        <!-- Bootstrap & Core CSS -->
        <link href="css/styles.css" rel="stylesheet" />
        
        <!-- Modern Cinema Dark Theme -->
        <link href="css/cinema-theme.css" rel="stylesheet" />
    </head>
    <body id="page-top">
        <!-- Navigation -->
        <nav class="navbar navbar-expand-lg navbar-dark fixed-top" id="mainNav">
            <div class="container">
                <a class="navbar-brand js-scroll-trigger" href="index.php">
                    <i class="fas fa-film"></i> CineReserve
                </a>
                <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarResponsive" aria-controls="navbarResponsive" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarResponsive">
                    <ul class="navbar-nav ml-auto my-2 my-lg-0 align-items-center">
                        <li class="nav-item"><a class="nav-link" href="index.php?page=home"><i class="fas fa-home mr-1"></i> Home</a></li>
                        <li class="nav-item"><a class="nav-link" href="index.php?page=movies"><i class="fas fa-video mr-1"></i> Movies</a></li>
                        <li class="nav-item"><a class="nav-link" href="db_setup.php"><i class="fas fa-database mr-1"></i> DB Health</a></li>
                        <li class="nav-item"><a class="nav-link nav-btn-admin" href="admin/index.php"><i class="fas fa-user-shield mr-1"></i> Admin Portal</a></li>
                    </ul>
                </div>
            </div>
        </nav>

        <!-- Main Dynamic Content -->
        <main>
           <?php
           $page = isset($_GET['page']) ? basename($_GET['page']) : 'home';
           if (file_exists($page.'.php')) {
               include($page.'.php');
           } else {
               include('home.php');
           }
           ?>
        </main>

        <!-- Modern Cinema Footer -->
        <footer class="cinema-footer">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-md-6 text-center text-md-left mb-3 mb-md-0">
                        <h5 class="text-white font-weight-bold mb-1"><i class="fas fa-film text-danger mr-2"></i> CineReserve Theaters</h5>
                        <p class="small text-muted mb-0">Experience blockbusters in IMAX 3D, Dolby Atmos & Luxury Recliners.</p>
                    </div>
                    <div class="col-md-6 text-center text-md-right">
                        <a href="index.php" class="mr-3">Home</a>
                        <a href="index.php?page=movies" class="mr-3">Movies</a>
                        <a href="admin/index.php" class="mr-3">Admin Login</a>
                        <a href="db_setup.php">Database Setup</a>
                        <p class="small text-muted mt-2 mb-0">&copy; <?php echo date('Y'); ?> CineReserve System. All rights reserved.</p>
                    </div>
                </div>
            </div>
        </footer>

        <!-- Scripts -->
        <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/js/bootstrap.bundle.min.js"></script>
        <script src="js/scripts.js"></script>
    </body>
</html>
