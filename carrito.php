<?php
require 'includes/funciones.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['update'])) {
        foreach ($_POST['qty'] as $pid => $q) {
            updateCart(intval($pid), intval($q));
        }
    } elseif (isset($_POST['clear'])) {
        clearCart();
    }
    header("Location: carrito.php");
    exit;
}

$cart = cartDetails();
$currentUser = getCurrentUser();
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Carrito de Compras - Para Ti Sucre</title>
  <link rel="stylesheet" href="assets/css/styles.css?v=1.4">
  <link rel="stylesheet" href="assets/css/carrito.css?v=1.4">
</head>
<body>

  <nav class="navbar">
    <div class="nav-container">
      <a class="nav-brand" href="index.php">Para Ti Sucre</a>
      
      <ul class="nav-menu">
        <li><a href="index.php">Inicio</a></li>
      </ul>
      
      <div class="nav-actions">
        <a class="btn btn-ghost active" href="carrito.php">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/>
            <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/>
          </svg>
          Carrito (<?php echo count($cart['items']); ?>)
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

  <div class="container">
    
    <div class="breadcrumb">
      <a href="index.php" class="breadcrumb-link">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <path d="M19 12H5M12 19l-7-7 7-7"/>
        </svg>
        Seguir comprando
      </a>
    </div>

    <div class="cart-header">
      <h1>
        <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <circle cx="9" cy="21" r="1"/>
          <circle cx="20" cy="21" r="1"/>
          <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/>
        </svg>
        Mi Carrito
      </h1>
      <p class="cart-subtitle">
        <?php 
        $itemCount = count($cart['items']);
        echo $itemCount === 0 ? 'No hay productos' : ($itemCount === 1 ? '1 producto' : $itemCount . ' productos');
        ?>
      </p>
    </div>

    <?php if (count($cart['items']) === 0): ?>
      
      <div class="empty-cart">
        <svg width="120" height="120" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
          <circle cx="9" cy="21" r="1"/>
          <circle cx="20" cy="21" r="1"/>
          <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/>
        </svg>
        <h2>Tu carrito está vacío</h2>
        <p>Agrega algunos de nuestros deliciosos chocolates artesanales</p>
        <a href="index.php" class="btn btn-primary btn-large">
          Explorar productos
        </a>
      </div>

    <?php else: ?>
      
      <form method="post" class="cart-form" id="cartForm">
        
        <div class="cart-table-wrapper">
          <table class="cart-table">
            <thead>
              <tr>
                <th>Producto</th>
                <th>Precio</th>
                <th>Cantidad</th>
                <th>Subtotal</th>
                <th></th>
              </tr>
            </thead>
            <tbody>
              <?php foreach($cart['items'] as $it): ?>
              <tr class="cart-item" data-product-id="<?php echo $it['product']['id']; ?>" data-price="<?php echo $it['product']['precio']; ?>">
                <td class="product-info">
                  <div class="product-details">
                    <?php if (!empty($it['product']['imagen_url'])): ?>
                      <img 
                        src="<?php echo htmlspecialchars($it['product']['imagen_url']); ?>" 
                        alt="<?php echo htmlspecialchars($it['product']['nombre']); ?>"
                        class="product-image"
                      >
                    <?php endif; ?>
                    <div>
                      <h3><?php echo htmlspecialchars($it['product']['nombre']); ?></h3>
                      <?php if (!empty($it['product']['descripcion'])): ?>
                        <p class="product-description"><?php echo htmlspecialchars(substr($it['product']['descripcion'], 0, 60)) . '...'; ?></p>
                      <?php endif; ?>
                    </div>
                  </div>
                </td>
                <td class="product-price">
                  $<span class="unit-price"><?php echo number_format($it['product']['precio'], 2); ?></span>
                </td>
                <td class="product-quantity">
                  <div class="quantity-controls">
                    <button type="button" class="qty-btn" onclick="updateQuantity(<?php echo $it['product']['id']; ?>, -1)">
                      <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <line x1="5" y1="12" x2="19" y2="12"/>
                      </svg>
                    </button>
                    <input 
                      class="quantity-input" 
                      type="number" 
                      name="qty[<?php echo $it['product']['id']; ?>]" 
                      value="<?php echo $it['qty']; ?>" 
                      min="1"
                      onchange="updateQuantity(<?php echo $it['product']['id']; ?>, 0)"
                      data-product-id="<?php echo $it['product']['id']; ?>"
                    >
                    <button type="button" class="qty-btn" onclick="updateQuantity(<?php echo $it['product']['id']; ?>, 1)">
                      <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <line x1="12" y1="5" x2="12" y2="19"/>
                        <line x1="5" y1="12" x2="19" y2="12"/>
                      </svg>
                    </button>
                  </div>
                </td>
                <td class="product-subtotal">
                  $<span class="subtotal"><?php echo number_format($it['subtotal'], 2); ?></span>
                </td>
                <td>
                  <button type="button" class="btn-remove" onclick="removeItem(<?php echo $it['product']['id']; ?>)" title="Eliminar">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                      <polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/>
                    </svg>
                  </button>
                </td>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>

        <div class="cart-summary">
          <div class="summary-card">
            <h2>Resumen del pedido</h2>
            
            <div class="summary-line">
              <span>Subtotal (<span id="totalItems"><?php echo $cart['count']; ?></span> productos)</span>
              <span>$<span id="subtotalAmount"><?php echo number_format($cart['total'], 2); ?></span></span>
            </div>
            
            <div class="summary-line">
              <span>Envío</span>
              <span class="text-muted">A calcular</span>
            </div>
            
            <div class="summary-divider"></div>
            
            <div class="summary-total">
              <span>Total</span>
              <span class="total-amount">$<span id="totalAmount"><?php echo number_format($cart['total'], 2); ?></span></span>
            </div>

            <div class="summary-actions">
              <?php if (isLoggedIn()): ?>
                <a href="checkout.php" class="btn btn-primary btn-large btn-full">
                  Proceder al pago
                </a>
              <?php else: ?>
                <a href="login.php?redirect=checkout" class="btn btn-primary btn-large btn-full">
                  Iniciar sesión para continuar
                </a>
              <?php endif; ?>
              <button class="btn btn-primary btn-outline btn-full" name="update" type="submit">
                Actualizar carrito
              </button>
              <button class="btn btn-ghost btn-full" name="clear" type="submit" onclick="return confirm('¿Estás seguro de vaciar el carrito?')">
                Vaciar carrito
              </button>
            </div>
          </div>
        </div>

      </form>

    <?php endif; ?>

    <footer class="footer">
      © <?php echo date('Y'); ?> Para Ti Sucre - Chocolates Artesanales
    </footer>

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

    // Actualizar cantidad de producto
    function updateQuantity(productId, change) {
      const row = document.querySelector(`tr[data-product-id="${productId}"]`);
      const input = row.querySelector('.quantity-input');
      let currentQty = parseInt(input.value);
      
      if (change !== 0) {
        currentQty += change;
        if (currentQty < 1) currentQty = 1;
        input.value = currentQty;
      } else {
        currentQty = parseInt(input.value);
        if (currentQty < 1) {
          input.value = 1;
          currentQty = 1;
        }
      }
      
      // Calcular nuevo subtotal
      const price = parseFloat(row.dataset.price);
      const subtotal = price * currentQty;
      row.querySelector('.subtotal').textContent = subtotal.toFixed(2);
      
      // Actualizar totales
      calculateTotals();
    }

    // Eliminar producto del carrito
    function removeItem(productId) {
      if (confirm('¿Eliminar este producto del carrito?')) {
        const input = document.querySelector(`input[data-product-id="${productId}"]`);
        input.value = 0;
        document.getElementById('cartForm').submit();
      }
    }

    // Calcular totales
    function calculateTotals() {
      let total = 0;
      let itemCount = 0;
      
      document.querySelectorAll('.cart-item').forEach(row => {
        const qty = parseInt(row.querySelector('.quantity-input').value);
        const price = parseFloat(row.dataset.price);
        total += price * qty;
        itemCount += qty;
      });
      
      document.getElementById('subtotalAmount').textContent = total.toFixed(2);
      document.getElementById('totalAmount').textContent = total.toFixed(2);
      document.getElementById('totalItems').textContent = itemCount;
    }
  </script>

</body>
</html>
