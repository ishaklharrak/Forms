<?php
// Inicializamos variables
$num1 = $num2 = "";
$listaAsc = $listaDesc = "";
$mensajeError = "";

// Procesar datos del formulario
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $num1 = intval($_POST['num1']);
    $num2 = intval($_POST['num2']);

    // Validar rango entre 0 y 20
    if ($num1 < 0 || $num1 > 20 || $num2 < 0 || $num2 > 20) {
        $mensajeError = "<p style='color:red;'>⚠️ Los números deben estar entre 0 y 20.</p>";
    } else {
        // Lista de menor a mayor
        if ($num1 <= $num2) {
            for ($i = $num1; $i <= $num2; $i++) {
                $listaAsc .= "<li style='color: blue;'>$i</li>";
            }
            for ($i = $num2; $i >= $num1; $i--) {
                $listaDesc .= "<li style='color: red;'>$i</li>";
            }
        } else {
            for ($i = $num2; $i <= $num1; $i++) {
                $listaAsc .= "<li style='color: blue;'>$i</li>";
            }
            for ($i = $num1; $i >= $num2; $i--) {
                $listaDesc .= "<li style='color: red;'>$i</li>";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>EX3.php</title>
    <style>
        body {
            font-family: Arial, sans-serif;
        }

        fieldset {
            width: 220px;
        }

        .container {
            display: flex;
            gap: 40px;
            align-items: flex-start;
        }

        /* Mostramos los puntos (viñetas) */
        ul {
            list-style-type: disc;
            padding-left: 25px;
            margin: 5px 0;
        }

        /* Quitar flechitas en los inputs */
        input::-webkit-outer-spin-button,
        input::-webkit-inner-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }

        input[type=number] {
            appearance: textfield;
            -moz-appearance: textfield;
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Formulario -->
        <fieldset>
            <legend>Introduce Números Entre 0 y 20</legend>
            <form method="post" action="EX3.php">
                <label>Número 1:</label>
                <input type="number" name="num1" min="0" max="20" value="<?php echo $num1; ?>" required><br><br>
                <label>Número 2:</label>
                <input type="number" name="num2" min="0" max="20" value="<?php echo $num2; ?>" required><br><br>
                <input type="submit" value="Enviar">
            </form>
            <?php echo $mensajeError; ?>
        </fieldset>

        <!-- Listas de resultados -->
        <div>
            <h3>Lista de menor a mayor</h3>
            <ul><?php echo $listaAsc; ?></ul>

            <h3>Lista de mayor a menor</h3>
            <ul><?php echo $listaDesc; ?></ul>
        </div>
    </div>
</body>
</html>
