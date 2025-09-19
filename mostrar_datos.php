<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "formlario_db";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) die("Conexión fallida: " . $conn->connect_error);

// Paginación
$registros_por_pagina = 5;
$pagina = isset($_GET['pagina']) ? (int)$_GET['pagina'] : 1;
$inicio = ($pagina - 1) * $registros_por_pagina;

// Total de registros
$total_sql = "SELECT COUNT(*) as total FROM usuarios";
$total_result = $conn->query($total_sql);
$total_registros = $total_result->fetch_assoc()['total'];
$total_paginas = ceil($total_registros / $registros_por_pagina);

// Registros de la página
$sql = "SELECT id, nombre, email, edad FROM usuarios LIMIT $inicio, $registros_por_pagina";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Usuarios Registrados</title>
<style>
body { font-family: Arial; background-color: #f9f9f9; text-align: center; }
table { width: 80%; margin: 20px auto; border-collapse: collapse; background-color: #fff; border: 1px solid #ccc; }
th, td { padding: 10px; border: 1px solid #ccc; }
th { background-color: #007bff; color: white; }
tr:hover { background-color: #f1f1f1; }
a { text-decoration: none; color: #007bff; font-weight: bold; margin: 0 5px; }
a:hover { text-decoration: underline; color: #0056b3; }
.pagination { margin: 10px; }
</style>
</head>
<body>

<h1>Usuarios Registrados</h1>

<?php if ($result->num_rows > 0): ?>
<table>
<tr><th>ID</th><th>Nombre</th><th>Email</th><th>Edad</th><th>Acciones</th></tr>
<?php while ($row = $result->fetch_assoc()): ?>
<tr>
<td><?= $row["id"] ?></td>
<td><?= $row["nombre"] ?></td>
<td><?= $row["email"] ?></td>
<td><?= $row["edad"] ?></td>
<td>
<a href="editar.php?id=<?= $row["id"] ?>">Editar</a> | 
<a href="eliminar.php?id=<?= $row["id"] ?>" onclick="return confirm('¿Seguro que deseas eliminar este usuario?');">Eliminar</a>
</td>
</tr>
<?php endwhile; ?>
</table>
<!--paginacion-->
<div class="pagination">
<?php if($pagina > 1): ?>
<a href="?pagina=<?= $pagina-1 ?>">&laquo; Anterior</a>
<?php endif; ?>
<?php if($pagina < $total_paginas): ?>
<a href="?pagina=<?= $pagina+1 ?>">Siguiente &raquo;</a>
<?php endif; ?>
</div>

<?php else: ?>
<p>No hay usuarios registrados.</p>
<?php endif; ?>

<?php $conn->close(); ?>
</body>
</html>
