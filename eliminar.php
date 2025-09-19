<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "formlario_db";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) die("Conexión fallida: " . $conn->connect_error);
//obtener ID 
$id = $_GET['id'] ?? 0;
$sql = "DELETE FROM usuarios WHERE id=$id";

if ($conn->query($sql) === TRUE) {
    echo "Usuario eliminado. <a href='mostrar_datos.php'>Volver</a>";
} else {
    echo "Error al eliminar: " . $conn->error;
}

$conn->close();
?>
