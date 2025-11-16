<?php
// templates/header.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 1. Detectamos si estamos en la carpeta /admin/
$is_admin_area = (strpos($_SERVER['REQUEST_URI'], '/admin/') !== false);

// 2. Definimos las rutas dinámicamente
// Si estamos en admin, bajamos un nivel (../)
$home_path   = $is_admin_area ? '../index.php' : './index.php';
$cart_path   = $is_admin_area ? '../carrito.php' : './carrito.php';
$panel_path  = $is_admin_area ? './panel.php' : './admin/panel.php';
$logout_path = $is_admin_area ? '../logout.php' : './logout.php';
$login_path  = $is_admin_area ? '../login.php' : './login.php';
?>
<!-- ===== BARRA DE NAVEGACIÓN OSCURA (REUTILIZABLE) ===== -->
<nav class="navbar">
  <div class="nav-container">
    <a class="nav-brand" href="<?php echo $home_path; ?>">Para Ti Sucre</a>
    
    <ul class="nav-menu">
      <?php if ($is_admin_area): ?>
        <!-- 3. Opción "Volver a la Tienda" (SOLO EN ADMIN) -->
        <li><a href="<?php echo $home_path; ?>">← Volver a la Tienda</a></li>
      <?php else: ?>
        <li><a href="<?php echo $home_path; ?>" class="<?php echo (basename($_SERVER['PHP_SELF']) == 'index.php') ? 'active' : ''; ?>">Inicio</a></li>
      <?php endif; ?>
    </ul>

    <div class="nav-actions">
      
      <a class="btn btn-ghost" href="<?php echo $cart_path; ?>">
        Carrito (<?php echo isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0 ?>)
      </a>

      <?php if (isset($_SESSION['user_id'])): ?>
        
        <?php if (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin'): ?>
          <!-- 4. Marca el botón "Panel Admin" como activo si estamos en el panel -->
          <a class="btn <?php echo $is_admin_area ? 'btn-primary active' : 'btn-primary'; ?>" href="<?php echo $panel_path; ?>">
            Panel Admin
          </a>
        <?php endif; ?>

        <a class="btn btn-ghost" href="<?php echo $logout_path; ?>">Salir</a>
      
      <?php else: ?>
        
        <a class="btn btn-ghost" href="<?php echo $login_path; ?>">Login / Registro</a>
      
      <?php endif; ?>

    </div>
  </div>
</nav>