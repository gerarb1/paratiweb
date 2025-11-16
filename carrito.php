<?php
require 'includes/funciones.php';

// PROCESAR ACCIONES DEL CARRITO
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
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Carrito de Compras - Para Ti Sucre</title>
  <link rel="stylesheet" href="assets/css/styles.css?v=1.2">
  <link rel="stylesheet" href="assets/css/carrito.css?v=1.2">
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
        <a class="btn btn-ghost active" href="carrito.php">
          Carrito (<?php echo isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0; ?>)
        </a>
        <a class="btn btn-ghost" href="admin/index.php">Admin</a>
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
        Seguir comprando
      </a>
    </div>

    <!-- HEADER DEL CARRITO -->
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
      
      <!-- CARRITO VACÍO -->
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
      
      <!-- FORMULARIO DEL CARRITO -->
      <form method="post" class="cart-form">
        
        <!-- TABLA DE PRODUCTOS -->
        <div class="cart-table-wrapper">
          <table class="cart-table">
            <thead>
              <tr>
                <th>Producto</th>
                <th>Precio</th>
                <th>Cantidad</th>
                <th>Subtotal</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach($cart['items'] as $it): ?>
              <tr class="cart-item">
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
                        <p class="product-description"><?php echo htmlspecialchars($it['product']['descripcion']); ?></p>
                      <?php endif; ?>
                    </div>
                  </div>
                </td>
                <td class="product-price">
                  $<?php echo number_format($it['product']['precio'], 2); ?>
                </td>
                <td class="product-quantity">
                  <input 
                    class="quantity-input" 
                    type="number" 
                    name="qty[<?php echo $it['product']['id']; ?>]" 
                    value="<?php echo $it['qty']; ?>" 
                    min="0"
                  >
                </td>
                <td class="product-subtotal">
                  <strong>$<?php echo number_format($it['subtotal'], 2); ?></strong>
                </td>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>

        <!-- RESUMEN Y ACCIONES -->
        <div class="cart-summary">
          <div class="summary-card">
            <h2>Resumen del pedido</h2>
            
            <div class="summary-line">
              <span>Subtotal</span>
              <span>$<?php echo number_format($cart['total'], 2); ?></span>
            </div>
            
            <div class="summary-line">
              <span>Envío</span>
              <span class="text-muted">A calcular</span>
            </div>
            
            <div class="summary-divider"></div>
            
            <div class="summary-total">
              <span>Total</span>
              <span class="total-amount">$<?php echo number_format($cart['total'], 2); ?></span>
            </div>

            <div class="summary-actions">
              <a href="checkout.php" class="btn btn-primary btn-large btn-full">
                Proceder al pago
              </a>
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

    <!-- FOOTER -->
    <footer class="footer">
      © <?php echo date('Y'); ?> Para Ti Sucre - Chocolates Artesanales
    </footer>

  </div>

</body>
</html>