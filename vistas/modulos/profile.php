<?php
    // Incluir configuración de base de datos
    require_once 'config.php';

    // Conexión a la base de datos
    $conexion = new mysqli("localhost", "root", DB_PASS, "sis_tv");
    if ($conexion->connect_error) {
        die("Error de conexión: " . $conexion->connect_error);
    }
    $conexion->set_charset("utf8");

    // Obtener datos del usuario actual
    $idUsuario = $_SESSION["id"];
    $query = "SELECT * FROM usuarios WHERE id = ?";
    $stmt = $conexion->prepare($query);
    $stmt->bind_param("i", $idUsuario);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 0) {
        die("Usuario no encontrado");
    }

    $usuario = $result->fetch_assoc();
    $stmt->close(); // Cerrar el statement inicial

    // Procesar actualización de perfil
    $mensaje = "";
    $tipoMensaje = ""; // success o error

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        
        // Procesar cambio de contraseña
        if (!empty($_POST["nuevaPassword"])) {
            $nuevaPassword = trim($_POST["nuevaPassword"]);
            $confirmarPassword = trim($_POST["confirmarPassword"]);
            
            if ($nuevaPassword === $confirmarPassword) {
                if (strlen($nuevaPassword) >= 6) {
                    $passwordHash = password_hash($nuevaPassword, PASSWORD_DEFAULT, ["cost" => 12]);
                    
                    $updateQuery = "UPDATE usuarios SET password = ? WHERE id = ?";
                    $updateStmt = $conexion->prepare($updateQuery);
                    $updateStmt->bind_param("si", $passwordHash, $idUsuario);
                    
                    if ($updateStmt->execute()) {
                        $mensaje = "Contraseña actualizada correctamente";
                        $tipoMensaje = "success";
                    } else {
                        $mensaje = "Error al actualizar la contraseña";
                        $tipoMensaje = "error";
                    }
                    $updateStmt->close();
                } else {
                    $mensaje = "La contraseña debe tener al menos 6 caracteres";
                    $tipoMensaje = "error";
                }
            } else {
                $mensaje = "Las contraseñas no coinciden";
                $tipoMensaje = "error";
            }
        }
        
        // Procesar cambio de foto
        if (!empty($_FILES["nuevaFoto"]["name"])) {
            $fotoActual = $usuario["foto"];
            
            // Validar archivo
            $archivo = $_FILES["nuevaFoto"];
            $tipoPermitido = ["image/jpeg", "image/png", "image/jpg"];
            $tamañoMaximo = 2 * 1024 * 1024; // 2MB
            
            if (in_array($archivo["type"], $tipoPermitido)) {
                if ($archivo["size"] <= $tamañoMaximo) {
                    // Crear directorio si no existe
                    $directorio = "vistas/img/usuarios/" . $usuario["usuario"] . "/";
                    if (!file_exists($directorio)) {
                        mkdir($directorio, 0755, true);
                    }
                    
                    // Generar nombre único
                    $nombreImagen = md5(uniqid(rand(), true)) . ".png";
                    $rutaCompleta = $directorio . $nombreImagen;
                    
                    // Mover archivo
                    if (move_uploaded_file($archivo["tmp_name"], $rutaCompleta)) {
                        // Eliminar foto anterior si no es la default
                        if ($fotoActual != "vistas/img/usuarios/default/anonymous.png" && file_exists("" . $fotoActual)) {
                            unlink("" . $fotoActual);
                        }
                        
                        // Ruta para guardar en BD (sin el ../ inicial)
                        $rutaBD = "vistas/img/usuarios/" . $usuario["usuario"] . "/" . $nombreImagen;
                        
                        // Actualizar en base de datos
                        $updateQuery = "UPDATE usuarios SET foto = ? WHERE id = ?";
                        $updateStmt = $conexion->prepare($updateQuery);
                        $updateStmt->bind_param("si", $rutaBD, $idUsuario);
                        
                        if ($updateStmt->execute()) {
                            $mensaje = $mensaje ? $mensaje . " y foto actualizada" : "Foto actualizada correctamente";
                            $tipoMensaje = "success";
                            $usuario["foto"] = $rutaBD; // Actualizar localmente
                        } else {
                            $mensaje = "Error al actualizar la foto en la base de datos";
                            $tipoMensaje = "error";
                        }
                        $updateStmt->close();
                    } else {
                        $mensaje = "Error al subir la imagen";
                        $tipoMensaje = "error";
                    }
                } else {
                    $mensaje = "La imagen no debe pesar más de 2MB";
                    $tipoMensaje = "error";
                }
            } else {
                $mensaje = "Solo se permiten archivos JPG, JPEG o PNG";
                $tipoMensaje = "error";
            }
        }
        
        // Recargar datos del usuario si hubo cambios
        if ($tipoMensaje == "success") {
            $reloadQuery = "SELECT * FROM usuarios WHERE id = ?";
            $reloadStmt = $conexion->prepare($reloadQuery);
            $reloadStmt->bind_param("i", $idUsuario);
            $reloadStmt->execute();
            $reloadResult = $reloadStmt->get_result();
            $usuario = $reloadResult->fetch_assoc();
            $reloadStmt->close();
        }
    }

    $conexion->close();
?>

<style>
    .profile-container {
        max-width: 600px;
        margin: 0 auto;
        padding: 20px;
    }
    .profile-header {
        text-align: center;
        margin-bottom: 30px;
    }
    .profile-picture {
        width: 150px;
        height: 150px;
        border-radius: 50%;
        object-fit: cover;
        border: 5px solid #f8f9fa;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }
    .profile-info {
        background: #f8f9fa;
        border-radius: 10px;
        padding: 20px;
        margin-bottom: 20px;
    }
    .info-item {
        margin-bottom: 15px;
        padding-bottom: 15px;
        border-bottom: 1px solid #dee2e6;
    }
    .info-item:last-child {
        border-bottom: none;
        margin-bottom: 0;
        padding-bottom: 0;
    }
    .info-label {
        font-weight: bold;
        color: #495057;
    }
    .info-value {
        color: #6c757d;
    }
    .section-title {
        color: #495057;
        border-bottom: 2px solid #007bff;
        padding-bottom: 10px;
        margin-bottom: 20px;
    }
    .preview-image {
        max-width: 200px;
        max-height: 200px;
        margin-top: 10px;
        border-radius: 10px;
    }
</style>

<div class="container">
    <div class="page-inner">
        <div class="profile-container">
            <!-- Header -->
            <div class="profile-header">
                <h1 class="h3 mb-3">Mi Perfil</h1>
                
                <!-- Foto de perfil -->
                <div class="mb-3">
                    <img src="<?php echo $usuario['foto'] ? $usuario['foto'] : 'vistas/img/usuarios/default/anonymous.png'; ?>" 
                            class="profile-picture" 
                            alt="Foto de perfil"
                            onerror="this.src='vistas/img/usuarios/default/anonymous.png'">
                </div>
                
                <h2 class="h4"><?php echo htmlspecialchars($usuario['nombre']); ?></h2>
                <p class="text-muted">@<?php echo htmlspecialchars($usuario['usuario']); ?></p>
            </div>

            <!-- Mensajes -->
            <?php if ($mensaje): ?>
                <div class="alert alert-<?php echo $tipoMensaje == 'success' ? 'success' : 'danger'; ?> alert-dismissible fade show" role="alert">
                    <?php echo $mensaje; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <!-- Información del usuario (solo lectura) -->
            <div class="profile-info">
                <h3 class="section-title">Información Personal</h3>
                
                <div class="info-item">
                    <div class="info-label">Nombre completo</div>
                    <div class="info-value"><?php echo htmlspecialchars($usuario['nombre']); ?></div>
                </div>
                
                <div class="info-item">
                    <div class="info-label">Usuario</div>
                    <div class="info-value"><?php echo htmlspecialchars($usuario['usuario']); ?></div>
                </div>
                
                <div class="info-item">
                    <div class="info-label">Perfil</div>
                    <div class="info-value">
                        <span class="badge bg-<?php echo $usuario['perfil'] == 'Administrador' ? 'primary' : 'secondary'; ?>">
                            <?php echo htmlspecialchars($usuario['perfil']); ?>
                        </span>
                    </div>
                </div>
                
                <div class="info-item">
                    <div class="info-label">Estado</div>
                    <div class="info-value">
                        <span class="badge bg-<?php echo $usuario['estado'] == 1 ? 'success' : 'danger'; ?>">
                            <?php echo $usuario['estado'] == 1 ? 'Activo' : 'Inactivo'; ?>
                        </span>
                    </div>
                </div>
                
                <div class="info-item">
                    <div class="info-label">Último acceso</div>
                    <div class="info-value">
                        <?php echo $usuario['ultimo_login'] == '0000-00-00 00:00:00' ? 'Nunca' : date('d/m/Y H:i', strtotime($usuario['ultimo_login'])); ?>
                    </div>
                </div>
            </div>

            <!-- Formulario para cambiar foto -->
            <div class="card mb-4">
                <div class="card-header">
                    <h4 class="card-title mb-0">Cambiar Foto de Perfil</h4>
                </div>
                <div class="card-body">
                    <form method="POST" enctype="multipart/form-data" id="formFoto">
                        <div class="mb-3">
                            <label for="nuevaFoto" class="form-label">Seleccionar nueva foto</label>
                            <input type="file" class="form-control" id="nuevaFoto" name="nuevaFoto" 
                                    accept="image/jpeg,image/png,image/jpg">
                            <div class="form-text">
                                Formatos permitidos: JPG, JPEG, PNG. Tamaño máximo: 2MB
                            </div>
                        </div>
                        
                        <div id="previewContainer" class="text-center" style="display: none;">
                            <p class="small">Vista previa:</p>
                            <img id="previewImage" class="preview-image" src="" alt="Vista previa">
                        </div>
                        
                        <button type="submit" class="btn btn-primary" name="cambiarFoto">
                            <i class="fas fa-camera me-2"></i>Actualizar Foto
                        </button>
                    </form>
                </div>
            </div>

            <!-- Formulario para cambiar contraseña -->
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title mb-0">Cambiar Contraseña</h4>
                </div>
                <div class="card-body">
                    <form method="POST" id="formPassword">
                        <div class="mb-3">
                            <label for="nuevaPassword" class="form-label">Nueva contraseña</label>
                            <input type="password" class="form-control" id="nuevaPassword" name="nuevaPassword" 
                                    minlength="6" placeholder="Mínimo 6 caracteres">
                        </div>
                        
                        <div class="mb-3">
                            <label for="confirmarPassword" class="form-label">Confirmar contraseña</label>
                            <input type="password" class="form-control" id="confirmarPassword" name="confirmarPassword" 
                                    placeholder="Repite la contraseña">
                        </div>
                        
                        <button type="submit" class="btn btn-warning" name="cambiarPassword">
                            <i class="fas fa-key me-2"></i>Cambiar Contraseña
                        </button>
                    </form>
                </div>
            </div>

            <!-- Botón volver -->
            <div class="text-center mt-4">
                <a href="index.php?ruta=televisiones" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-2"></i>Volver al Inicio
                </a>
            </div>
        </div>
    </div>
</div>

<!-- jQuery (opcional, para mejoras UX) -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
    $(document).ready(function() {
        // Previsualización de imagen
        $('#nuevaFoto').change(function() {
            var file = this.files[0];
            if (file) {
                var reader = new FileReader();
                
                reader.onload = function(e) {
                    $('#previewImage').attr('src', e.target.result);
                    $('#previewContainer').show();
                }
                
                reader.readAsDataURL(file);
            } else {
                $('#previewContainer').hide();
            }
        });

        // Validación de contraseñas coincidentes
        $('#formPassword').submit(function(e) {
            var password = $('#nuevaPassword').val();
            var confirmar = $('#confirmarPassword').val();
            
            if (password !== confirmar) {
                e.preventDefault();
                alert('Las contraseñas no coinciden');
                $('#confirmarPassword').focus();
                return false;
            }
            return true;
        });

        // Validación de tamaño de archivo
        $('#formFoto').submit(function(e) {
            var fileInput = $('#nuevaFoto')[0];
            if (fileInput.files.length > 0) {
                var fileSize = fileInput.files[0].size; // en bytes
                var maxSize = 2 * 1024 * 1024; // 2MB
                
                if (fileSize > maxSize) {
                    e.preventDefault();
                    alert('La imagen no debe pesar más de 2MB');
                    return false;
                }
            }
            return true;
        });
    });
</script>