<div class="main-panel">
	<div class="main-header">
		<div class="main-header-logo">
		<!-- Logo Header -->
		<div class="logo-header" data-background-color="green">
			<a href="index.php?ruta=televisiones" class="logo">
				<img
					src="assets/img/login/logo.png"
					alt="navbar brand"
					class="navbar-brand"
					height="20"
				/>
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
		<!-- Navbar Header -->
		<nav class="navbar navbar-header navbar-header-transparent navbar-expand-lg border-bottom" data-background-color="green">
			<div class="container-fluid">
				<nav
				class="navbar navbar-header-left navbar-expand-lg navbar-form nav-search p-0 d-none d-lg-flex"
				>
				</nav>
				<ul class="navbar-nav topbar-nav ms-md-auto align-items-center">
					<li class="nav-item topbar-user dropdown hidden-caret">
						<a
						class="dropdown-toggle profile-pic"
						data-bs-toggle="dropdown"
						href="#"
						aria-expanded="false"
						>
						<div class="avatar-sm">
							<?php
							if ($_SESSION["foto"] != "") {
								echo '<img src="' . $_SESSION["foto"] . '" alt="..." class="avatar-img rounded-circle">';
							} else {
								echo '<img src="vistas/img/usuarios/default/191.png" alt="..." class="avatar-img rounded-circle">';
							}
							?>
						</div>
						<span class="profile-username">
							<span class="op-7">Hola,</span>
							<span class="fw-bold"><?php echo $_SESSION["nombre"]; ?></span>
						</span>
						</a>
						<ul class="dropdown-menu dropdown-user animated fadeIn">
						<div class="dropdown-user-scroll scrollbar-outer">
							<li>
							<div class="user-box">
								<div class="avatar-lg">
									<?php
									if ($_SESSION["foto"] != "") {
										echo '<img src="' . $_SESSION["foto"] . '" alt="image profile" class="avatar-img rounded">';
									} else {
										echo '<img src="vistas/img/usuarios/default/191.png" alt="image profile" class="avatar-img rounded">';
									}
									?>
								</div>
								<div class="u-text">
								<h4><?php echo $_SESSION["usuario"]; ?></h4>
								<a
									href="index.php?ruta=profile"
									class="btn btn-xs btn-secondary btn-sm"
									>Ver Perfil</a
								>
								</div>
							</div>
							</li>
							<li>
							<div class="dropdown-divider"></div>
							<!--
							<a class="dropdown-item" href="#">Account Setting</a>
							<div class="dropdown-divider"></div>
							-->
							<a class="dropdown-item" href="index.php?ruta=logout">Logout</a>
							</li>
						</div>
						</ul>
					</li>
				</ul>
			</div>
		</nav>
	<!-- End Navbar -->
</div>