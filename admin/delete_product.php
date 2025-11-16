<?php
session_start();
if (!isset($_SESSION['admin_logged']) || !$_SESSION['admin_logged']) {
    header("Location: index.php");
    exit;
}
require_once __DIR__ . '/../includes/db.php';
$id = intval($_GET['id'] ?? 0);
if ($id > 0) {
    $stmt = $mysqli->prepare("DELETE FROM productos WHERE id = ?");
    $stmt->bind_param("i",$id);
    $stmt->execute();
}
header("Location: panel.php");
exit;
