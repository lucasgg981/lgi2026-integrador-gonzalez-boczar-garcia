<?php
require __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/database.php';
require __DIR__ . '/includes/solicitudes.php';

$usuario = usuario_actual();
$es_usuario = ($usuario['rol'] ?? null) === 'usuario';
$es_personal = $usuario !== null && !$es_usuario;
$hoy = date('Y-m-d');
$mes_actual = substr($hoy, 0, 7);
$mes = $_GET['mes'] ?? '';
if (!is_string($mes) || preg_match('/^[1-9][0-9]{3}-(0[1-9]|1[0-2])$/D', $mes) !== 1) {
    $mes = $mes_actual;
}

$inicio = new DateTimeImmutable($mes . '-01');
$primer_dia = (int) $inicio->format('N') - 1;
$dias_del_mes = (int) $inicio->format('t');
$mes_anterior = $mes > '1000-01' ? $inicio->modify('-1 month')->format('Y-m') : null;
$mes_siguiente = $mes < '9999-12' ? $inicio->modify('+1 month')->format('Y-m') : null;
$meses = [1 => 'Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio',
    'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'];
$nombre_mes = $meses[(int) $inicio->format('n')];
$titulo_mes = $nombre_mes . ' de ' . $inicio->format('Y');
$estados = ['disponible' => 'Disponible', 'completo' => 'Completo', 'cerrado' => 'Inscripción cerrada'];
$eventos_por_dia = [];
$inscripciones_propias = [];
$error = '';

try {
    $conexion = conectar_db();
    $eventos = eventos_para_catalogo($conexion, $inicio);
    if ($es_usuario && $eventos !== []) {
        $inscripciones = inscripciones_de_participante($conexion, (int) $usuario['id_participante']);
        $inscripciones_propias = array_column($inscripciones, 'estado', 'id_evento');
    }
    $ahora = time();
    foreach ($eventos as $evento) {
        $evento['estado'] = estado_evento($evento, $ahora);
        $eventos_por_dia[(int) substr($evento['fecha_evento'], 8, 2)][] = $evento;
    }
} catch (PDOException | RuntimeException $exception) {
    error_log('Error al consultar el calendario: ' . $exception->getMessage());
    http_response_code(503);
    $error = 'No pudimos consultar el calendario. Intentá nuevamente más tarde.';
}
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Calendario | Eventos y cursos</title>
    <?php require __DIR__ . '/includes/estilos.php'; ?>
</head>
<body>
    <?php require __DIR__ . '/includes/navegacion.php'; ?>
    <main class="panel panel-calendario">
        <h1>Calendario de eventos</h1>
        <p class="descripcion">Elegí un día con eventos para ver los horarios, las reservas y los cupos disponibles.</p>

        <div class="calendario-mes">
            <nav aria-label="Cambiar mes">
                <?php if ($mes_anterior !== null): ?>
                    <a class="boton secundario" href="?mes=<?= escapar($mes_anterior) ?>" rel="prev">← <span>Anterior</span></a>
                <?php endif; ?>
                <?php if ($mes_siguiente !== null): ?>
                    <a class="boton secundario" href="?mes=<?= escapar($mes_siguiente) ?>" rel="next"><span>Siguiente</span> →</a>
                <?php endif; ?>
                <?php if ($mes !== $mes_actual): ?>
                    <a class="calendario-hoy" href="calendario.php">Mes actual</a>
                <?php endif; ?>
            </nav>
            <h2 id="mes-calendario"><?= escapar($titulo_mes) ?></h2>
        </div>

        <?php if ($error !== ''): ?>
            <p class="error" role="alert"><?= escapar($error) ?></p>
        <?php else: ?>
            <table class="calendario-grilla" aria-labelledby="mes-calendario">
                <thead>
                    <tr>
                        <?php foreach (['Lunes' => 'Lun', 'Martes' => 'Mar', 'Miércoles' => 'Mié', 'Jueves' => 'Jue', 'Viernes' => 'Vie', 'Sábado' => 'Sáb', 'Domingo' => 'Dom'] as $dia_semana => $abreviatura): ?>
                            <th scope="col" abbr="<?= $dia_semana ?>"><?= $abreviatura ?></th>
                        <?php endforeach; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php for ($semana = 0; $semana * 7 < $primer_dia + $dias_del_mes; $semana++): ?>
                        <tr>
                            <?php for ($columna = 0; $columna < 7; $columna++): ?>
                                <?php $dia = $semana * 7 + $columna - $primer_dia + 1; ?>
                                <?php if ($dia < 1 || $dia > $dias_del_mes): ?>
                                    <td class="calendario-fuera-de-mes"></td>
                                <?php else: ?>
                                    <?php
                                    $fecha = $mes . '-' . str_pad((string) $dia, 2, '0', STR_PAD_LEFT);
                                    $cantidad = count($eventos_por_dia[$dia] ?? []);
                                    $es_hoy = $fecha === $hoy;
                                    ?>
                                    <td<?= $es_hoy ? ' class="calendario-dia-actual"' : '' ?>>
                                        <?php if ($cantidad > 0): ?>
                                            <a href="#dia-<?= $dia ?>" aria-label="<?= $dia ?>, <?= $cantidad ?> <?= $cantidad === 1 ? 'evento' : 'eventos' ?>"<?= $es_hoy ? ' aria-current="date"' : '' ?>>
                                                <time datetime="<?= $fecha ?>"><?= $dia ?></time>
                                                <span class="calendario-cantidad" aria-hidden="true"><?= $cantidad ?></span>
                                            </a>
                                        <?php else: ?>
                                            <time datetime="<?= $fecha ?>"<?= $es_hoy ? ' aria-current="date"' : '' ?>><?= $dia ?></time>
                                        <?php endif; ?>
                                    </td>
                                <?php endif; ?>
                            <?php endfor; ?>
                        </tr>
                    <?php endfor; ?>
                </tbody>
            </table>

            <?php if ($eventos_por_dia === []): ?>
                <p class="aviso calendario-agenda">No hay eventos programados para este mes.</p>
            <?php else: ?>
                <div class="calendario-agenda">
                    <?php foreach ($eventos_por_dia as $dia => $eventos_del_dia): ?>
                        <section id="dia-<?= $dia ?>" class="calendario-dia" tabindex="-1">
                            <h2><?= $dia ?> de <?= strtolower($nombre_mes) ?></h2>
                            <ul>
                                <?php foreach ($eventos_del_dia as $evento): ?>
                                    <?php
                                    $id_evento = (int) $evento['id_evento'];
                                    $estado_propio = $inscripciones_propias[$id_evento] ?? null;
                                    $cupos_libres = max(0, (int) $evento['cupos_disponibles']);
                                    $reservas = (int) $evento['cupo_maximo'] - (int) $evento['cupos_disponibles'];
                                    ?>
                                    <li class="calendario-evento">
                                        <div>
                                            <h3><?= escapar($evento['titulo']) ?></h3>
                                            <p><time datetime="<?= escapar(str_replace(' ', 'T', $evento['fecha_evento'])) ?>"><?= escapar(substr($evento['fecha_evento'], 11, 5)) ?></time> · <?= escapar($evento['lugar']) ?></p>
                                            <p><?= $reservas ?> <?= $reservas === 1 ? 'reserva activa' : 'reservas activas' ?> · <?= $cupos_libres ?> de <?= (int) $evento['cupo_maximo'] ?> cupos libres</p>
                                        </div>
                                        <div class="calendario-evento-acciones">
                                            <span class="estado-solicitud estado-solicitud-<?= $evento['estado'] ?>"><?= $estados[$evento['estado']] ?></span>
                                            <?php if ($es_personal): ?>
                                                <a href="<?= escapar(ruta_aplicacion('inscripciones/index.php?id_evento=' . $id_evento)) ?>">Ver reservas</a>
                                            <?php elseif ($estado_propio !== null): ?>
                                                <a href="<?= escapar(ruta_aplicacion('inscripciones/mis-inscripciones.php')) ?>"><?= $estado_propio === 'activa' ? 'Tu reserva está confirmada' : 'Tu reserva está cancelada' ?></a>
                                            <?php elseif ($evento['estado'] === 'disponible'): ?>
                                                <?php if ($es_usuario): ?>
                                                    <a href="<?= escapar(ruta_aplicacion('inscripciones/solicitar.php?id_evento=' . $id_evento)) ?>">Solicitar cupo</a>
                                                <?php else: ?>
                                                    <a href="<?= escapar(ruta_aplicacion('index.php')) ?>">Ingresá para pedir cupo</a>
                                                <?php endif; ?>
                                            <?php endif; ?>
                                        </div>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </section>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </main>
</body>
</html>
