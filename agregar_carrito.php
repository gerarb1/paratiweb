<?php
require 'includes/funciones.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit;
}
$id = isset($_POST['id'])?intval($_POST['id']):0;
$qty = isset($_POST['qty'])?max(1,intval($_POST['qty'])):1;
if ($id > 0) {
    addToCart($id, $qty);
}
header("Location: carrito.php");
exit;
