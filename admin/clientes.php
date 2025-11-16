<?php
require '../includes/funciones.php';

if (!isLoggedIn() || !isAdmin()) {
    header('Location: ../login.php');
    exit;
}

$currentUser = getCurrentUser();
$search = $_GET['search'] ?? '';

// Obtener clientes
global $conn;
$sql = "SELECT * FROM usuarios WHERE rol = 'cliente'";
$params = [];
$types = "";

if ($search) {
    $sql .= " AND (nombre LIKE ? OR email LIKE ?)";
    $searchTerm = "%" . $search . "%";
    $params = [$searchTerm, $searchTerm];
    $types = "ss";
}

$sql .= " ORDER BY fecha_registro DESC";

$stmt = $conn->prepare($sql);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();
$clientes = $result->fetch_all(MYSQLI_ASSOC);
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Clientes - Admin</title>
  <link rel="stylesheet" href="../assets/css/styles.css?v=1.3">
  <link rel="stylesheet" href="../assets/css/admin.css?v=1.3">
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
        <a href="pedidos.php" class="sidebar-link">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
            <polyline points="14 2 14 8 20 8"/>
          </svg>
          Pedidos
        </a>
        <a href="clientes.php" class="sidebar-link active">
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
          <h1>Clientes</h1>
          <p>Lista de clientes registrados (<?php echo count($clientes); ?>)</p>
        </div>
      </div>

      <div class="admin-toolbar">
        <form method="GET" class="search-form">
          <input type="search" name="search" class="input" placeholder="Buscar clientes..." value="<?php echo htmlspecialchars($search); ?>">
          <button type="submit" class="btn btn-primary">Buscar</button>
        </form>
      </div>

      <div class="table-container">
        <table class="admin-table">
          <thead>
            <tr>
              <th>ID</th>
              <th>Nombre</th>
              <th>Email</th>
              <th>Teléfono</th>
              <th>Fecha Registro</th>
            </tr>
          </thead>
          <tbody>
            <?php if (empty($clientes)): ?>
              <tr><td colspan="5" style="text-align:center;padding:2rem;color:#999;">No hay clientes registrados</td></tr>
            <?php else: ?>
              <?php foreach ($clientes as $cliente): ?>
              <tr>
                <td><?php echo $cliente['id']; ?></td>
                <td><strong><?php echo htmlspecialchars($cliente['nombre']); ?></strong></td>
                <td><?php echo htmlspecialchars($cliente['email']); ?></td>
                <td><?php echo htmlspecialchars($cliente['telefono'] ?: '-'); ?></td>
                <td><?php echo date('d/m/Y', strtotime($cliente['fecha_registro'])); ?></td>
              </tr>
              <?php endforeach; ?>
            <?php endif; ?>
          </tbody>
        </table>
      </div>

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