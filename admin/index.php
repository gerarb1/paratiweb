<?php
require '../includes/funciones.php';

// Verificar que sea administrador
if (!isLoggedIn() || !isAdmin()) {
    header('Location: ../login.php');
    exit;
}

$currentUser = getCurrentUser();

// Obtener estadísticas
global $conn;

// Total de productos
$stmt = $conn->prepare("SELECT COUNT(*) as total FROM productos");
$stmt->execute();
$totalProductos = $stmt->get_result()->fetch_assoc()['total'];

// Total de clientes
$stmt = $conn->prepare("SELECT COUNT(*) as total FROM usuarios WHERE rol = 'cliente'");
$stmt->execute();
$totalClientes = $stmt->get_result()->fetch_assoc()['total'];

// Total de pedidos (si existe la tabla)
$totalPedidos = 0;
$result = $conn->query("SHOW TABLES LIKE 'pedidos'");
if ($result->num_rows > 0) {
    $stmt = $conn->prepare("SELECT COUNT(*) as total FROM pedidos");
    $stmt->execute();
    $totalPedidos = $stmt->get_result()->fetch_assoc()['total'];
}

// Ventas totales (si existe la tabla pedidos)
$ventasTotales = 0;
if ($result->num_rows > 0) {
    $stmt = $conn->prepare("SELECT SUM(total) as ventas FROM pedidos WHERE estado != 'cancelado'");
    $stmt->execute();
    $ventasTotales = $stmt->get_result()->fetch_assoc()['ventas'] ?? 0;
}
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Panel Administrador - Para Ti Sucre</title>
  <link rel="stylesheet" href="../assets/css/styles.css?v=1.3">
  <link rel="stylesheet" href="../assets/css/admin.css?v=1.3">
</head>
<body>

  <!-- NAVBAR ADMIN -->
  <nav class="navbar admin-navbar">
    <div class="nav-container">
      <a class="nav-brand" href="index.php">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <rect x="3" y="3" width="18" height="18" rx="2" ry="2"/>
          <line x1="9" y1="9" x2="15" y2="9"/><line x1="9" y1="15" x2="15" y2="15"/>
        </svg>
        Panel Admin
      </a>
      
      <div class="nav-actions">
        <a class="btn btn-ghost" href="../index.php">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/>
          </svg>
          Volver a la Tienda
        </a>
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

  <!-- LAYOUT ADMIN -->
  <div class="admin-layout">
    
    <!-- SIDEBAR -->
    <aside class="admin-sidebar">
      <nav class="sidebar-nav">
        <a href="index.php" class="sidebar-link active">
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
        <a href="pedidos.php" class="sidebar-link">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
            <polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/>
            <line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/>
          </svg>
          Pedidos
        </a>
        <a href="clientes.php" class="sidebar-link">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
            <circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/>
            <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
          </svg>
          Clientes
        </a>
      </nav>
    </aside>

    <!-- CONTENIDO PRINCIPAL -->
    <main class="admin-main">
      
      <!-- HEADER -->
      <div class="admin-header">
        <div>
          <h1>Dashboard</h1>
          <p>Bienvenido, <?php echo htmlspecialchars($currentUser['nombre']); ?></p>
        </div>
      </div>

      <!-- TARJETAS DE ESTADÍSTICAS -->
      <div class="stats-grid">
        
        <div class="stat-card">
          <div class="stat-icon blue">
            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/>
            </svg>
          </div>
          <div class="stat-content">
            <div class="stat-label">Total Productos</div>
            <div class="stat-value"><?php echo $totalProductos; ?></div>
          </div>
        </div>

        <div class="stat-card">
          <div class="stat-icon green">
            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
              <polyline points="14 2 14 8 20 8"/>
            </svg>
          </div>
          <div class="stat-content">
            <div class="stat-label">Total Pedidos</div>
            <div class="stat-value"><?php echo $totalPedidos; ?></div>
          </div>
        </div>

        <div class="stat-card">
          <div class="stat-icon orange">
            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
              <circle cx="9" cy="7" r="4"/>
            </svg>
          </div>
          <div class="stat-content">
            <div class="stat-label">Total Clientes</div>
            <div class="stat-value"><?php echo $totalClientes; ?></div>
          </div>
        </div>

        <div class="stat-card">
          <div class="stat-icon purple">
            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/>
            </svg>
          </div>
          <div class="stat-content">
            <div class="stat-label">Ventas Totales</div>
            <div class="stat-value">$<?php echo number_format($ventasTotales, 2); ?></div>
          </div>
        </div>

      </div>

      <!-- ACCIONES RÁPIDAS -->
      <div class="quick-actions">
        <h2>Acciones Rápidas</h2>
        <div class="action-grid">
          <a href="productos.php?action=new" class="action-card">
            <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="16"/>
              <line x1="8" y1="12" x2="16" y2="12"/>
            </svg>
            <h3>Agregar Producto</h3>
            <p>Crear un nuevo producto en el catálogo</p>
          </a>
          
          <a href="productos.php" class="action-card">
            <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/>
            </svg>
            <h3>Gestionar Productos</h3>
            <p>Ver, editar y eliminar productos</p>
          </a>
          
          <a href="pedidos.php" class="action-card">
            <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
              <polyline points="14 2 14 8 20 8"/>
            </svg>
            <h3>Ver Pedidos</h3>
            <p>Administrar pedidos de clientes</p>
          </a>
          
          <a href="clientes.php" class="action-card">
            <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
              <circle cx="9" cy="7" r="4"/>
            </svg>
            <h3>Ver Clientes</h3>
            <p>Lista de clientes registrados</p>
          </a>
        </div>
      </div>

    </main>
  </div>

  <script>
    // Menú de usuario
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