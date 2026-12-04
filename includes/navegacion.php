<?php
$rol_navegacion = $usuario['rol'] ?? null;
$enlaces_navegacion = [
    ruta_aplicacion('catalogo.php') => 'Catálogo',
    ruta_aplicacion('calendario.php') => 'Calendario',
];

if ($rol_navegacion === null) {
    $enlaces_navegacion += [
        ruta_aplicacion('index.php') => 'Iniciar sesión',
        ruta_aplicacion('registro.php') => 'Crear cuenta',
    ];
} elseif ($rol_navegacion === 'usuario') {
    $enlaces_navegacion = [ruta_panel($rol_navegacion) => 'Mi cuenta'] + $enlaces_navegacion;
    $enlaces_navegacion[ruta_aplicacion('inscripciones/mis-inscripciones.php')] = 'Mis inscripciones';
} else {
    $enlaces_navegacion = [ruta_panel($rol_navegacion) => 'Panel'] + $enlaces_navegacion;
    $enlaces_navegacion += [
        ruta_aplicacion('eventos/index.php') => 'Eventos',
        ruta_aplicacion('participantes/index.php') => 'Participantes',
        ruta_aplicacion('inscripciones/index.php') => 'Inscripciones',
    ];
    if ($rol_navegacion === 'administrador') {
        $enlaces_navegacion[ruta_aplicacion('usuarios/index.php')] = 'Usuarios';
    }
}
?>
<header class="barra-navegacion">
    <p class="etiqueta">Eventos y cursos</p>
    <nav aria-label="Navegación principal">
        <ul>
            <?php foreach ($enlaces_navegacion as $ruta_navegacion => $texto_navegacion): ?>
                <li>
                    <a href="<?= escapar($ruta_navegacion) ?>"<?= $ruta_navegacion === $_SERVER['SCRIPT_NAME'] ? ' aria-current="page"' : '' ?>><?= escapar($texto_navegacion) ?></a>
                </li>
            <?php endforeach; ?>
        </ul>
    </nav>
    <?php if ($rol_navegacion !== null): ?>
        <form method="post" action="<?= escapar(ruta_aplicacion('logout.php')) ?>">
            <input type="hidden" name="csrf" value="<?= escapar(token_csrf()) ?>">
            <button class="secundario" type="submit">Cerrar sesión</button>
        </form>
    <?php endif; ?>
</header>
