<?php
require 'includes/funciones.php';

// Verificar que esté logueado
if (!isLoggedIn()) {
    header('Location: login.php');
    exit;
}

$currentUser = getCurrentUser();
$error = '';
$success = '';

// Obtener datos actuales del usuario desde la BD
global $conn;
$stmt = $conn->prepare("SELECT * FROM usuarios WHERE id = ?");
$stmt->bind_param("i", $currentUser['id']);
$stmt->execute();
$result = $stmt->get_result();
$userData = $result->fetch_assoc();

// Si no se encuentra el usuario, cerrar sesión y redirigir
if (!$userData) {
    logoutUser();
    header('Location: login.php');
    exit;
}

// Procesar actualización de perfil
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre'] ?? '');
    $telefono = trim($_POST['telefono'] ?? '');
    $password_new = $_POST['password_new'] ?? '';
    $password_confirm = $_POST['password_confirm'] ?? '';
    
    if (empty($nombre)) {
        $error = 'El nombre es obligatorio';
    } elseif (!empty($password_new) && $password_new !== $password_confirm) {
        $error = 'Las contraseñas no coinciden';
    } elseif (!empty($password_new) && strlen($password_new) < 6) {
        $error = 'La contraseña debe tener al menos 6 caracteres';
    } else {
        // Usar la función updateUserProfile
        $result = updateUserProfile($currentUser['id'], $nombre, $telefono, $password_new);
        
        if ($result['success']) {
            $success = $result['message'];
            // Actualizar $userData con los nuevos valores
            $userData['nombre'] = $nombre;
            $userData['telefono'] = $telefono;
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
  <title>Mi Perfil - Para Ti Sucre</title>
  <link rel="stylesheet" href="assets/css/styles.css?v=1.3">
  <link rel="stylesheet" href="assets/css/auth.css?v=1.3">
</head>
<body>

  <nav class="navbar">
    <div class="nav-container">
      <a class="nav-brand" href="index.php">Para Ti Sucre</a>
      
      <ul class="nav-menu">
        <li><a href="index.php">Inicio</a></li>
      </ul>
      
      <div class="nav-actions">
        <a class="btn btn-ghost" href="carrito.php">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/>
            <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/>
          </svg>
          Carrito (<?php echo getCartCount(); ?>)
        </a>
        <div class="user-menu">
          <button class="btn btn-ghost active user-menu-btn">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>
            </svg>
            <?php echo htmlspecialchars($currentUser['nombre']); ?>
          </button>
          <div class="user-dropdown">
            <a href="perfil.php" class="dropdown-item">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>
              </svg>
              Mi Perfil
            </a>
            <a href="mis-pedidos.php" class="dropdown-item">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/>
              </svg>
              Mis Pedidos
            </a>
            <?php if (isAdmin()): ?>
              <div class="dropdown-divider"></div>
              <a href="admin/index.php" class="dropdown-item admin-link">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                  <rect x="3" y="3" width="18" height="18" rx="2" ry="2"/>
                  <line x1="9" y1="9" x2="15" y2="9"/><line x1="9" y1="15" x2="15" y2="15"/>
                </svg>
                Panel Admin
              </a>
            <?php endif; ?>
            <div class="dropdown-divider"></div>
            <a href="logout.php" class="dropdown-item logout-link">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                <polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/>
              </svg>
              Cerrar Sesión
            </a>
          </div>
        </div>
      </div>
    </div>
  </nav>

  <div class="container" style="max-width: 800px; padding-top: 3rem;">
    
    <div class="breadcrumb">
      <a href="index.php" class="breadcrumb-link">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <path d="M19 12H5M12 19l-7-7 7-7"/>
        </svg>
        Volver al inicio
      </a>
    </div>

    <div class="auth-card" style="max-width: 100%;">
      <div class="auth-header">
        <h1>Mi Perfil</h1>
        <p>Administra tu información personal</p>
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
          <?php echo htmlspecialchars($success); ?>
        </div>
      <?php endif; ?>

      <form method="POST" class="auth-form">
        
        <div class="form-group">
          <label>Email</label>
          <input 
            type="email" 
            class="input" 
            value="<?php echo htmlspecialchars($userData['email']); ?>"
            disabled
          >
          <small style="color: #999; font-size: 0.85rem;">El email no puede ser modificado</small>
        </div>

        <div class="form-group">
          <label for="nombre">Nombre Completo *</label>
          <input 
            type="text" 
            id="nombre" 
            name="nombre" 
            class="input" 
            value="<?php echo htmlspecialchars($userData['nombre']); ?>"
            required
          >
        </div>

        <div class="form-group">
          <label for="telefono">Teléfono</label>
          <input 
            type="tel" 
            id="telefono" 
            name="telefono" 
            class="input" 
            value="<?php echo htmlspecialchars($userData['telefono'] ?? ''); ?>"
            placeholder="+591 12345678"
          >
        </div>

        <div style="border-top: 2px solid #f0f0f0; padding-top: 1.5rem; margin-top: 1rem;">
          <h3 style="font-size: 1.1rem; margin-bottom: 1rem; color: #666;">Cambiar Contraseña (Opcional)</h3>
          
          <div class="form-group">
            <label for="password_new">Nueva Contraseña</label>
            <input 
              type="password" 
              id="password_new" 
              name="password_new" 
              class="input" 
              placeholder="Dejar vacío para no cambiar"
            >
          </div>

          <div class="form-group">
            <label for="password_confirm">Confirmar Nueva Contraseña</label>
            <input 
              type="password" 
              id="password_confirm" 
              name="password_confirm" 
              class="input" 
              placeholder="Repetir nueva contraseña"
            >
          </div>
        </div>

        <button type="submit" class="btn btn-primary btn-full btn-large">
          Guardar Cambios
        </button>
      </form>

      <div class="auth-footer">
        <p style="color: #999; font-size: 0.9rem;">
          Miembro desde: <?php echo date('d/m/Y', strtotime($userData['fecha_registro'])); ?>
        </p>
      </div>
    </div>

  </div>

  <script>
    document.addEventListener('DOMContentLoaded', function() {
      const userMenuBtn = document.querySelector('.user-menu-btn');
      const userDropdown = document.querySelector('.user-dropdown');
      
      if (userMenuBtn && userDropdown) {
        userMenuBtn.addEventListener('click', function(e) {
          e.stopPropagation();
          userDropdown.classList.toggle('show');
        });
        
        document.addEventListener('click', function() {
          userDropdown.classList.remove('show');
        });
      }
    });
  </script>

</body>
</html>