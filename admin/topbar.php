
<nav class="navbar navbar-dark fixed-top" style="background-color: #0b0f19; border-bottom: 1px solid rgba(255, 255, 255, 0.08); padding: 10px 20px;">
  <div class="container-fluid">
  	<div class="d-flex align-items-center">
        <a class="navbar-brand font-weight-bold" href="index.php" style="color: #ffffff; font-size: 1.15rem;">
            <i class="fa fa-film text-danger mr-2"></i> CineReserve <span class="badge badge-danger ml-1" style="font-size:0.7rem;">ADMIN</span>
        </a>
    </div>

    <div class="d-flex align-items-center">
        <a href="../index.php" target="_blank" class="btn btn-outline-light btn-sm mr-3 font-weight-bold" style="border-radius: 6px;">
            <i class="fa fa-external-link-alt mr-1"></i> View Website
        </a>

        <div class="dropdown">
            <button class="btn btn-dark btn-sm dropdown-toggle text-white font-weight-bold px-3" type="button" id="userMenu" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="background: rgba(255,255,255,0.08); border: 1px solid rgba(255,255,255,0.1); border-radius: 6px;">
                <i class="fa fa-user-circle mr-1 text-primary"></i> <?php echo isset($_SESSION['login_name']) ? htmlspecialchars($_SESSION['login_name']) : 'Administrator'; ?>
            </button>
            <div class="dropdown-menu dropdown-menu-right shadow" aria-labelledby="userMenu">
                <a class="dropdown-item" href="index.php?page=users">
                    <i class="fa fa-key mr-2 text-primary"></i> Manage Password
                </a>
                <div class="dropdown-divider"></div>
                <a class="dropdown-item text-danger" href="ajax.php?action=logout">
                    <i class="fa fa-power-off mr-2"></i> Logout
                </a>
            </div>
        </div>
    </div>
  </div>
</nav>
