<?php
// Array de luchadores y sus imágenes
$luchadores = [
  "Doraemon" => "https://i.pinimg.com/originals/d7/f5/fe/d7f5feec1d2cf13e76676408ce5b65c2.jpg",
        "Novita" => "https://th.bing.com/th/id/R.5be0a84aa1e411efea5c64b694070f25?rik=5bq4x8LS4sOyxw&pid=ImgRaw&r=0",
        "Shizuka" => "https://tse3.mm.bing.net/th/id/OIP.0400y4fs1QDsYtR5VFv8ZwHaHk?cb=ucfimg2ucfimg=1&rs=1&pid=ImgDetMain&o=7&rm=3",
        "Gian" => "https://tse1.explicit.bing.net/th/id/OIP.AXYVIxH2t9xEakOSMgLYYQHaKX?cb=ucfimg2ucfimg=1&rs=1&pid=ImgDetMain&o=7&rm=3"
];

// Array de objetos (solo Sartén y Dorayaki)
$objetos = [
    "Sartén" => 8,   // generará un dado del 1 al 8
    "Dorayaki" => 4  // sumará dos dados de 1 al 4
];

$resultados = []; // Aquí guardaremos los resultados de cada ronda
$ganador_final = ""; // Para el ganador final

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $jugador1 = $_POST["jugador1"];
    $jugador2 = $_POST["jugador2"];
    $objeto1 = $_POST["objeto1"];
    $objeto2 = $_POST["objeto2"];
    $rondas = $_POST["rondas"];

    $puntos1 = 0;
    $puntos2 = 0;

    // Simular cada ronda
    for ($i = 1; $i <= $rondas; $i++) {
        // Generar valores aleatorios según el objeto
        $valor1 = ($objetos[$objeto1] == 4) ? rand(1,4) + rand(1,4) : rand(1, $objetos[$objeto1]);
        $valor2 = ($objetos[$objeto2] == 4) ? rand(1,4) + rand(1,4) : rand(1, $objetos[$objeto2]);

        // Determinar ganador de la ronda
        if ($valor1 > $valor2) {
            $ganador_ronda = $jugador1;
            $puntos1++;
        } elseif ($valor2 > $valor1) {
            $ganador_ronda = $jugador2;
            $puntos2++;
        } else {
            $ganador_ronda = "Empate";
        }

        $resultados[] = [
            "ronda" => $i,
            "valor1" => $valor1,
            "valor2" => $valor2,
            "ganador" => $ganador_ronda
        ];
    }

    // Determinar ganador final
    if ($puntos1 > $puntos2) {
        $ganador_final = $jugador1;
    } elseif ($puntos2 > $puntos1) {
        $ganador_final = $jugador2;
    } else {
        $ganador_final = "Empate";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Lucha de personajes</title>
</head>
<body>
    <h1>Lucha de Personajes</h1>

    <form method="post">
        <label>Jugador 1:</label>
        <select name="jugador1">
            <?php foreach($luchadores as $nombre => $img): ?>
                <option value="<?= $nombre ?>"><?= $nombre ?></option>
            <?php endforeach; ?>
        </select>

        <label>Objeto:</label>
        <select name="objeto1">
            <?php foreach($objetos as $obj => $max): ?>
                <option value="<?= $obj ?>"><?= $obj ?></option>
            <?php endforeach; ?>
        </select>
        <br><br>

        <label>Jugador 2:</label>
        <select name="jugador2">
            <?php foreach($luchadores as $nombre => $img): ?>
                <option value="<?= $nombre ?>"><?= $nombre ?></option>
            <?php endforeach; ?>
        </select>

        <label>Objeto:</label>
        <select name="objeto2">
            <?php foreach($objetos as $obj => $max): ?>
                <option value="<?= $obj ?>"><?= $obj ?></option>
            <?php endforeach; ?>
        </select>
        <br><br>

        <label>Rondas:</label>
        <input type="number" name="rondas" value="3" min="1">
        <br><br>

        <input type="submit" value="Luchar">
    </form>

    <?php if(!empty($resultados)): ?>
        <h2>Resultados de la lucha</h2>
        <table border="1" cellpadding="5" cellspacing="0">
            <tr>
                <th>Ronda</th>
                <th><?= $jugador1 ?></th>
                <th><?= $jugador2 ?></th>
                <th>Ganador</th>
            </tr>
            <?php foreach($resultados as $res): ?>
                <tr>
                    <td><?= $res["ronda"] ?></td>
                    <td><?= $res["valor1"] ?></td>
                    <td><?= $res["valor2"] ?></td>
                    <td><?= $res["ganador"] ?></td>
                </tr>
            <?php endforeach; ?>
        </table>

        <h2>Ganador final: <?= $ganador_final ?></h2>
        <img src="<?= $luchadores[$jugador1] ?>" alt="<?= $jugador1 ?>" width="100">
        <img src="<?= $luchadores[$jugador2] ?>" alt="<?= $jugador2 ?>" width="100">
    <?php endif; ?>
</body>
</html>
