<?php
$alumno = "Daniel Merida Aristondo";
$edadActual = 18;
$estatura = 1.80;

$listaNotas = [89, 90, 100, 84];
$rutaImagen = "../LaboMerida/merida.jpg";

$existeAlumno = !empty($alumno);
// FUNCIONES
function obtenerMedia($calificaciones){
    $total = 0;
    $contador = 0;

    foreach($calificaciones as $valor){
        $total += $valor;
        $contador++;
    }

    return $contador > 0 ? $total / $contador : 0;
}

function calcularEdadFutura($edadActual, $incremento){
    return $edadActual + $incremento;
}

// PROCESAMIENTO

$nombreSeguro = htmlspecialchars($alumno);
$nombreCodificado = urlencode($alumno);

$mediaNotas = obtenerMedia($listaNotas);
$nuevaEdad = calcularEdadFutura($edadActual, 10);

// eliminar una nota
array_splice($listaNotas, 2, 1);

$datosAlumno = [
    "nombre" => $nombreSeguro,
    "edad_actual" => $edadActual,
    "estatura" => $estatura,
    "promedio" => $mediaNotas,
    "edad_futura" => $nuevaEdad,
    "foto" => $rutaImagen
];
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Ficha del Estudiante</title>
<link rel="stylesheet" href="../LaboMerida/style.css">
link
</head>

<body>
<div class="contenedor">

<h1>Registro Académico del Alumno</h1>

<!-- PERFIL -->
<section>
<h2>Perfil del Estudiante</h2>

<p><strong>Nombre:</strong> <?= $datosAlumno["nombre"]; ?></p>
<p><strong>Edad:</strong> <?= $datosAlumno["edad_actual"]; ?></p>
<p><strong>Estatura:</strong> <?= $datosAlumno["estatura"]; ?> m</p>
<p><strong>Promedio:</strong> <?= number_format($datosAlumno["promedio"], 2); ?></p>
<p><strong>Edad futura:</strong> <?= $datosAlumno["edad_futura"]; ?></p>

<img src="<?= $datosAlumno["foto"]; ?>" alt="Foto del estudiante">
</section>

<hr>

<!-- ESTADO -->
<section>
<h3>Estado del Registro</h3>

<?php if($existeAlumno): ?>
<p>El estudiante está registrado correctamente.</p>
<?php else: ?>
<p>No se encontró información del estudiante.</p>
<?php endif; ?>

</section>

<hr>

<!-- CALIFICACIONES -->
<section>
<h3>Calificaciones</h3>
<ul>
<?php foreach($listaNotas as $nota): ?>
<li>Puntaje: <?= $nota; ?></li>
<?php endforeach; ?>
</ul>
</section>

<hr>

<!-- RESUMEN -->
<section>
<h3>Resumen General</h3>
<ul>
<?php foreach($datosAlumno as $clave => $valor): ?>
<li><strong><?= $clave ?>:</strong> <?= $valor ?></li>
<?php endforeach; ?>
</ul>
</section>

</div>
</body>
</html>