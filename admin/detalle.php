<?php
require 'includes/funciones.php';

if (!isLoggedIn()) {
    header('Location: login.php');
    exit;
}

$currentUser = getCurrentUser();
$orderId = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Obtener detalles del pedido (solo si pertenece al usuario, a menos que sea admin)
$order = isAdmin() 
    ? getOrderDetails($orderId) 
    : getOrderDetails($orderId, $currentUser['id']);

if (!$order) {
    header('Location: mis-pedidos.php');
    exit;
}
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Detalle del Pedido #<?php echo $order['id']; ?> - Para Ti Sucre</title>
  <link rel="stylesheet" href="assets/css/styles.css?v=1.4">
  <link rel="stylesheet" href="assets/css/pedidos.css?v=1.4">
  <link rel="stylesheet" href="assets/css/checkout.css?v=1.4">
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
          Carrito (<?php echo getCartCount(); ?>)
        </a>
        <div class="user-menu">
          <button class="btn btn-ghost user-menu-btn">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>
            </svg>
            <?php echo htmlspecialchars($currentUser['nombre']); ?>
          </button>
          <div class="user-dropdown">
            <a href="perfil.php" class="dropdown-item">Mi Perfil</a>
            <a href="mis-pedidos.php" class="dropdown-item">Mis Pedidos</a>
            <?php if (isAdmin()): ?>
              <div class="dropdown-divider"></div>
              <a href="admin/index.php" class="dropdown-item admin-link">Panel Admin</a>
            <?php endif; ?>
            <div class="dropdown-divider"></div>
            <a href="logout.php" class="dropdown-item logout-link">Cerrar Sesión</a>
          </div>
        </div>
      </div>
    </div>
  </nav>

  <div class="container checkout-container">
    
    <div class="breadcrumb">
      <a href="<?php echo isAdmin() ? 'admin/pedidos.php' : 'mis-pedidos.php'; ?>" class="breadcrumb-link">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <path d="M19 12H5M12 19l-7-7 7-7"/>
        </svg>
        Volver a <?php echo isAdmin() ? 'Pedidos' : 'Mis Pedidos'; ?>
      </a>
    </div>

    <div class="confirmation-card">
      <h1>Pedido #<?php echo str_pad($order['id'], 6, '0', STR_PAD_LEFT); ?></h1>
      <p class="confirmation-subtitle">Fecha: <?php echo date('d/m/Y H:i', strtotime($order['fecha'])); ?></p>
      
      <span class="badge badge-<?php echo $order['estado']; ?>" style="font-size: 1rem; padding: 0.75rem 1.5rem; margin: 1rem 0;">
        <?php echo ucfirst($order['estado']); ?>
      </span>

      <div class="order-info-grid" style="margin-top: 2rem;">
        <div class="info-item">
          <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>
          </svg>
          <div>
            <strong>Cliente</strong>
            <p><?php echo htmlspecialchars($order['cliente_nombre']); ?></p>
            <small style="color: #999;"><?php echo htmlspecialchars($order['cliente_email']); ?></small>
          </div>
        </div>

        <div class="info-item">
          <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/>
          </svg>
          <div>
            <strong>Teléfono</strong>
            <p><?php echo htmlspecialchars($order['telefono']); ?></p>
          </div>
        </div>

        <div class="info-item">
          <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/>
          </svg>
          <div>
            <strong>Dirección de Entrega</strong>
            <p><?php echo htmlspecialchars($order['direccion_entrega']); ?></p>
          </div>
        </div>

        <div class="info-item">
          <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/>
          </svg>
          <div>
            <strong>Total del Pedido</strong>
            <p style="font-size: 1.5rem; color: #8B4513; font-weight: 700;">
              $<?php echo number_format($order['total'], 2); ?>
            </p>
          </div>
        </div>
      </div>

      <?php if (!empty($order['notas'])): ?>
      <div class="confirmation-note">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
          <polyline points="14 2 14 8 20 8"/>
        </svg>
        <div>
          <strong style="display: block; margin-bottom: 0.25rem;">Notas del pedido:</strong>
          <p><?php echo htmlspecialchars($order['notas']); ?></p>
        </div>
      </div>
      <?php endif; ?>

      <div class="order-items">
        <h3>Productos del Pedido</h3>
        <?php foreach ($order['items'] as $item): ?>
        <div class="order-item">
          <img src="<?php echo htmlspecialchars($item['imagen_url'] ?: 'assets/img/placeholder.png'); ?>" 
               alt="<?php echo htmlspecialchars($item['producto_nombre']); ?>">
          <div class="order-item-info">
            <strong><?php echo htmlspecialchars($item['producto_nombre']); ?></strong>
            <p>Cantidad: <?php echo $item['cantidad']; ?> × $<?php echo number_format($item['precio'], 2); ?></p>
          </div>
          <span class="order-item-total">$<?php echo number_format($item['subtotal'], 2); ?></span>
        </div>
        <?php endforeach; ?>
      </div>

      <div class="confirmation-actions">
        <?php if (isAdmin()): ?>
          <a href="admin/pedidos.php" class="btn btn-ghost btn-large">
            Volver a Pedidos
          </a>
        <?php else: ?>
          <a href="mis-pedidos.php" class="btn btn-ghost btn-large">
            Ver Todos mis Pedidos
          </a>
          <a href="index.php" class="btn btn-primary btn-large">
            Seguir Comprando
          </a>
        <?php endif; ?>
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