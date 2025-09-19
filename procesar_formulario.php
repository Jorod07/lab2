<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "formlario_db";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) die("Conexión fallida: " . $conn->connect_error);

// Obtener y limpiar datos
$nombre = trim($_POST['nombre'] ?? '');
$email = trim($_POST['email'] ?? '');
$edad = trim($_POST['edad'] ?? '');

// Validaciones del servidor 
$errores = [];
if ($nombre == '') $errores[] = "El nombre es obligatorio.";  // nombre no vacío
if ($email == '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errores[] = "Email inválido."; //email formato válido
if ($edad == '' || !is_numeric($edad) || $edad <= 10) $errores[] = "Edad inválida."; //para mayores de 10 años
//en caso de haber errores los mostramos    
if (count($errores) > 0) {
    foreach ($errores as $error) echo "<p style='color:red;'>$error</p>";
    echo "<p><a href='formulario.html'>Volver al formulario</a></p>";
    exit;
}

// Insertar datos
$sql = "INSERT INTO usuarios (nombre, email, edad) VALUES ('$nombre', '$email', $edad)";
if ($conn->query($sql) === TRUE) {
    echo "Registro exitoso. <a href='mostrar_datos.php'>Ver usuarios</a>";
} else {
    echo "Error: " . $conn->error;
}

$conn->close();
?>
