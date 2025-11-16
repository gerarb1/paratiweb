?><?php
require 'includes/funciones.php';

// OBTENER FILTROS
$category = $_GET['category'] ?? null;
$search = $_GET['search'] ?? null;

// OBTENER DATOS
$products = getAllProducts($category, $search);
$categories = getAllCategories();
$currentUser = getCurrentUser();
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Para Ti Sucre - Chocolates Artesanales</title>
  <link rel="stylesheet" href="assets/css/styles.css?v=1.3">
</head>
<body>

  <!-- NAVBAR -->
  <nav class="navbar">
    <div class="nav-container">
      <a class="nav-brand" href="index.php">Para Ti Sucre</a>
      
      <ul class="nav-menu">
        <li><a href="index.php" class="active">Inicio</a></li>
      </ul>
      
      <div class="nav-actions">
        <a class="btn btn-ghost" href="carrito.php">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/>
            <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/>
          </svg>
          Carrito (<?php echo isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0; ?>)
        </a>
        
        <?php if (isLoggedIn()): ?>
          <!-- USUARIO LOGUEADO -->
          <div class="user-menu">
            <button class="btn btn-ghost user-menu-btn">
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
        <?php else: ?>
          <!-- USUARIO NO LOGUEADO -->
          <a class="btn btn-ghost" href="login.php">Iniciar Sesión</a>
          <a class="btn btn-primary" href="registro.php">Crear Cuenta</a>
        <?php endif; ?>
      </div>
    </div>
  </nav>

  <!-- HERO SECTION -->
  <header class="hero">
    <div class="hero-content">
      <img src="assets/images/chocolatesparati.png" alt="Logo Para Ti Sucre" class="hero-logo">
      <h1>Para Ti Sucre</h1>
      <p>Momentos que se convierten en recuerdos eternos.</p>
    </div>
  </header>

  <!-- CONTENIDO PRINCIPAL -->
  <div class="container">

    <!-- BARRA DE FILTROS -->
    <div class="filter-bar">
      <form class="filter-search" action="index.php" method="GET">
        <input 
          class="input" 
          type="search" 
          name="search" 
          placeholder="Buscar por nombre..." 
          value="<?php echo htmlspecialchars($search ?? ''); ?>"
        >
        <?php if ($category): ?>
          <input type="hidden" name="category" value="<?php echo htmlspecialchars($category); ?>">
        <?php endif; ?>
        <button class="btn btn-primary" type="submit">Buscar</button>
      </form>

      <div class="filter-categories">
        <a class="btn <?php echo !$category ? 'btn-ghost active' : 'btn-ghost'; ?>" 
           href="index.php<?php echo $search ? '?search='.htmlspecialchars($search) : ''; ?>">
          Ver Todos
        </a>
        <?php foreach ($categories as $cat): 
          $catNombre = htmlspecialchars($cat['categoria']);
          $isActive = ($category === $cat['categoria']);
        ?>
          <a class="btn <?php echo $isActive ? 'btn-ghost active' : 'btn-ghost'; ?>" 
             href="index.php?category=<?php echo $catNombre; ?><?php echo $search ? '&search='.htmlspecialchars($search) : ''; ?>">
            <?php echo $catNombre; ?>
          </a>
        <?php endforeach; ?>
      </div>
    </div>

    <h2 class="page-header">Nuestros Productos</h2>
    
    <div class="grid">
      <?php if (empty($products)): ?>
        <div class="empty-message">
          <p>No se encontraron productos con esos criterios.</p>
        </div>
      <?php else: ?>
        <?php foreach ($products as $p): ?>
        <div class="card">
          <img 
            src="<?php echo !empty($p['imagen_url']) ? htmlspecialchars($p['imagen_url']) : 'assets/img/placeholder.png'; ?>" 
            alt="<?php echo htmlspecialchars($p['nombre']); ?>"
          >
          <div class="card-body">
            <h3><?php echo htmlspecialchars($p['nombre']); ?></h3>
            <?php if (!empty($p['descripcion'])): ?>
              <p><?php echo htmlspecialchars($p['descripcion']); ?></p>
            <?php endif; ?>
            <strong>$<?php echo number_format($p['precio'], 2); ?></strong>
            <div class="card-footer">
              <a class="btn btn-ghost" href="producto.php?id=<?php echo $p['id']; ?>">
                Ver Detalles
              </a>
              <form action="agregar_carrito.php" method="post">
                <input type="hidden" name="id" value="<?php echo $p['id']; ?>">
                <button class="btn btn-primary" type="submit">Agregar al Carrito</button>
              </form>
            </div>
          </div>
        </div>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>

    <footer class="footer">
      © <?php echo date('Y'); ?> Para Ti Sucre - Chocolates Artesanales
    </footer>
  </div>

  <script>
    // Toggle del menú de usuario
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