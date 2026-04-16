<?php

$nombre = $_POST['nombre'];
$email = $_POST['email'];
$password = $_POST['password'];
$edad = $_POST['edad'];
$telefono = $_POST['telefono'];
$web = $_POST['web'];
$buscar = $_POST['buscar'];
$fecha = $_POST['fecha'];
$hora = $_POST['hora'];
$mes = $_POST['mes'];
$semana = $_POST['semana'];
$color = $_POST['color'];
$rango = $_POST['rango'];
$genero = $_POST['genero'];
$pais = $_POST['pais'];
$comentario = $_POST['comentario'];

$intereses = "";

if(isset($_POST['intereses'])){
$intereses = implode(", ", $_POST['intereses']);
}

$archivo = $_FILES['archivo']['name'];

?>

<!DOCTYPE html>
<html>
<head>

<meta charset="UTF-8">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

</head>

<body class="bg-light">

<div class="container mt-5">

<div class="card shadow p-4">

<h3 class="text-center">
<i class="bi bi-check-circle"></i> Datos recibidos
</h3>

<ul class="list-group">

<li class="list-group-item"><i class="bi bi-person"></i> Nombre: <?php echo $nombre ?></li>

<li class="list-group-item"><i class="bi bi-envelope"></i> Email: <?php echo $email ?></li>

<li class="list-group-item"><i class="bi bi-lock"></i> Password: <?php echo $password ?></li>

<li class="list-group-item"><i class="bi bi-123"></i> Edad: <?php echo $edad ?></li>

<li class="list-group-item"><i class="bi bi-telephone"></i> Teléfono: <?php echo $telefono ?></li>

<li class="list-group-item"><i class="bi bi-globe"></i> Web: <?php echo $web ?></li>

<li class="list-group-item"><i class="bi bi-search"></i> Búsqueda: <?php echo $buscar ?></li>

<li class="list-group-item"><i class="bi bi-calendar"></i> Fecha: <?php echo $fecha ?></li>

<li class="list-group-item"><i class="bi bi-clock"></i> Hora: <?php echo $hora ?></li>

<li class="list-group-item"><i class="bi bi-calendar3"></i> Mes: <?php echo $mes ?></li>

<li class="list-group-item"><i class="bi bi-calendar-week"></i> Semana: <?php echo $semana ?></li>

<li class="list-group-item"><i class="bi bi-palette"></i> Color: <?php echo $color ?></li>

<li class="list-group-item"><i class="bi bi-sliders"></i> Rango: <?php echo $rango ?></li>

<li class="list-group-item"><i class="bi bi-gender-ambiguous"></i> Género: <?php echo $genero ?></li>

<li class="list-group-item"><i class="bi bi-star"></i> Intereses: <?php echo $intereses ?></li>

<li class="list-group-item"><i class="bi bi-geo"></i> País: <?php echo $pais ?></li>

<li class="list-group-item"><i class="bi bi-chat"></i> Comentario: <?php echo $comentario ?></li>

<li class="list-group-item"><i class="bi bi-file"></i> Archivo: <?php echo $archivo ?></li>

</ul>

</div>

</div>

</body>
</html>