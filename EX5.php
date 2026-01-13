<?php
$resultado = ""; // Variable para guardar el contenido a mostrar

if (isset($_POST['nombre'], $_POST['num1'], $_POST['num2'])) {
    $nombre = htmlspecialchars($_POST['nombre']);
    $num1 = (int)$_POST['num1'];
    $num2 = (int)$_POST['num2'];

    if ($num1 < 0 || $num1 > 15 || $num2 < 0 || $num2 > 15) {
        $resultado = "<p style='color:red;'>Los números deben estar entre 0 y 15.</p>";
    } else {
        $resultado .= "<h2>¡Bienvenido, $nombre!</h2>";

        // Función para par o impar
        function parImpar($n) {
            return $n % 2 === 0 ? "par" : "impar";
        }

        $resultado .= "<p>El número $num1 es ".parImpar($num1).".</p> ";
        $resultado .= "<p>El número $num2 es ".parImpar($num2).".</p>";

        // Progresión
        $inicio = min($num1, $num2);
        $fin = max($num1, $num2);

        $resultado .= "<p>Progresión:</p><p>";
        for ($i = $inicio; $i <= $fin; $i++) {
            $color = $i % 2 === 0 ? "green" : "orange";
            $resultado .= "<span style='color:$color; margin-right:5px;'>$i</span>";
        }
        $resultado .= "</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>EX5</title>
    <style>
        .contenedor {
            display: flex;
            gap: 50px;
            align-items: flex-start;
        }
        form {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }
    </style>
</head>
<body>
    <h1>Formulario EX5</h1>
    <div class="contenedor">
        <form method="post" action="">
            <label>Nombre: <input type="text" name="nombre" required></label>
            <label>Número 1 (0-15): <input type="number" name="num1" min="0" max="15" required></label>
            <label>Número 2 (0-15): <input type="number" name="num2" min="0" max="15" required></label>
            <input type="submit" value="Enviar">
        </form>
        <div class="resultado">
            <?php echo $resultado; ?>
        </div>
    </div>
</body>
</html>
