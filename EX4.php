<!-- EX4.php -->
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EX4.php - Subida de archivo</title>
</head>
<body>
    <h2>Subir un archivo</h2>

    <form action="" method="post" enctype="multipart/form-data">
        <label for="archivo">Selecciona un archivo:</label><br><br>
        <input type="file" name="archivo" id="archivo" required><br><br>
        <input type="submit" name="subir" value="Subir archivo">
    </form>

    <?php
    if (isset($_POST['subir'])) {
        // Carpeta donde se guardará el archivo
        $directorio = "upload/";

        // Si no existe la carpeta, se crea
        if (!is_dir($directorio)) {
            mkdir($directorio, 0777, true);
        }

        // Nombre del archivo subido
        $archivo = $directorio . basename($_FILES["archivo"]["name"]);

        // Mover el archivo desde la carpeta temporal
        if (move_uploaded_file($_FILES["archivo"]["tmp_name"], $archivo)) {
            echo "<p>✅ El archivo <strong>" . htmlspecialchars(basename($_FILES["archivo"]["name"])) . "</strong> se ha subido correctamente.</p>";
        } else {
            echo "<p>❌ Error al subir el archivo.</p>";
        }
    }
    ?>
</body>
</html>
