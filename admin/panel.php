<?php
require '../includes/funciones.php';

// Verificar que sea administrador
if (!isAdmin()) {
    header('Location: ../index.php');
    exit;
}

$currentUser = getCurrentUser();

// Obtener estadísticas
global $conn;

// Total de productos
$result = $conn->query("SELECT COUNT(*) as total FROM productos");
$totalProductos = $result->fetch_assoc()['total'];

// Total de clientes
$result = $conn->query("SELECT COUNT(*) as total FROM usuarios WHERE rol = 'cliente'");
$totalClientes = $result->fetch_assoc()['total'];

// Total de pedidos (si existe la tabla)
$totalPedidos = 0;
$result = $conn->query("SHOW TABLES LIKE 'pedidos'");
if ($result->num_rows > 0) {
    $result = $conn->query("SELECT COUNT(*) as total FROM pedidos");
    $totalPedidos = $result->fetch_assoc()['total'];
}

// Productos recientes
$productosRecientes = $conn->query("SELECT * FROM productos ORDER BY id DESC LIMIT 5")->fetch_all(MYSQLI_ASSOC);
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Panel de Administración - Para Ti Sucre</title>
  <link rel="stylesheet" href="../assets/css/styles.css?v=1.3">
  <link rel="stylesheet" href="../assets/css/admin.css?v=1.3">
</head>
<body>

  <!-- NAVBAR -->
  <nav class="navbar">
    <div class="nav-container">
      <a class="nav-brand" href="../index.php">Para Ti Sucre</a>
      
      <ul class="nav-menu">
        <li><a href="../index.php">Ver Tienda</a></li>
      </ul>
      
      <div class="nav-actions">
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
    
    <!-- SIDEBAR -->
    <aside class="admin-sidebar">
      <div class="sidebar-header">
        <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <rect x="3" y="3" width="18" height="18" rx="2" ry="2"/>
          <line x1="9" y1="9" x2="15" y2="9"/><line x1="9" y1="15" x2="15" y2="15"/>
        </svg>
        <h2>Admin Panel</h2>
      </div>
      
      <nav class="sidebar-nav">
        <a href="index.php" class="nav-item active">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/>
            <rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/>
          </svg>
          Dashboard
        </a>
        <a href="productos.php" class="nav-item">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/>
          </svg>
          Productos
        </a>
        <a href="pedidos.php" class="nav-item">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/>
            <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/>
          </svg>
          Pedidos
        </a>
        <a href="clientes.php" class="nav-item">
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
    <main class="admin-content">
      
      <div class="content-header">
        <h1>Dashboard</h1>
        <p>Bienvenido al panel de administración</p>
      </div>

      <!-- TARJETAS DE ESTADÍSTICAS -->
      <div class="stats-grid">
        <div class="stat-card">
          <div class="stat-icon" style="background: #e3f2fd;">
            <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="#1976d2" stroke-width="2">
              <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/>
            </svg>
          </div>
          <div class="stat-info">
            <h3><?php echo $totalProductos; ?></h3>
            <p>Total Productos</p>
          </div>
        </div>

        <div class="stat-card">
          <div class="stat-icon" style="background: #f3e5f5;">
            <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="#7b1fa2" stroke-width="2">
              <circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/>
              <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/>
            </svg>
          </div>
          <div class="stat-info">
            <h3><?php echo $totalPedidos; ?></h3>
            <p>Total Pedidos</p>
          </div>
        </div>

        <div class="stat-card">
          <div class="stat-icon" style="background: #fff3e0;">
            <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="#e65100" stroke-width="2">
              <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
              <circle cx="9" cy="7" r="4"/>
            </svg>
          </div>
          <div class="stat-info">
            <h3><?php echo $totalClientes; ?></h3>
            <p>Total Clientes</p>
          </div>
        </div>
      </div>

      <!-- PRODUCTOS RECIENTES -->
      <div class="admin-section">
        <div class="section-header">
          <h2>Productos Recientes</h2>
          <a href="productos.php" class="btn btn-primary">Ver Todos</a>
        </div>

        <div class="table-container">
          <table class="admin-table">
            <thead>
              <tr>
                <th>Imagen</th>
                <th>Nombre</th>
                <th>Categoría</th>
                <th>Precio</th>
                <th>Acciones</th>
              </tr>
            </thead>
            <tbody>
              <?php if (empty($productosRecientes)): ?>
                <tr>
                  <td colspan="5" class="text-center">No hay productos registrados</td>
                </tr>
              <?php else: ?>
                <?php foreach ($productosRecientes as $producto): ?>
                <tr>
                  <td>
                    <img 
                      src="<?php echo !empty($producto['imagen_url']) ? htmlspecialchars($producto['imagen_url']) : '../assets/img/placeholder.png'; ?>" 
                      alt="<?php echo htmlspecialchars($producto['nombre']); ?>"
                      class="table-image"
                    >
                  </td>
                  <td>
                    <strong><?php echo htmlspecialchars($producto['nombre']); ?></strong>
                  </td>
                  <td>
                    <span class="badge"><?php echo htmlspecialchars($producto['categoria'] ?? 'Sin categoría'); ?></span>
                  </td>
                  <td>
                    <strong class="price">$<?php echo number_format($producto['precio'], 2); ?></strong>
                  </td>
                  <td>
                    <div class="action-buttons">
                      <a href="productos.php?edit=<?php echo $producto['id']; ?>" class="btn-action btn-edit" title="Editar">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                          <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
                          <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>
                        </svg>
                      </a>
                      <a href="../producto.php?id=<?php echo $producto['id']; ?>" target="_blank" class="btn-action btn-view" title="Ver">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                          <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                          <circle cx="12" cy="12" r="3"/>
                        </svg>
                      </a>
                    </div>
                  </td>
                </tr>
                <?php endforeach; ?>
              <?php endif; ?>
            </tbody>
          </table>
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