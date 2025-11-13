<?php include("conexion.php"); ?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Carrito</title>
<link rel="stylesheet" href="estilos.css">
</head>
<body>
<h1>🛒 Carrito de compras</h1>

<?php
session_start();

if(!isset($_SESSION['carrito'])) $_SESSION['carrito'] = [];

if(isset($_POST['agregar'])){
    $id = $_POST['id_producto'];
    $_SESSION['carrito'][] = $id;
}

if(count($_SESSION['carrito']) == 0){
    echo "<p>Tu carrito está vacío.</p>";
} else {
    $ids = implode(",", $_SESSION['carrito']);
    $sql = "SELECT * FROM producto WHERE id_producto IN ($ids)";
    $result = $conn->query($sql);

    echo "<table border='1'><tr><th>Producto</th><th>Precio</th></tr>";
    $total = 0;
    while($row = $result->fetch_assoc()){
        echo "<tr><td>".$row['nombre']."</td><td>$".$row['precio']."</td></tr>";
        $total += $row['precio'];
    }
    echo "</table>";
    echo "<p><strong>Total:</strong> $".$total."</p>";
}
?>
<br>
<a href="index.php">Volver a la tienda</a>

</body>
</html>