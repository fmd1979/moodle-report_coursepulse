<?php
// This file is part of Moodle - https://moodle.org/
// Moodle is free software: you can redistribute it and/or modify it under the
// terms of the GNU General Public License as published by the Free Software
// Foundation, either version 3 of the License, or (at your option) any later version.
// Moodle is distributed in the hope that it will be useful, but WITHOUT ANY WARRANTY;
// without even the implied warranty of MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.
/**
 * CoursePulse course engagement dashboard.
 *
 * @package report_coursepulse
 * @copyright 2026 Franklin David Moya Davila / SiteEcuador
 * @license https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
defined('MOODLE_INTERNAL') || die();
$string['pluginname'] = 'CoursePulse — Dashboard del curso';
$string['coursepulse:view'] = 'Ver el dashboard de participación del curso';
$string['coursepulse:viewips'] = 'Ver las IP de conexión de estudiantes';
$string['coursepulse:export'] = 'Exportar datos de participación';
$string['privacy:metadata'] = 'CoursePulse consulta matrícula, finalización, último acceso y registros estándar de Moodle. No almacena datos personales adicionales ni envía datos a servicios externos.';
$string['sessiongap'] = 'Umbral de inactividad (minutos)';
$string['sessiongap_desc'] = 'Un intervalo mayor inicia otra sesión estimada. Una sesión con un único evento tiene duración medible de cero.';
$string['warningdays'] = 'Días sin acceso al curso: seguimiento';
$string['criticaldays'] = 'Días sin acceso al curso: riesgo alto';
$string['gracedays'] = 'Período de gracia desde matrícula o inicio del curso (días)';
$string['from'] = 'Eventos desde';
$string['to'] = 'Eventos hasta';
$string['risk'] = 'Estado de seguimiento';
$string['search'] = 'Buscar por nombre del estudiante';
$string['invaliddates'] = 'Selecciona un período pasado o actual de hasta 90 días, con fin igual o posterior al inicio.';
$string['notstudent'] = 'El estudiante no pertenece a las matrículas activas del curso y grupo autorizados.';
$string['risk_active'] = 'Acceso reciente al curso';
$string['risk_warning'] = 'Requiere seguimiento';
$string['risk_critical'] = 'Riesgo alto por inactividad';
$string['risk_never'] = 'Sin acceso registrado al curso';
$string['risk_grace'] = 'En período de gracia / curso fuera de fechas';
$string['risk_completed'] = 'Todas las actividades con seguimiento completadas';
$string['methodology'] = 'El tiempo es una estimación entre eventos consecutivos del curso; no demuestra tiempo efectivo de estudio. La inactividad señala necesidad de seguimiento, no deserción confirmada. El avance considera actividades visibles con finalización; completar con reprobación cuenta como completado, no como aprobado. El avance y la inactividad corresponden al estado actual; las fechas filtran únicamente eventos, tiempo e IP.';
$string['nocompletion'] = 'No existen actividades visibles con seguimiento de finalización. El avance no está disponible; activa la finalización del curso y las actividades.';
$string['nologs'] = 'El lector de registros estándar no está habilitado. No están disponibles el tiempo ni el historial de conexiones.';
$string['truncated'] = 'Se alcanzó el límite de 100.000 eventos. Las estimaciones de tiempo se ocultan para evitar resultados incompletos. Reduce el período o abre un estudiante.';
$string['summary_total'] = 'Matrículas activas';
$string['summary_active'] = 'Acceso reciente';
$string['summary_warning'] = 'Requieren seguimiento';
$string['summary_critical'] = 'Riesgo alto por inactividad';
$string['summary_never'] = 'Sin acceso registrado';
$string['summary_completed'] = 'Actividades con seguimiento completadas';
$string['meanprogress'] = 'Avance promedio de finalización (todo el grupo autorizado): {$a}%';
$string['students'] = 'Estudiantes';
$string['student'] = 'Estudiante';
$string['progress'] = 'Avance de finalización';
$string['lastaccess'] = 'Último acceso al curso';
$string['estimatedtime'] = 'Tiempo estimado (hh:mm:ss)';
$string['sessions'] = 'Sesiones estimadas';
$string['averagesession'] = 'Sesión promedio (hh:mm:ss)';
$string['events'] = 'Eventos del curso';
$string['section'] = 'Sección';
$string['activity'] = 'Actividad';
$string['completion'] = 'Estado de finalización';
$string['complete'] = 'Completada';
$string['passed'] = 'Completada, aprobada';
$string['failed'] = 'Completada, reprobada';
$string['pending'] = 'Pendiente';
$string['connections'] = 'Últimos 100 eventos del curso con IP de conexión';
$string['ip'] = 'Dirección IP';
$string['origin'] = 'Origen';
$string['back'] = 'Volver al dashboard';
$string['ipnotice'] = 'Son IP de eventos, que no necesariamente corresponden a inicios de sesión. Redes compartidas, proxies y VPN pueden compartir o cambiar una IP. La IP no identifica por sí sola a una persona.';
$string['notavailable'] = 'No disponible';
$string['pagemean'] = 'Tiempo estimado promedio de los estudiantes de esta página (incluye quienes no tienen eventos): {$a}';
$string['pagescope'] = 'Las tarjetas y el gráfico de avance abarcan todo el curso/grupo autorizado. Las estadísticas en pantalla y el CSV abarcan la página mostrada. Excel exporta todos los estudiantes filtrados (máximo 5.000). La ausencia de eventos también puede deberse a registros eliminados; duración cero no demuestra ausencia de estudio.';
$string['exportpage'] = 'Exportar esta página a CSV';
$string['eventtrend'] = 'Evolución diaria de eventos (estudiantes de esta página)';
$string['exportexcel'] = 'Descargar Excel (.xlsx) — todos los filtrados';
$string['excelsummary'] = 'Resumen';
$string['excelscope'] = 'Alcance del resumen';
$string['excelscope_desc'] = 'Las cifras de resumen corresponden a todo el curso/grupo autorizado. La hoja de estudiantes incluye todos los que coinciden con los filtros, hasta 5.000. Las fechas filtran eventos y tiempo; el avance es actual.';
$string['exportedstudents'] = 'Estudiantes exportados';
$string['measurement'] = 'Medición de tiempo';
$string['excellimit'] = 'La exportación Excel admite hasta 5.000 estudiantes. Selecciona un grupo o aplica filtros para reducir la selección.';
$string['statuschart'] = 'Estado de seguimiento del curso/grupo';
$string['progresschart'] = 'Distribución del avance del curso/grupo';
$string['short_active'] = 'Acceso reciente';
$string['short_warning'] = 'Seguimiento';
$string['short_critical'] = 'Riesgo alto';
$string['short_never'] = 'Sin acceso';
$string['short_grace'] = 'En gracia / fuera de fechas';
$string['short_completed'] = 'Completados';

$string['coursepulse:viewoverview'] = 'Ver panel por categoría fuera de los cursos';
$string['coursepulse:viewstudents'] = 'Ver datos y detalle individual de estudiantes';
$string['overview'] = 'CoursePulse: panel por categoría';
$string['overviewscope'] = 'Incluye los cursos autorizados de esta categoría y sus subcategorías. Las tarjetas y la gráfica resumen solo la página actual (hasta 25 cursos). Se cuentan matrículas: un estudiante en dos cursos cuenta dos veces. Los cursos que requieren seleccionar un grupo quedan fuera de estos totales. Los tiempos estimados y detalles individuales se consultan en el reporte de cada curso autorizado.';
$string['choosegroup'] = 'Abrir reporte y seleccionar un grupo autorizado';
$string['followup'] = 'Matrículas que requieren seguimiento por curso';
$string['noauthorisedcourses'] = 'No hay cursos autorizados en esta categoría.';

$string['coursepulse:exportoverview'] = 'Exportar resúmenes de categoría a Excel y PDF';
$string['exportoverviewexcel'] = 'Descargar Excel - categoría completa';
$string['exportoverviewpdf'] = 'Descargar PDF - reporte completo';
$string['exportpdf'] = 'Descargar PDF - reporte completo';
$string['exportstudentpdf'] = 'Descargar PDF del estudiante';
$string['generatedat'] = 'Generado el';
$string['exportcourses'] = 'Cursos';
$string['courseid'] = 'ID del curso';
$string['coursename'] = 'Nombre del curso';
$string['exportgroup'] = 'Grupo';
$string['exportvalue'] = 'Valor';
$string['pdfscope'] = 'Las tarjetas y la gráfica de estado resumen todo el curso/grupo autorizado. Las filas de estudiantes y los tiempos incluyen todos los estudiantes autorizados que coinciden con los filtros (hasta 5.000). El avance es actual; las fechas filtran eventos y tiempos. No se exportan IP.';
$string['pdfstudentscope'] = 'Las tarjetas y la gráfica de estado resumen todo el curso/grupo autorizado. Las métricas individuales y el detalle de actividades corresponden solo al estudiante autorizado seleccionado. El avance es actual; las fechas filtran eventos y tiempos. No se exportan IP.';

$string['categoryexportscope'] = 'Incluye todos los cursos autorizados de esta categoría y sus subcategorías, sin límite de paginación. Los totales se calculan sobre todos los cursos incluidos y cuentan matrículas, no estudiantes únicos. Los cursos que requieren seleccionar un grupo se muestran sin métricas y no se suman en los totales.';
$string['exportcoursecount'] = 'Cursos incluidos';
$string['exportlimit'] = 'La selección supera 5.000 estudiantes. Filtra por grupo, nombre o estado para exportar el reporte completo de una selección menor; no se ha generado un reporte parcial.';

$string['tableoptions'] = 'Filtros y organización de la tabla';
$string['progressmin'] = 'Avance mínimo (%)';
$string['progressmax'] = 'Avance máximo (%)';
$string['mintime'] = 'Tiempo estimado mínimo (minutos)';
$string['maxtime'] = 'Tiempo estimado máximo (minutos)';
$string['filteraccess'] = 'Último acceso al curso';
$string['access_any'] = 'Cualquier acceso';
$string['access_never'] = 'Nunca ingresó al curso';
$string['access_recent7'] = 'Ingresó en los últimos 7 días';
$string['access_older7'] = 'Último ingreso hace más de 7 días';
$string['access_older14'] = 'Último ingreso hace más de 14 días';
$string['access_older30'] = 'Último ingreso hace más de 30 días';
$string['filteractivity'] = 'Eventos en las fechas seleccionadas';
$string['activity_any'] = 'Con o sin eventos';
$string['activity_events'] = 'Con eventos registrados';
$string['activity_none'] = 'Sin eventos registrados';
$string['orderby'] = 'Ordenar por';
$string['sortstudent'] = 'Estudiante: apellidos y nombres';
$string['sortdirection'] = 'Dirección del orden';
$string['ascending'] = 'Ascendente';
$string['descending'] = 'Descendente';
$string['rowsperpage'] = 'Filas por página';
$string['visiblecolumns'] = 'Columnas visibles';
$string['columnhelp'] = 'El nombre del estudiante siempre se muestra. Puedes seleccionar varias columnas con Ctrl o Cmd.';
$string['sortcolumn'] = 'Ordenar por {$a}';
$string['resetfilters'] = 'Limpiar filtros';
$string['tablehelp'] = 'Haz clic en un encabezado para ordenar todo el resultado y vuelve a pulsarlo para invertir el orden. El estado se ordena por prioridad de seguimiento. Excel y PDF incluyen todos los resultados filtrados y las columnas seleccionadas; CSV incluye la página actual.';
$string['matchingstudents'] = 'Estudiantes que coinciden con los filtros: {$a}';
$string['tableview'] = 'Filtros y orden de la tabla';
$string['individualselection'] = 'Detalle del estudiante seleccionado; los filtros adicionales de la tabla no restringen este detalle.';
$string['invalidnumberrange'] = 'Introduce un número entre 0 y {$a}, o deja el campo vacío.';
$string['invalidrangeorder'] = 'El máximo debe ser mayor o igual al mínimo.';
$string['invalidfilters'] = 'Los filtros numéricos no son válidos. Revisa los rangos de avance y tiempo.';
$string['measurementselectionunavailable'] = 'No se puede ordenar o filtrar por tiempo/eventos con mediciones incompletas. Reduce el intervalo de fechas o selecciona un grupo y verifica que el almacén de registro estándar esté habilitado. No se ha aplicado un orden parcial.';
