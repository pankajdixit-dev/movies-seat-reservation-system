<style>
	#sidebar {
		background: #111827 !important;
		border-right: 1px solid rgba(255, 255, 255, 0.08);
	}
	#sidebar .sidebar-list a {
		color: #94a3b8;
		font-weight: 500;
		padding: 12px 18px;
		display: flex;
		align-items: center;
		text-decoration: none;
		border-radius: 8px;
		margin: 4px 8px;
		transition: all 0.2s ease;
	}
	#sidebar .sidebar-list a:hover {
		color: #ffffff;
		background: rgba(255, 255, 255, 0.06);
	}
	#sidebar .sidebar-list a.active {
		color: #ffffff !important;
		background: #e50914 !important;
		font-weight: 600;
		box-shadow: 0 4px 12px rgba(229, 9, 20, 0.35);
	}
	#sidebar .sidebar-list a .icon-field {
		width: 30px;
		font-size: 1.1rem;
		margin-right: 8px;
	}
</style>

<nav id="sidebar" class='mx-lt-5'>
	<div class="container-fluid p-2">
		<div class="sidebar-list">
			<a href="index.php?page=book" class="nav-item nav-book"><span class='icon-field'><i class="fa fa-ticket-alt"></i></span> Reservations</a>
			<a href="index.php?page=movielist" class="nav-item nav-movielist"><span class='icon-field'><i class="fa fa-film"></i></span> Movie Catalog</a>
			<a href="index.php?page=theater_settings" class="nav-item nav-theater_settings"><span class='icon-field'><i class="fa fa-couch"></i></span> Theater & Seats</a>
			<a href="index.php?page=users" class="nav-item nav-users"><span class='icon-field'><i class="fa fa-user-shield"></i></span> Users & Passwords</a>
		</div>
	</div>
</nav>
<script>
	$('.nav-<?php echo isset($_GET['page']) ? $_GET['page'] : 'book' ?>').addClass('active');
</script>
