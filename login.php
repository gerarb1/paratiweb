<?php
require 'includes/funciones.php';

$error = '';

// Si ya está logueado, enviarlo a su página correspondiente
if (isLoggedIn()) {
    if (isAdmin()) {
        // --- CORRECCIÓN AQUÍ ---
        header('Location: admin/panel.php'); // Apuntar al nuevo panel
    } else {
        header('Location: index.php');
    }
    exit;
}

// Procesar formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    
    if (empty($email) || empty($password)) {
        $error = 'Por favor completa todos los campos';
    } else {

        // LoginUser ahora devuelve: ['success' => bool, 'message' => string]
        $result = loginUser($email, $password);

        if ($result['success']) {

            // Redirigir según el rol
            if (isAdmin()) {
                // --- CORRECCIÓN AQUÍ ---
                header('Location: admin/panel.php'); // Apuntar al nuevo panel
            } else {
                header('Location: index.php');
            }
            exit;

        } else {
            // Mostrar mensaje de error
            $error = $result['message'];
        }
    }
}
?>

<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Iniciar Sesión - Para Ti Sucre</title>
  <link rel="stylesheet" href="assets/css/styles.css?v=1.3">
  <link rel="stylesheet" href="assets/css/auth.css?v=1.3">
</head>
<body>

  <nav class="navbar">
    <div class="nav-container">
      <a class="nav-brand" href="index.php">Para Ti Sucre</a>
    </div>
  </nav>

  <div class="auth-container">
    <div class="auth-card">
      <div class="auth-header">
        <h1>Bienvenido</h1>
        <p>Inicia sesión para continuar</p>
      </div>

      <?php if ($error): ?>
        <div class="alert alert-error">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/>
            <line x1="12" y1="16" x2="12.01" y2="16"/>
          </svg>
          <?php echo htmlspecialchars($error); ?>
        </div>
      <?php endif; ?>

      <form method="POST" class="auth-form" action="login.php">
        <div class="form-group">
          <label for="email">Correo Electrónico</label>
          <input 
            type="email" 
            id="email" 
            name="email" 
            class="input" 
            placeholder="tu@email.com"
            value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>"
            required
          >
        </div>

        <div class="form-group">
          <label for="password">Contraseña</label>
          <input 
            type="password" 
            id="password" 
            name="password" 
            class="input" 
            placeholder="Tu contraseña"
            required
          >
        </div>

        <button type="submit" class="btn btn-primary btn-full btn-large">
          Iniciar Sesión
        </button>
      </form>

      <div class="auth-footer">
        <p>¿No tienes una cuenta? <a href="registro.php">Regístrate aquí</a></p>
        <a href="index.php" class="link-back">← Volver a la tienda</a>
      </div>
    </div>
  </div>

</body>
</html>