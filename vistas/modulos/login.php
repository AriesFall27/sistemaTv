<style>
  .login-container {
    position: relative;
    height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
  }
  
  .login-background {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-image: url('assets/img/login/bg.avif'); /* Cambia esta ruta por tu imagen */
    background-size: cover;
    background-position: center;
    z-index: -1;
  }
  
  .login-form-container {
    background-color: rgba(0, 0, 0, 0.7);
    padding: 2.5rem;
    border-radius: 10px;
    width: 100%;
    max-width: 350px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5);
  }
  
  .login-logo {
    text-align: center;
    margin-bottom: 2rem;
  }
  
  .login-logo img {
    max-width: 180px;
    height: auto;
  }
  
  .login-title {
    color: #fff;
    text-align: center;
    margin-bottom: 2rem;
    font-weight: 600;
  }
  
  .login-input-group {
    margin-bottom: 1.5rem;
    position: relative;
  }
  
  .login-input {
    width: 100%;
    padding: 12px 20px 12px 45px;
    border-radius: 5px;
    border: none;
    background-color: rgba(255, 255, 255, 0.9);
    font-size: 1rem;
  }
  
  .login-input-icon {
    position: absolute;
    left: 15px;
    top: 50%;
    transform: translateY(-50%);
    color: #00b259;
  }
  
  .login-btn {
    width: 100%;
    padding: 12px;
    border: none;
    border-radius: 5px;
    background-color: #00b259;
    color: white;
    font-weight: 600;
    cursor: pointer;
    transition: background-color 0.3s;
  }
  
  .login-btn:hover {
    background-color:rgba(0, 178, 89, 0.59);
  }
  
  .login-error {
    color: #ff6b6b;
    text-align: center;
    margin-top: 1rem;
    font-weight: 500;
  }
</style>

<div class="login-background"></div>

<div class="login-container">
  <div class="login-form-container">
    <div class="login-logo">
      <img src="assets/img/login/logo.png" alt="Nidec Logo">
    </div>
    
    <?php if($error_message): ?>
      <div class="login-error"><?php echo $error_message; ?></div>
    <?php endif; ?>
    
    <form method="post">
      <div class="login-input-group">
        <i class="fas fa-user login-input-icon"></i>
        <input type="text" class="login-input" name="ingUsuario" placeholder="Usuario" required>
      </div>
      
      <div class="login-input-group">
        <i class="fas fa-lock login-input-icon"></i>
        <input type="password" class="login-input" name="ingPassword" placeholder="Contraseña" required>
      </div>
      
      <button type="submit" class="login-btn">Ingresar</button>
    </form>
    
    <?php
      $login = new ControladorUsuarios();
      $login->ctrIngresoUsuario();
    ?>
  </div>
</div>