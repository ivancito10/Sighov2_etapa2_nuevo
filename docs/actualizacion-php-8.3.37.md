# Guía de Actualización y Parcheo de Seguridad PHP (8.3.26 -> 8.3.37)

## Contexto y Vulnerabilidades Mitigadas

El proyecto **Sighov2** utiliza `laravel/framework` **10.48.10**, cuyo rango oficial de PHP es **8.1 – 8.3**. El entorno anterior (`PHP 8.3.26`, compilado en septiembre de 2025) era vulnerable a las fallas críticas del motor PHP reportadas en octubre y noviembre de 2026:

- **php2shell:** `CVE-2026-109618`, `CVE-2026-109619` (CVSS 9.2)
- **Divulgaciones de noviembre 2026:** `CVE-2026-115560`, `CVE-2026-129182`, `CVE-2026-129289`

Todas estas vulnerabilidades fueron corregidas en **PHP 8.3.37** (lanzado el 19 de noviembre de 2026; la rama 8.3 cuenta con soporte de seguridad oficial hasta el 31 de diciembre de 2027).

> **Nota sobre PHP 8.6:** PHP 8.6 salió el 19 de noviembre de 2026, pero **Laravel 10 no soporta PHP 8.4, 8.5 ni 8.6**. Actualizar directamente a PHP 8.6 requiere migrar Laravel (`10 -> 11 -> 12/13`) y actualizar las dependencias de terceros. Por ello se aplicó el parcheo inmediato en la rama **8.3.37**.

---

## Pasos Realizados en el Proyecto y Entorno Windows

### 1. Actualizar el requisito mínimo de PHP en Composer

En `composer.json`, cambiar `"php": "^8.1"` a `"php": "^8.3"`:

```json
"require": {
    "php": "^8.3",
```

### 2. Descargar y verificar el binario oficial de PHP 8.3.37 (Windows)

Descargar la versión **NTS VC16 x64** desde el repositorio oficial de PHP para Windows y validar su integridad SHA-256:

```powershell
$zip = Join-Path $env:TEMP 'php-8.3.37-nts-Win32-vs16-x64.zip'
$dest = 'C:\php-8.3.37-nts-Win32-vs16-x64'

Invoke-WebRequest -Uri 'https://windows.php.net/downloads/releases/php-8.3.37-nts-Win32-vs16-x64.zip' -OutFile $zip -UseBasicParsing

$hash = (Get-FileHash $zip -Algorithm SHA256).Hash.ToLower()
if ($hash -ne '38808a798485e1c0938dfcce7e942131415fc6c7834f83a5a85a4c4edb5539d6') {
    throw "SHA256 mismatch: $hash"
}

Expand-Archive -Path $zip -DestinationPath $dest -Force
Remove-Item $zip -Force
```

> **SHA-256 esperado (`php-8.3.37-nts-Win32-vs16-x64.zip`):**
> `38808a798485e1c0938dfcce7e942131415fc6c7834f83a5a85a4c4edb5539d6`

### 3. Migrar `php.ini` y extensiones

Copiar el `php.ini` de la instalación anterior (`8.3.26`) hacia la nueva carpeta (`8.3.37`), reemplazando las rutas internas que apunten a la carpeta anterior:

```powershell
$iniSrc = 'C:\php-8.3.26-nts-Win32-vs16-x64\php.ini'
$iniDst = 'C:\php-8.3.37-nts-Win32-vs16-x64\php.ini'

(Get-Content $iniSrc -Raw).Replace('php-8.3.26-nts-Win32-vs16-x64', 'php-8.3.37-nts-Win32-vs16-x64') |
    Set-Content $iniDst -NoNewline
```

Verificar que la versión y los módulos (`pdo_pgsql`, `pgsql`, `gd`, `intl`, `mbstring`, `openssl`, `zip`, `bcmath`, `curl`, `fileinfo`, etc.) carguen sin errores:

```powershell
C:\php-8.3.37-nts-Win32-vs16-x64\php.exe -v
C:\php-8.3.37-nts-Win32-vs16-x64\php.exe -m
```

### 4. Actualizar la variable `PATH` del Sistema (requiere Administrador)

1. Abrir **Variables de entorno del sistema** (como Administrador).
2. En **Variables del sistema -> `Path`**, reemplazar:
   - `C:\php-8.3.26-nts-Win32-vs16-x64`
   - por: `C:\php-8.3.37-nts-Win32-vs16-x64`
3. Si el servidor web (IIS / FastCGI, Apache o Nginx) apunta explícitamente a `php-cgi.exe` o `php.exe`, actualizar también esa ruta y reiniciar el servicio web.
4. Abrir una nueva terminal y confirmar que `php -v` devuelva `PHP 8.3.37`.

### 5. Actualizar `composer.lock` y validar dependencias

Ejecutar dentro de la carpeta del proyecto:

```powershell
composer check-platform-reqs
composer update --lock
```

---

## Verificación Post-Actualización

Ejecutar los siguientes comandos para comprobar que la plataforma y Laravel funcionan correctamente con PHP 8.3.37:

```powershell
php -v
php artisan about --only=environment
php artisan test
```

### Resultados observados en este entorno

- `php -v`: `PHP 8.3.37 (cli) (built: Nov 18 2026 01:04:48) (NTS Visual C++ 2019 x64)`
- `composer check-platform-reqs`: todos los requisitos de PHP (`8.3.37`) y extensiones pasaron en estado `success`.
- `composer update --lock`: `composer.lock` actualizado y `php artisan package:discover` completado para todos los paquetes.
- `php artisan about --only=environment`: `Laravel 10.48.10`, `PHP 8.3.37`, `Composer 2.8.12`.
- `php artisan test`: `Tests\Unit\ExampleTest` pasó (`1 passed`). Los `24` tests de `Tests\Feature\*` fallaron por estado previo de la base de datos PostgreSQL al ejecutar `RefreshDatabase` (`SQLSTATE[42P07]: relation "tipo_consulta" already exists`), no por incompatibilidad con PHP 8.3.37.

### Verificación manual recomendada

- Login y roles/permisos (`spatie/laravel-permission`).
- Módulo de Enfermería / Inyectables.
- Generación de PDFs (`laravel-dompdf`, `laravel-snappy`), Excel (`maatwebsite/excel`), códigos QR (`simple-qrcode`) e impresión térmica (`escpos-php`).
- WebSockets y notificaciones (`laravel/reverb`, `onesignal-laravel`).
