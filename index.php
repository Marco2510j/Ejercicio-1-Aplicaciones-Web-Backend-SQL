<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Criptomonedas</title>
</head>
<body>

<?php
echo "<h1>Calculadora de Criptomonedas</h1>";
?>

<form action="calcular.php" method="post">
    <input type="number" name="pesos" placeholder="Cantidad en pesos">
    <br><br>

    <select name="cripto">
        <option value="bitcoin">Bitcoin</option>
        <option value="ethereum">Ethereum</option>
        <option value="doge">Dogecoin</option>
    </select>

    <br><br>
    <button>Calcular</button>
</form>

</body>
</html>
