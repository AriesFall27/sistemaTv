<div class="sidebar" data-background-color="white">
	<div class="sidebar-logo">
		<!-- Logo Header -->
		<div class="logo-header" data-background-color="green">
			<a href="index.php?ruta=televisiones" class="logo">
				<img
				src="assets/img/kaiadmin/logo.png"
				alt="navbar brand"
				class="navbar-brand"
				height="20"
				/>
				<div style="color: #ffffff; font-family: 'Arial', sans-serif; font-size: 20px; font-weight: bold; text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);">
					Sistema TV's
				</div>
			</a>
			<div class="nav-toggle">
				<button class="btn btn-toggle toggle-sidebar">
					<i class="gg-menu-right"></i>
				</button>
				<button class="btn btn-toggle sidenav-toggler">
					<i class="gg-menu-left"></i>
				</button>
			</div>
			<button class="topbar-toggler more">
				<i class="gg-more-vertical-alt"></i>
			</button>
		</div>
		<!-- End Logo Header -->
	</div>
	<div class="sidebar-wrapper scrollbar scrollbar-inner">
		<div class="sidebar-content">
		<ul class="nav nav-secondary">
			<li class="nav-item active">
				<a data-bs-toggle="collapse" href="#dashboard" class="collapsed" aria-expanded="false">
					<i class="fas fa-home"></i>
					<p>Dashboard</p>
					<span class="caret"></span>
				</a>
				<div class="collapse" id="dashboard">
					<ul class="nav nav-collapse">
						<?php
							if ($_SESSION["perfil"] == "Administrador") {
								echo '
									<li>
										<a href="index.php?ruta=usuarios">
										<span class="sub-item">Usuarios</span>
										</a>
									</li>
								';
							}
							if ($_SESSION["perfil"] == "Administrador" || $_SESSION["perfil"] == "Usuario") {
								echo '
									<li>
										<a href="index.php?ruta=televisiones">
										<span class="sub-item">Pantallas</span>
										</a>
									</li>
								';
							}
							if ($_SESSION["perfil"] == "Administrador" || $_SESSION["perfil"] == "Usuario") {
								echo '
									<li>
										<a href="logout.php">
										<span class="sub-item">Reproductor de Videos</span>
										</a>
									</li>
								';
							}
						?>
					</ul>
				</div>
			</li>
		</ul>
		</div>
	</div>
</div>