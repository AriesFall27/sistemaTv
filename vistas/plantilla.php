<?php
  session_name('sistemaTv');
  session_start();
  ini_set('display_errors', 1);
  ini_set('display_startup_errors', 1);
  error_reporting(E_ALL);
  date_default_timezone_set("America/Lima");

  if (isset($_SESSION['error_message'])) {
    $error_message = $_SESSION['error_message'];
    unset($_SESSION['error_message']);
  } else {
    $error_message = null;
  }
?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <title>Sistema de TVs</title>
    <meta content="width=device-width, initial-scale=1.0, shrink-to-fit=no" name="viewport"/>
    <link rel="icon" href="assets/img/login/favicon.ico" type="image/x-icon"/>

    <!-- Fonts and icons -->
    <script src="assets/js/plugin/webfont/webfont.min.js"></script>
    <script>
      WebFont.load({
        google: { families: ["Public Sans:300,400,500,600,700"] },
        custom: {
          families: [
            "Font Awesome 5 Solid",
            "Font Awesome 5 Regular",
            "Font Awesome 5 Brands",
            "simple-line-icons",
          ],
          urls: ["assets/css/fonts.min.css"],
        },
        active: function () {
          sessionStorage.fonts = true;
        },
      });
    </script>

    <!-- CSS Files -->
    <link rel="stylesheet" href="assets/css/bootstrap.min.css" />
    <link rel="stylesheet" href="assets/css/plugins.min.css" />
    <link rel="stylesheet" href="assets/css/kaiadmin.min.css" />

    <!-- Notify CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-notify/0.2.0/css/bootstrap-notify.min.css">

    <!-- Signature Pad -->
    <script src="https://cdn.jsdelivr.net/npm/signature_pad@4.0.0/dist/signature_pad.umd.min.js"></script>

    <!-- Para la cámara y recorte de imágenes -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.12/cropper.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.12/cropper.min.css">
  </head>

  <!--=====================================
  CUERPO DOCUMENTO
  ======================================-->

  <body>
    <?php
      if (isset($_SESSION["iniciarSesiones"]) && $_SESSION["iniciarSesiones"] == "ok") {
        echo '<div class="wrapper">';

        /*=============================================
        MENU
        =============================================*/

        include "modulos/menu.php";

        /*=============================================
        CABEZA
        =============================================*/

        include "modulos/head.php";

        /*=============================================
        CONTENIDO
        =============================================*/

        if (isset($_GET["ruta"])) {
          if (
            $_GET["ruta"] == "" ||
            $_GET["ruta"] == "usuarios" ||
            $_GET["ruta"] == "profile" ||
            $_GET["ruta"] == "contenido" ||
            $_GET["ruta"] == "televisiones" ||
            $_GET["ruta"] == "logout" ||
            $_GET["ruta"] == "salir"
            ) {
              include "modulos/" . $_GET["ruta"] . ".php";
            } else {
              include "modulos/404.php";
          }
        } else {
          include "modulos/televisiones.php";
        }

        /*=============================================
        FOOTER
        =============================================*/

        include "modulos/footer.php";

        echo '</div>';
        } else {

        include "modulos/login.php";
      }
    ?>

    <!--=====================================
    PLUGINS DE JAVASCRIPT
    ======================================-->

    <!--   Core JS Files   -->
    <script src="assets/js/core/jquery-3.7.1.min.js"></script>
    <script src="assets/js/core/popper.min.js"></script>
    <script src="assets/js/core/bootstrap.min.js"></script>

    <!-- jQuery Scrollbar -->
    <script src="assets/js/plugin/jquery-scrollbar/jquery.scrollbar.min.js"></script>

    <!-- Chart JS -->
    <script src="assets/js/plugin/chart.js/chart.min.js"></script>

    <!-- jQuery Sparkline -->
    <script src="assets/js/plugin/jquery.sparkline/jquery.sparkline.min.js"></script>

    <!-- Chart Circle -->
    <script src="assets/js/plugin/chart-circle/circles.min.js"></script>

    <!-- Datatables -->
    <script src="assets/js/plugin/datatables/datatables.min.js"></script>

    <!-- Bootstrap Notify -->
    <script src="assets/js/plugin/bootstrap-notify/bootstrap-notify.min.js"></script>

    <!-- jQuery Vector Maps -->
    <script src="assets/js/plugin/jsvectormap/jsvectormap.min.js"></script>
    <script src="assets/js/plugin/jsvectormap/world.js"></script>

    <!-- Sweet Alert -->
    <script src="assets/js/plugin/sweetalert/sweetalert.min.js"></script>

    <!-- Kaiadmin JS -->
    <script src="assets/js/kaiadmin.min.js"></script>

    <!-- JS adicionales -->
    <script src="vistas/js/plantilla.js"></script>
    <script src="vistas/js/usuarios.js"></script>

  </body>
</html>