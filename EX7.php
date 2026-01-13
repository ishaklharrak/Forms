<?php
// Inicializamos variables
$resultado = "";
$rondas = 3; // número de rondas
$ganadasJ1 = 0;
$ganadasJ2 = 0;

// Solo se ejecuta al enviar el formulario
if (isset($_POST["jugador1"], $_POST["objeto1"], $_POST["jugador2"], $_POST["objeto2"])) {
    $jugador1 = $_POST["jugador1"];
    $objeto1 = $_POST["objeto1"];
    $jugador2 = $_POST["jugador2"];
    $objeto2 = $_POST["objeto2"];

    $resultado .= "<h2>Resultados de la batalla</h2>";
    $resultado .= "<p><strong>$jugador1</strong> con <strong>$objeto1</strong> VS <strong>$jugador2</strong> con <strong>$objeto2</strong></p>";

    // Simulamos las rondas
    for ($i = 1; $i <= $rondas; $i++) {
        // Jugador 1
        $valor1 = 0;
        if ($objeto1 == "Sartén") {
            $valor1 = rand(1, 8);
        } elseif ($objeto1 == "Dorayaki") {
            $valor1 = rand(1, 4) + rand(1, 4);
        } elseif ($objeto1 == "Bambú") {
            $valor1 = rand(2, 6);
        }

        // Jugador 2
        $valor2 = 0;
        if ($objeto2 == "Sartén") {
            $valor2 = rand(1, 8);
        } elseif ($objeto2 == "Dorayaki") {
            $valor2 = rand(1, 4) + rand(1, 4);
        } elseif ($objeto2 == "Bambú") {
            $valor2 = rand(2, 6);
        }

        // Determinamos ganador de la ronda
        if ($valor1 > $valor2) {
            $ganadasJ1++;
            $resultado .= "<p>🟩 <strong>Ronda $i:</strong> $jugador1 ($valor1) gana a $jugador2 ($valor2)</p>";
        } elseif ($valor2 > $valor1) {
            $ganadasJ2++;
            $resultado .= "<p>🟦 <strong>Ronda $i:</strong> $jugador2 ($valor2) gana a $jugador1 ($valor1)</p>";
        } else {
            $resultado .= "<p>🟨 <strong>Ronda $i:</strong> Empate ($valor1 - $valor2)</p>";
        }
    }

    // Resultado final
    $resultado .= "<hr>";
    $resultado .= "<p><strong>$jugador1</strong> ganó $ganadasJ1 rondas.</p>";
    $resultado .= "<p><strong>$jugador2</strong> ganó $ganadasJ2 rondas.</p>";

    if ($ganadasJ1 > $ganadasJ2) {
        $resultado .= "<h3 style='color:green;'>🏆 ¡Ganador final: $jugador1!</h3>";
    } elseif ($ganadasJ2 > $ganadasJ1) {
        $resultado .= "<h3 style='color:blue;'>🏆 ¡Ganador final: $jugador2!</h3>";
    } else {
        $resultado .= "<h3 style='color:orange;'>🤝 ¡Empate final!</h3>";
    }

    // Mostrar imágenes debajo del resultado
    $imagenes = [
        "Doraemon" => "https://i.pinimg.com/originals/d7/f5/fe/d7f5feec1d2cf13e76676408ce5b65c2.jpg",
        "Novita" => "https://th.bing.com/th/id/R.5be0a84aa1e411efea5c64b694070f25?rik=5bq4x8LS4sOyxw&pid=ImgRaw&r=0",
        "Shizuka" => "https://tse3.mm.bing.net/th/id/OIP.0400y4fs1QDsYtR5VFv8ZwHaHk?cb=ucfimg2ucfimg=1&rs=1&pid=ImgDetMain&o=7&rm=3",
        "Gian" => "https://tse1.explicit.bing.net/th/id/OIP.AXYVIxH2t9xEakOSMgLYYQHaKX?cb=ucfimg2ucfimg=1&rs=1&pid=ImgDetMain&o=7&rm=3"
    ];

    $resultado .= "<div style='display:flex; gap:50px; margin-top:20px;'>";
    $resultado .= "<div style='text-align:center;'>
                    <img src='{$imagenes[$jugador1]}' alt='$jugador1' width='120'><br>$jugador1
                  </div>";
    $resultado .= "<div style='text-align:center;'>
                    <img src='{$imagenes[$jugador2]}' alt='$jugador2' width='120'><br>$jugador2
                  </div>";
    $resultado .= "</div>";
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>EX7</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 30px; }
        .contenedor { display: flex; gap: 40px; align-items: flex-start; }
        form {
            border: 1px solid black;
            padding: 20px;
            width: 300px;
        }
        label { display: flex; justify-content: space-between; margin-bottom: 15px; }
        select {
            border: 2px solid black;
            padding: 2px;
            width: 140px;
        }
        input[type="submit"] {
            border: 2px solid black;
            padding: 5px 10px;
            font-weight: bold;
            cursor: pointer;
        }
        input[type="submit"]:hover {
            background-color: #f0f0f0;
        }
        .resultado { max-width: 500px; }
    </style>
</head>
<body>
    <h1>Formulario EX7</h1>
    <div class="contenedor">
        <form method="post" action="">
            <label>Jugador 1:
                <select name="jugador1" required>
                    <option value="Doraemon">Doraemon</option>
                    <option value="Novita">Novita</option>
                    <option value="Shizuka">Shizuka</option>
                    <option value="Gian">Gian</option>
                </select>
            </label>

            <label>Objeto:
                <select name="objeto1" required>
                    <option value="Sartén">Sartén</option>
                    <option value="Dorayaki">Dorayaki</option>
                    <option value="Bambú">Bambú</option>
                </select>
            </label>

            <hr>

            <label>Jugador 2:
                <select name="jugador2" required>
                    <option value="Doraemon">Doraemon</option>
                    <option value="Novita">Novita</option>
                    <option value="Shizuka">Shizuka</option>
                    <option value="Gian">Gian</option>
                </select>
            </label>

            <label>Objeto:
                <select name="objeto2" required>
                    <option value="Sartén">Sartén</option>
                    <option value="Dorayaki">Dorayaki</option>
                    <option value="Bambú">Bambú</option>
                </select>
            </label>

            <div style="text-align:right;">
                <input type="submit" value="Luchar">
            </div>
        </form>

        <div class="resultado">
            <?php echo $resultado; ?>
        </div>
    </div>
</body>
</html>
