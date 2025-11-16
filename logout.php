<?php
require 'includes/funciones.php';

// Cerrar sesión
logoutUser();

// Redirigir al inicio
header('Location: index.php');
exit;
?>