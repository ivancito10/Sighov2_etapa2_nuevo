# Manual de Usuario – Módulo de Enfermería (Sección 5.2: Registro de Inyecciones)

> Este documento sigue el estándar institucional del **Manual de Usuario para el Uso del Sistema SIGHO V2 – Módulo de Enfermería**, listo para integrarse en el **numeral 5. Funcionalidad** (a continuación de **5.1. Signos Vitales**). En cada espacio marcado como `**Figura 5.X. ...**` puede insertar la captura de pantalla correspondiente del sistema.

---

### **5.2. Registrar Inyección (Registro de Inyecciones)**

La opción **REGISTRAR INYECCIÓN** permite al personal de enfermería registrar, consultar, editar, anular/habilitar y exportar en Excel las atenciones de administración de inyectables y procedimientos de enfermería aplicados a los asegurados, ya sea a partir de una **receta médica del sistema** o de una **receta manual física**.

Para ingresar a esta sección, haga clic en el menú lateral izquierdo **Enfermería → Registrar Inyección**. Se mostrará la pantalla principal del módulo, tal como se observa en la **Figura 5.2**.

**Figura 5.2. Listado principal de Enfermería – Registro de Inyecciones.**

---

#### **5.2.1. Detalle de los campos**

La tabla principal muestra los registros de atenciones de inyectables realizados. En el campo **Buscar** de la parte superior de la tabla puede localizar rápidamente un registro por nombre del paciente, C.I., matrícula o número de receta.

| **COLUMNA** | **DESCRIPCIÓN** |
| :--- | :--- |
| **#** | Número correlativo de fila en la tabla. |
| **NOMBRE PACIENTE** | Muestra el nombre completo del asegurado atendido. |
| **C.I.** | Muestra el número de cédula de identidad del paciente. |
| **MATRÍCULA** | Muestra el código de matrícula institucional del asegurado. |
| **# RECETA** | Muestra el número de receta asociada a la atención e indica si corresponde a una receta del **Sistema** o **Manual**. |
| **ESTADO** | Indica si el registro de atención se encuentra **Activo** o **Anulado**. |
| **OPCIONES** | Contiene los botones de acción disponibles para visualizar, editar, anular o habilitar el registro. |

---

#### **5.2.2. Detalle de las opciones**

En la barra superior derecha y en la columna **OPCIONES** de cada fila se disponen las siguientes acciones (visibles según los permisos asignados al usuario):

| **BOTÓN / ÍCONO** | **NOMBRE** | **ACCIÓN QUE REALIZA** |
| :--- | :--- | :--- |
| **REPORTE EXCEL** | Botón Reporte Excel | Abre una ventana emergente para filtrar por fechas y estado y descargar el reporte de inyecciones en formato Excel (`.xlsx`). |
| **REGISTRAR** | Botón Registrar | Redirige al formulario de registro para crear una nueva atención de inyectables y procedimientos. |
| **Ícono Ojo (Azul)** | **VER ATENCIÓN** | Abre una ventana emergente con el detalle completo del paciente, receta, medicamentos aplicados, vía parenteral y procedimientos realizados. |
| **Ícono Lápiz (Naranja)** | **EDITAR ATENCIÓN** | Permite modificar una atención existente (disponible únicamente cuando el registro está en estado **Activo**). |
| **Ícono X (Rojo)** | **ANULAR ATENCIÓN** | Cambia el estado de una atención activa a **Anulado**. |
| **Ícono Check (Verde)** | **HABILITAR ATENCIÓN** | Reactiva una atención que fue previamente anulada, devolviéndola al estado **Activo**. |

---

#### **5.2.3. Registro de atención con Receta del Sistema**

**PASOS**

- **Paso 1:** En la pantalla principal de **Registro de Inyecciones**, presione el botón **REGISTRAR**.

**Figura 5.3. Pantalla de registro de atención – Selector de Tipo de Receta.**

- **Paso 2:** Verifique que esté seleccionada la opción **DEL SISTEMA** en **TIPO DE RECETA**.
- **Paso 3:** En el campo **NRO. RECETA**, digite el número de receta emitida en consulta externa y presione el botón de búsqueda (lupa) o la tecla **Enter**.
  - El sistema cargará automáticamente los datos del paciente y la lista de medicamentos inyectables incluidos en la receta.
  - *Nota:* Si la receta se encuentra **anulada** o **ya fue registrada anteriormente**, el sistema mostrará una alerta informativa y no permitirá duplicar el registro.

**Figura 5.4. Búsqueda de receta del sistema y carga de medicamentos inyectables.**

- **Paso 4:** En la tabla de medicamentos cargados, seleccione la **VÍA PARENTERAL** correspondiente para cada medicamento que aplicará y presione el botón verde **Agregar** para incorporarlo a la lista inferior de inyecciones ingresadas.
  - Puede buscar y agregar más de una receta del mismo paciente en una sola atención si fuera necesario.

**Figura 5.5. Selección de vía parenteral y agregado de inyección a la lista inferior.**

- **Paso 5 (Opcional):** En la sección de **Procedimientos de Enfermería**, marque las casillas de los procedimientos complementarios realizados al paciente (por ejemplo: *Curación plana*, *Curación infectada*, *Oxigenoterapia*, *Retiro de puntos*, *Prueba de sensibilidad*, *Sangría*, *Signos vitales*, *Tx V.O.*, *Orientación en salud*, *Vendajes*, *Nebulización* u *Otros* especificando la observación).

**Figura 5.6. Selección de procedimientos complementarios de enfermería.**

- **Paso 6:** Revise los datos ingresados en la lista y presione el botón **Guardar**. El sistema registrará la atención y volverá al listado principal mostrando un mensaje de confirmación exitosa.

**Figura 5.7. Confirmación de registro exitoso de la atención.**

---

#### **5.2.4. Registro de atención con Receta Manual Física**

Utilice esta modalidad cuando el asegurado presente una receta física externa o emitida manualmente fuera del flujo digital del sistema.

**PASOS**

- **Paso 1:** En la pantalla de registro, en **TIPO DE RECETA**, haga clic en el botón **MANUAL FÍSICA**.

**Figura 5.8. Formulario en modo Receta Manual Física.**

- **Paso 2:** Presione el botón de búsqueda junto a **SELECCIONAR PACIENTE** para abrir la ventana emergente de pacientes, busque al asegurado por nombre, C.I. o matrícula y selecciónelo.

**Figura 5.9. Ventana emergente de selección de paciente.**

- **Paso 3:** Seleccione al **Médico Solicitante / Especialista** desde la ventana emergente de especialistas (o buscador), e ingrese el **Número de Receta Manual** (entero positivo sin ceros adelante) y la **Fecha de Emisión** de la receta física.

**Figura 5.10. Ventana emergente de selección de médico solicitante.**

- **Paso 4:** Busque y seleccione el **Medicamento Inyectable** (desde el buscador o la ventana emergente de medicamentos), elija la **VÍA PARENTERAL** y presione el botón para agregarlo a la lista inferior. Repita este paso si la receta incluye más de un inyectable.

**Figura 5.11. Selección de medicamento inyectable y vía parenteral en modo manual.**

- **Paso 5 (Opcional):** Marque los **Procedimientos de Enfermería** adicionales realizados y agregue observaciones si corresponde.
- **Paso 6:** Presione el botón **Guardar**. El sistema validará que todos los campos obligatorios estén completos y que el número de receta manual no se encuentre duplicado, guardando la atención.

**Figura 5.12. Guardado exitoso de atención con receta manual.**

---

#### **5.2.5. Visualización, edición y cambio de estado (Anular / Habilitar)**

**a) Ver detalle de una atención:**
- En la tabla principal, presione el botón azul **VER ATENCIÓN** (ícono de ojo) de la fila deseada. Se abrirá una ventana emergente con los datos del asegurado, especialista, número de receta, medicamentos aplicados, vías parenterales y procedimientos registrados.

**Figura 5.13. Ventana emergente Ver Atención.**

**b) Editar una atención:**
- En un registro con estado **Activo**, presione el botón naranja **EDITAR ATENCIÓN** (ícono de lápiz). Se abrirá el formulario precargado con la información actual para corregir medicamentos, vías parenterales o procedimientos, y luego presione **Guardar**.

**Figura 5.14. Edición de una atención registrada.**

**c) Anular o habilitar una atención:**
- Presione el botón rojo **ANULAR ATENCIÓN** (ícono X) para desactivar un registro erróneo o el botón verde **HABILITAR ATENCIÓN** (ícono Check) para reactivar un registro anulado. El sistema actualizará el estado y mostrará la notificación de confirmación.

**Figura 5.15. Confirmación de actualización de estado de la atención.**

---

#### **5.2.6. Generación de Reporte Excel**

**PASOS**

- **Paso 1:** En la pantalla principal de **Registro de Inyecciones**, presione el botón **REPORTE EXCEL**.
- **Paso 2:** En la ventana emergente **REPORTE EXCEL DE INYECCIONES**, complete los filtros:
  - **FECHA DESDE (*):** Fecha inicial del rango a consultar.
  - **FECHA HASTA (*):** Fecha final del rango a consultar.
  - **ESTADO:** Seleccione `TODOS`, `SOLO ACTIVOS` o `SOLO ANULADOS`.
- **Paso 3:** Presione **DESCARGAR EXCEL** para generar y descargar el archivo `.xlsx` con el detalle de las atenciones del periodo seleccionado (o **CANCELAR** para cerrar la ventana).

**Figura 5.16. Ventana emergente Reporte Excel de Inyecciones.**

---

## Material Adicional Sugerido para Completar el Manual General

Si desea actualizar también las secciones **8. Preguntas frecuentes (FAQ)** y **10.1. Glosario de términos** de su documento maestro para incluir **Registro de Inyecciones**, puede agregar estas filas:

### Para la Sección 8. Preguntas frecuentes (FAQ)

| **Pregunta** | **Respuesta** |
| :--- | :--- |
| ¿Qué hago si al buscar una receta del sistema indica que está **ANULADA**? | El sistema bloquea el registro de recetas anuladas por seguridad clínica. Verifique con el médico tratante o ventanilla para que se emita una receta válida. |
| ¿Qué hago si el sistema indica que la receta **ya fue registrada anteriormente**? | Una receta activa no puede registrarse dos veces. Busque el registro existente en la tabla principal de **Registro de Inyecciones** y utilice la opción **Editar** si necesita corregirlo. |
| ¿Cuándo debo usar el modo **MANUAL FÍSICA** en lugar de **DEL SISTEMA**? | Use **MANUAL FÍSICA** únicamente cuando el paciente cuente con una receta en papel que no figure en el sistema digital. |
| ¿Por qué no aparece el botón **Editar** en un registro? | El botón **Editar** solo se muestra en atenciones con estado **Activo**. Si la atención fue anulada, primero debe habilitarla con el botón verde (**Habilitar Atención**). |

### Para la Sección 10.1. Glosario de términos

| **Término** | **Definición** |
| :--- | :--- |
| **Vía Parenteral** | Vía de administración del medicamento inyectable (por ejemplo: intramuscular, intravenosa, subcutánea, intradérmica) seleccionada al registrar la aplicación. |
| **Receta del Sistema** | Receta médica electrónica generada dentro de SIGHO V2 en consulta externa, consultable directamente por su número de receta. |
| **Receta Manual Física** | Receta emitida en formato físico/papel fuera del módulo digital, que se registra ingresando manualmente el paciente, médico, número de receta y fecha. |
