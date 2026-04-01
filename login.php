<?php
    session_name('sistemaTvPresentaciones');
    session_start();
    include 'config.php';

    // Configuración de la base de datos
    $host = '127.0.0.1';
    $dbname = 'sis_tv';
    $username = 'root';
    $password = DB_PASS;

    try {
        $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    } catch(PDOException $e) {
        die("Error de conexión: " . $e->getMessage());
    }

    // Procesar login
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $nombre_pc = trim($_POST['nombre_pc']);
        $contrasena = trim($_POST['contrasena']);
        
        // Buscar la TV en la base de datos
        $stmt = $pdo->prepare("SELECT * FROM televisiones WHERE nombre_pc = ? AND estado = 'activo'");
        $stmt->execute([$nombre_pc]);
        $tv = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($tv && $contrasena === $tv['contrasena']) {
            // Login exitoso
            $_SESSION['tv_id'] = $tv['id'];
            $_SESSION['tv_nombre'] = $tv['nombre_pc'];
            
            // Actualizar última conexión
            $update_stmt = $pdo->prepare("UPDATE televisiones SET ultima_conexion = NOW(), ip_ultima_conexion = ? WHERE id = ?");
            $update_stmt->execute([$_SERVER['REMOTE_ADDR'], $tv['id']]);
            
            header('Location: presentaciones.php');
            exit();
        } else {
            $error = "Credenciales incorrectas o TV inactiva";
        }
    }
?>

<!DOCTYPE html>
    <html lang="es">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Login - Sistema de TV</title>
            <link rel="icon" href="assets/img/favicon.ico" type="image/x-icon"/>
            <style>
                * {
                    margin: 0;
                    padding: 0;
                    box-sizing: border-box;
                }
                
                body {
                    font-family: Arial, sans-serif;
                    background: linear-gradient(135deg, #08db21ff 0%, #57dc8eff 100%);
                    height: 100vh;
                    display: flex;
                    justify-content: center;
                    align-items: center;
                }
                
                .login-container {
                    background: white;
                    padding: 40px;
                    border-radius: 10px;
                    box-shadow: 0 15px 35px rgba(0,0,0,0.1);
                    width: 100%;
                    max-width: 400px;
                }
                
                h1 {
                    text-align: center;
                    margin-bottom: 30px;
                    color: #333;
                }
                
                .form-group {
                    margin-bottom: 20px;
                }
                
                label {
                    display: block;
                    margin-bottom: 5px;
                    color: #555;
                    font-weight: bold;
                }
                
                input[type="text"],
                input[type="password"] {
                    width: 100%;
                    padding: 12px;
                    border: 2px solid #ddd;
                    border-radius: 5px;
                    font-size: 16px;
                    transition: border-color 0.3s;
                }
                
                input[type="text"]:focus,
                input[type="password"]:focus {
                    outline: none;
                    border-color: #667eea;
                }
                
                .btn {
                    width: 100%;
                    padding: 12px;
                    background: #23cb3aff;
                    color: white;
                    border: none;
                    border-radius: 5px;
                    font-size: 16px;
                    cursor: pointer;
                    transition: background 0.3s;
                }
                
                .btn:hover {
                    background: #078507ff;
                }
                
                .error {
                    background: #ffebee;
                    color: #c62828;
                    padding: 10px;
                    border-radius: 5px;
                    margin-bottom: 20px;
                    text-align: center;
                }
            </style>
        </head>
        <body>
            <div class="login-container">
                <h1>Login TV</h1>
                
                <?php if (isset($error)): ?>
                    <div class="error"><?php echo htmlspecialchars($error); ?></div>
                <?php endif; ?>
                
                <form method="POST" action="">
                    <div class="form-group">
                        <label for="nombre_pc">Nombre de TV:</label>
                        <input type="text" id="nombre_pc" name="nombre_pc" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="contrasena">Contraseña:</label>
                        <input type="password" id="contrasena" name="contrasena" required>
                    </div>
                    
                    <button type="submit" class="btn">Iniciar Presentación</button>
                </form>
            </div>
        </body>
    </html>