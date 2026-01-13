<?php
$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (isset($_FILES["archivo"], $_POST["extension"], $_POST["tamano"])) {
        $archivo = $_FILES["archivo"];
        $extensionSeleccionada = strtolower($_POST["extension"]);
        $tamanoMax = (int)$_POST["tamano"] * 1024;

        if ($archivo["error"] === UPLOAD_ERR_OK) {
            $nombreArchivo = $archivo["name"];
            $extensionArchivo = strtolower(pathinfo($nombreArchivo, PATHINFO_EXTENSION));
            $tamanoArchivo = $archivo["size"];

            if ($extensionArchivo === $extensionSeleccionada && $tamanoArchivo <= $tamanoMax) {
                if (!is_dir("upload")) mkdir("upload", 0777, true);

                $rutaDestino = "upload/" . basename($nombreArchivo);
                move_uploaded_file($archivo["tmp_name"], $rutaDestino);

                $mensaje = "<p style='color:black;'>Archivo subido correctamente: $nombreArchivo</p>";
            } else {
                $mensaje = "<p style='color:red;'>Error: el archivo debe ser .$extensionSeleccionada y menor a {$_POST["tamano"]} KB.</p>";
            }
        } else {
            $mensaje = "<p style='color:black;'>No se ha seleccionado ningún archivo válido.</p>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>EX6</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 50px;
        }

        .contenedor {
            display: flex;
            align-items: flex-start;
            gap: 40px;
        }

        form {
            border: 1px solid black;
            padding: 20px;
            width: 300px;
        }

        label {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }

        input[type="file"],
        select,
        input[type="number"] {
            border: 2px solid black;
            width: 150px;
            padding: 2px;
        }

        input[type="submit"] {
            border: 2px solid black;
            background-color: white;
            padding: 5px 15px;
            font-weight: bold;
            cursor: pointer;
        }

        input[type="submit"]:hover {
            background-color: #f0f0f0;
        }

        .resultado {
            margin-top: 10px;
        }
    </style>
</head>
<body>
    <h1>Formulario EX6</h1>
    <div class="contenedor">
        <form method="post" enctype="multipart/form-data" action="">
            <label>Archivo:
                <input type="file" name="archivo" required>
            </label>

            <label>Extensión:
                <select name="extension" required>
                    <option value="jpg">jpg</option>
                    <option value="png">png</option>
                    <option value="pdf">pdf</option>
                </select>
            </label>

            <label>Tamaño MAX:
                <input type="number" name="tamano" min="1" max="2048" required>
            </label>

            <div style="text-align:right;">
                <input type="submit" value="UPLOAD">
            </div>
        </form>

        <div class="resultado">
            <?php echo $mensaje; ?>
        </div>
    </div>
</body>
</html>
