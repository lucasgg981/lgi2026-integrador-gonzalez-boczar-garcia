# Base de datos

La aplicación usa MySQL con InnoDB y la base `eventos_cursos`. Los nombres de campos y las restricciones se pueden verificar en [esquema.sql](../database/esquema.sql).

| Tabla | Clave primaria | Campos |
| --- | --- | --- |
| `eventos` | `id_evento` | Título, descripción opcional, lugar, fecha del evento, fecha límite de inscripción y cupo máximo. |
| `participantes` | `id_participante` | Nombre, apellido, correo opcional y teléfono opcional. |
| `usuarios` | `id_usuario` | Nombre, apellido, correo único, hash de contraseña, rol, estado activo, versión de sesión y participante vinculado opcional. |
| `inscripciones` | `id_inscripcion` | Participante, evento, usuario que realizó el alta, fecha de inscripción y estado. |

## Relaciones y reglas

- Un evento puede tener muchas inscripciones. Cada inscripción pertenece a un solo evento y a un solo participante. La combinación de participante y evento es única.
- Una cuenta pública tiene rol `usuario` y se vincula a un participante. El vínculo es único. Las cuentas de `administrador` y `empleado` pueden operar sin un participante vinculado.
- La inscripción registra como autor al usuario que la hizo. En el alta manual es la cuenta del personal. En la autoinscripción es la cuenta pública.
- Solo las inscripciones en estado `activa` ocupan cupo. Una cancelación conserva la fila con estado `cancelada` y libera el cupo. Al dar de alta una inscripción, el servidor bloquea el evento dentro de una transacción y vuelve a verificar la disponibilidad.

## Instalación y actualización

- Base nueva de desarrollo. Importar [esquema.sql](../database/esquema.sql). Para la demo, cargar [datos_demo.sql](../database/datos_demo.sql) una sola vez en la base vacía o ejecutar `php scripts/sembrar_datos_demo.php` después de configurar la conexión.
- Base existente del MVP. Aplicar [registro_publico.sql](../database/registro_publico.sql) una vez con permisos de administración de MySQL, o usar el script `php scripts/actualizar_usuarios.php` con los permisos requeridos. La migración amplía los roles y agrega el vínculo opcional con el participante.
- La conexión se configura en `config/database.local.php` a partir de [database.example.php](../config/database.example.php). El archivo local queda fuera de Git.
