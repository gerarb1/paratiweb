<?php
require 'includes/funciones.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$product = getProduct($id);

if (!$product) {
    header("Location: index.php");
    exit;
}

$currentUser = getCurrentUser();

// Obtener productos relacionados (misma categoría)
$relatedProducts = [];
if (!empty($product['categoria'])) {
    global $pdo;
    $stmt = $conn->prepare("
        SELECT * FROM productos 
        WHERE categoria = ? AND id != ? 
        LIMIT 4
    ");
    $stmt->execute([$product['categoria'], $product['id']]);
    $relatedProducts = getRelatedProducts($product['id'], $product['categoria']);
}
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php echo htmlspecialchars($product['nombre']); ?> - Para Ti Sucre</title>
  <link rel="stylesheet" href="assets/css/styles.css?v=1.3">
  <link rel="stylesheet" href="assets/css/producto.css?v=1.3">
</head>
<body>

  <!-- NAVBAR -->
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
          Carrito (<?php echo isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0; ?>)
        </a>
        
        <?php if (isLoggedIn()): ?>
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
        <?php else: ?>
          <a class="btn btn-ghost" href="login.php">Iniciar Sesión</a>
          <a class="btn btn-primary" href="registro.php">Crear Cuenta</a>
        <?php endif; ?>
      </div>
    </div>
  </nav>

  <!-- CONTENIDO PRINCIPAL -->
  <div class="container">
    
    <!-- BREADCRUMB -->
    <div class="breadcrumb">
      <a href="index.php" class="breadcrumb-link">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <path d="M19 12H5M12 19l-7-7 7-7"/>
        </svg>
        Volver a la tienda
      </a>
      <?php if (!empty($product['categoria'])): ?>
        <span class="breadcrumb-separator">/</span>
        <a href="index.php?category=<?php echo urlencode($product['categoria']); ?>" class="breadcrumb-link">
          <?php echo htmlspecialchars($product['categoria']); ?>
        </a>
      <?php endif; ?>
    </div>

    <!-- DETALLE DEL PRODUCTO -->
    <div class="product-detail">
      
      <!-- GALERÍA DE IMÁGENES -->
      <div class="product-gallery">
        <div class="main-image">
          <img 
            src="<?php echo !empty($product['imagen_url']) ? htmlspecialchars($product['imagen_url']) : 'assets/img/placeholder.png'; ?>" 
            alt="<?php echo htmlspecialchars($product['nombre']); ?>"
            id="mainImage"
          >
        </div>
        
        <!-- Badge de categoría -->
        <?php if (!empty($product['categoria'])): ?>
          <div class="category-badge">
            <?php echo htmlspecialchars($product['categoria']); ?>
          </div>
        <?php endif; ?>
      </div>

      <!-- INFORMACIÓN DEL PRODUCTO -->
      <div class="product-info">
        <h1 class="product-title"><?php echo htmlspecialchars($product['nombre']); ?></h1>
        
        <?php if (!empty($product['descripcion'])): ?>
          <p class="product-description"><?php echo nl2br(htmlspecialchars($product['descripcion'])); ?></p>
        <?php endif; ?>

        <!-- PRECIO -->
        <div class="product-price-section">
          <div class="price-label">Precio</div>
          <div class="price-value">$<?php echo number_format($product['precio'], 2); ?></div>
        </div>

        <!-- FORMULARIO DE COMPRA -->
        <form action="agregar_carrito.php" method="post" class="add-to-cart-form">
          <div class="quantity-selector">
            <label for="qty">Cantidad</label>
            <div class="quantity-controls">
              <button type="button" class="qty-btn" onclick="decreaseQty()">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                  <line x1="5" y1="12" x2="19" y2="12"/>
                </svg>
              </button>
              <input 
                class="qty-input" 
                type="number" 
                name="qty" 
                id="qtyInput"
                value="1" 
                min="1" 
                max="99"
              >
              <button type="button" class="qty-btn" onclick="increaseQty()">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                  <line x1="12" y1="5" x2="12" y2="19"/>
                  <line x1="5" y1="12" x2="19" y2="12"/>
                </svg>
              </button>
            </div>
          </div>

          <input type="hidden" name="id" value="<?php echo $product['id']; ?>">
          
          <button class="btn btn-primary btn-add-to-cart" type="submit">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/>
              <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/>
            </svg>
            Agregar al Carrito
          </button>
        </form>

        <!-- CARACTERÍSTICAS DEL PRODUCTO -->
        <div class="product-features">
          <div class="feature-item">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
              <polyline points="22 4 12 14.01 9 11.01"/>
            </svg>
            <div>
              <strong>Producto artesanal</strong>
              <p>Elaborado con ingredientes de calidad premium</p>
            </div>
          </div>
          
          <div class="feature-item">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <rect x="1" y="3" width="15" height="13"/><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"/>
              <circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/>
            </svg>
            <div>
              <strong>Envío a domicilio</strong>
              <p>Entregamos en toda la ciudad de Sucre</p>
            </div>
          </div>
          
          <div class="feature-item">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/>
            </svg>
            <div>
              <strong>Hecho con amor</strong>
              <p>Cada producto es único y especial</p>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- PRODUCTOS RELACIONADOS -->
    <?php if (!empty($relatedProducts)): ?>
    <div class="related-products">
      <h2 class="section-title">Productos Relacionados</h2>
      
      <div class="related-grid">
        <?php foreach ($relatedProducts as $related): ?>
        <div class="related-card">
          <a href="producto.php?id=<?php echo $related['id']; ?>">
            <img 
              src="<?php echo !empty($related['imagen_url']) ? htmlspecialchars($related['imagen_url']) : 'assets/img/placeholder.png'; ?>" 
              alt="<?php echo htmlspecialchars($related['nombre']); ?>"
            >
            <div class="related-info">
              <h3><?php echo htmlspecialchars($related['nombre']); ?></h3>
              <p class="related-price">$<?php echo number_format($related['precio'], 2); ?></p>
            </div>
          </a>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
    <?php endif; ?>

    <!-- FOOTER -->
    <footer class="footer">
      © <?php echo date('Y'); ?> Para Ti Sucre - Chocolates Artesanales
    </footer>
  </div>

  <script>
    // Control de cantidad
    function increaseQty() {
      const input = document.getElementById('qtyInput');
      const currentValue = parseInt(input.value);
      if (currentValue < 99) {
        input.value = currentValue + 1;
      }
    }

    function decreaseQty() {
      const input = document.getElementById('qtyInput');
      const currentValue = parseInt(input.value);
      if (currentValue > 1) {
        input.value = currentValue - 1;
      }
    }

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