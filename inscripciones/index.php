<?php
require __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/database.php';
$usuario = requerir_rol('administrador', 'empleado');

$error = '';
$inscripciones = [];
$evento_filtrado = null;
$id_evento = isset($_GET['id_evento'])
    ? filter_var($_GET['id_evento'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]])
    : null;
$mensaje = is_string($_GET['mensaje'] ?? null) ? $_GET['mensaje'] : '';

try {
    $conexion = conectar_db();
    if ($id_evento === false) {
        http_response_code(400);
        $error = 'El filtro de evento no es válido.';
    } elseif ($id_evento !== null) {
        $consulta_evento = $conexion->prepare('SELECT titulo FROM eventos WHERE id_evento = ?');
        $consulta_evento->execute([$id_evento]);
        $evento_filtrado = $consulta_evento->fetchColumn();
        if ($evento_filtrado === false) {
            http_response_code(404);
            $error = 'No se encontró el evento.';
        }
    }

    if ($error === '') {
        $sql = 'SELECT i.id_inscripcion, i.fecha_inscripcion, i.estado,
                       p.id_participante, p.nombre AS participante_nombre, p.apellido AS participante_apellido,
                       e.id_evento, e.titulo AS evento_titulo, e.fecha_evento,
                       u.nombre AS operador_nombre, u.apellido AS operador_apellido
                FROM inscripciones i
                JOIN participantes p ON p.id_participante = i.id_participante
                JOIN eventos e ON e.id_evento = i.id_evento
                JOIN usuarios u ON u.id_usuario = i.id_usuario';
        $parametros = [];
        if ($id_evento !== null) {
            $sql .= ' WHERE i.id_evento = ?';
            $parametros[] = $id_evento;
        }
        $consulta = $conexion->prepare($sql . ' ORDER BY i.fecha_inscripcion DESC, i.id_inscripcion DESC');
        $consulta->execute($parametros);
        $inscripciones = $consulta->fetchAll();
    }
} catch (PDOException | RuntimeException $exception) {
    if (PHP_SAPI !== 'cli') { error_log('Error al consultar inscripciones: ' . $exception->getMessage()); }
    $error = 'No pudimos consultar las inscripciones. Intentá nuevamente más tarde.';
}
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Inscripciones | Eventos y cursos</title>
    <?php require __DIR__ . '/../includes/estilos.php'; ?>
</head>
<body>
    <?php require __DIR__ . '/../includes/navegacion.php'; ?>
    <main class="panel panel-inscripciones">
        <h1>Inscripciones y cancelaciones</h1>
        <p class="descripcion">Inscribí participantes a los eventos y cancelá inscripciones cuando sea necesario.</p>
        <?php if ($id_evento !== null): ?>
            <p class="aviso">
                <?php if (is_string($evento_filtrado)): ?>
                    Reservas de <strong><?= escapar($evento_filtrado) ?></strong> ·
                <?php endif; ?>
                <a href="index.php">Ver todas las inscripciones</a>
            </p>
        <?php endif; ?>
        <p><a class="boton" href="crear.php">Nueva inscripción</a></p>
        <?php if ($mensaje !== ''): ?>
            <p class="aviso" role="status"><?= escapar($mensaje) ?></p>
        <?php endif; ?>
        <?php if ($error !== ''): ?>
            <p class="error" role="alert"><?= escapar($error) ?></p>
        <?php endif; ?>

        <?php if ($error === '' && $inscripciones === []): ?>
            <p class="descripcion"><?= $id_evento === null ? 'Todavía no hay inscripciones registradas.' : 'Este evento todavía no tiene inscripciones.' ?></p>
        <?php elseif ($error === ''): ?>
            <div class="tabla-contenedor">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th><th>Participante</th><th>Evento</th><th>Fecha</th>
                            <th>Estado</th><th>Operador</th>
                            <?php if ($usuario['rol'] === 'administrador'): ?><th>Acciones</th><?php endif; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($inscripciones as $inscripcion): ?>
                            <tr>
                                <td><?= (int) $inscripcion['id_inscripcion'] ?></td>
                                <td><?= escapar($inscripcion['participante_apellido'] . ', ' . $inscripcion['participante_nombre']) ?></td>
                                <td><?= escapar($inscripcion['evento_titulo']) ?></td>
                                <td><?= escapar($inscripcion['fecha_inscripcion']) ?></td>
                                <td><?= escapar($inscripcion['estado']) ?></td>
                                <td><?= escapar($inscripcion['operador_apellido'] . ', ' . $inscripcion['operador_nombre']) ?></td>
                                <?php if ($usuario['rol'] === 'administrador'): ?>
                                    <td>
                                        <?php if ($inscripcion['estado'] === 'activa'): ?>
                                            <form method="post" action="cancelar.php" onsubmit="return confirm('¿Seguro que querés cancelar esta inscripción?');">
                                                <input type="hidden" name="csrf" value="<?= escapar(token_csrf()) ?>">
                                                <input type="hidden" name="id" value="<?= (int) $inscripcion['id_inscripcion'] ?>">
                                                <?php if ($id_evento !== null): ?>
                                                    <input type="hidden" name="id_evento" value="<?= $id_evento ?>">
                                                <?php endif; ?>
                                                <button class="secundario" type="submit">Cancelar</button>
                                            </form>
                                        <?php else: ?>
                                            <span class="nota">Cancelada</span>
                                        <?php endif; ?>
                                    </td>
                                <?php endif; ?>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </main>
</body>
</html>


