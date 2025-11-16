<?php
session_start();
if (!isset($_SESSION['admin_logged']) || !$_SESSION['admin_logged']) {
    header("Location: index.php");
    exit;
}
require_once __DIR__ . '/../includes/db.php';
$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name']; $desc = $_POST['description']; $price = floatval($_POST['price']); $stock = intval($_POST['stock']);
    // handle image upload (optional)
    $imgName = null;
    if (!empty($_FILES['image']['name'])) {
        $targetDir = __DIR__ . '/../assets/img/';
        if (!is_dir($targetDir)) mkdir($targetDir, 0755, true);
        $imgName = time() . '_' . basename($_FILES['image']['name']);
        move_uploaded_file($_FILES['image']['tmp_name'], $targetDir . $imgName);
    }
    $stmt = $mysqli->prepare("INSERT INTO productos (name, description, price, image, stock) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("ssdsi", $name, $desc, $price, $imgName, $stock);
    if ($stmt->execute()) {
        header("Location: panel.php");
        exit;
    } else $err = "Error al guardar.";
}
?>
<!doctype html>
<html><head><meta charset="utf-8"><title>Agregar producto</title>
<link rel="stylesheet" href="../assets/css/styles.css"></head>
<body>
<div class="container">
  <h2>Agregar producto</h2>
  <?php if($err) echo "<p style='color:red'>$err</p>"; ?>
  <form method="post" enctype="multipart/form-data">
    <div><input class="input" name="name" placeholder="Nombre" required></div>
    <div><textarea class="input" name="description" placeholder="Descripción"></textarea></div>
    <div><input class="input" name="price" type="number" step="0.01" placeholder="Precio" required></div>
    <div><input class="input" name="stock" type="number" value="10" placeholder="Stock"></div>
    <div><input class="input" name="image" type="file" accept="image/*"></div>
    <div style="margin-top:8px"><button class="btn btn-primary" type="submit">Guardar</button></div>
  </form>
</div>
</body></html>
