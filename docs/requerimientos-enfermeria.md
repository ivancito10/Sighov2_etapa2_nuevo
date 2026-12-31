# Requerimientos Funcionales del Sistema SighoV2  
## Módulo de Enfermería

**Versión No:** 1  
**Fecha:** Diciembre 2026  
**Departamento de Tecnologías de la Información y Comunicación**

---

## Índice

1. Introducción
   - 1.1 Propósito
   - 1.2 Alcance
   - 1.3 Definiciones y Acrónimos
2. Descripción General del Sistema
3. Requerimientos Funcionales
4. Requerimientos No Funcionales
   - 4.1 Seguridad
   - 4.2 Rendimiento y Escalabilidad
   - 4.3 Usabilidad
5. Restricciones
6. Prioridad de Requerimientos

---

## 1. Introducción

### 1.1 Propósito

El presente documento tiene como propósito definir de manera formal los requerimientos del **Módulo de Enfermería** del Sistema Integral de Gestión Hospitalaria (**SIGHO V2**) del Seguro Social Universitario La Paz.

Este documento servirá como referencia para el equipo de desarrollo, control de calidad, mantenimiento y futuros procesos de mejora del sistema. Asimismo, permitirá establecer una base clara para la validación y verificación del cumplimiento de los requerimientos definidos.

### 1.2 Alcance

El **Módulo de Enfermería** permite gestionar la valoración física inicial de pacientes citados (Signos Vitales) y el registro, control, seguimiento y reporte de las atenciones de administración de inyectables y procedimientos complementarios de enfermería.

El sistema contempla:

- Consulta de agenda diaria de pacientes citados para la toma de signos vitales en triaje.
- Registro y actualización de constantes biológicas y medidas antropométricas (presión arterial, frecuencia respiratoria, temperatura, frecuencia cardiaca, saturación de oxígeno, peso y talla).
- Listado, búsqueda y control de estado (*Activo* / *Anulado*) de atenciones de inyectables.
- Registro de atenciones de inyectables mediante **Receta del Sistema** (consulta externa) validando recetas anuladas o duplicadas.
- Registro de atenciones de inyectables mediante **Receta Manual Física**, con selección de paciente, médico solicitante, número de receta, fecha de emisión, medicamento inyectable y vía parenteral.
- Registro de procedimientos complementarios de enfermería realizados durante la atención.
- Visualización de detalle, edición de registros activos y anulación/habilitación de atenciones con trazabilidad de usuario.
- Generación de reportes en formato Excel (`.xlsx`) filtrados por rango de fechas, estado y tipo de seguro (*Todos*, *Titulares y Beneficiarios*, *Seguro Estudiantil SSUE*, *Interiores - Convenios*), incluyendo el departamento para asegurados del interior.

El documento contempla además la integración con otros módulos y servicios de **SIGHO V2** (Consulta Externa, Farmacia, Vigencia/Afiliación y microservicio **NestJS**) para la obtención de datos de pacientes, recetas y especialistas.

### 1.3 Definiciones y Acrónimos

| Término | Definición |
| :--- | :--- |
| **Asegurado** | Persona registrada en el sistema institucional (Titular, Beneficiario, Rentista, Estudiante SSUE, Interior o Titular Convenio) que acude a atención médica o de enfermería. |
| **Signos Vitales** | Conjunto de constantes biológicas y medidas antropométricas (presión arterial, frecuencia respiratoria, temperatura, frecuencia cardiaca, saturación de oxígeno, peso y talla) registradas previo a la consulta médica. |
| **Registro de Inyección** | Atención clínica de enfermería en la que se documenta la administración de uno o más medicamentos inyectables y procedimientos complementarios aplicados a un paciente. |
| **Receta del Sistema** | Prescripción médica electrónica generada en Consulta Externa dentro de SIGHO V2, consultable por número de receta. |
| **Receta Manual Física** | Prescripción médica emitida en formato físico/papel fuera del flujo digital, registrada manualmente en el módulo de enfermería. |
| **Vía Parenteral** | Ruta de administración del medicamento inyectable (Intramuscular, Intravenosa, Subcutánea, Venoclisis, entre otras). |
| **Procedimiento de Enfermería** | Actividad asistencial complementaria realizada durante la atención (curación plana/infectada, oxigenoterapia, retiro de puntos, prueba de sensibilidad, sangría, signos vitales, Tx V.O., orientación en salud, vendajes, nebulización u otros). |
| **SSUE** | Seguro Social Universitario Estudiantil. |
| **Interior / Convenio** | Asegurados provenientes de otros departamentos del país (con registro de su departamento de origen) o titulares atendidos bajo modalidad de convenio de emergencia. |
| **RF / RNF** | Requerimiento Funcional / Requerimiento No Funcional. |

---

## 2. Descripción General del Sistema

El **Módulo de Enfermería** forma parte del Sistema Integral de Gestión Hospitalaria **SIGHO V2**. Su función principal es agilizar, estandarizar y auditar la atención clínica del personal de enfermería en Consulta Externa, abarcando tanto la toma de **Signos Vitales** como el **Registro de Inyecciones**.

El sistema permite visualizar la lista de pacientes agendados para triaje y registrar sus constantes vitales en tiempo real para el médico especialista. Asimismo, permite administrar el ciclo completo de atención de inyectables: búsqueda de recetas electrónicas o ingreso de recetas manuales, asignación de vía parenteral, registro de procedimientos complementarios, edición, anulación/habilitación y exportación de actividades a Excel según tipo de seguro.

Todas las operaciones del módulo se encuentran restringidas mediante control de roles y permisos (RBAC) conforme al perfil autorizado del personal de enfermería.

---

## 3. Requerimientos Funcionales

Los requerimientos funcionales describen las capacidades que el sistema debe cumplir.

| Código | Requerimiento | Prioridad |
| :--- | :--- | :--- |
| **RF-01** | El sistema debe mostrar el menú del Módulo de Enfermería y sus submódulos (*Signos Vitales* y *Registrar Inyección*) únicamente a usuarios con los permisos asignados. | Alta |
| **RF-02** | El sistema debe listar los pacientes citados en Consulta Externa para el registro de signos vitales con sus datos de identificación, especialista, especialidad, hora y estado. | Alta |
| **RF-03** | El sistema debe permitir buscar pacientes en el listado de signos vitales por nombre, matrícula o cédula de identidad (C.I.). | Alta |
| **RF-04** | El sistema debe validar los campos obligatorios de signos vitales (presión arterial, frecuencia respiratoria, temperatura, frecuencia cardiaca, saturación de oxígeno, peso y talla) antes de guardar. | Alta |
| **RF-05** | El sistema debe guardar los signos vitales confirmando la operación y poniéndolos a disposición inmediata del médico tratante. | Alta |
| **RF-06** | El sistema debe mostrar el listado paginado de atenciones de inyectables con número correlativo, nombre completo del paciente, C.I., matrícula, número/tipo de receta, estado y opciones. | Alta |
| **RF-07** | El sistema debe permitir buscar registros de inyectables por nombre del paciente, C.I., matrícula o número de receta (tanto del sistema como manual). | Alta |
| **RF-08** | El sistema debe permitir seleccionar la modalidad de registro entre **Receta del Sistema** y **Receta Manual Física**. | Alta |
| **RF-09** | El sistema debe buscar recetas electrónicas del sistema por su número y cargar automáticamente los datos del paciente y sus medicamentos inyectables. | Alta |
| **RF-10** | El sistema debe impedir el registro de recetas del sistema que se encuentren **anuladas** o que **ya hayan sido registradas** anteriormente en un registro activo. | Alta |
| **RF-11** | El sistema debe permitir seleccionar la vía parenteral de cada medicamento antes de agregarlo a la lista de inyecciones de la atención. | Alta |
| **RF-12** | El sistema debe permitir agregar múltiples recetas activas del mismo paciente dentro de una atención cuando corresponda, generando registros vinculados por receta. | Media |
| **RF-13** | El sistema debe permitir registrar atenciones con **Receta Manual Física** seleccionando paciente y médico solicitante mediante buscadores modales. | Alta |
| **RF-14** | El sistema debe validar el formato del número de receta manual (entero positivo sin ceros iniciales), la fecha de emisión, el médico solicitante, el medicamento y la vía parenteral. | Alta |
| **RF-15** | El sistema debe evitar la duplicación de números de receta manual en registros activos. | Alta |
| **RF-16** | El sistema debe permitir registrar procedimientos complementarios de enfermería (*curación plana*, *curación infectada*, *oxigenoterapia*, *retiro de puntos*, *prueba de sensibilidad*, *sangría*, *signos vitales*, *Tx V.O.*, *orientación en salud*, *vendajes*, *nebulización*, *otros*) y observaciones. | Media |
| **RF-17** | El sistema debe ejecutar el guardado y actualización de la atención de inyectables de forma atómica (transaccional) para evitar registros parciales. | Alta |
| **RF-18** | El sistema debe mostrar una confirmación clara al registrar o actualizar exitosamente una atención de inyectables. | Media |
| **RF-19** | El sistema debe permitir visualizar en una ventana modal el detalle completo de una atención (paciente, especialista, receta, medicamentos, vía parenteral y procedimientos). | Media |
| **RF-20** | El sistema debe permitir editar atenciones de inyectables únicamente cuando se encuentren en estado **Activo**. | Alta |
| **RF-21** | El sistema debe permitir anular atenciones activas y habilitar atenciones anuladas, actualizando su estado y registrando el usuario responsable. | Alta |
| **RF-22** | El sistema debe permitir generar y descargar reportes en Excel (`.xlsx`) filtrando por rango de fechas obligatorio (*Fecha Desde* y *Fecha Hasta*) y por estado (*Todos*, *Solo Activos*, *Solo Anulados*). | Alta |
| **RF-23** | El sistema debe permitir filtrar el reporte Excel por tipo de seguro: *Todos*, *Titulares y Beneficiarios*, *Seguro Estudiantil (SSUE)* e *Interiores - Convenios*. | Alta |
| **RF-24** | El sistema debe adaptar dinámicamente el título y las columnas del reporte Excel según el tipo de seguro seleccionado: mostrar `SSUE`, `INTERIOR` y `CONVENIO` en la opción *Todos*; omitirlas en *Titulares y Beneficiarios* y *SSUE*; y mostrar el **departamento** (para interiores) o la etiqueta **CONVENIO** en la opción *Interiores - Convenios*. | Alta |
| **RF-25** | El sistema debe consultar datos de pacientes, rentistas y especialistas desde el servicio externo **NestJS** y resolver el departamento de origen de asegurados del interior cuando no provenga del servicio principal. | Alta |

---

## 4. Requerimientos No Funcionales

Los requerimientos no funcionales definen las características de calidad del sistema.

### 4.1 Seguridad

| Código | Requerimiento |
| :--- | :--- |
| **RNF-01** | Los datos clínicos de pacientes, signos vitales, recetas, inyectables y procedimientos deben almacenarse y transmitirse de forma segura conforme a las políticas institucionales. |
| **RNF-02** | Solo los roles autorizados podrán acceder al módulo de Enfermería y ejecutar acciones de visualización, registro, edición, anulación/habilitación y descarga de reportes Excel. |
| **RNF-03** | La comunicación con el microservicio complementario NestJS debe realizarse mediante autenticación JWT (`Bearer Token`) con renovación controlada ante expiración. |
| **RNF-04** | El sistema debe mantener trazabilidad del usuario creador (`id_user_created`), usuario editor (`id_user_updated`), fecha/hora y registro de errores técnicos en logs del servidor (`storage/logs/laravel.log`). |

### 4.2 Rendimiento y Escalabilidad

| Código | Requerimiento |
| :--- | :--- |
| **RNF-05** | El listado paginado debe soportar el crecimiento histórico de atenciones de signos vitales e inyectables sin degradación significativa. |
| **RNF-06** | Las consultas de pacientes y especialistas hacia el servicio externo deben utilizar caché temporal y tiempos de espera acotados para no bloquear la interfaz. |
| **RNF-07** | La verificación de condición de rentistas para reportes Excel debe ejecutarse en lote para minimizar llamadas de red. |
| **RNF-08** | Las búsquedas por paciente, matrícula, C.I. o número de receta deben responder en tiempos adecuados para la atención diaria en ventanilla y consultorio. |
| **RNF-09** | Las transacciones de guardado deben mantener la integridad referencial entre cabecera, medicamentos, receta manual y procedimientos en PostgreSQL. |
| **RNF-10** | Las operaciones estándar deberían responder preferentemente en un máximo de 3 segundos bajo carga normal (meta técnica propuesta). |

### 4.3 Usabilidad

| Código | Requerimiento |
| :--- | :--- |
| **RNF-11** | La interfaz debe ser clara y comprensible para el personal asistencial y de supervisión de Enfermería. |
| **RNF-12** | Los formularios deben identificar visualmente los campos obligatorios y resaltar errores de validación con mensajes claros en español. |
| **RNF-13** | Las operaciones de guardado, actualización, anulación, habilitación y exportación deben mostrar indicadores de carga y confirmaciones mediante alertas visuales. |
| **RNF-14** | Los botones de acción en las tablas deben diferenciarse por color, ícono y tooltip descriptivo (*Ver*, *Editar*, *Anular*, *Habilitar*). |

---

## 5. Restricciones

- El módulo debe integrarse con los componentes existentes de **SIGHO V2** involucrados en la gestión de pacientes, recetas médicas de Consulta Externa, catálogo de medicamentos de Farmacia y autorizaciones de Vigencia (Interior/Convenio), así como con el microservicio **NestJS**.
- Los datos clínicos de asegurados, atenciones y reportes generados deben protegerse conforme a las políticas institucionales de seguridad y privacidad.
- La base de datos (esquemas `enfermeria`, `consulta_externa`, `farmacia`, `administracion`, `afiliacion`, `vvdd`) y los documentos generados deben utilizar la infraestructura tecnológica institucional aprobada.
- Las operaciones de registro, edición, cambio de estado y exportación de reportes deben limitarse estrictamente a los roles y permisos configurados para el área de Enfermería.
- La exportación de actividades de enfermería debe respetar el formato institucional vigente del Seguro Social Universitario La Paz.

---

## 6. Prioridad de Requerimientos

La priorización se define de la siguiente manera:

- **Alta:** Requerimientos críticos para el funcionamiento del módulo. Sin estos, el sistema no puede operar correctamente.
- **Media:** Requerimientos importantes que mejoran la gestión, trazabilidad y el control clínico, pero no impiden la operación básica.
- **Baja:** Requerimientos opcionales o de mejora futura (no identificados en esta versión).
