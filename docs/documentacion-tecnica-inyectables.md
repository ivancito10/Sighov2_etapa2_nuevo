# Documentación Técnica y de Software – Módulo Registro de Inyecciones (SIGHO V2)

**Proyecto:** Sistema Integral de Gestión Hospitalaria (SIGHO V2)  
**Módulo:** Enfermería – Registro de Inyecciones (Inyectables)  
**Institución:** Seguro Social Universitario La Paz (SSU La Paz)  
**Unidad Responsable:** Departamento de Tecnologías de Información y Comunicación (DTIC)  
**Fecha de Documentación:** Diciembre 2026  

---

## 1. Ficha Técnica y Arquitectura del Módulo

### 1.1. Stack Tecnológico

| Componente | Tecnología / Versión | Propósito en el Módulo |
| :--- | :--- | :--- |
| **Lenguaje Backend** | PHP `8.3.37` (NTS x64) | Ejecución del servidor y lógica de negocio. |
| **Framework Web** | Laravel `10.48.10` | Enrutamiento, ORM Eloquent, validación, transacciones y seguridad. |
| **Interfaz Reactiva** | Livewire `3.4` | Componentes reactivos sin recarga completa (`InyectablesMain`, `InyectablesRegister`). |
| **Tablas Dinámicas** | PowerGrid `5.6` | Listado paginado, búsqueda, ordenamiento y acciones por fila (`InyectablesTable`). |
| **Base de Datos** | PostgreSQL (esquema `enfermeria`) | Persistencia relacional de registros, recetas manuales, vías y procedimientos. |
| **Exportación** | Maatwebsite Excel `3.1` | Generación de reportes `.xlsx` (`InyeccionesExport`). |
| **Control de Acceso** | Spatie Laravel Permission `6.7` | Control basado en roles y permisos (RBAC). |
| **Sistema Complementario** | API REST NestJS (JWT + HTTP Client) | Consulta centralizada de pacientes, asegurados/rentistas y especialistas (`EnfermeriaNestService`). |

### 1.2. Rutas del Módulo

Definidas en `routes/enfermeria/enfermeria.php`:

| Método | URI | Nombre de Ruta | Middlewares | Descripción |
| :--- | :--- | :--- | :--- | :--- |
| `GET` | `/enfermeria/inyectables/index` | `enfermeria.inyectables.index` | `auth`, `verified` | Vista principal con listado PowerGrid y modales de detalle/reporte. |
| `GET` | `/enfermeria/inyectables/create` | `enfermeria.inyectables.create` | `auth` | Formulario de registro de nueva atención de inyectables. |
| `GET` | `/enfermeria/inyectables/edit/{id}` | `enfermeria.inyectables.edit` | `auth` | Formulario precargado para edición de una atención existente. |

---

## 2. Requerimientos Funcionales y No Funcionales

### 2.1. Requerimientos Funcionales (RF)

| ID | Requerimiento | Descripción | Prioridad | Permiso Asociado |
| :--- | :--- | :--- | :--- | :--- |
| **RF-01** | **Acceso al submódulo** | Permitir el acceso al apartado *Registrar Inyección* desde el menú lateral de Enfermería según el rol del usuario. | Alta | `menu.enfermeria`, `menu.registrar_inyeccion` |
| **RF-02** | **Listado y búsqueda de atenciones** | Mostrar en una tabla paginada las atenciones registradas con nombre del paciente, C.I., matrícula, número/tipo de receta y estado, permitiendo buscar por paciente, C.I., matrícula o N° de receta. | Alta | `tabla.inyectables.enfermeria` |
| **RF-03** | **Registro con Receta del Sistema** | Permitir buscar una receta electrónica de consulta externa por su número, cargar automáticamente paciente y medicamentos, asignar vía parenteral y validar que la receta no esté anulada ni duplicada. | Alta | `registrar.inyectables.enfermeria` |
| **RF-04** | **Registro con Receta Manual Física** | Permitir registrar atenciones provenientes de recetas físicas seleccionando paciente, médico solicitante, N° de receta manual, fecha de emisión, medicamento inyectable y vía parenteral, evitando duplicados activos. | Alta | `registrar.inyectables.enfermeria` |
| **RF-05** | **Registro de Procedimientos Complementarios** | Permitir marcar procedimientos de enfermería asociados a la atención (curación plana, curación infectada, oxigenoterapia, retiro de puntos, prueba de sensibilidad, sangría, signos vitales, Tx V.O., orientación en salud, vendajes, nebulización, otros y observaciones). | Media | `registrar.inyectables.enfermeria` |
| **RF-06** | **Visualización de detalle** | Mostrar en una ventana modal toda la información consolidada de la atención (paciente, especialista, receta, medicamentos aplicados, vía parenteral y procedimientos). | Media | `ver.inyecciones` |
| **RF-07** | **Edición y cambio de estado** | Permitir editar atenciones activas, así como anular registros activos o habilitar registros anulados conservando auditoría de usuario (`id_user_updated`). | Alta | `editar.inyecciones`, `anular.inyecciones`, `habilitar.inyecciones` |
| **RF-08** | **Exportación a Excel** | Generar y descargar un archivo `.xlsx` filtrado por rango de fechas (`FECHA DESDE`, `FECHA HASTA`) y estado (`TODOS`, `ACTIVOS`, `ANULADOS`). | Media | `reporte_excel.inyectables.enfermeria` |

### 2.2. Requerimientos No Funcionales (RNF)

| ID | Categoría | Descripción |
| :--- | :--- | :--- |
| **RNF-01** | **Atomicidad de datos** | Toda operación de guardado o actualización en `guardarAtencion()` se ejecuta dentro de `DB::transaction()` para evitar registros parciales entre cabecera, medicamentos, receta manual y procedimientos. |
| **RNF-02** | **Seguridad y RBAC** | Cada botón, columna de acción y vista valida autorización mediante `@can` y `auth()->user()->can(...)`. |
| **RNF-03** | **Trazabilidad y auditoría** | Las tablas registran `id_user_created`, `id_user_updated`, `created_at` y `updated_at`; además los errores críticos se registran en `storage/logs/laravel.log` vía `Log::error` / `Log::warning`. |
| **RNF-04** | **Rendimiento en consultas externas** | Las consultas de pacientes y especialistas hacia NestJS utilizan caché temporal (`Cache::remember`) y timeouts acotados (5–10 segundos) con renovación automática de JWT ante HTTP `401`. |
| **RNF-05** | **Usabilidad** | Retroalimentación inmediata mediante alertas SweetAlert2, bordes de validación (`is-invalid`) e indicadores de carga (`wire:loading`). |

---

## 3. Historias de Usuario (HU)

| ID | Historia de Usuario | Criterios de Aceptación |
| :--- | :--- | :--- |
| **HU-01** | **Como** enfermera de turno, **quiero** visualizar y buscar las atenciones de inyectables registradas, **para** hacer seguimiento de los pacientes atendidos. | - La tabla muestra `#`, `NOMBRE PACIENTE`, `C.I.`, `MATRÍCULA`, `# RECETA`, `ESTADO` y `OPCIONES`.<br>- El buscador filtra por nombre, C.I., matrícula o número de receta (sistema o manual). |
| **HU-02** | **Como** enfermera de turno, **quiero** registrar la aplicación de inyectables a partir de una receta del sistema, **para** agilizar la atención sin volver a digitar los datos del paciente ni los medicamentos. | - Al ingresar un N° de receta válido se cargan paciente y medicamentos.<br>- Si la receta está anulada o ya registrada, el sistema bloquea el registro con alerta.<br>- Se exige seleccionar la vía parenteral antes de agregar a la lista. |
| **HU-03** | **Como** enfermera de turno, **quiero** registrar atenciones con receta manual física, **para** atender pacientes con recetas externas o emitidas en papel. | - Permite seleccionar paciente y médico mediante modales de búsqueda.<br>- Valida que el N° de receta manual sea entero positivo sin ceros iniciales y no esté duplicado en registros activos.<br>- Exige fecha de emisión, medicamento y vía parenteral. |
| **HU-04** | **Como** enfermera de turno, **quiero** marcar procedimientos complementarios realizados durante la atención, **para** dejar constancia clínica completa en un solo registro. | - Permite marcar uno o varios procedimientos y redactar observaciones.<br>- Los procedimientos quedan vinculados al `RegistroInyeccion` mediante `RegistroInyeccionProcedimiento`. |
| **HU-05** | **Como** enfermera supervisora, **quiero** ver el detalle, editar atenciones activas o anular/habilitar registros, **para** mantener la integridad de los registros clínicos. | - El botón *Ver* muestra todos los datos en modal.<br>- El botón *Editar* solo aparece si `estado === true`.<br>- *Anular* / *Habilitar* alterna el campo `estado` y actualiza `id_user_updated`. |
| **HU-06** | **Como** encargada de enfermería, **quiero** exportar un reporte Excel por rango de fechas y estado, **para** elaborar estadísticas e informes mensuales del servicio. | - El modal exige `FECHA DESDE` y `FECHA HASTA`.<br>- Permite filtrar por `TODOS`, `SOLO ACTIVOS` o `SOLO ANULADOS`.<br>- Descarga un archivo `.xlsx` válido. |

---

## 4. Diagramas de Flujo

### 4.1. Flujo General del Módulo (Listado, Ver, Editar, Estado y Reporte)

```mermaid
flowchart TD
    A["Menú: Enfermería -> Registrar Inyección"] --> B["Vista Principal (InyectablesMain + InyectablesTable)"]
    B --> C{"Acción del usuario"}
    C -->|"Clic en REGISTRAR"| D["Formulario InyectablesRegister (Crear)"]
    C -->|"Clic en REPORTE EXCEL"| E["Modal Reporte Excel"]
    E --> F["Seleccionar Fecha Desde, Hasta y Estado"]
    F --> G["Descargar .xlsx (InyeccionesExport)"]
    C -->|"Clic en VER (Ojo)"| H["Modal Ver Atención (cargar datos + NestJS)"]
    C -->|"Clic en EDITAR (Lápiz, solo Activo)"| I["Formulario InyectablesRegister (Modo Edición)"]
    C -->|"Clic en ANULAR / HABILITAR"| J["Alternar estado en RegistroInyeccion + refrescar tabla"]
```

### 4.2. Flujo de Registro Transaccional (`InyectablesRegister::guardarAtencion`)

```mermaid
flowchart TD
    A["Inicio: guardarAtencion()"] --> B["Validar idPersona y inyeccionesIngresados (min 1)"]
    B -->|"Error de validación"| B1["Alerta SweetAlert + bordes rojos"]
    B -->|"Válido"| C{"¿Tipo de receta?"}
    C -->|"MANUAL"| D["Validar idEspecialista, numeroRecetaManual y fechaEmisionManual"]
    D --> E["Iniciar DB::transaction()"]
    E --> F{"¿Existe receta manual activa?"}
    F -->|"Sí"| F1["Lanzar RuntimeException -> Rollback + alertaError"]
    F -->|"No"| G["Crear/Actualizar RecetaManual, RegistroInyeccion, Medicamentos y Procedimientos"]
    C -->|"SISTEMA"| H["Iniciar DB::transaction()"]
    H --> I["Agrupar inyeccionesIngresados por id_receta"]
    I --> J{"¿Receta anulada o duplicada?"}
    J -->|"Sí"| J1["Lanzar RuntimeException -> Rollback + alertaError"]
    J -->|"No"| K["Crear/Actualizar RegistroInyeccion, Medicamentos y Procedimientos por receta"]
    G --> L["Commit transacción -> Redirigir a index con mensaje éxito"]
    K --> L
    F1 --> M["catch Throwable: Log::error + dispatch alertaError"]
    J1 --> M
```

### 4.3. Flujo de Integración con Sistema Complementario (API NestJS)

```mermaid
flowchart LR
    A["Componente Livewire (Inyectables)"] --> B["EnfermeriaNestService"]
    B --> C{"¿Token JWT en sesión o caché?"}
    C -->|"Sí"| D["Petición HTTP con Bearer Token"]
    C -->|"No"| E["POST /api/auth/login (credenciales .env)"]
    E --> F["Guardar JWT en Cache y Sesión"]
    F --> D
    D --> G{"¿Respuesta HTTP 401?"}
    G -->|"Sí"| H["Forzar renovación de token y reintentar 1 vez"]
    G -->|"No (200 OK)"| I["Retornar JSON de Paciente / Especialista"]
```

---

## 5. Diagrama Entidad-Relación (ER)

El módulo opera principalmente sobre el esquema `enfermeria` en PostgreSQL y se vincula con tablas de los esquemas `consulta_externa`, `farmacia` y `public`.

```mermaid
erDiagram
    REGISTRO_INYECCION {
        bigint id PK
        bigint id_persona "Ref. externa (NestJS / Persona)"
        bigint id_especialista "Ref. externa (NestJS / Especialista)"
        bigint id_via_parenteral FK
        bigint id_receta FK "Nullable (Modo Sistema)"
        bigint id_receta_manual FK "Nullable (Modo Manual)"
        boolean estado
        bigint id_user_created FK
        bigint id_user_updated FK "Nullable"
        timestamp created_at
        timestamp updated_at
    }

    REGISTRO_INYECCION_MEDICAMENTO {
        bigint id PK
        bigint id_registro_inyeccion FK
        bigint id_medicamento FK
        text observacion "Vía y N° de receta"
        boolean estado
        bigint id_user_created FK
        bigint id_user_updated FK "Nullable"
        timestamp created_at
        timestamp updated_at
    }

    REGISTRO_INYECCION_PROCEDIMIENTO {
        bigint id PK
        bigint id_registro_inyeccion FK
        boolean curacion_plana
        boolean curacion_infectada
        boolean oxigenoterapia
        boolean retiro_puntos
        boolean prueba_sensibilidad
        boolean sangria
        boolean signos_vitales
        boolean tx_vo
        boolean orientacion_salud
        boolean vendajes
        boolean nebulizacion
        text otros "Nullable"
        text observaciones "Nullable"
        boolean estado
        bigint id_user_created FK
        bigint id_user_updated FK "Nullable"
        timestamp created_at
        timestamp updated_at
    }

    RECETA_MANUAL {
        bigint id PK
        varchar numero_receta
        bigint id_persona
        bigint id_especialista
        bigint id_medicamento FK
        date fecha_receta
        boolean estado
        bigint id_user_created FK
        bigint id_user_updated FK "Nullable"
        timestamp created_at
        timestamp updated_at
    }

    VIA_PARENTERAL {
        bigint id PK
        varchar codigo
        varchar nombre
        boolean estado
        bigint id_user_created FK
        bigint id_user_updated FK "Nullable"
        timestamp created_at
        timestamp updated_at
    }

    RECETA_SISTEMA {
        bigint id PK
    }

    MEDICAMENTO {
        bigint id PK
    }

    USERS {
        bigint id PK
    }

    VIA_PARENTERAL ||--o{ REGISTRO_INYECCION : "aplica vía"
    RECETA_SISTEMA ||--o{ REGISTRO_INYECCION : "origina (modo sistema)"
    RECETA_MANUAL ||--o{ REGISTRO_INYECCION : "origina (modo manual)"
    REGISTRO_INYECCION ||--o{ REGISTRO_INYECCION_MEDICAMENTO : "contiene"
    REGISTRO_INYECCION ||--o| REGISTRO_INYECCION_PROCEDIMIENTO : "registra"
    MEDICAMENTO ||--o{ REGISTRO_INYECCION_MEDICAMENTO : "referencia"
    MEDICAMENTO ||--o{ RECETA_MANUAL : "referencia inicial"
    USERS ||--o{ REGISTRO_INYECCION : "crea / actualiza"
```

---

## 6. Diccionario de Datos (Esquema `enfermeria`)

> **Nota técnica:** Las definiciones de campos y tipos de datos siguientes se basan en los modelos Eloquent reales ubicados en `app/Models/Enfermeria/` (`$fillable` y `$casts`).

### 6.1. Tabla `enfermeria.registro_inyeccion`
**Modelo:** `App\Models\Enfermeria\RegistroInyeccion`  
**Descripción:** Tabla cabecera de cada atención de inyectables registrada en enfermería.

| Campo | Tipo / Cast | Nulo | Clave | Descripción |
| :--- | :--- | :--- | :--- | :--- |
| `id` | `bigint` (auto) | No | PK | Identificador único del registro de inyección. |
| `id_persona` | `bigint` | No | — | Identificador del paciente/asegurado (consultado vía NestJS). |
| `id_especialista` | `bigint` | No | — | Identificador del médico solicitante/especialista. |
| `id_via_parenteral` | `bigint` | No | FK | Referencia a `enfermeria.via_parenteral(id)`. |
| `id_receta` | `bigint` | Sí | FK | Referencia a `consulta_externa.receta(id)` cuando es modo *Sistema*. |
| `id_receta_manual` | `bigint` | Sí | FK | Referencia a `enfermeria.receta_manual(id)` cuando es modo *Manual*. |
| `estado` | `boolean` | No | — | Estado del registro (`true` = Activo, `false` = Anulado). |
| `id_user_created` | `bigint` | No | FK | Usuario (`users.id`) que registró la atención. |
| `id_user_updated` | `bigint` | Sí | FK | Último usuario (`users.id`) que editó o cambió el estado. |
| `created_at` | `timestamp` | Sí | — | Fecha y hora de creación. |
| `updated_at` | `timestamp` | Sí | — | Fecha y hora de última actualización. |

---

### 6.2. Tabla `enfermeria.registro_inyeccion_medicamento`
**Modelo:** `App\Models\Enfermeria\RegistroInyeccionMedicamento`  
**Descripción:** Detalle de medicamentos inyectables aplicados dentro de una atención.

| Campo | Tipo / Cast | Nulo | Clave | Descripción |
| :--- | :--- | :--- | :--- | :--- |
| `id` | `bigint` (auto) | No | PK | Identificador único del detalle de medicamento. |
| `id_registro_inyeccion` | `bigint` | No | FK | Referencia a `enfermeria.registro_inyeccion(id)`. |
| `id_medicamento` | `bigint` | No | FK | Referencia a `farmacia.medicamento(id)`. |
| `observacion` | `text / string` | Sí | — | Detalle de vía parenteral aplicada y número de receta (`Vía: ... \| Receta: ...`). |
| `estado` | `boolean` | No | — | Estado lógico del detalle (`true` = Activo). |
| `id_user_created` | `bigint` | No | FK | Usuario creador. |
| `id_user_updated` | `bigint` | Sí | FK | Usuario editor. |
| `created_at` | `timestamp` | Sí | — | Fecha y hora de creación. |
| `updated_at` | `timestamp` | Sí | — | Fecha y hora de última actualización. |

---

### 6.3. Tabla `enfermeria.registro_inyeccion_procedimiento`
**Modelo:** `App\Models\Enfermeria\RegistroInyeccionProcedimiento`  
**Descripción:** Registro de procedimientos complementarios de enfermería ejecutados junto a la atención.

| Campo | Tipo / Cast | Nulo | Clave | Descripción |
| :--- | :--- | :--- | :--- | :--- |
| `id` | `bigint` (auto) | No | PK | Identificador único del registro de procedimientos. |
| `id_registro_inyeccion` | `bigint` | No | FK | Referencia a `enfermeria.registro_inyeccion(id)`. |
| `curacion_plana` | `boolean` | No | — | Indica si se realizó curación plana. |
| `curacion_infectada` | `boolean` | No | — | Indica si se realizó curación de herida infectada. |
| `oxigenoterapia` | `boolean` | No | — | Indica administración de oxigenoterapia. |
| `retiro_puntos` | `boolean` | No | — | Indica retiro de puntos de sutura. |
| `prueba_sensibilidad` | `boolean` | No | — | Indica prueba de sensibilidad. |
| `sangria` | `boolean` | No | — | Indica procedimiento de sangría. |
| `signos_vitales` | `boolean` | No | — | Indica control de signos vitales. |
| `tx_vo` | `boolean` | No | — | Indica administración de tratamiento por vía oral. |
| `orientacion_salud` | `boolean` | No | — | Indica orientación/educación en salud. |
| `vendajes` | `boolean` | No | — | Indica aplicación de vendajes. |
| `nebulizacion` | `boolean` | No | — | Indica procedimiento de nebulización. |
| `otros` | `text / string` | Sí | — | Descripción de otro procedimiento no listado. |
| `observaciones` | `text / string` | Sí | — | Observaciones consolidadas de los procedimientos. |
| `estado` | `boolean` | No | — | Estado lógico del registro. |
| `id_user_created` | `bigint` | No | FK | Usuario creador. |
| `id_user_updated` | `bigint` | Sí | FK | Usuario editor. |
| `created_at` | `timestamp` | Sí | — | Fecha y hora de creación. |
| `updated_at` | `timestamp` | Sí | — | Fecha y hora de última actualización. |

---

### 6.4. Tabla `enfermeria.receta_manual`
**Modelo:** `App\Models\Enfermeria\RecetaManual`  
**Descripción:** Almacena la cabecera de recetas físicas emitidas fuera del módulo digital.

| Campo | Tipo / Cast | Nulo | Clave | Descripción |
| :--- | :--- | :--- | :--- | :--- |
| `id` | `bigint` (auto) | No | PK | Identificador único de la receta manual. |
| `numero_receta` | `varchar / string` | No | — | Número correlativo físico de la receta manual. |
| `id_persona` | `bigint` | No | — | Identificador del paciente. |
| `id_especialista` | `bigint` | No | — | Identificador del médico solicitante. |
| `id_medicamento` | `bigint` | Sí | FK | Primer medicamento asociado (`farmacia.medicamento(id)`). |
| `fecha_receta` | `date` | No | — | Fecha de emisión de la receta física. |
| `estado` | `boolean` | No | — | Estado lógico de la receta manual. |
| `id_user_created` | `bigint` | No | FK | Usuario creador. |
| `id_user_updated` | `bigint` | Sí | FK | Usuario editor. |
| `created_at` | `timestamp` | Sí | — | Fecha y hora de creación. |
| `updated_at` | `timestamp` | Sí | — | Fecha y hora de última actualización. |

---

### 6.5. Tabla `enfermeria.via_parenteral`
**Modelo:** `App\Models\Enfermeria\ViaParenteral`  
**Descripción:** Catálogo de vías de administración parenteral (IM, IV, SC, ID, etc.).

| Campo | Tipo / Cast | Nulo | Clave | Descripción |
| :--- | :--- | :--- | :--- | :--- |
| `id` | `bigint` (auto) | No | PK | Identificador único de la vía parenteral. |
| `codigo` | `varchar / string` | No | — | Código corto o abreviatura de la vía. |
| `nombre` | `varchar / string` | No | — | Nombre descriptivo de la vía parenteral. |
| `estado` | `boolean` | No | — | Indica si la vía está habilitada para selección. |
| `id_user_created` | `bigint` | No | FK | Usuario creador. |
| `id_user_updated` | `bigint` | Sí | FK | Usuario editor. |
| `created_at` | `timestamp` | Sí | — | Fecha y hora de creación. |
| `updated_at` | `timestamp` | Sí | — | Fecha y hora de última actualización. |

---

## 7. Sistemas Complementarios y Seguridad (RBAC)

### 7.1. Integración con Microservicio NestJS (`EnfermeriaNestService`)

El módulo se comunica de forma síncrona mediante HTTP/JSON con el backend complementario **NestJS** configurado en `config/services.php` (`SERVICES_NESTJS_URL`), autenticándose vía JWT (`POST /api/auth/login`):

| Método PHP (`EnfermeriaNestService`) | Método HTTP | Endpoint NestJS | Uso en el Módulo |
| :--- | :--- | :--- | :--- |
| `obtenerPacientePorId(int $idPersona)` | `GET` | `/api/pacientes/{idPersona}` | Carga datos del paciente (nombre, C.I., matrícula) en tabla, edición, modal ver y Excel. |
| `buscarPacientes(?string $termino, int $page, int $limit)` | `GET` | `/api/pacientes` | Buscador del modal de selección de pacientes y filtro en tabla principal. |
| `obtenerEstadoRentistas(array $idsPersonas)` | `POST` | `/api/pacientes/verificar-rentistas` | Verificación masiva de condición de rentista para listado/exportación. |
| `listarEspecialistasHabilitados()` | `GET` | `/api/s1/plataforma/listar_especialistas_habilitados` | Listado de médicos habilitados. |
| `obtenerEspecialistas(string $termino, int $limite)` | `GET` | `/api/especialistas` | Buscador del modal de médicos solicitantes (modo manual). |
| `obtenerEspecialistaPorId(int $idEspecialista)` | `GET` | `/api/especialistas/{idEspecialista}` | Resolución de nombre de especialista en detalle y exportación Excel. |

### 7.2. Matriz de Permisos (`RoleEnfermeriaSeeder`)

Definidos en `database/seeders/RoleEnfermeriaSeeder.php` para el rol `Enfermeria` (guard `web`):

| Permiso | Ámbito | Función que habilita |
| :--- | :--- | :--- |
| `menu.enfermeria` | Menú / Vista | Acceso al menú contenedor de Enfermería y barra de acciones. |
| `menu.registrar_inyeccion` | Menú lateral | Visibilidad de la opción *Registrar Inyección* en AdminLTE. |
| `tabla.inyectables.enfermeria` | Vista principal | Visualización del componente PowerGrid `InyectablesTable`. |
| `registrar.inyectables.enfermeria` | Vista principal | Botón `REGISTRAR` para crear nuevas atenciones. |
| `reporte_excel.inyectables.enfermeria` | Vista principal | Botón `REPORTE EXCEL` y descarga de archivo `.xlsx`. |
| `ver.inyecciones` | Acciones tabla | Botón azul `VER ATENCIÓN` (modal de detalle). |
| `editar.inyecciones` | Acciones tabla | Botón naranja `EDITAR ATENCIÓN` (registros activos). |
| `anular.inyecciones` | Acciones tabla | Botón rojo `ANULAR ATENCIÓN` (registros activos). |
| `habilitar.inyecciones` | Acciones tabla | Botón verde `HABILITAR ATENCIÓN` (registros anulados). |

---

## 8. Inventario de Código Fuente del Módulo

| Capa | Archivo | Responsabilidad |
| :--- | :--- | :--- |
| **Rutas** | `routes/enfermeria/enfermeria.php` | Definición de rutas `index`, `create` y `edit/{id}`. |
| **Livewire Principal** | `app/Livewire/Enfermeria/Inyectables/InyectablesMain.php` | Control de modales (Ver, Reporte Excel), cambio de estado y redirección a registro. |
| **Livewire Registro** | `app/Livewire/Enfermeria/Inyectables/InyectablesRegister.php` | Lógica de creación y edición (Modos Sistema y Manual), validaciones y `DB::transaction()`. |
| **Livewire Tabla** | `app/Livewire/Enfermeria/Inyectables/InyectablesTable.php` | Tabla PowerGrid con búsqueda combinada (local + NestJS) y botones de acción. |
| **Modales de Selección** | `app/Livewire/Enfermeria/Inyectables/SelectPacienteTable.php`<br>`app/Livewire/Enfermeria/Inyectables/SelectEspecialistaTable.php`<br>`app/Livewire/Enfermeria/Inyectables/SelectMedicamentoTable.php` | Tablas PowerGrid dentro de modales para seleccionar paciente, médico y medicamento. |
| **Modelos Eloquent** | `app/Models/Enfermeria/RegistroInyeccion.php`<br>`app/Models/Enfermeria/RegistroInyeccionMedicamento.php`<br>`app/Models/Enfermeria/RegistroInyeccionProcedimiento.php`<br>`app/Models/Enfermeria/RecetaManual.php`<br>`app/Models/Enfermeria/ViaParenteral.php` | Mapeo ORM del esquema `enfermeria.*` y sus relaciones. |
| **Servicio Externo** | `app/Services/EnfermeriaNestService.php` | Cliente HTTP autenticado con JWT hacia la API NestJS. |
| **Exportación Excel** | `app/Exports/Enfermeria/InyeccionesExport.php` | Construcción de hoja Excel con filtros de fechas y estado. |
| **Vistas Blade** | `resources/views/livewire/enfermeria/inyectables/inyectables-main.blade.php`<br>`resources/views/livewire/enfermeria/inyectables/inyectables-register.blade.php`<br>`resources/views/livewire/enfermeria/inyectables/modalVerInyeccion.blade.php`<br>`resources/views/livewire/enfermeria/inyectables/modalReporteExcel.blade.php`<br>`resources/views/livewire/enfermeria/inyectables/modalPersonasLista.blade.php`<br>`resources/views/livewire/enfermeria/inyectables/modalEspecialistasLista.blade.php`<br>`resources/views/livewire/enfermeria/inyectables/modalMedicamentosLista.blade.php` | Plantillas de interfaz de usuario y modales Bootstrap/SweetAlert2. |
| **Seeder RBAC** | `database/seeders/RoleEnfermeriaSeeder.php` | Creación y asignación de permisos del módulo al rol `Enfermeria`. |
