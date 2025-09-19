<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "formlario_db";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) die("Conexión fallida: " . $conn->connect_error);

//obtener datos del usuarios y editar 
$id = $_GET['id'] ?? 0;
$sql = "SELECT nombre, email, edad FROM usuarios WHERE id=$id";
$result = $conn->query($sql);
//validacion del usuario
if ($result->num_rows == 0) { echo "Usuario no encontrado."; exit; }
$user = $result->fetch_assoc();
//procesar si es que se enció el form
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre']);
    $email = trim($_POST['email']);
    $edad = trim($_POST['edad']);
//validacion de nombre, email y edad 
    $errores = [];
    if ($nombre == '') $errores[] = "El nombre es obligatorio.";
    if ($email == '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errores[] = "Email inválido.";
    if ($edad == '' || !is_numeric($edad) || $edad <= 10) $errores[] = "Edad inválida.";
//si no hay errores actualizamos 
    if (count($errores) == 0) {
        $update = "UPDATE usuarios SET nombre='$nombre', email='$email', edad=$edad WHERE id=$id";
        if ($conn->query($update) === TRUE) {
            echo "Usuario actualizado. <a href='mostrar_datos.php'>Ver usuarios</a>";
            exit;
        } else { echo "Error: " . $conn->error; }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Editar Usuario</title>
<style>
body { font-family: Arial; background-color: #f9f9f9; text-align: center; }
form { background-color:#fff; padding:20px; margin:20px auto; width:300px; border:1px solid #ccc; border-radius:6px; }
input[type="text"], input[type="email"], input[type="number"] { width:90%; padding:6px; margin:5px 0; }
input[type="submit"] { padding:8px 15px; background-color:#007bff; color:white; border:none; border-radius:4px; cursor:pointer; }
input[type="submit"]:hover { background-color:#0056b3; }
p { color:red; }
</style>
</head>
<body>

<h1>Editar Usuario</h1>

<?php if(!empty($errores)) foreach($errores as $error) echo "<p>$error</p>"; ?>

<form method="POST">
<label>Nombre:</label><br>
<input type="text" name="nombre" value="<?= $user['nombre'] ?>" required><br>
<label>Email:</label><br>
<input type="email" name="email" value="<?= $user['email'] ?>" required><br>
<label>Edad:</label><br>
<input type="number" name="edad" value="<?= $user['edad'] ?>" min="1" required><br><br>
<input type="submit" value="Actualizar">
</form>

</body>
</html>
<?php $conn->close(); ?>
