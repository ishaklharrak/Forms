<?php
$nombre = $apellido = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = htmlspecialchars($_POST['nombre']);
    $apellido = htmlspecialchars($_POST['apellido']);
}
?>

<!DOCTYPE html>
<html>
<body>
<form method="post">
  Nombre: <input name="nombre" value="<?php echo $nombre; ?>"><br>
  Apellido: <input name="apellido" value="<?php echo $apellido; ?>"><br>
  <input type="submit">
</form>

<?php
if ($nombre && $apellido) {
    echo "<p>Hola $nombre $apellido</p>";
}
?>
</body>
</html>
