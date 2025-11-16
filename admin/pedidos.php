<?php
require '../includes/funciones.php';

if (!isLoggedIn() || !isAdmin()) {
    header('Location: ../login.php');
    exit;
}

$currentUser = getCurrentUser();

// Verificar si existe la tabla pedidos
global $conn;
$result = $conn->query("SHOW TABLES LIKE 'pedidos'");
$tablaPedidosExiste = $result->num_rows > 0;

$pedidos = [];
if ($tablaPedidosExiste) {
    $stmt = $conn->prepare("
        SELECT p.*, u.nombre as cliente_nombre, u.email as cliente_email 
        FROM pedidos p 
        LEFT JOIN usuarios u ON p.cliente_id = u.id 
        ORDER BY p.fecha_pedido DESC
    ");
    $stmt->execute();
    $result = $stmt->get_result();
    $pedidos = $result->fetch_all(MYSQLI_ASSOC);
}

// Actualizar estado de pedido
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $orderId = intval($_POST['order_id']);
    $newStatus = $_POST['status'];
    
    $result = updateOrderStatus($orderId, $newStatus);
    if ($result['success']) {
        header('Location: pedidos.php');
        exit;
    }
}
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pedidos - Admin</title>
  <link rel="stylesheet" href="../assets/css/styles.css?v=1.4">
  <link rel="stylesheet" href="../assets/css/admin.css?v=1.4">
</head>
<body>

  <nav class="navbar admin-navbar">
    <div class="nav-container">
      <a class="nav-brand" href="index.php">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <rect x="3" y="3" width="18" height="18" rx="2" ry="2"/>
        </svg>
        Panel Admin
      </a>
      <div class="nav-actions">
        <a class="btn btn-ghost" href="../index.php">Volver a la Tienda</a>
        <div class="user-menu">
          <button class="btn btn-ghost user-menu-btn">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>
            </svg>
            <?php echo htmlspecialchars($currentUser['nombre']); ?>
          </button>
          <div class="user-dropdown">
            <a href="../perfil.php" class="dropdown-item">Mi Perfil</a>
            <div class="dropdown-divider"></div>
            <a href="../logout.php" class="dropdown-item logout-link">Cerrar Sesión</a>
          </div>
        </div>
      </div>
    </div>
  </nav>

  <div class="admin-layout">
    
    <aside class="admin-sidebar">
      <nav class="sidebar-nav">
        <a href="index.php" class="sidebar-link">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/>
            <rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/>
          </svg>
          Dashboard
        </a>
        <a href="productos.php" class="sidebar-link">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/>
          </svg>
          Productos
        </a>
        <a href="pedidos.php" class="sidebar-link active">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
            <polyline points="14 2 14 8 20 8"/>
          </svg>
          Pedidos
        </a>
        <a href="clientes.php" class="sidebar-link">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
            <circle cx="9" cy="7" r="4"/>
          </svg>
          Clientes
        </a>
      </nav>
    </aside>

    <main class="admin-main">
      
      <div class="admin-header">
        <div>
          <h1>Pedidos</h1>
          <p>Gestiona los pedidos de clientes</p>
        </div>
      </div>

      <?php if (!$tablaPedidosExiste): ?>
        
        <div class="empty-state">
          <svg width="120" height="120" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
            <polyline points="14 2 14 8 20 8"/>
          </svg>
          <h2>Sistema de Pedidos No Configurado</h2>
          <p>Por favor ejecuta el script SQL que se encuentra en el archivo de actualizaciones.</p>
        </div>

      <?php elseif (empty($pedidos)): ?>
        
        <div class="empty-state">
          <svg width="120" height="120" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
            <polyline points="14 2 14 8 20 8"/>
          </svg>
          <h2>No hay pedidos aún</h2>
          <p>Los pedidos de clientes aparecerán aquí</p>
        </div>

      <?php else: ?>
        
        <div class="table-container">
          <table class="admin-table">
            <thead>
              <tr>
                <th>ID</th>
                <th>Cliente</th>
                <th>Total</th>
                <th>Estado</th>
                <th>Fecha</th>
                <th>Acciones</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($pedidos as $pedido): ?>
              <tr>
                <td><strong>#<?php echo str_pad($pedido['id'], 6, '0', STR_PAD_LEFT); ?></strong></td>
                <td>
                  <?php echo htmlspecialchars($pedido['cliente_nombre']); ?><br>
                  <small style="color:#999;"><?php echo htmlspecialchars($pedido['cliente_email']); ?></small>
                </td>
                <td><strong>$<?php echo number_format($pedido['total'], 2); ?></strong></td>
                <td>
                  <form method="POST" style="display: inline-block;">
                    <input type="hidden" name="order_id" value="<?php echo $pedido['id']; ?>">
                    <select name="status" class="status-select badge-<?php echo $pedido['estado']; ?>" onchange="this.form.submit()">
                      <option value="pendiente" <?php echo $pedido['estado'] === 'pendiente' ? 'selected' : ''; ?>>Pendiente</option>
                      <option value="procesando" <?php echo $pedido['estado'] === 'procesando' ? 'selected' : ''; ?>>Procesando</option>
                      <option value="enviado" <?php echo $pedido['estado'] === 'enviado' ? 'selected' : ''; ?>>Enviado</option>
                      <option value="entregado" <?php echo $pedido['estado'] === 'entregado' ? 'selected' : ''; ?>>Entregado</option>
                      <option value="cancelado" <?php echo $pedido['estado'] === 'cancelado' ? 'selected' : ''; ?>>Cancelado</option>
                    </select>
                    <button type="submit" name="update_status" style="display: none;"></button>
                  </form>
                </td>
                <td><?php echo date('d/m/Y H:i', strtotime($pedido['fecha'])); ?></td>
                <td>
                  <a href="../pedido-detalle.php?id=<?php echo $pedido['id']; ?>" class="btn-icon btn-view" title="Ver detalles">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                      <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                      <circle cx="12" cy="12" r="3"/>
                    </svg>
                  </a>
                </td>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>

      <?php endif; ?>

    </main>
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