<?php
require __DIR__ . '/includes/auth.php';
$usuario = requerir_rol('empleado');
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Personal | Eventos y cursos</title>
    <?php require __DIR__ . '/includes/estilos.php'; ?>
</head>
<body>
    <?php require __DIR__ . '/includes/navegacion.php'; ?>
    <main class="panel">
        <span class="rol">Empleado</span>
        <h1>Hola, <?= escapar($usuario['nombre']) ?></h1>
        <p class="descripcion">Bienvenido al panel del personal.</p>
        <p class="acciones-panel">
            <a class="boton" href="eventos/index.php">Consultar eventos y cupos</a>
            <a class="boton" href="participantes/index.php">Registrar y buscar participantes</a>
            <a class="boton" href="inscripciones/index.php">Consultar e inscribir participantes</a>
        </p>
        <section class="estado">
            <h2>Tu sesión está activa</h2>
            <p>Desde este espacio podés consultar eventos, administrar participantes e inscribirlos en eventos.</p>
        </section>
    </main>
</body>
</html>
