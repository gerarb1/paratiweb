<?php
session_start();
if (!isset($_SESSION['admin_logged']) || !$_SESSION['admin_logged']) {
    header("Location: index.php");
    exit;
}
require_once __DIR__ . '/../includes/db.php';
$id = intval($_GET['id'] ?? 0);
$stmt = $mysqli->prepare("SELECT * FROM productos WHERE id = ?");
$stmt->bind_param("i",$id);
$stmt->execute();
$product = $stmt->get_result()->fetch_assoc();
if (!$product) { header("Location: panel.php"); exit; }

$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name']; $desc = $_POST['description']; $price = floatval($_POST['price']); $stock = intval($_POST['stock']);
    $imgName = $product['image'];
    if (!empty($_FILES['image']['name'])) {
        $targetDir = __DIR__ . '/../assets/img/';
        $imgName = time() . '_' . basename($_FILES['image']['name']);
        move_uploaded_file($_FILES['image']['tmp_name'], $targetDir . $imgName);
    }
    $upd = $mysqli->prepare("UPDATE productos SET name=?, description=?, price=?, image=?, stock=? WHERE id=?");
    $upd->bind_param("ssdssi", $name, $desc, $price, $imgName, $stock, $id);
    if ($upd->execute()) {
        header("Location: panel.php"); exit;
    } else $err = "Error al actualizar.";
}
?>
<!doctype html>
<html><head><meta charset="utf-8"><title>Editar producto</title>
<link rel="stylesheet" href="../assets/css/styles.css"></head>
<body>
<div class="container">
  <h2>Editar producto</h2>
  <?php if($err) echo "<p style='color:red'>$err</p>"; ?>
  <form method="post" enctype="multipart/form-data">
    <div><input class="input" name="name" value="<?php echo htmlspecialchars($product['name']); ?>" required></div>
    <div><textarea class="input" name="description"><?php echo htmlspecialchars($product['description']); ?></textarea></div>
    <div><input class="input" name="price" type="number" step="0.01" value="<?php echo $product['price']; ?>" required></div>
    <div><input class="input" name="stock" type="number" value="<?php echo $product['stock']; ?>"></div>
    <div>Imagen actual: <?php echo $product['image']?:'(ninguna)'; ?></div>
    <div><input class="input" name="image" type="file" accept="image/*"></div>
    <div style="margin-top:8px"><button class="btn btn-primary" type="submit">Actualizar</button></div>
  </form>
</div>
</body></html>
