<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Resultado</title>
</head>
<body>

<?php
$pesos = $_POST['pesos'];
$cripto = $_POST['cripto'];

// Precios de ejemplo en pesos
if ($cripto == "bitcoin") {
    $precio = 1000000;
    $nombre = "Bitcoin";
} elseif ($cripto == "ethereum") {
    $precio = 50000;
    $nombre = "Ethereum";
} elseif ($cripto == "doge") {
    $precio = 5;
    $nombre = "Dogecoin";
}

$cantidad = $pesos / $precio;

echo "<h1>$nombre</h1>";
echo "Con $pesos pesos puedes comprar:<br>";
echo $cantidad . " $nombre";
?>

<br><br>
<a href="index.php">Regresar :)</a>

</body>
</html>
