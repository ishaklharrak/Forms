<?php
// Inicializamos variables
$num1 = $num2 = $resultado = "";

// Procesar datos al enviar el formulario
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $num1 = intval($_POST['num1']);
    $num2 = intval($_POST['num2']);

    if ($num1 > $num2) {
        $resultado = "El número mayor es: $num1";
    } elseif ($num2 > $num1) {
        $resultado = "El número mayor es: $num2";
    } else {
        $resultado = "Ambos números son iguales: $num1";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Comparar Números</title>
    <style>
        /* Quitar las flechitas en navegadores basados en WebKit (Chrome, Edge, Safari) */
        input::-webkit-outer-spin-button,
        input::-webkit-inner-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }

        /* Quitar las flechitas en Firefox */
        input[type=number] {
            -moz-appearance: textfield;
            appearance: textfield;
        }

        body {
            font-family: Arial, sans-serif;
            margin: 40px;
        }
    </style>
</head>
<body>
    <h2>Comparar dos números enteros</h2>

    <form action="EX2.php" method="post">
        <label for="num1">Número 1:</label>
        <input type="number" id="num1" name="num1" value="<?php echo $num1; ?>" required><br><br>

        <label for="num2">Número 2:</label>
        <input type="number" id="num2" name="num2" value="<?php echo $num2; ?>" required><br><br>

        <input type="submit" value="Enviar">
    </form>

    <?php
    // Mostrar resultado si se ha enviado el formulario
    if ($resultado != "") {
        echo "<h3>Resultado:</h3>";
        echo "<p>$resultado</p>";
    }
    ?>
</body>
</html>
