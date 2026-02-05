<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Resultado</title>
</head>
<body>

<?php
$numero = $_POST['numero'];

if ($numero >= 1 && $numero <= 10) {

    echo "<h1>Tabla del $numero</h1>";

    for ($i = 1; $i <= 10; $i++) {
        echo $numero . " x " . $i . " = " . ($numero * $i) . "<br>";
    }

} else {
    echo "<h2>Solo puedes ingresar números del 1 al 10</h2>";
}

echo '<br><a href="index.php">Regresar :)</a>';
?>

</body>
</html>
