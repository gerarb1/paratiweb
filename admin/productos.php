<?php
require '../includes/funciones.php';

if (!isLoggedIn() || !isAdmin()) {
    header('Location: ../login.php');
    exit;
}

$currentUser = getCurrentUser();
$error = '';
$success = '';
$action = $_GET['action'] ?? 'list';
$editProduct = null;

// PROCESAR ACCIONES
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // CREAR O ACTUALIZAR PRODUCTO
    if (isset($_POST['save_product'])) {
        $id = $_POST['id'] ?? null;
        $nombre = trim($_POST['nombre']);
        $descripcion = trim($_POST['descripcion']);
        $precio = floatval($_POST['precio']);
        $categoria = trim($_POST['categoria']);
        $stock = intval($_POST['stock']);
        $imagen_url = trim($_POST['imagen_url']);
        
        if (empty($nombre) || empty($precio)) {
            $error = 'El nombre y precio son obligatorios';
        } else {
            global $conn;
            
            if ($id) {
                // ACTUALIZAR
                $stmt = $conn->prepare("UPDATE productos SET nombre=?, descripcion=?, precio=?, categoria=?, stock=?, imagen_url=? WHERE id=?");
                $stmt->bind_param("ssdsssi", $nombre, $descripcion, $precio, $categoria, $stock, $imagen_url, $id);
                
                if ($stmt->execute()) {
                    $success = 'Producto actualizado exitosamente';
                    $action = 'list';
                } else {
                    $error = 'Error al actualizar producto';
                }
            } else {
                // CREAR
                $stmt = $conn->prepare("INSERT INTO productos (nombre, descripcion, precio, categoria, stock, imagen_url) VALUES (?, ?, ?, ?, ?, ?)");
                $stmt->bind_param("ssdsss", $nombre, $descripcion, $precio, $categoria, $stock, $imagen_url);
                
                if ($stmt->execute()) {
                    $success = 'Producto creado exitosamente';
                    $action = 'list';
                } else {
                    $error = 'Error al crear producto';
                }
            }
        }
    }
    
    // ELIMINAR PRODUCTO
    if (isset($_POST['delete_product'])) {
        $id = intval($_POST['id']);
        global $conn;
        $stmt = $conn->prepare("DELETE FROM productos WHERE id = ?");
        $stmt->bind_param("i", $id);
        
        if ($stmt->execute()) {
            $success = 'Producto eliminado exitosamente';
        } else {
            $error = 'Error al eliminar producto';
        }
    }
}

// OBTENER PRODUCTO PARA EDITAR
if ($action === 'edit' && isset($_GET['id'])) {
    $editProduct = getProduct(intval($_GET['id']));
    if (!$editProduct) {
        $error = 'Producto no encontrado';
        $action = 'list';
    }
}

// OBTENER TODOS LOS PRODUCTOS
$search = $_GET['search'] ?? '';
$products = getAllProducts(null, $search);
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Gestionar Productos - Admin</title>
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
        <a href="productos.php" class="sidebar-link active">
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
      
      <?php if ($error): ?>
        <div class="alert alert-error">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>
          </svg>
          <?php echo htmlspecialchars($error); ?>
        </div>
      <?php endif; ?>

      <?php if ($success): ?>
        <div class="alert alert-success">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/>
          </svg>
          <?php echo htmlspecialchars($success); ?>
        </div>
      <?php endif; ?>

      <?php if ($action === 'list'): ?>
        
        <!-- LISTA DE PRODUCTOS -->
        <div class="admin-header">
          <div>
            <h1>Productos</h1>
            <p>Gestiona el catálogo de productos</p>
          </div>
          <a href="productos.php?action=new" class="btn btn-primary">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/>
            </svg>
            Nuevo Producto
          </a>
        </div>

        <!-- BUSCADOR -->
        <div class="admin-toolbar">
          <form method="GET" class="search-form">
            <input type="search" name="search" class="input" placeholder="Buscar productos..." value="<?php echo htmlspecialchars($search); ?>">
            <button type="submit" class="btn btn-primary">Buscar</button>
          </form>
        </div>

        <!-- TABLA DE PRODUCTOS -->
        <div class="table-container">
          <table class="admin-table">
            <thead>
              <tr>
                <th>Imagen</th>
                <th>Nombre</th>
                <th>Categoría</th>
                <th>Precio</th>
                <th>Stock</th>
                <th>Acciones</th>
              </tr>
            </thead>
            <tbody>
              <?php if (empty($products)): ?>
                <tr><td colspan="6" style="text-align:center;padding:2rem;color:#999;">No hay productos</td></tr>
              <?php else: ?>
                <?php foreach ($products as $p): ?>
                <tr>
                  <td>
                    <img src="<?php echo htmlspecialchars($p['imagen_url'] ?: '../assets/img/placeholder.png'); ?>" 
                         alt="<?php echo htmlspecialchars($p['nombre']); ?>" 
                         class="table-image">
                  </td>
                  <td><strong><?php echo htmlspecialchars($p['nombre']); ?></strong></td>
                  <td><?php echo htmlspecialchars($p['categoria'] ?: '-'); ?></td>
                  <td><strong>$<?php echo number_format($p['precio'], 2); ?></strong></td>
                  <td><?php echo $p['stock'] ?? 0; ?></td>
                  <td>
                    <div class="table-actions">
                      <a href="productos.php?action=edit&id=<?php echo $p['id']; ?>" class="btn-icon btn-edit" title="Editar">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                          <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
                          <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>
                        </svg>
                      </a>
                      <form method="POST" style="display:inline;" onsubmit="return confirm('¿Eliminar este producto?')">
                        <input type="hidden" name="id" value="<?php echo $p['id']; ?>">
                        <button type="submit" name="delete_product" class="btn-icon btn-delete" title="Eliminar">
                          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/>
                          </svg>
                        </button>
                      </form>
                    </div>
                  </td>
                </tr>
                <?php endforeach; ?>
              <?php endif; ?>
            </tbody>
          </table>
        </div>

      <?php else: ?>
        
        <!-- FORMULARIO CREAR/EDITAR -->
        <div class="admin-header">
          <div>
            <h1><?php echo $action === 'edit' ? 'Editar Producto' : 'Nuevo Producto'; ?></h1>
            <p><?php echo $action === 'edit' ? 'Modifica la información del producto' : 'Completa los datos del producto'; ?></p>
          </div>
          <a href="productos.php" class="btn btn-ghost">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M19 12H5M12 19l-7-7 7-7"/>
            </svg>
            Cancelar
          </a>
        </div>

        <div class="form-card">
          <form method="POST" class="product-form">
            <?php if ($editProduct): ?>
              <input type="hidden" name="id" value="<?php echo $editProduct['id']; ?>">
            <?php endif; ?>

            <div class="form-row">
              <div class="form-group">
                <label for="nombre">Nombre del Producto *</label>
                <input type="text" id="nombre" name="nombre" class="input" 
                       value="<?php echo htmlspecialchars($editProduct['nombre'] ?? ''); ?>" required>
              </div>

              <div class="form-group">
                <label for="categoria">Categoría</label>
                <input type="text" id="categoria" name="categoria" class="input" 
                       value="<?php echo htmlspecialchars($editProduct['categoria'] ?? ''); ?>" 
                       placeholder="Ej: Chocolates, Cajas, Bombones">
              </div>
            </div>

            <div class="form-group">
              <label for="descripcion">Descripción</label>
              <textarea id="descripcion" name="descripcion" class="input" rows="4" 
                        placeholder="Describe el producto..."><?php echo htmlspecialchars($editProduct['descripcion'] ?? ''); ?></textarea>
            </div>

            <div class="form-row">
              <div class="form-group">
                <label for="precio">Precio *</label>
                <input type="number" id="precio" name="precio" class="input" step="0.01" min="0"
                       value="<?php echo $editProduct['precio'] ?? ''; ?>" required>
              </div>

              <div class="form-group">
                <label for="stock">Stock</label>
                <input type="number" id="stock" name="stock" class="input" min="0"
                       value="<?php echo $editProduct['stock'] ?? 0; ?>">
              </div>
            </div>

            <div class="form-group">
              <label for="imagen_url">URL de la Imagen</label>
              <input type="url" id="imagen_url" name="imagen_url" class="input" 
                     value="<?php echo htmlspecialchars($editProduct['imagen_url'] ?? ''); ?>"
                     placeholder="https://ejemplo.com/imagen.jpg">
              <small style="color:#999;">Ingresa la URL completa de la imagen del producto</small>
            </div>

            <div class="form-actions">
              <button type="submit" name="save_product" class="btn btn-primary btn-large">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                  <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/>
                  <polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/>
                </svg>
                <?php echo $action === 'edit' ? 'Actualizar Producto' : 'Crear Producto'; ?>
              </button>
              <a href="productos.php" class="btn btn-ghost btn-large">Cancelar</a>
            </div>
          </form>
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