<?php

use Phinx\Db\Adapter\MysqlAdapter;

class InicialMigracion extends Phinx\Migration\AbstractMigration
{
    public function change()
    {
        $this->execute("ALTER DATABASE CHARACTER SET 'utf8mb4';");
        $this->execute("ALTER DATABASE COLLATE='utf8mb4_general_ci';");
        $this->table('logeo_historial', [
                'id' => false,
                'primary_key' => ['codLogeoHistorial'],
                'engine' => 'InnoDB',
                'encoding' => 'latin1',
                'collation' => 'latin1_swedish_ci',
                'comment' => '',
                'row_format' => 'DYNAMIC',
            ])
            ->addColumn('codLogeoHistorial', 'integer', [
                'null' => false,
                'limit' => MysqlAdapter::INT_REGULAR,
                'identity' => true,
            ])
            ->addColumn('codUsuario', 'integer', [
                'null' => false,
                'limit' => MysqlAdapter::INT_REGULAR,
                'after' => 'codLogeoHistorial',
            ])
            ->addColumn('fechaHoraLogeo', 'datetime', [
                'null' => false,
                'after' => 'codUsuario',
            ])
            ->addColumn('ipLogeo', 'string', [
                'null' => false,
                'limit' => 100,
                'collation' => 'latin1_swedish_ci',
                'encoding' => 'latin1',
                'after' => 'fechaHoraLogeo',
            ])
            ->addIndex(['codUsuario'], [
                'name' => 'relation_fk_logeo_and_usuario',
                'unique' => false,
            ])
            ->create();
        $this->table('error_sistema', [
                'id' => false,
                'primary_key' => ['codError'],
                'engine' => 'InnoDB',
                'encoding' => 'latin1',
                'collation' => 'latin1_swedish_ci',
                'comment' => '',
                'row_format' => 'DYNAMIC',
            ])
            ->addColumn('codError', 'integer', [
                'null' => false,
                'limit' => MysqlAdapter::INT_REGULAR,
                'identity' => true,
            ])
            ->addColumn('codUsuario', 'integer', [
                'null' => true,
                'default' => null,
                'limit' => MysqlAdapter::INT_REGULAR,
                'after' => 'codError',
            ])
            ->addColumn('controller', 'text', [
                'null' => false,
                'limit' => 65535,
                'collation' => 'latin1_swedish_ci',
                'encoding' => 'latin1',
                'after' => 'codUsuario',
            ])
            ->addColumn('fechaHora', 'datetime', [
                'null' => false,
                'after' => 'controller',
            ])
            ->addColumn('ip', 'string', [
                'null' => false,
                'limit' => 40,
                'collation' => 'latin1_swedish_ci',
                'encoding' => 'latin1',
                'after' => 'fechaHora',
            ])
            ->addColumn('descripcionError', 'text', [
                'null' => false,
                'limit' => MysqlAdapter::TEXT_MEDIUM,
                'collation' => 'utf8mb4_general_ci',
                'encoding' => 'utf8mb4',
                'after' => 'ip',
            ])
            ->addColumn('estadoError', 'integer', [
                'null' => false,
                'limit' => MysqlAdapter::INT_TINY,
                'after' => 'descripcionError',
            ])
            ->addColumn('razon', 'string', [
                'null' => true,
                'default' => null,
                'limit' => 200,
                'collation' => 'latin1_swedish_ci',
                'encoding' => 'latin1',
                'after' => 'estadoError',
            ])
            ->addColumn('solucion', 'string', [
                'null' => true,
                'default' => null,
                'limit' => 500,
                'collation' => 'latin1_swedish_ci',
                'encoding' => 'latin1',
                'after' => 'razon',
            ])
            ->addColumn('formulario', 'string', [
                'null' => false,
                'limit' => 3000,
                'collation' => 'latin1_swedish_ci',
                'encoding' => 'latin1',
                'after' => 'solucion',
            ])
            ->addColumn('fechaHoraSolucion', 'datetime', [
                'null' => true,
                'default' => null,
                'after' => 'formulario',
            ])
            ->addIndex(['codUsuario'], [
                'name' => 'relation_fk_errorhistorial_and_usuario',
                'unique' => false,
            ])
            ->create();
        $this->table('request_log', [
                'id' => false,
                'primary_key' => ['codRequest'],
                'engine' => 'InnoDB',
                'encoding' => 'utf8mb4',
                'collation' => 'utf8mb4_general_ci',
                'comment' => '',
                'row_format' => 'DYNAMIC',
            ])
            ->addColumn('codRequest', 'integer', [
                'null' => false,
                'limit' => MysqlAdapter::INT_REGULAR,
                'identity' => true,
            ])
            ->addColumn('ip', 'string', [
                'null' => false,
                'limit' => 50,
                'collation' => 'utf8mb4_general_ci',
                'encoding' => 'utf8mb4',
                'after' => 'codRequest',
            ])
            ->addColumn('codUsuario', 'integer', [
                'null' => false,
                'limit' => MysqlAdapter::INT_REGULAR,
                'after' => 'ip',
            ])
            ->addColumn('fechaHora', 'datetime', [
                'null' => false,
                'after' => 'codUsuario',
            ])
            ->addColumn('url', 'string', [
                'null' => false,
                'limit' => 200,
                'collation' => 'utf8mb4_general_ci',
                'encoding' => 'utf8mb4',
                'after' => 'fechaHora',
            ])
            ->addColumn('dispositivo', 'string', [
                'null' => false,
                'limit' => 50,
                'collation' => 'utf8mb4_general_ci',
                'encoding' => 'utf8mb4',
                'comment' => 'x',
                'after' => 'url',
            ])
            ->addColumn('sistema_operativo', 'string', [
                'null' => true,
                'default' => null,
                'limit' => 100,
                'collation' => 'utf8mb4_general_ci',
                'encoding' => 'utf8mb4',
                'after' => 'dispositivo',
            ])
            ->addColumn('query', 'text', [
                'null' => true,
                'default' => null,
                'limit' => MysqlAdapter::TEXT_LONG,
                'collation' => 'utf8mb4_general_ci',
                'encoding' => 'utf8mb4',
                'after' => 'sistema_operativo',
            ])
            ->addIndex(['ip'], [
                'name' => 'index_ip_visitapagina',
                'unique' => false,
            ])
            ->addIndex(['fechaHora'], [
                'name' => 'index_fechahora',
                'unique' => false,
            ])
            ->create();
        $this->table('relacion_rol_permiso', [
                'id' => false,
                'primary_key' => ['codRelacion'],
                'engine' => 'InnoDB',
                'encoding' => 'utf8mb4',
                'collation' => 'utf8mb4_general_ci',
                'comment' => '',
                'row_format' => 'DYNAMIC',
            ])
            ->addColumn('codRelacion', 'integer', [
                'null' => false,
                'limit' => MysqlAdapter::INT_REGULAR,
                'identity' => true,
            ])
            ->addColumn('codigo_permiso', 'string', [
                'null' => false,
                'limit' => 100,
                'collation' => 'utf8mb4_general_ci',
                'encoding' => 'utf8mb4',
                'after' => 'codRelacion',
            ])
            ->addColumn('codRol', 'integer', [
                'null' => false,
                'limit' => MysqlAdapter::INT_REGULAR,
                'after' => 'codigo_permiso',
            ])
            ->create();
        $this->table('usuario', [
                'id' => false,
                'primary_key' => ['codUsuario'],
                'engine' => 'InnoDB',
                'encoding' => 'utf8mb4',
                'collation' => 'utf8mb4_general_ci',
                'comment' => 'Esta tabla almacena los usuarios que usan el sistema (inicio de sesion), cada registro es una persona distinta y puede tener o no una cuenta de venta (correo gmail adburs ) asociado',
                'row_format' => 'DYNAMIC',
            ])
            ->addColumn('codUsuario', 'integer', [
                'null' => false,
                'limit' => MysqlAdapter::INT_REGULAR,
                'identity' => true,
            ])
            ->addColumn('password', 'string', [
                'null' => false,
                'limit' => 250,
                'collation' => 'utf8mb4_general_ci',
                'encoding' => 'utf8mb4',
                'after' => 'codUsuario',
            ])
            ->addColumn('nombres', 'string', [
                'null' => false,
                'limit' => 300,
                'collation' => 'utf8mb4_general_ci',
                'encoding' => 'utf8mb4',
                'after' => 'password',
            ])
            ->addColumn('apellidos', 'string', [
                'null' => false,
                'limit' => 300,
                'collation' => 'utf8mb4_general_ci',
                'encoding' => 'utf8mb4',
                'after' => 'nombres',
            ])
            ->addColumn('dni', 'char', [
                'null' => true,
                'default' => null,
                'limit' => 8,
                'collation' => 'utf8mb4_general_ci',
                'encoding' => 'utf8mb4',
                'after' => 'apellidos',
            ])
            ->addColumn('activo', 'integer', [
                'null' => false,
                'limit' => MysqlAdapter::INT_REGULAR,
                'after' => 'dni',
            ])
            ->addColumn('fechaHoraRegistro', 'datetime', [
                'null' => true,
                'default' => null,
                'after' => 'activo',
            ])
            ->addColumn('fechaDeBaja', 'date', [
                'null' => true,
                'default' => null,
                'after' => 'fechaHoraRegistro',
            ])
            ->addColumn('mostrarEnListas', 'integer', [
                'null' => false,
                'default' => '1',
                'limit' => MysqlAdapter::INT_TINY,
                'after' => 'fechaDeBaja',
            ])
            ->addColumn('isAdmin', 'integer', [
                'null' => false,
                'limit' => MysqlAdapter::INT_TINY,
                'after' => 'mostrarEnListas',
            ])
            ->addColumn('tipo_menu_lateral', 'string', [
                'null' => false,
                'limit' => 100,
                'collation' => 'utf8mb4_general_ci',
                'encoding' => 'utf8mb4',
                'comment' => 'determina si el menu lateral se renderiza por modulos o por roles, valores posibles modulos/roles',
                'after' => 'isAdmin',
            ])
            ->addColumn('codArchivoFoto', 'integer', [
                'null' => true,
                'default' => null,
                'limit' => MysqlAdapter::INT_REGULAR,
                'after' => 'tipo_menu_lateral',
            ])
            ->addColumn('menus_abiertos', 'text', [
                'null' => true,
                'default' => null,
                'limit' => 65535,
                'collation' => 'utf8mb4_general_ci',
                'encoding' => 'utf8mb4',
                'after' => 'codArchivoFoto',
            ])
            ->addColumn('email', 'string', [
                'null' => false,
                'limit' => 500,
                'collation' => 'utf8mb4_general_ci',
                'encoding' => 'utf8mb4',
                'after' => 'menus_abiertos',
            ])
            ->addColumn('saved_password', 'string', [
                'null' => true,
                'default' => null,
                'limit' => 500,
                'collation' => 'utf8mb4_general_ci',
                'encoding' => 'utf8mb4',
                'comment' => 'campo momentaneo para guardar la contraseña real mientras se tiene acceso sencillo al usuario',
                'after' => 'email',
            ])
            ->addColumn('activar_modo_oscuro', 'integer', [
                'null' => false,
                'limit' => MysqlAdapter::INT_TINY,
                'after' => 'saved_password',
            ])
            ->addColumn('menu_lateral_abierto', 'boolean', [
                'null' => true,
                'default' => '1',
                'limit' => MysqlAdapter::INT_TINY,
                'after' => 'activar_modo_oscuro',
            ])
            ->addColumn('codRol', 'integer', [
                'null' => false,
                'limit' => MysqlAdapter::INT_REGULAR,
                'after' => 'menu_lateral_abierto',
            ])
            ->addColumn('personal_token', 'string', [
                'null' => true,
                'default' => null,
                'limit' => 300,
                'collation' => 'utf8mb4_general_ci',
                'encoding' => 'utf8mb4',
                'after' => 'codRol',
            ])
            ->addIndex(['dni'], [
                'name' => 'unique_usuario_dni',
                'unique' => true,
            ])
            ->create();
        $this->table('operacion_log', [
                'id' => false,
                'primary_key' => ['codOperacion'],
                'engine' => 'InnoDB',
                'encoding' => 'utf8mb4',
                'collation' => 'utf8mb4_general_ci',
                'comment' => '',
                'row_format' => 'DYNAMIC',
            ])
            ->addColumn('codOperacion', 'integer', [
                'null' => false,
                'limit' => MysqlAdapter::INT_REGULAR,
                'identity' => true,
            ])
            ->addColumn('codUsuario', 'integer', [
                'null' => false,
                'limit' => MysqlAdapter::INT_REGULAR,
                'after' => 'codOperacion',
            ])
            ->addColumn('fecha_hora', 'datetime', [
                'null' => false,
                'after' => 'codUsuario',
            ])
            ->addColumn('entity_id', 'string', [
                'null' => false,
                'limit' => 200,
                'collation' => 'utf8mb4_general_ci',
                'encoding' => 'utf8mb4',
                'comment' => 'PK de la tabla con la que se relacion',
                'after' => 'fecha_hora',
            ])
            ->addColumn('tablename', 'string', [
                'null' => false,
                'limit' => 500,
                'collation' => 'utf8mb4_general_ci',
                'encoding' => 'utf8mb4',
                'comment' => 'nombre de la tabla en mysql con la que se relaciona',
                'after' => 'entity_id',
            ])
            ->addColumn('codigo_operacion', 'string', [
                'null' => false,
                'limit' => 200,
                'collation' => 'utf8mb4_general_ci',
                'encoding' => 'utf8mb4',
                'comment' => 'lo jalare de una tabla definida en php, sera por ejemplo \'crear\',\'actualizar\',\'subsanar\'',
                'after' => 'tablename',
            ])
            ->addColumn('codigo_rol', 'string', [
                'null' => false,
                'limit' => 100,
                'collation' => 'utf8mb4_general_ci',
                'encoding' => 'utf8mb4',
                'after' => 'codigo_operacion',
            ])
            ->addColumn('descripcion', 'text', [
                'null' => true,
                'default' => null,
                'limit' => 65535,
                'collation' => 'utf8mb4_general_ci',
                'encoding' => 'utf8mb4',
                'after' => 'codigo_rol',
            ])
            ->create();
        $this->table('rol', [
                'id' => false,
                'primary_key' => ['codRol'],
                'engine' => 'InnoDB',
                'encoding' => 'utf8mb4',
                'collation' => 'utf8mb4_general_ci',
                'comment' => '',
                'row_format' => 'DYNAMIC',
            ])
            ->addColumn('codRol', 'integer', [
                'null' => false,
                'limit' => MysqlAdapter::INT_REGULAR,
                'identity' => true,
            ])
            ->addColumn('nombre', 'string', [
                'null' => false,
                'limit' => 100,
                'collation' => 'utf8mb4_general_ci',
                'encoding' => 'utf8mb4',
                'after' => 'codRol',
            ])
            ->addColumn('fh_creacion', 'datetime', [
                'null' => false,
                'after' => 'nombre',
            ])
            ->addColumn('codUsuarioCreador', 'integer', [
                'null' => false,
                'limit' => MysqlAdapter::INT_REGULAR,
                'after' => 'fh_creacion',
            ])
            ->create();
        $this->table('enlace_cancion', [
                'id' => false,
                'primary_key' => ['codEnlace'],
                'engine' => 'InnoDB',
                'encoding' => 'utf8mb4',
                'collation' => 'utf8mb4_general_ci',
                'comment' => '',
                'row_format' => 'DYNAMIC',
            ])
            ->addColumn('codEnlace', 'integer', [
                'null' => false,
                'limit' => MysqlAdapter::INT_REGULAR,
                'identity' => true,
            ])
            ->addColumn('codCancion', 'integer', [
                'null' => false,
                'limit' => MysqlAdapter::INT_REGULAR,
                'after' => 'codEnlace',
            ])
            ->addColumn('plataforma', 'string', [
                'null' => false,
                'limit' => 30,
                'collation' => 'utf8mb4_general_ci',
                'encoding' => 'utf8mb4',
                'comment' => 'youtube | spotify | apple_music | instagram | otro',
                'after' => 'codCancion',
            ])
            ->addColumn('nombre', 'string', [
                'null' => true,
                'default' => null,
                'limit' => 100,
                'collation' => 'utf8mb4_general_ci',
                'encoding' => 'utf8mb4',
                'comment' => 'texto del botón si es otro; si no, el de la plataforma',
                'after' => 'plataforma',
            ])
            ->addColumn('texto_accion', 'string', [
                'null' => true,
                'default' => null,
                'limit' => 50,
                'collation' => 'utf8mb4_general_ci',
                'encoding' => 'utf8mb4',
                'comment' => 'Ej: Ver videolyric, Escuchar',
                'after' => 'nombre',
            ])
            ->addColumn('url', 'string', [
                'null' => false,
                'limit' => 500,
                'collation' => 'utf8mb4_general_ci',
                'encoding' => 'utf8mb4',
                'after' => 'texto_accion',
            ])
            ->addColumn('orden', 'integer', [
                'null' => false,
                'default' => '0',
                'limit' => MysqlAdapter::INT_REGULAR,
                'after' => 'url',
            ])
            ->addIndex(['codCancion'], [
                'name' => 'idx_enlace_cancion',
                'unique' => false,
            ])
            ->create();
        $this->table('job', [
                'id' => false,
                'primary_key' => ['codJob'],
                'engine' => 'InnoDB',
                'encoding' => 'utf8mb4',
                'collation' => 'utf8mb4_general_ci',
                'comment' => '',
                'row_format' => 'DYNAMIC',
            ])
            ->addColumn('codJob', 'integer', [
                'null' => false,
                'limit' => MysqlAdapter::INT_REGULAR,
                'identity' => true,
            ])
            ->addColumn('nombre', 'string', [
                'null' => false,
                'limit' => 100,
                'collation' => 'utf8mb4_general_ci',
                'encoding' => 'utf8mb4',
                'after' => 'codJob',
            ])
            ->addColumn('descripcion', 'string', [
                'null' => false,
                'limit' => 1000,
                'collation' => 'utf8mb4_general_ci',
                'encoding' => 'utf8mb4',
                'after' => 'nombre',
            ])
            ->addColumn('functionName', 'string', [
                'null' => false,
                'limit' => 100,
                'collation' => 'utf8mb4_general_ci',
                'encoding' => 'utf8mb4',
                'after' => 'descripcion',
            ])
            ->addColumn('fechaHoraCreacion', 'datetime', [
                'null' => false,
                'after' => 'functionName',
            ])
            ->addColumn('fechaHoraEjecucion', 'datetime', [
                'null' => true,
                'default' => null,
                'after' => 'fechaHoraCreacion',
            ])
            ->addColumn('ejecutado', 'integer', [
                'null' => false,
                'limit' => MysqlAdapter::INT_REGULAR,
                'after' => 'fechaHoraEjecucion',
            ])
            ->addIndex(['nombre'], [
                'name' => 'nombre_unico',
                'unique' => true,
            ])
            ->create();
        $this->table('version_cancion', [
                'id' => false,
                'primary_key' => ['codVersion'],
                'engine' => 'InnoDB',
                'encoding' => 'utf8mb4',
                'collation' => 'utf8mb4_general_ci',
                'comment' => '',
                'row_format' => 'DYNAMIC',
            ])
            ->addColumn('codVersion', 'integer', [
                'null' => false,
                'limit' => MysqlAdapter::INT_REGULAR,
                'identity' => true,
            ])
            ->addColumn('codCancion', 'integer', [
                'null' => false,
                'limit' => MysqlAdapter::INT_REGULAR,
                'after' => 'codVersion',
            ])
            ->addColumn('nombre', 'string', [
                'null' => false,
                'limit' => 150,
                'collation' => 'utf8mb4_general_ci',
                'encoding' => 'utf8mb4',
                'comment' => 'Ej: Demo voz y guitarra',
                'after' => 'codCancion',
            ])
            ->addColumn('descripcion', 'string', [
                'null' => true,
                'default' => null,
                'limit' => 500,
                'collation' => 'utf8mb4_general_ci',
                'encoding' => 'utf8mb4',
                'comment' => 'qué cambia en esta versión',
                'after' => 'nombre',
            ])
            ->addColumn('archivo', 'string', [
                'null' => false,
                'limit' => 300,
                'collation' => 'utf8mb4_general_ci',
                'encoding' => 'utf8mb4',
                'comment' => 'ruta relativa del MP3 dentro de public/media/cancionero',
                'after' => 'descripcion',
            ])
            ->addColumn('duracion_seg', 'integer', [
                'null' => true,
                'default' => null,
                'limit' => MysqlAdapter::INT_REGULAR,
                'after' => 'archivo',
            ])
            ->addColumn('fecha_grabacion', 'date', [
                'null' => true,
                'default' => null,
                'after' => 'duracion_seg',
            ])
            ->addColumn('es_principal', 'integer', [
                'null' => false,
                'default' => '0',
                'limit' => MysqlAdapter::INT_TINY,
                'comment' => 'la que suena al abrir la ficha',
                'after' => 'fecha_grabacion',
            ])
            ->addColumn('visible', 'integer', [
                'null' => false,
                'default' => '1',
                'limit' => MysqlAdapter::INT_TINY,
                'comment' => 'para ocultar un demo sin borrarlo',
                'after' => 'es_principal',
            ])
            ->addColumn('orden', 'integer', [
                'null' => false,
                'default' => '0',
                'limit' => MysqlAdapter::INT_REGULAR,
                'after' => 'visible',
            ])
            ->addIndex(['codCancion'], [
                'name' => 'idx_version_cancion',
                'unique' => false,
            ])
            ->create();
        $this->table('parametro_sistema', [
                'id' => false,
                'primary_key' => ['codigo'],
                'engine' => 'InnoDB',
                'encoding' => 'utf8mb4',
                'collation' => 'utf8mb4_general_ci',
                'comment' => '',
                'row_format' => 'DYNAMIC',
            ])
            ->addColumn('codigo', 'string', [
                'null' => false,
                'limit' => 200,
                'collation' => 'utf8mb4_general_ci',
                'encoding' => 'utf8mb4',
            ])
            ->addColumn('valor', 'string', [
                'null' => false,
                'limit' => 1000,
                'collation' => 'utf8mb4_general_ci',
                'encoding' => 'utf8mb4',
                'after' => 'codigo',
            ])
            ->addColumn('fecha_hora_creacion', 'datetime', [
                'null' => false,
                'after' => 'valor',
            ])
            ->addColumn('modulo', 'string', [
                'null' => false,
                'limit' => 100,
                'collation' => 'utf8mb4_general_ci',
                'encoding' => 'utf8mb4',
                'comment' => 'se define en codigo pero lo pongo aqui tambn porque me ayuda a agruparlos',
                'after' => 'fecha_hora_creacion',
            ])
            ->create();
        $this->table('notificacion', [
                'id' => false,
                'primary_key' => ['codNotificacion'],
                'engine' => 'InnoDB',
                'encoding' => 'utf8mb4',
                'collation' => 'utf8mb4_general_ci',
                'comment' => '',
                'row_format' => 'DYNAMIC',
            ])
            ->addColumn('codNotificacion', 'integer', [
                'null' => false,
                'limit' => MysqlAdapter::INT_REGULAR,
                'identity' => true,
            ])
            ->addColumn('descripcion', 'string', [
                'null' => false,
                'limit' => 100,
                'collation' => 'utf8mb4_general_ci',
                'encoding' => 'utf8mb4',
                'after' => 'codNotificacion',
            ])
            ->addColumn('visto', 'integer', [
                'null' => false,
                'limit' => MysqlAdapter::INT_TINY,
                'after' => 'descripcion',
            ])
            ->addColumn('link', 'string', [
                'null' => false,
                'limit' => 200,
                'collation' => 'utf8mb4_general_ci',
                'encoding' => 'utf8mb4',
                'after' => 'visto',
            ])
            ->addColumn('tipo', 'string', [
                'null' => false,
                'limit' => 50,
                'collation' => 'utf8mb4_general_ci',
                'encoding' => 'utf8mb4',
                'after' => 'link',
            ])
            ->addColumn('codUsuario', 'integer', [
                'null' => false,
                'limit' => MysqlAdapter::INT_REGULAR,
                'after' => 'tipo',
            ])
            ->addColumn('fechaHoraCreacion', 'datetime', [
                'null' => false,
                'after' => 'codUsuario',
            ])
            ->addColumn('fechaHoraVisto', 'datetime', [
                'null' => true,
                'default' => null,
                'after' => 'fechaHoraCreacion',
            ])
            ->create();
        $this->table('cancion', [
                'id' => false,
                'primary_key' => ['codCancion'],
                'engine' => 'InnoDB',
                'encoding' => 'utf8mb4',
                'collation' => 'utf8mb4_general_ci',
                'comment' => '',
                'row_format' => 'DYNAMIC',
            ])
            ->addColumn('codCancion', 'integer', [
                'null' => false,
                'limit' => MysqlAdapter::INT_REGULAR,
                'identity' => true,
            ])
            ->addColumn('titulo', 'string', [
                'null' => false,
                'limit' => 200,
                'collation' => 'utf8mb4_general_ci',
                'encoding' => 'utf8mb4',
                'after' => 'codCancion',
            ])
            ->addColumn('slug', 'string', [
                'null' => false,
                'limit' => 200,
                'collation' => 'utf8mb4_general_ci',
                'encoding' => 'utf8mb4',
                'comment' => 'para la URL: /cancion/canto',
                'after' => 'titulo',
            ])
            ->addColumn('estado', 'string', [
                'null' => false,
                'default' => 'inedita',
                'limit' => 20,
                'collation' => 'utf8mb4_general_ci',
                'encoding' => 'utf8mb4',
                'comment' => 'inedita | publicada (si ya salió en plataformas)',
                'after' => 'slug',
            ])
            ->addColumn('visible', 'integer', [
                'null' => false,
                'default' => '0',
                'limit' => MysqlAdapter::INT_TINY,
                'comment' => 'si aparece en la web pública',
                'after' => 'estado',
            ])
            ->addColumn('descripcion_corta', 'string', [
                'null' => true,
                'default' => null,
                'limit' => 300,
                'collation' => 'utf8mb4_general_ci',
                'encoding' => 'utf8mb4',
                'comment' => 'texto del listado y de la vista previa al compartir',
                'after' => 'visible',
            ])
            ->addColumn('resena', 'text', [
                'null' => true,
                'default' => null,
                'limit' => 65535,
                'collation' => 'utf8mb4_general_ci',
                'encoding' => 'utf8mb4',
                'comment' => 'Sobre la canción. Texto plano: ## subtítulo, - viñeta, **negrita**',
                'after' => 'descripcion_corta',
            ])
            ->addColumn('cita', 'text', [
                'null' => true,
                'default' => null,
                'limit' => 65535,
                'collation' => 'utf8mb4_general_ci',
                'encoding' => 'utf8mb4',
                'comment' => 'fragmento destacado de la letra',
                'after' => 'resena',
            ])
            ->addColumn('letra', 'text', [
                'null' => true,
                'default' => null,
                'limit' => 65535,
                'collation' => 'utf8mb4_general_ci',
                'encoding' => 'utf8mb4',
                'comment' => 'estrofas separadas por una línea en blanco',
                'after' => 'cita',
            ])
            ->addColumn('acordes', 'text', [
                'null' => true,
                'default' => null,
                'limit' => 65535,
                'collation' => 'utf8mb4_general_ci',
                'encoding' => 'utf8mb4',
                'comment' => 'acordes encima de la letra, en monoespaciado',
                'after' => 'letra',
            ])
            ->addColumn('tonalidad', 'string', [
                'null' => true,
                'default' => null,
                'limit' => 20,
                'collation' => 'utf8mb4_general_ci',
                'encoding' => 'utf8mb4',
                'after' => 'acordes',
            ])
            ->addColumn('creditos', 'text', [
                'null' => true,
                'default' => null,
                'limit' => 65535,
                'collation' => 'utf8mb4_general_ci',
                'encoding' => 'utf8mb4',
                'comment' => 'una línea por dato: Etiqueta: Valor',
                'after' => 'tonalidad',
            ])
            ->addColumn('portada', 'string', [
                'null' => true,
                'default' => null,
                'limit' => 300,
                'collation' => 'utf8mb4_general_ci',
                'encoding' => 'utf8mb4',
                'comment' => 'ruta relativa dentro de public/media/cancionero',
                'after' => 'creditos',
            ])
            ->addColumn('portada_alt', 'string', [
                'null' => true,
                'default' => null,
                'limit' => 500,
                'collation' => 'utf8mb4_general_ci',
                'encoding' => 'utf8mb4',
                'comment' => 'descripción de la portada para lectores de pantalla',
                'after' => 'portada',
            ])
            ->addColumn('fecha_lanzamiento', 'date', [
                'null' => true,
                'default' => null,
                'after' => 'portada_alt',
            ])
            ->addColumn('orden', 'integer', [
                'null' => false,
                'default' => '0',
                'limit' => MysqlAdapter::INT_REGULAR,
                'after' => 'fecha_lanzamiento',
            ])
            ->addColumn('fh_creacion', 'datetime', [
                'null' => true,
                'default' => null,
                'after' => 'orden',
            ])
            ->addColumn('codUsuarioCreador', 'integer', [
                'null' => true,
                'default' => null,
                'limit' => MysqlAdapter::INT_REGULAR,
                'after' => 'fh_creacion',
            ])
            ->addIndex(['slug'], [
                'name' => 'unique_cancion_slug',
                'unique' => true,
            ])
            ->create();
        $this->table('archivo_general', [
                'id' => false,
                'primary_key' => ['codArchivo'],
                'engine' => 'InnoDB',
                'encoding' => 'utf8mb4',
                'collation' => 'utf8mb4_general_ci',
                'comment' => '',
                'row_format' => 'DYNAMIC',
            ])
            ->addColumn('codArchivo', 'integer', [
                'null' => false,
                'limit' => MysqlAdapter::INT_REGULAR,
                'identity' => true,
            ])
            ->addColumn('nombreAparente', 'string', [
                'null' => false,
                'limit' => 300,
                'collation' => 'utf8mb4_general_ci',
                'encoding' => 'utf8mb4',
                'after' => 'codArchivo',
            ])
            ->addColumn('nombreGuardado', 'string', [
                'null' => false,
                'limit' => 300,
                'collation' => 'utf8mb4_general_ci',
                'encoding' => 'utf8mb4',
                'after' => 'nombreAparente',
            ])
            ->addColumn('tabla', 'string', [
                'null' => false,
                'limit' => 50,
                'collation' => 'utf8mb4_general_ci',
                'encoding' => 'utf8mb4',
                'comment' => 'nombre de la tabla con la que se vinculó este registro',
                'after' => 'nombreGuardado',
            ])
            ->addColumn('secret_code', 'string', [
                'null' => false,
                'limit' => 50,
                'collation' => 'utf8mb4_general_ci',
                'encoding' => 'utf8mb4',
                'comment' => 'alfanum 12 char \'000512_A3K5E\' se usa publicamente en el front para identificar a un archivo general y poder descargarlo',
                'after' => 'tabla',
            ])
            ->addColumn('size_bytes', 'integer', [
                'null' => false,
                'limit' => MysqlAdapter::INT_BIG,
                'after' => 'secret_code',
            ])
            ->addColumn('fecha_hora_creacion', 'datetime', [
                'null' => true,
                'default' => null,
                'after' => 'size_bytes',
            ])
            ->addColumn('codUsuarioCreador', 'integer', [
                'null' => false,
                'limit' => MysqlAdapter::INT_REGULAR,
                'after' => 'fecha_hora_creacion',
            ])
            ->addColumn('columna', 'string', [
                'null' => false,
                'limit' => 200,
                'collation' => 'utf8mb4_general_ci',
                'encoding' => 'utf8mb4',
                'comment' => 'nombre de la columna en la tabla con la que se vinculó este registro',
                'after' => 'codUsuarioCreador',
            ])
            ->create();
        $this->table('filtro_usuario', [
                'id' => false,
                'primary_key' => ['codFiltro'],
                'engine' => 'InnoDB',
                'encoding' => 'utf8mb4',
                'collation' => 'utf8mb4_general_ci',
                'comment' => '',
                'row_format' => 'DYNAMIC',
            ])
            ->addColumn('codFiltro', 'integer', [
                'null' => false,
                'limit' => MysqlAdapter::INT_BIG,
                'signed' => false,
                'identity' => true,
            ])
            ->addColumn('codUsuario', 'integer', [
                'null' => false,
                'limit' => MysqlAdapter::INT_REGULAR,
                'after' => 'codFiltro',
            ])
            ->addColumn('ruta_listado', 'string', [
                'null' => false,
                'limit' => 255,
                'collation' => 'utf8mb4_general_ci',
                'encoding' => 'utf8mb4',
                'after' => 'codUsuario',
            ])
            ->addColumn('filtros', 'text', [
                'null' => false,
                'limit' => 65535,
                'collation' => 'utf8mb4_general_ci',
                'encoding' => 'utf8mb4',
                'after' => 'ruta_listado',
            ])
            ->addIndex(['codUsuario'], [
                'name' => 'fk_filtro_usuario_user',
                'unique' => false,
            ])
            ->create();
    }
}
