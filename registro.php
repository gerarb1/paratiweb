<?php
require 'includes/funciones.php';

$error = '';
$success = '';

// Si ya está logueado, redirigir
if (isLoggedIn()) {
    header('Location: index.php');
    exit;
}

// Procesar formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $password_confirm = $_POST['password_confirm'] ?? '';
    $telefono = trim($_POST['telefono'] ?? '');
    
    // Validaciones
    if (empty($nombre) || empty($email) || empty($password)) {
        $error = 'Por favor completa todos los campos obligatorios';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'El correo electrónico no es válido';
    } elseif (strlen($password) < 6) {
        $error = 'La contraseña debe tener al menos 6 caracteres';
    } elseif ($password !== $password_confirm) {
        $error = 'Las contraseñas no coinciden';
    } else {
        $result = registerUser($nombre, $email, $password, $telefono);
        
        if ($result['success']) {
            $success = $result['message'];
            // Auto-login después del registro
            loginUser($email, $password);
            header('refresh:2;url=index.php');
        } else {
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
  <title>Crear Cuenta - Para Ti Sucre</title>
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
        <h1>Crear Cuenta</h1>
        <p>Regístrate para empezar a comprar</p>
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

      <?php if ($success): ?>
        <div class="alert alert-success">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
            <polyline points="22 4 12 14.01 9 11.01"/>
          </svg>
          <?php echo htmlspecialchars($success); ?>. Redirigiendo...
        </div>
      <?php endif; ?>

      <form method="POST" class="auth-form">
        <div class="form-group">
          <label for="nombre">Nombre Completo *</label>
          <input 
            type="text" 
            id="nombre" 
            name="nombre" 
            class="input" 
            placeholder="Juan Pérez"
            value="<?php echo htmlspecialchars($_POST['nombre'] ?? ''); ?>"
            required
          >
        </div>

        <div class="form-group">
          <label for="email">Correo Electrónico *</label>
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
          <label for="telefono">Teléfono (Opcional)</label>
          <input 
            type="tel" 
            id="telefono" 
            name="telefono" 
            class="input" 
            placeholder="+591 12345678"
            value="<?php echo htmlspecialchars($_POST['telefono'] ?? ''); ?>"
          >
        </div>

        <div class="form-group">
          <label for="password">Contraseña *</label>
          <input 
            type="password" 
            id="password" 
            name="password" 
            class="input" 
            placeholder="Mínimo 6 caracteres"
            required
          >
        </div>

        <div class="form-group">
          <label for="password_confirm">Confirmar Contraseña *</label>
          <input 
            type="password" 
            id="password_confirm" 
            name="password_confirm" 
            class="input" 
            placeholder="Repite tu contraseña"
            required
          >
        </div>

        <button type="submit" class="btn btn-primary btn-full btn-large">
          Crear Cuenta
        </button>
      </form>

      <div class="auth-footer">
        <p>¿Ya tienes una cuenta? <a href="login.php">Inicia sesión aquí</a></p>
        <a href="index.php" class="link-back">← Volver a la tienda</a>
      </div>
    </div>
  </div>

</body>
</html>