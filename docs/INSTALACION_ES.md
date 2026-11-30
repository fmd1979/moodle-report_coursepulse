# Instalación y uso — CoursePulse

## Instalar

1. En una copia de pruebas de Moodle 5, entra como administrador.
2. Administración del sitio → Plugins → Instalar plugins → sube `report_coursepulse-0.5.0-beta.zip`.
3. Comprueba el componente `report_coursepulse` y completa la actualización.
4. Si instalas manualmente: Moodle 5.0 `report/coursepulse`; Moodle 5.1–5.3 `public/report/coursepulse`. Copia ahí el contenido del directorio `coursepulse`, sin anidar otro directorio.
5. Abre un curso → Informes → CoursePulse — Dashboard del curso.

## Preparar los datos

Activa el seguimiento de finalización en sitio y curso. Configura la finalización de cuestionarios, tareas y demás actividades que quieras medir. Las actividades sin seguimiento no entran en el porcentaje. Los registros históricos solo aportan eventos que Moodle haya conservado.

Comprueba Administración del sitio → Plugins → Registro → Gestionar almacenes: registro estándar habilitado. No necesitas Composer, claves API ni modificar MySQL. El plugin no instala tablas y no incorpora tareas cron.

## Ajustes

Administración del sitio → Plugins → Informes → CoursePulse.

- Umbral entre eventos: 15 minutos por defecto.
- Seguimiento por inactividad: 7 días.
- Riesgo alto por inactividad: 14 días. Se aplica el mayor entre seguimiento y riesgo alto si se configuran al revés.
- Período de gracia: 7 días desde matrícula activa o inicio del curso, lo que ocurra después.

Los cursos que aún no empiezan o ya terminaron se etiquetan fuera de fechas; no se clasifican por inactividad. Las actividades completadas se reconocen incluso fuera de esas fechas.

## Permisos

Para el panel externo y roles de seguimiento por categoría, consulta [ANALISTA_ES.md](ANALISTA_ES.md).

`report/coursepulse:view`: docentes, docentes editores y gestores.
`report/coursepulse:export`: docentes editores y gestores.
`report/coursepulse:viewips`: gestores por defecto. Puedes asignarlo a otro rol según tu organización.

En grupos separados, un docente sin acceso a todos los grupos solo puede revisar sus grupos. El mismo alcance se aplica al detalle y a la exportación.

## Lectura del dashboard

Las tarjetas cubren el curso/grupo completo, aun cuando filtras un nombre o estado. La tabla refleja el filtro y la página. La duración y el promedio se calculan solo para los estudiantes de esa página. El CSV exporta esa página. El PDF exporta todos los estudiantes filtrados, hasta 5.000. El PDF incluye filtros, resumen, gráfica de estado y tabla; el PDF individual incluye también actividades por sección. Se genera con TCPDF incluido en Moodle; no necesita instalar librerías en el servidor. El botón Descargar Excel exporta todos los estudiantes que coinciden con los filtros, hasta 5.000, en dos hojas: Resumen y Estudiantes. Para selecciones mayores, filtra por grupo. Los porcentajes y duraciones son valores numéricos; puedes calcular promedios en Excel. Si se supera el límite de 100.000 eventos, los tiempos se dejan vacíos y se indica el motivo en Resumen.

Las fechas filtran eventos y duración, no el avance histórico. El avance mostrado es actual. Entra al nombre de un estudiante para ver sus actividades por sección y sus últimas IP, si tu rol tiene permiso.

Completar una actividad no implica aprobarla. Un tiempo de cero puede corresponder a un solo evento o a registros eliminados. El riesgo de abandono necesita revisión humana.

## Actualizar desde versiones anteriores

Sube el nuevo ZIP como actualización del plugin existente y completa Administración del sitio → Notificaciones. Después purga las cachés en Administración del sitio → Desarrollo → Purgar cachés para recargar estilos y traducciones. No desinstales el plugin para actualizar.

## Descargas por categoría

En el panel externo aparecen «Descargar Excel - categoría completa» y «Descargar PDF - reporte completo». Exportan todos los cursos autorizados de la categoría y sus subcategorías, independientemente de la página visible, con sus resúmenes, y excluyen del cálculo cursos que requieren seleccionar grupo. Los totales cuentan matrículas, no estudiantes únicos. Para el rol de analista, permitir el nuevo permiso `report/coursepulse:exportoverview` en su categoría y completar Notificaciones después de actualizar.

## Desinstalar

Administración del sitio → Plugins → Vista general de plugins → CoursePulse → Desinstalar. El plugin no borra matrículas, calificaciones, finalización ni registros originales.

## Moodle 5.3 LTS

Usar PHP 8.3 o 8.4, MySQL 8.4 o superior (PostgreSQL 17 o superior si se usa PostgreSQL), extensión sodium y `max_input_vars >= 5000`. El directorio del plugin es `public/report/coursepulse`; el directorio público que debe servir el servidor web es `public/`. La actualización de CoursePulse registra soporte hasta Moodle 5.3; las versiones y combinaciones efectivamente ejecutadas están en VALIDATION.md.

Pruebas automáticas no sustituyen la revisión visual con el tema activo ni las mediciones de carga del servidor.

## Ordenar y filtrar la tabla de estudiantes

Pulsa cualquier encabezado para ordenar todos los resultados filtrados; un segundo clic invierte el orden. No se limita a ordenar las filas de la página visible. Las flechas y el atributo accesible `aria-sort` indican el orden actual. Estudiante se ordena por apellidos y nombres; el estado usa prioridad de seguimiento (alta inactividad, sin acceso, seguimiento, gracia, activo y completado, en orden descendente).

Abre «Filtros y organización de la tabla» para definir avance mínimo/máximo, antigüedad del acceso, presencia de eventos en las fechas seleccionadas, tiempo estimado mínimo/máximo en minutos, orden, columnas visibles y 25/50/100 filas por página. El nombre del estudiante siempre se muestra. «Limpiar filtros» restaura los valores iniciales. El avance y el último acceso son actuales; eventos y tiempo usan las fechas seleccionadas.

Excel y PDF incluyen todos los estudiantes filtrados (hasta 5.000) con el mismo orden y columnas. CSV incluye la página actual. Las tarjetas y gráficas de estado/avance siguen resumiendo todo el curso/grupo; la tendencia diaria y el tiempo medio mostrados corresponden a los estudiantes de la página. El detalle individual no queda oculto por filtros adicionales de la tabla.

Ordenar o filtrar por tiempo, sesiones o eventos exige medir todo el grupo candidato. Si faltan registros o se supera el límite compartido de 100.000 eventos, se pide reducir las fechas o seleccionar grupo; no se presenta un orden parcial como si fuera completo. El formulario permanece disponible para ajustar la consulta. Las funciones mantienen los permisos de curso/grupo, exportación, datos individuales e IP.
