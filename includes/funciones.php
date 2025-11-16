<?php
/**
 * ============================================
 * FUNCIONES.PHP - Para Ti Sucre
 * Sistema de funciones organizadas y optimizadas
 * ============================================
 */

// Iniciar sesión si no está iniciada
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Incluir conexión a base de datos
require_once __DIR__ . '/db.php';


// ============================================
// SECCIÓN 1: AUTENTICACIÓN Y USUARIOS
// ============================================

/**
 * Registrar un nuevo usuario en el sistema
 * 
 * @param string $nombre Nombre completo del usuario
 * @param string $email Correo electrónico
 * @param string $password Contraseña sin encriptar
 * @param string|null $telefono Teléfono opcional
 * @return array ['success' => bool, 'message' => string]
 */
function registerUser($nombre, $email, $password, $telefono = null) {
    global $conn;
    
    try {
        // Verificar si el email ya existe
        $stmt = $conn->prepare("SELECT id FROM usuarios WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->fetch_assoc()) {
            return ['success' => false, 'message' => 'El email ya está registrado'];
        }
        
        // Hash de la contraseña
        $passwordHash = password_hash($password, PASSWORD_DEFAULT);
        
        // Insertar usuario
        $stmt = $conn->prepare("
            INSERT INTO usuarios (nombre, email, password, telefono, rol, fecha_registro) 
            VALUES (?, ?, ?, ?, 'cliente', NOW())
        ");
        $stmt->bind_param("ssss", $nombre, $email, $passwordHash, $telefono);
        
        if ($stmt->execute()) {
            return ['success' => true, 'message' => 'Usuario registrado exitosamente'];
        }
        
        return ['success' => false, 'message' => 'Error al registrar usuario'];
        
    } catch (Exception $e) {
        error_log("Error en registerUser: " . $e->getMessage());
        return ['success' => false, 'message' => 'Error del sistema. Inténtalo más tarde.'];
    }
}

/**
 * Iniciar sesión de usuario
 * 
 * @param string $email Correo electrónico
 * @param string $password Contraseña sin encriptar
 * @return array ['success' => bool, 'message' => string]
 */
function loginUser($email, $password) {
    global $conn;
    
    try {
        $stmt = $conn->prepare("SELECT * FROM usuarios WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();
        
        if (!$user) {
            return ['success' => false, 'message' => 'El correo no está registrado'];
        }
        
        if (!password_verify($password, $user['password'])) {
            return ['success' => false, 'message' => 'Contraseña incorrecta'];
        }
        
        // Guardar datos en sesión
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['nombre'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['user_rol'] = $user['rol'];
        
        return ['success' => true, 'message' => 'Inicio de sesión exitoso'];
        
    } catch (Exception $e) {
        error_log("Error en loginUser: " . $e->getMessage());
        return ['success' => false, 'message' => 'Error del sistema. Inténtalo más tarde.'];
    }
}

/**
 * Cerrar sesión del usuario actual
 */
function logoutUser() {
    unset($_SESSION['user_id']);
    unset($_SESSION['user_name']);
    unset($_SESSION['user_email']);
    unset($_SESSION['user_rol']);
    
    // Limpiar también el carrito si lo deseas
    // unset($_SESSION['cart']);
}

/**
 * Verificar si hay un usuario logueado
 * 
 * @return bool
 */
function isLoggedIn() {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

/**
 * Verificar si el usuario actual es administrador
 * 
 * @return bool
 */
function isAdmin() {
    return isset($_SESSION['user_rol']) && $_SESSION['user_rol'] === 'admin';
}

/**
 * Obtener información del usuario actual
 * 
 * @return array|null Datos del usuario o null si no está logueado
 */
function getCurrentUser() {
    if (!isLoggedIn()) {
        return null;
    }
    
    return [
        'id' => $_SESSION['user_id'],
        'nombre' => $_SESSION['user_name'],
        'email' => $_SESSION['user_email'],
        'rol' => $_SESSION['user_rol']
    ];
}

/**
 * Actualizar perfil de usuario
 * 
 * @param int $userId ID del usuario
 * @param string $nombre Nuevo nombre
 * @param string|null $telefono Nuevo teléfono
 * @param string|null $newPassword Nueva contraseña (opcional)
 * @return array ['success' => bool, 'message' => string]
 */
function updateUserProfile($userId, $nombre, $telefono = null, $newPassword = null) {
    global $conn;
    
    try {
        if (!empty($newPassword)) {
            $passwordHash = password_hash($newPassword, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("UPDATE usuarios SET nombre = ?, telefono = ?, password = ? WHERE id = ?");
            $stmt->bind_param("sssi", $nombre, $telefono, $passwordHash, $userId);
        } else {
            $stmt = $conn->prepare("UPDATE usuarios SET nombre = ?, telefono = ? WHERE id = ?");
            $stmt->bind_param("ssi", $nombre, $telefono, $userId);
        }
        
        if ($stmt->execute()) {
            // Actualizar sesión
            $_SESSION['user_name'] = $nombre;
            return ['success' => true, 'message' => 'Perfil actualizado correctamente'];
        }
        
        return ['success' => false, 'message' => 'Error al actualizar el perfil'];
        
    } catch (Exception $e) {
        error_log("Error en updateUserProfile: " . $e->getMessage());
        return ['success' => false, 'message' => 'Error del sistema. Inténtalo más tarde.'];
    }
}


// ============================================
// SECCIÓN 2: PRODUCTOS Y CATÁLOGO
// ============================================

/**
 * Obtener todos los productos con filtros opcionales
 * 
 * @param string|null $category Filtrar por categoría
 * @param string|null $search Buscar por nombre o descripción
 * @return array Lista de productos
 */
function getAllProducts($category = null, $search = null) {
    global $conn;
    
    try {
        $sql = "SELECT * FROM productos WHERE 1=1";
        $params = [];
        $types = "";
        
        // Filtro de categoría
        if ($category) {
            $sql .= " AND categoria = ?";
            $params[] = $category;
            $types .= "s";
        }
        
        // Filtro de búsqueda
        if ($search) {
            $sql .= " AND (nombre LIKE ? OR descripcion LIKE ?)";
            $searchTerm = "%" . $search . "%";
            $params[] = $searchTerm;
            $params[] = $searchTerm;
            $types .= "ss";
        }
        
        $sql .= " ORDER BY id DESC";
        
        $stmt = $conn->prepare($sql);
        
        if (!empty($params)) {
            $stmt->bind_param($types, ...$params);
        }
        
        $stmt->execute();
        $result = $stmt->get_result();
        
        return $result->fetch_all(MYSQLI_ASSOC);
        
    } catch (Exception $e) {
        error_log("Error en getAllProducts: " . $e->getMessage());
        return [];
    }
}

/**
 * Obtener un producto por su ID
 * 
 * @param int $id ID del producto
 * @return array|null Datos del producto o null si no existe
 */
function getProduct($id) {
    global $conn;
    
    try {
        $stmt = $conn->prepare("SELECT * FROM productos WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        return $result->fetch_assoc();
        
    } catch (Exception $e) {
        error_log("Error en getProduct: " . $e->getMessage());
        return null;
    }
}

/**
 * Obtener todas las categorías disponibles
 * 
 * @return array Lista de categorías únicas
 */
function getAllCategories() {
    global $conn;
    
    try {
        $stmt = $conn->prepare("
            SELECT DISTINCT categoria 
            FROM productos 
            WHERE categoria IS NOT NULL AND categoria != '' 
            ORDER BY categoria ASC
        ");
        $stmt->execute();
        $result = $stmt->get_result();
        
        return $result->fetch_all(MYSQLI_ASSOC);
        
    } catch (Exception $e) {
        error_log("Error en getAllCategories: " . $e->getMessage());
        return [];
    }
}

/**
 * Obtener productos relacionados (misma categoría)
 * 
 * @param int $productId ID del producto actual
 * @param string $category Categoría del producto
 * @param int $limit Cantidad máxima de productos a retornar
 * @return array Lista de productos relacionados
 */
function getRelatedProducts($productId, $category, $limit = 4) {
    global $conn;
    
    try {
        $stmt = $conn->prepare("
            SELECT * FROM productos 
            WHERE categoria = ? AND id != ? 
            ORDER BY RAND()
            LIMIT ?
        ");
        $stmt->bind_param("sii", $category, $productId, $limit);
        $stmt->execute();
        $result = $stmt->get_result();
        
        return $result->fetch_all(MYSQLI_ASSOC);
        
    } catch (Exception $e) {
        error_log("Error en getRelatedProducts: " . $e->getMessage());
        return [];
    }
}


// ============================================
// SECCIÓN 3: CARRITO DE COMPRAS
// ============================================

/**
 * Agregar producto al carrito
 * 
 * @param int $productId ID del producto
 * @param int $qty Cantidad a agregar
 */
function addToCart($productId, $qty = 1) {
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }
    
    // Buscar si el producto ya está en el carrito
    $found = false;
    foreach ($_SESSION['cart'] as &$item) {
        if ($item['id'] == $productId) {
            $item['qty'] += $qty;
            $found = true;
            break;
        }
    }
    
    // Si no existe, agregarlo
    if (!$found) {
        $_SESSION['cart'][] = [
            'id' => $productId,
            'qty' => $qty
        ];
    }
}

/**
 * Actualizar cantidad de un producto en el carrito
 * 
 * @param int $productId ID del producto
 * @param int $qty Nueva cantidad (0 para eliminar)
 */
function updateCart($productId, $qty) {
    if (!isset($_SESSION['cart'])) {
        return;
    }
    
    foreach ($_SESSION['cart'] as $key => $item) {
        if ($item['id'] == $productId) {
            if ($qty <= 0) {
                unset($_SESSION['cart'][$key]);
            } else {
                $_SESSION['cart'][$key]['qty'] = $qty;
            }
            break;
        }
    }
    
    // Reindexar el array
    $_SESSION['cart'] = array_values($_SESSION['cart']);
}

/**
 * Eliminar un producto específico del carrito
 * 
 * @param int $productId ID del producto a eliminar
 */
function removeFromCart($productId) {
    if (!isset($_SESSION['cart'])) {
        return;
    }
    
    foreach ($_SESSION['cart'] as $key => $item) {
        if ($item['id'] == $productId) {
            unset($_SESSION['cart'][$key]);
            break;
        }
    }
    
    $_SESSION['cart'] = array_values($_SESSION['cart']);
}

/**
 * Vaciar completamente el carrito
 */
function clearCart() {
    unset($_SESSION['cart']);
}

/**
 * Obtener detalles completos del carrito
 * Incluye información de productos y cálculos de totales
 * 
 * @return array ['items' => array, 'total' => float, 'count' => int]
 */
function cartDetails() {
    global $conn;
    
    $items = $_SESSION['cart'] ?? [];
    
    if (empty($items)) {
        return [
            'items' => [],
            'total' => 0,
            'count' => 0
        ];
    }
    
    try {
        // Obtener todos los IDs del carrito
        $ids = array_column($items, 'id');
        
        // Preparar placeholders para la consulta IN
        $placeholders = implode(',', array_fill(0, count($ids), '?'));
        $types = str_repeat('i', count($ids));
        
        // Consultar todos los productos de una sola vez
        $stmt = $conn->prepare("SELECT * FROM productos WHERE id IN ($placeholders)");
        $stmt->bind_param($types, ...$ids);
        $stmt->execute();
        $result = $stmt->get_result();
        
        // Mapear productos por ID
        $products = [];
        while ($row = $result->fetch_assoc()) {
            $products[$row['id']] = $row;
        }
        
        // Calcular detalles y total
        $details = [];
        $total = 0;
        $totalItems = 0;
        
        foreach ($items as $item) {
            $productId = $item['id'];
            
            if (isset($products[$productId])) {
                $product = $products[$productId];
                $subtotal = $product['precio'] * $item['qty'];
                
                $details[] = [
                    'product' => $product,
                    'qty' => $item['qty'],
                    'subtotal' => $subtotal
                ];
                
                $total += $subtotal;
                $totalItems += $item['qty'];
            }
        }
        
        return [
            'items' => $details,
            'total' => $total,
            'count' => $totalItems
        ];
        
    } catch (Exception $e) {
        error_log("Error en cartDetails: " . $e->getMessage());
        return [
            'items' => [],
            'total' => 0,
            'count' => 0
        ];
    }
}

/**
 * Contar cantidad total de productos en el carrito
 * 
 * @return int
 */
function getCartCount() {
    if (!isset($_SESSION['cart'])) {
        return 0;
    }
    
    $count = 0;
    foreach ($_SESSION['cart'] as $item) {
        $count += $item['qty'];
    }
    
    return $count;
}


// ============================================
// SECCIÓN 4: FUNCIONES AUXILIARES
// ============================================

/**
 * Sanitizar entrada de texto
 * 
 * @param string $data Texto a sanitizar
 * @return string Texto limpio
 */
function sanitizeInput($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    return $data;
}

/**
 * Validar formato de email
 * 
 * @param string $email Email a validar
 * @return bool
 */
function isValidEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

/**
 * Redirigir a una URL
 * 
 * @param string $url URL de destino
 */
function redirect($url) {
    header("Location: $url");
    exit;
}

/**
 * Formatear precio para mostrar
 * 
 * @param float $price Precio
 * @return string Precio formateado
 */
function formatPrice($price) {
    return '$' . number_format($price, 2);
}

/**
 * Generar mensaje de error/éxito para mostrar al usuario
 * 
 * @param string $message Mensaje
 * @param string $type 'success' o 'error'
 * @return string HTML del mensaje
 */
function displayMessage($message, $type = 'success') {
    $icon = $type === 'success' 
        ? '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>'
        : '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>';
    
    $class = 'alert alert-' . $type;
    
    return '<div class="' . $class . '">' . $icon . htmlspecialchars($message) . '</div>';
}


// ============================================
// SECCIÓN 4: PEDIDOS
// ============================================

/**
 * Crear un nuevo pedido
 * 
 * @param int $userId ID del usuario
 * @param array $cart Detalles del carrito
 * @param string $direccion Dirección de entrega
 * @param string $telefono Teléfono de contacto
 * @param string $notas Notas adicionales
 * @return array ['success' => bool, 'message' => string, 'order_id' => int]
 */
function createOrder($userId, $cart, $direccion, $telefono, $notas = '') {
    global $conn;
    
    if (empty($cart['items'])) {
        return ['success' => false, 'message' => 'El carrito está vacío'];
    }
    
    try {
        $conn->begin_transaction();
        
        // Insertar pedido
        $stmt = $conn->prepare("
            INSERT INTO pedidos (usuario_id, total, direccion_entrega, telefono, notas, estado, fecha) 
            VALUES (?, ?, ?, ?, ?, 'pendiente', NOW())
        ");
        $stmt->bind_param("idsss", $userId, $cart['total'], $direccion, $telefono, $notas);
        $stmt->execute();
        
        $orderId = $conn->insert_id;
        
        // Insertar items del pedido
        $stmt = $conn->prepare("
            INSERT INTO pedido_items (pedido_id, producto_id, cantidad, precio, subtotal) 
            VALUES (?, ?, ?, ?, ?)
        ");
        
        foreach ($cart['items'] as $item) {
            $stmt->bind_param(
                "iiidd",
                $orderId,
                $item['product']['id'],
                $item['qty'],
                $item['product']['precio'],
                $item['subtotal']
            );
            $stmt->execute();
        }
        
        $conn->commit();
        
        return [
            'success' => true,
            'message' => 'Pedido creado exitosamente',
            'order_id' => $orderId
        ];
        
    } catch (Exception $e) {
        $conn->rollback();
        error_log("Error en createOrder: " . $e->getMessage());
        return ['success' => false, 'message' => 'Error al crear el pedido'];
    }
}

/**
 * Obtener pedidos de un usuario
 * 
 * @param int $userId ID del usuario
 * @return array Lista de pedidos
 */
function getUserOrders($userId) {
    global $conn;
    
    try {
        $stmt = $conn->prepare("
            SELECT * FROM pedidos 
            WHERE usuario_id = ? 
            ORDER BY fecha DESC
        ");
        $stmt->bind_param("i", $userId);
        $stmt->execute();
        $result = $stmt->get_result();
        
        return $result->fetch_all(MYSQLI_ASSOC);
        
    } catch (Exception $e) {
        error_log("Error en getUserOrders: " . $e->getMessage());
        return [];
    }
}

/**
 * Obtener detalles de un pedido específico
 * 
 * @param int $orderId ID del pedido
 * @param int $userId ID del usuario (para verificar pertenencia)
 * @return array|null Detalles del pedido o null
 */
function getOrderDetails($orderId, $userId = null) {
    global $conn;
    
    try {
        $sql = "
            SELECT p.*, u.nombre as cliente_nombre, u.email as cliente_email 
            FROM pedidos p 
            LEFT JOIN usuarios u ON p.usuario_id = u.id 
            WHERE p.id = ?
        ";
        
        if ($userId !== null) {
            $sql .= " AND p.usuario_id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ii", $orderId, $userId);
        } else {
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("i", $orderId);
        }
        
        $stmt->execute();
        $result = $stmt->get_result();
        $order = $result->fetch_assoc();
        
        if (!$order) {
            return null;
        }
        
        // Obtener items del pedido
        $stmt = $conn->prepare("
            SELECT pi.*, pr.nombre as producto_nombre, pr.imagen_url 
            FROM pedido_items pi 
            LEFT JOIN productos pr ON pi.producto_id = pr.id 
            WHERE pi.pedido_id = ?
        ");
        $stmt->bind_param("i", $orderId);
        $stmt->execute();
        $result = $stmt->get_result();
        $order['items'] = $result->fetch_all(MYSQLI_ASSOC);
        
        return $order;
        
    } catch (Exception $e) {
        error_log("Error en getOrderDetails: " . $e->getMessage());
        return null;
    }
}

/**
 * Actualizar estado de un pedido (solo admin)
 * 
 * @param int $orderId ID del pedido
 * @param string $estado Nuevo estado
 * @return array ['success' => bool, 'message' => string]
 */
function updateOrderStatus($orderId, $estado) {
    global $conn;
    
    if (!isAdmin()) {
        return ['success' => false, 'message' => 'Acceso denegado'];
    }
    
    $estadosValidos = ['pendiente', 'procesando', 'enviado', 'entregado', 'cancelado'];
    if (!in_array($estado, $estadosValidos)) {
        return ['success' => false, 'message' => 'Estado inválido'];
    }
    
    try {
        $stmt = $conn->prepare("UPDATE pedidos SET estado = ? WHERE id = ?");
        $stmt->bind_param("si", $estado, $orderId);
        
        if ($stmt->execute()) {
            return ['success' => true, 'message' => 'Estado actualizado'];
        }
        
        return ['success' => false, 'message' => 'Error al actualizar'];
        
    } catch (Exception $e) {
        error_log("Error en updateOrderStatus: " . $e->getMessage());
        return ['success' => false, 'message' => 'Error del sistema'];
    }
}


// ============================================
// SECCIÓN 5: ADMINISTRACIÓN (OPCIONAL)
// ============================================

/**
 * Crear nuevo producto (solo admin)
 * 
 * @param array $data Datos del producto
 * @return array ['success' => bool, 'message' => string]
 */
function createProduct($data) {
    global $conn;
    
    if (!isAdmin()) {
        return ['success' => false, 'message' => 'Acceso denegado'];
    }
    
    try {
        $stmt = $conn->prepare("
            INSERT INTO productos (nombre, descripcion, precio, categoria, imagen_url) 
            VALUES (?, ?, ?, ?, ?)
        ");
        $stmt->bind_param(
            "ssdss",
            $data['nombre'],
            $data['descripcion'],
            $data['precio'],
            $data['categoria'],
            $data['imagen_url']
        );
        
        if ($stmt->execute()) {
            return ['success' => true, 'message' => 'Producto creado exitosamente'];
        }
        
        return ['success' => false, 'message' => 'Error al crear producto'];
        
    } catch (Exception $e) {
        error_log("Error en createProduct: " . $e->getMessage());
        return ['success' => false, 'message' => 'Error del sistema'];
    }
}

/**
 * Actualizar producto existente (solo admin)
 * 
 * @param int $id ID del producto
 * @param array $data Nuevos datos
 * @return array ['success' => bool, 'message' => string]
 */
function updateProduct($id, $data) {
    global $conn;
    
    if (!isAdmin()) {
        return ['success' => false, 'message' => 'Acceso denegado'];
    }
    
    try {
        $stmt = $conn->prepare("
            UPDATE productos 
            SET nombre = ?, descripcion = ?, precio = ?, categoria = ?, imagen_url = ?
            WHERE id = ?
        ");
        $stmt->bind_param(
            "ssdssi",
            $data['nombre'],
            $data['descripcion'],
            $data['precio'],
            $data['categoria'],
            $data['imagen_url'],
            $id
        );
        
        if ($stmt->execute()) {
            return ['success' => true, 'message' => 'Producto actualizado exitosamente'];
        }
        
        return ['success' => false, 'message' => 'Error al actualizar producto'];
        
    } catch (Exception $e) {
        error_log("Error en updateProduct: " . $e->getMessage());
        return ['success' => false, 'message' => 'Error del sistema'];
    }
}

/**
 * Eliminar producto (solo admin)
 * 
 * @param int $id ID del producto
 * @return array ['success' => bool, 'message' => string]
 */
function deleteProduct($id) {
    global $conn;
    
    if (!isAdmin()) {
        return ['success' => false, 'message' => 'Acceso denegado'];
    }
    
    try {
        $stmt = $conn->prepare("DELETE FROM productos WHERE id = ?");
        $stmt->bind_param("i", $id);
        
        if ($stmt->execute()) {
            return ['success' => true, 'message' => 'Producto eliminado exitosamente'];
        }
        
        return ['success' => false, 'message' => 'Error al eliminar producto'];
        
    } catch (Exception $e) {
        error_log("Error en deleteProduct: " . $e->getMessage());
        return ['success' => false, 'message' => 'Error del sistema'];
    }
}