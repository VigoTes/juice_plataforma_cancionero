 
## Cancionero web de Juguito de Maracuyá

Sitio público (`/` listado de canciones, `/cancion/{slug}` ficha) y panel administrativo (`/admin`) para subir las versiones en MP3 de cada canción, con su letra, acordes, reseña y enlaces.

### Puesta en marcha local
1. `composer install`
2. Copiar `.env.example` a `.env`, crear la BD `cancionero` y ejecutar `php artisan key:generate`.
3. Copiar `phinx.example.php` a `phinx.php` y ejecutar `vendor/bin/phinx migrate`.
4. Ejecutar `documentacion/sql_pendientes.sql` y luego `vendor/bin/phinx-migrations generate`.
5. Para subir MP3 de hasta 20 MB: en `php.ini`, `upload_max_filesize = 25M` y `post_max_size = 30M` (y en nginx `client_max_body_size 30M`).

Los MP3 y portadas se guardan en `public/media/cancionero/` (fuera de git): incluir esa carpeta en los respaldos.




## Comandos utiles

- Crear migracion diferencial en base a un cambio realizado directamente en la bd (lee el esquema actual y la compara con el anterior)
    ``` bash
      $ vendor/bin/phinx-migrations generate
    ```

- Correr migraciones pendientes 
    ``` bash
      $ vendor/bin/phinx migrate
    ```

- Ver comandos disponibles del phinx 
    ``` bash
      $ vendor/bin/phinx 
    ```


- Actualizar el composer autoload (a veces se generan errores random xd) 
    ``` bash
      $ composer dump-autoload
    ```





## Lógica del Negocio:

### Módulos y abreviaturas:
 
 

### Roles:
- Gestor del sistema


## Links útiles de documentación

Sistema de migraciones para PHP y MYSQL que estoy usando   https://github.com/cakephp/phinx
    
    $ composer require robmorgan/phinx
    
Plugin para generar migraciones diferenciales en base al actual DB 
https://github.com/odan/phinx-migrations-generator

    $ composer require odan/phinx-migrations-generator --dev


## CONFIGURACION TÉCNICA
- Este proyecto usa Laravel 11.9
- PHP VERSION   8.2.9
- MySQL O MariaDB
- Xampp https://sourceforge.net/projects/xampp/files/XAMPP%20Windows/7.4.33/ windows installer

 

## TESTING AUTOMATIZADO CON LARAVEL DUSK
Este proyecto tiene varios test para probar el flujo más importante de la aplicación, estos test se ejecutan con Laravel Dusk

### Pasos para correr los test
Por alguna razón, la instalación nativa con composer de laravel dusk no funciona bien. Las versiones de chrome oficiales actuales son demasiado modernas para correr los test de dusk. Por lo tanto, se usa un chrome de versiones antiguas que funcionan bien con dusk.

La instalación de laravel dusk en el proyecto por defecto ya está versionada por git. entonces no es necesario instalarla con composer.

Es probable que debido al versionamiento del vendor, no sea necesario ejecutar los pasos de instalación de dusk.

Para verificar la instalación correcta, correr el comando
``` bash
    $ php artisan dusk tests/Browser/SeeLoginTest.php
```

Si no funciona y aparece un error de versiones de chrome, hacer lo siguiente: 
1. Descomprimir el archivo ubicando en /tests/testing-chrome-win64/chrome descromprimir para testing.rar el cual generará un archivo chrome.dll
2. Mover el archivo chromedriver-win.exe a la carpeta /vendor/laravel/dusk/bin (remplazando el que hay ahí)
3. Configurar el archivo .env con la variable PROYECT_FOLDER y DUSK_HEADLESS_DISABLED=true


Luego todos los tests se corren con el comando
``` bash
    $ php artisan dusk
```

# Estándares de código
- Todo el código será escrito en español
- Todas las rutas deben ser escritas en minusculas y singular
- Todas las rutas de módulos que sean multi-rol, tendrán la siguiente estructura
  nombremodulo.nombrerol.accion
- Para CRUDs de configuración, usar el comando personalizado de generación de cruds, los verbos a utilizar serán los siguientes
  crear -> GET Despliega la vista de Crear
  editar -> GET Despliega la vista de Editar
  listar -> GET Despliega la vista de Listar
  guardar -> POST Envia el post de guardado y redirije al editar o listar
  actualizar -> POST Envia el post de actualizacion y redirije al editar o listar
- Todas las rutas que retornen HTML para ser insertado en AJAX deberan 
- Todas las vistas tendran nombre en minuscula, si la entidad sera manejada por varios roles, la estructura de carpetas será la siguiente
  nombre_entidad
    nombre_rol_A
      listar.blade.php
      ver.blade.php
    nombre_rol_b
      listar.blade.php
      ver.blade.php
- Para variables y nombres de columnas en la BD se usará snake case (exceptuando PK de las tablas), por ejemplo
  lista_usuarios 
  cantidad_usuarios
  fecha_hora_creacion
- Las tablas de la base de datos tendran su nombre en minusculas y singular
  solicitud_fondos
- Las PK de todas las tablas usaran camel case con el nombre de la tabla, usando solo la 1ra palabra de la tabla 
  codSolicitud
  codRendicion
  codUsuario

- Para nombres de clases se usará PascalCase 
  SolicitudFondos
  RendicionGastos

- Para nombres de las funciones que una ruta invoca, se usará snake case

- En la medida de lo posible, para CRUDs y forms de documentos se usará el mismo archivo blade para crear y editar la entidad
- En las vistas no se debe usar código PHP a menos que sea estrictamente necesario

- Las rutas mostradas a usuarios estaran en snake case y los nombres de las rutas en laravel tambien 
- Si una ruta será llamada solo por su nombre publico y no por su nombre en laravel, no deberá tener nombre en laravel