# Historias de Usuario para el Sistema SighoV2  
## Módulo de Enfermería

**Versión No:** 1  
**Fecha:** Diciembre 2026  
**Departamento de Tecnologías de Información y Comunicación**

---

## Índice

1. Introducción
2. Descripción del Sistema
3. ACTORES
4. HISTORIAS DE USUARIO
   - HISTORIA DE USUARIO # 1
   - HISTORIA DE USUARIO # 2
   - HISTORIA DE USUARIO # 3
   - HISTORIA DE USUARIO # 4
   - HISTORIA DE USUARIO # 5
   - HISTORIA DE USUARIO # 6
   - HISTORIA DE USUARIO # 7
   - HISTORIA DE USUARIO # 8
   - HISTORIA DE USUARIO # 9
   - HISTORIA DE USUARIO # 10

---

## 1. Introducción

El **Módulo de Enfermería** forma parte del Sistema Integral de Gestión Hospitalaria (**SIGHO V2**) del Seguro Social Universitario La Paz. Este módulo permite gestionar y controlar los procesos asistenciales de enfermería en Consulta Externa, abarcando la valoración física inicial de los pacientes citados (**Signos Vitales**) y el registro, seguimiento y reporte de las atenciones de administración de medicamentos inyectables y procedimientos complementarios (**Registro de Inyecciones**).

Ha sido diseñado y desarrollado de acuerdo con los flujos clínicos vigentes del servicio de enfermería, integrándose con otros módulos del sistema (Consulta Externa, Farmacia, Vigencia/Afiliación) y el microservicio **NestJS** para optimizar el acceso a datos de asegurados, recetas médicas y especialistas. Su objetivo principal es agilizar la atención en triaje, garantizar la trazabilidad de las aplicaciones parenterales y procedimientos realizados, evitar duplicidad de recetas y facilitar la generación de reportes estadísticos institucionales.

El presente documento describe las Historias de Usuario del Módulo de Enfermería, definiendo de manera detallada las interacciones entre los usuarios (actores) y el sistema. Este documento servirá como referencia para las fases de análisis, diseño, desarrollo y pruebas, y está dirigido al equipo de analistas, desarrolladores y personal de control de calidad.

---

## 2. Descripción del Sistema

Las siguientes historias de usuario reflejan las necesidades y expectativas de los distintos tipos de usuarios involucrados en los procesos asistenciales y de control del servicio de Enfermería.

Cada historia describe de forma clara y específica los objetivos que los usuarios esperan alcanzar al interactuar con el sistema, así como los criterios necesarios para validar su correcto funcionamiento.

El **Módulo de Enfermería** permite administrar integralmente la toma de signos vitales de pacientes agendados y el registro de inyectables y procedimientos de enfermería dentro del Seguro Social Universitario La Paz. Entre sus principales funcionalidades se encuentran la consulta de pacientes citados, el registro de constantes biológicas y medidas antropométricas, el registro de inyecciones a partir de **Recetas del Sistema** o **Recetas Manuales Físicas**, el registro de procedimientos complementarios, la visualización de detalle, edición, anulación/habilitación de atenciones y la exportación de reportes en formato Excel (`.xlsx`) segmentados por fecha, estado y tipo de seguro (*Todos*, *Titulares y Beneficiarios*, *Seguro Estudiantil SSUE* e *Interiores - Convenios*).

---

## 3. ACTORES

Durante el análisis del Módulo de Enfermería, se identificaron los siguientes actores principales:

- **Encargada de Enfermería (Supervisora / Jefa de Sala):** Es la responsable técnica y organizativa del servicio de enfermería. Tiene la capacidad de supervisar los registros de signos vitales e inyectables, auditar atenciones, autorizar o ejecutar la anulación y reactivación de registros, y generar reportes consolidados en Excel para control estadístico y administrativo del servicio.
- **Enfermera de Turno / Operativa:** Es la profesional encargada de brindar la atención directa al asegurado en triaje y sala de inyectables. Entre sus funciones se encuentran la verificación de datos del paciente, la toma y registro de signos vitales, la administración y registro de medicamentos inyectables (por receta electrónica del sistema o receta manual física), el registro de procedimientos de enfermería y la edición de registros activos cuando corresponda.
- **Auxiliar de Enfermería:** Es el personal de apoyo asistencial designado para colaborar en la recepción de pacientes, consulta de listados de agenda, registro de constantes vitales y apoyo operativo en el seguimiento de atenciones conforme a los permisos asignados en su rol.

---

## 4. HISTORIAS DE USUARIO

---

### HISTORIA DE USUARIO # 1

| Campo | Detalle |
| :--- | :--- |
| **NOMBRE** | CONTROL DE ACCESO Y MENÚ DEL MÓDULO DE ENFERMERÍA |
| **USUARIO** | Encargada de Enfermería / Enfermera de Turno |
| **DESCRIPCIÓN** | **Como** usuaria del área de enfermería<br>**quiero** visualizar únicamente las opciones y botones autorizados para mi rol<br>**para** operar el sistema de forma segura conforme a mis funciones asignadas. |
| **ESTIMACIÓN** | 2 días |
| **PRIORIDAD** | ALTA |
| **CRITERIO DE VALIDACIÓN** | - El sistema debe mostrar el menú **Enfermería** y los submódulos **Signos vitales** y **Registrar Inyección** únicamente a usuarios con los permisos correspondientes.<br>- Los botones de **Registrar**, **Reporte Excel**, **Ver**, **Editar**, **Anular** y **Habilitar** deben mostrarse solo si el usuario posee el permiso respectivo.<br>- El acceso directo por URL sin autenticación debe redirigir al inicio de sesión. |

---

### HISTORIA DE USUARIO # 2

| Campo | Detalle |
| :--- | :--- |
| **NOMBRE** | LISTADO Y BÚSQUEDA DE PACIENTES CITADOS (SIGNOS VITALES) |
| **USUARIO** | Enfermera de Turno / Auxiliar de Enfermería |
| **DESCRIPCIÓN** | **Como** enfermera de turno<br>**quiero** visualizar y buscar a los pacientes citados en Consulta Externa<br>**para** identificar rápidamente a quién debo realizar la toma de signos vitales. |
| **ESTIMACIÓN** | 3 días |
| **PRIORIDAD** | ALTA |
| **CRITERIO DE VALIDACIÓN** | - El sistema debe listar los pacientes citados mostrando nombre, matrícula, hora, C.I., especialista, especialidad y estado.<br>- El sistema debe permitir buscar rápidamente por nombre, matrícula o C.I.<br>- El sistema debe diferenciar claramente el estado *Pendiente* y *Registrado*. |

---

### HISTORIA DE USUARIO # 3

| Campo | Detalle |
| :--- | :--- |
| **NOMBRE** | REGISTRO DE SIGNOS VITALES DEL PACIENTE |
| **USUARIO** | Enfermera de Turno |
| **DESCRIPCIÓN** | **Como** enfermera de turno<br>**quiero** registrar los signos vitales y medidas antropométricas del paciente citado<br>**para** dejar disponibles las constantes biológicas para la consulta médica. |
| **ESTIMACIÓN** | 4 días |
| **PRIORIDAD** | ALTA |
| **CRITERIO DE VALIDACIÓN** | - El sistema debe abrir un formulario con los datos del paciente y la cita médica.<br>- El sistema debe validar los campos obligatorios (presión arterial, frecuencia respiratoria, temperatura, frecuencia cardiaca, saturación de oxígeno, peso y talla).<br>- El sistema debe solicitar confirmación antes de guardar y mostrar un mensaje de éxito al finalizar.<br>- Los datos guardados deben integrarse inmediatamente al expediente clínico de la consulta. |

---

### HISTORIA DE USUARIO # 4

| Campo | Detalle |
| :--- | :--- |
| **NOMBRE** | LISTADO Y BÚSQUEDA DE ATENCIONES DE INYECTABLES |
| **USUARIO** | Enfermera de Turno / Encargada de Enfermería |
| **DESCRIPCIÓN** | **Como** enfermera de turno<br>**quiero** visualizar y buscar las atenciones de inyectables registradas<br>**para** consultar rápidamente el historial de aplicaciones realizadas a los pacientes. |
| **ESTIMACIÓN** | 3 días |
| **PRIORIDAD** | ALTA |
| **CRITERIO DE VALIDACIÓN** | - La tabla debe mostrar `#`, `NOMBRE PACIENTE`, `C.I.`, `MATRÍCULA`, `# RECETA`, `ESTADO` y `OPCIONES`.<br>- El sistema debe indicar visualmente si la receta es del **Sistema** o **Manual** y si el registro está **Activo** o **Anulado**.<br>- El buscador debe filtrar por nombre del paciente, C.I., matrícula o número de receta. |

---

### HISTORIA DE USUARIO # 5

| Campo | Detalle |
| :--- | :--- |
| **NOMBRE** | REGISTRO DE INYECTABLES CON RECETA DEL SISTEMA |
| **USUARIO** | Enfermera de Turno |
| **DESCRIPCIÓN** | **Como** enfermera de turno<br>**quiero** buscar una receta electrónica de consulta externa por su número y registrar los inyectables aplicados<br>**para** agilizar el registro clínico evitando errores de transcripción y duplicados. |
| **ESTIMACIÓN** | 5 días |
| **PRIORIDAD** | ALTA |
| **CRITERIO DE VALIDACIÓN** | - Al ingresar el número de receta del sistema, debe cargar automáticamente el paciente y los medicamentos inyectables prescritos.<br>- El sistema debe impedir el registro si la receta está **anulada** o **ya fue registrada anteriormente**.<br>- Debe exigir la selección de la **vía parenteral** antes de agregar el medicamento a la lista inferior.<br>- Debe guardar de forma transaccional y mostrar confirmación exitosa. |

---

### HISTORIA DE USUARIO # 6

| Campo | Detalle |
| :--- | :--- |
| **NOMBRE** | REGISTRO DE INYECTABLES CON RECETA MANUAL FÍSICA |
| **USUARIO** | Enfermera de Turno |
| **DESCRIPCIÓN** | **Como** enfermera de turno<br>**quiero** registrar atenciones respaldadas por una receta física en papel<br>**para** atender a pacientes cuyas prescripciones no provienen del flujo digital del sistema. |
| **ESTIMACIÓN** | 5 días |
| **PRIORIDAD** | ALTA |
| **CRITERIO DE VALIDACIÓN** | - El sistema debe permitir cambiar al modo **MANUAL FÍSICA**.<br>- Debe permitir seleccionar al **paciente** y al **médico solicitante** mediante ventanas emergentes de búsqueda.<br>- Debe validar que el número de receta manual sea entero positivo sin ceros iniciales, la fecha de emisión, el medicamento inyectable y la vía parenteral.<br>- Debe impedir registrar un número de receta manual que ya exista en un registro activo. |

---

### HISTORIA DE USUARIO # 7

| Campo | Detalle |
| :--- | :--- |
| **NOMBRE** | REGISTRO DE PROCEDIMIENTOS COMPLEMENTARIOS DE ENFERMERÍA |
| **USUARIO** | Enfermera de Turno |
| **DESCRIPCIÓN** | **Como** enfermera de turno<br>**quiero** registrar los procedimientos de enfermería adicionales realizados al paciente<br>**para** mantener un registro integral de todas las actividades asistenciales ejecutadas en la atención. |
| **ESTIMACIÓN** | 3 días |
| **PRIORIDAD** | MEDIA |
| **CRITERIO DE VALIDACIÓN** | - El formulario debe permitir marcar procedimientos complementarios (curación plana, curación infectada, oxigenoterapia, retiro de puntos, prueba de sensibilidad, sangría, signos vitales, Tx V.O., orientación en salud, vendajes, nebulización y otros).<br>- Debe permitir ingresar detalle en el campo *Otros* y observaciones generales.<br>- Los procedimientos deben guardarse vinculados al registro de atención principal. |

---

### HISTORIA DE USUARIO # 8

| Campo | Detalle |
| :--- | :--- |
| **NOMBRE** | VISUALIZACIÓN DE DETALLE DE ATENCIÓN DE INYECTABLES |
| **USUARIO** | Enfermera de Turno / Encargada de Enfermería |
| **DESCRIPCIÓN** | **Como** usuaria de enfermería<br>**quiero** consultar el detalle completo de una atención de inyectables en una ventana emergente<br>**para** verificar los datos del paciente, receta, medicamentos aplicados, vía parenteral y procedimientos realizados. |
| **ESTIMACIÓN** | 2 días |
| **PRIORIDAD** | MEDIA |
| **CRITERIO DE VALIDACIÓN** | - Al presionar el botón **Ver Atención**, se debe abrir un modal con los datos completos del paciente, médico, número/tipo de receta, medicamentos, vía parenteral y procedimientos.<br>- La consulta debe obtener los datos actualizados del paciente y especialista sin alterar el registro. |

---

### HISTORIA DE USUARIO # 9

| Campo | Detalle |
| :--- | :--- |
| **NOMBRE** | EDICIÓN, ANULACIÓN Y HABILITACIÓN DE ATENCIONES |
| **USUARIO** | Encargada de Enfermería / Enfermera de Turno |
| **DESCRIPCIÓN** | **Como** encargada o enfermera autorizada<br>**quiero** editar atenciones activas, anular registros erróneos o rehabilitar registros anulados<br>**para** mantener la exactitud y confiabilidad de la información clínica registrada. |
| **ESTIMACIÓN** | 4 días |
| **PRIORIDAD** | ALTA |
| **CRITERIO DE VALIDACIÓN** | - El botón **Editar** debe habilitarse únicamente en registros con estado **Activo**, precargando medicamentos, vías y procedimientos actuales.<br>- El botón **Anular** debe cambiar el estado del registro a *Anulado* y refrescar la tabla.<br>- El botón **Habilitar** debe aparecer solo en registros anulados para reactivarlos.<br>- Toda modificación debe registrar al usuario editor (`id_user_updated`). |

---

### HISTORIA DE USUARIO # 10

| Campo | Detalle |
| :--- | :--- |
| **NOMBRE** | GENERACIÓN DE REPORTE EXCEL POR FECHAS, ESTADO Y TIPO DE SEGURO |
| **USUARIO** | Encargada de Enfermería |
| **DESCRIPCIÓN** | **Como** encargada de enfermería<br>**quiero** generar y descargar reportes en formato Excel filtrados por fechas, estado y tipo de seguro<br>**para** elaborar informes estadísticos y administrativos del servicio de Consulta Externa. |
| **ESTIMACIÓN** | 5 días |
| **PRIORIDAD** | ALTA |
| **CRITERIO DE VALIDACIÓN** | - El modal debe exigir **Fecha Desde** y **Fecha Hasta** válidas, y permitir seleccionar **Estado** (*Todos*, *Solo Activos*, *Solo Anulados*) y **Tipo de Seguro** (*Todos*, *Titulares y Beneficiarios*, *Seguro Estudiantil SSUE*, *Interiores - Convenios*).<br>- En la opción *Todos*, el Excel debe incluir las columnas `SSUE`, `INTERIOR` y `CONVENIO`.<br>- En *Titulares y Beneficiarios* y *SSUE*, debe omitir dichas columnas finales y adaptar el título del reporte.<br>- En *Interiores - Convenios*, debe mostrar el **departamento** correspondiente para asegurados del interior o **CONVENIO** para titulares de convenio.<br>- Si no existen registros para los filtros seleccionados, debe mostrar una alerta informativa. |
