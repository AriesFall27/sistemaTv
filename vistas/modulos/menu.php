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
				<?php
					$rutaActual = $_GET["ruta"] ?? "televisiones";

					if ($_SESSION["perfil"] == "Administrador") {
						$active = ($rutaActual == "usuarios") ? "active" : "";
						echo '
							<li class="nav-item '.$active.'">
								<a href="index.php?ruta=usuarios">
									<i class="fas fa-users"></i>
									<p>Usuarios</p>
								</a>
							</li>
						';
					}

					if ($_SESSION["perfil"] == "Administrador" || $_SESSION["perfil"] == "Usuario") {

						$active = ($rutaActual == "televisiones") ? "active" : "";
						echo '
							<li class="nav-item '.$active.'">
								<a href="index.php?ruta=televisiones">
									<i class="fas fa-tv"></i>
									<p>Pantallas</p>
								</a>
							</li>
						';

						$active = ($rutaActual == "reproductor") ? "active" : "";
						echo '
							<li class="nav-item '.$active.'">
								<a href="logout.php">
									<i class="fas fa-play-circle"></i>
									<p>Reproductor Multimedia</p>
								</a>
							</li>
						';
					}
				?>
			</ul>
		</div>
	</div>
</div>