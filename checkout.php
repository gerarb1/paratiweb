<?php
require 'includes/funciones.php';
$cart = cartDetails();
if (count($cart['items']) === 0) {
    header("Location: carrito.php");
    exit;
}

// --- PROCESAR PAGO (SIMULACIÓN) ---
global $conn;
$details = [];
foreach ($cart['items'] as $it) {
    $details[] = $it['product']['nombre'] . " x" . $it['qty'];
}
$details_text = implode(", ", $details);

// ! IMPORTANTE: Guardamos los datos ANTES de vaciar el carrito
$compraRealizada = $cart; 
$compraId = null;

$stmt = $conn->prepare("INSERT INTO purchases (total, details) VALUES (?, ?)");
$stmt->bind_param("ds", $compraRealizada['total'], $details_text);
$stmt->execute();

// Obtener el ID de la compra que acabamos de insertar
$compraId = $conn->insert_id; 

// Vaciar carrito
clearCart();
// --- FIN DEL PROCESAMIENTO ---
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Gracias por su compra</title>
  <link rel="stylesheet" href="assets/css/styles.css?v=1.4">
</head>
<body class="checkout-page-body">

  <nav class="navbar">
    <div class="nav-container">
      <a class="nav-brand" href="index.php">Para Ti Sucre</a>
      <ul class="nav-menu">
        <li><a href="index.php" class="active">Inicio</a></li>
      </ul>
      <div class="nav-actions">
        <a class="btn btn-ghost" href="carrito.php">Carrito (0)</a>
        <a class="btn btn-ghost" href="admin/index.php">Admin</a>
      </div>
    </div>
  </nav>

  <div class="container">
    
    <div class="invoice-container">
      
      <div class="invoice-header">
        <div class="icon">
          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
          </svg>
        </div>
        <h1>¡Gracias por su compra!</h1>
        <p>Tu pedido ha sido confirmado exitosamente.</p>
        <span class="order-id">
          ID DE PEDIDO: #<?php echo str_pad($compraId, 6, '0', STR_PAD_LEFT); ?>
        </span>
      </div>

      <div class="invoice-body">
        <h2>Detalle de la Compra</h2>
        <table class="invoice-table">
          <thead>
            <tr>
              <th>Producto</th>
              <th class="qty-cell">Cantidad</th>
              <th class="subtotal-cell">Subtotal</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($compraRealizada['items'] as $item): ?>
            <tr>
              <td class="product-cell">
                <img src="<?php echo htmlspecialchars($item['product']['imagen_url'] ?? 'assets/img/placeholder.png'); ?>" alt="">
                <span><?php echo htmlspecialchars($item['product']['nombre']); ?></span>
              </td>
              <td class="qty-cell">
                x <?php echo $item['qty']; ?>
              </td>
              <td class="subtotal-cell">
                $<?php echo number_format($item['subtotal'], 2); ?>
              </td>
            </tr>
            <?php endforeach; ?>
          </tbody>
          <tfoot>
            <tr>
              <td colspan="2">Suma Total</td>
              <td>$<?php echo number_format($compraRealizada['total'], 2); ?></td>
            </tr>
          </tfoot>
        </table>
      </div>

      <div class="invoice-actions">
        <a href="index.php" class="btn btn-ghost">Volver al inicio</a>
        <button onclick="window.print()" class="btn btn-primary">
          Imprimir / Guardar Factura
        </button>
      </div>
    </div>

  </div>

  <footer class="footer">© <?php echo date('Y'); ?> Para Ti Sucre</footer>
  
</body>
</html>