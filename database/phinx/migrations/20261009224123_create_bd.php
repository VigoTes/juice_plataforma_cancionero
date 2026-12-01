<?php

use Phinx\Db\Adapter\MysqlAdapter;

class CreateBD extends Phinx\Migration\AbstractMigration
{
    public function change()
    {
        $this->execute("ALTER DATABASE CHARACTER SET 'utf8mb4';");
        $this->execute("ALTER DATABASE COLLATE='utf8mb4_general_ci';");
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
        $this->table('archivo_limbo', [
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
            ->addColumn('codArchivoGeneral', 'integer', [
                'null' => false,
                'limit' => MysqlAdapter::INT_REGULAR,
                'after' => 'codArchivo',
            ])
            ->addColumn('codUsuario', 'integer', [
                'null' => false,
                'limit' => MysqlAdapter::INT_REGULAR,
                'after' => 'codArchivoGeneral',
            ])
            ->create();
        $this->table('carousel', [
                'id' => false,
                'primary_key' => ['codCarousel'],
                'engine' => 'InnoDB',
                'encoding' => 'utf8mb4',
                'collation' => 'utf8mb4_general_ci',
                'comment' => '',
                'row_format' => 'DYNAMIC',
            ])
            ->addColumn('codCarousel', 'integer', [
                'null' => false,
                'limit' => MysqlAdapter::INT_REGULAR,
                'identity' => true,
            ])
            ->addColumn('codigo_unico', 'string', [
                'null' => false,
                'limit' => 50,
                'collation' => 'utf8mb4_general_ci',
                'encoding' => 'utf8mb4',
                'after' => 'codCarousel',
            ])
            ->addColumn('nombre', 'string', [
                'null' => false,
                'limit' => 100,
                'collation' => 'utf8mb4_general_ci',
                'encoding' => 'utf8mb4',
                'after' => 'codigo_unico',
            ])
            ->addColumn('activo', 'integer', [
                'null' => false,
                'default' => '1',
                'limit' => MysqlAdapter::INT_TINY,
                'after' => 'nombre',
            ])
            ->addIndex(['codigo_unico'], [
                'name' => 'idx_codigo_unico',
                'unique' => true,
            ])
            ->create();
        $this->table('categoria', [
                'id' => false,
                'primary_key' => ['codCategoria'],
                'engine' => 'InnoDB',
                'encoding' => 'utf8mb4',
                'collation' => 'utf8mb4_general_ci',
                'comment' => 'Categorías de las entradas',
                'row_format' => 'DYNAMIC',
            ])
            ->addColumn('codCategoria', 'integer', [
                'null' => false,
                'limit' => MysqlAdapter::INT_REGULAR,
                'identity' => true,
            ])
            ->addColumn('codigo_unico', 'string', [
                'null' => true,
                'default' => null,
                'limit' => 50,
                'collation' => 'utf8mb4_general_ci',
                'encoding' => 'utf8mb4',
                'after' => 'codCategoria',
            ])
            ->addColumn('nombre', 'string', [
                'null' => false,
                'limit' => 200,
                'collation' => 'utf8mb4_general_ci',
                'encoding' => 'utf8mb4',
                'after' => 'codigo_unico',
            ])
            ->addIndex(['nombre'], [
                'name' => 'unique_categoria_nombre',
                'unique' => true,
            ])
            ->create();
        $this->table('correo_encolado', [
                'id' => false,
                'primary_key' => ['codCorreo'],
                'engine' => 'InnoDB',
                'encoding' => 'utf8mb4',
                'collation' => 'utf8mb4_general_ci',
                'comment' => '',
                'row_format' => 'DYNAMIC',
            ])
            ->addColumn('codCorreo', 'integer', [
                'null' => false,
                'limit' => MysqlAdapter::INT_REGULAR,
                'identity' => true,
            ])
            ->addColumn('asunto', 'text', [
                'null' => false,
                'limit' => 65535,
                'collation' => 'utf8mb4_general_ci',
                'encoding' => 'utf8mb4',
                'after' => 'codCorreo',
            ])
            ->addColumn('contenido', 'text', [
                'null' => false,
                'limit' => 65535,
                'collation' => 'utf8mb4_general_ci',
                'encoding' => 'utf8mb4',
                'comment' => 'texto, no html',
                'after' => 'asunto',
            ])
            ->addColumn('fechaHoraCreacion', 'datetime', [
                'null' => false,
                'after' => 'contenido',
            ])
            ->addColumn('fechaHoraEnvio', 'datetime', [
                'null' => true,
                'default' => null,
                'after' => 'fechaHoraCreacion',
            ])
            ->addColumn('enviado', 'integer', [
                'null' => false,
                'limit' => MysqlAdapter::INT_TINY,
                'after' => 'fechaHoraEnvio',
            ])
            ->addColumn('log_error', 'text', [
                'null' => true,
                'default' => null,
                'limit' => 65535,
                'collation' => 'utf8mb4_general_ci',
                'encoding' => 'utf8mb4',
                'after' => 'enviado',
            ])
            ->addColumn('codUsuarioDestino', 'integer', [
                'null' => true,
                'default' => null,
                'limit' => MysqlAdapter::INT_REGULAR,
                'comment' => 'puede ser nulo porque el correo puede ser para un externo al sistema',
                'after' => 'log_error',
            ])
            ->addColumn('correo_destino', 'string', [
                'null' => false,
                'limit' => 500,
                'collation' => 'utf8mb4_general_ci',
                'encoding' => 'utf8mb4',
                'after' => 'codUsuarioDestino',
            ])
            ->create();
        $this->table('entrada', [
                'id' => false,
                'primary_key' => ['codEntrada'],
                'engine' => 'InnoDB',
                'encoding' => 'utf8mb4',
                'collation' => 'utf8mb4_general_ci',
                'comment' => '',
                'row_format' => 'DYNAMIC',
            ])
            ->addColumn('codEntrada', 'integer', [
                'null' => false,
                'limit' => MysqlAdapter::INT_REGULAR,
                'identity' => true,
            ])
            ->addColumn('titulo', 'string', [
                'null' => true,
                'default' => null,
                'limit' => 300,
                'collation' => 'utf8mb4_general_ci',
                'encoding' => 'utf8mb4',
                'after' => 'codEntrada',
            ])
            ->addColumn('fh_creacion', 'date', [
                'null' => true,
                'default' => null,
                'after' => 'titulo',
            ])
            ->addColumn('slug', 'string', [
                'null' => false,
                'limit' => 150,
                'collation' => 'utf8mb4_general_ci',
                'encoding' => 'utf8mb4',
                'after' => 'fh_creacion',
            ])
            ->addColumn('tipo', 'string', [
                'null' => true,
                'default' => null,
                'limit' => 30,
                'collation' => 'utf8mb4_general_ci',
                'encoding' => 'utf8mb4',
                'after' => 'slug',
            ])
            ->addColumn('activo', 'integer', [
                'null' => true,
                'default' => null,
                'limit' => MysqlAdapter::INT_TINY,
                'after' => 'tipo',
            ])
            ->addColumn('descripcion', 'text', [
                'null' => true,
                'default' => null,
                'limit' => 65535,
                'collation' => 'utf8mb4_general_ci',
                'encoding' => 'utf8mb4',
                'after' => 'activo',
            ])
            ->addColumn('codArchivoFoto', 'integer', [
                'null' => true,
                'default' => null,
                'limit' => MysqlAdapter::INT_REGULAR,
                'after' => 'descripcion',
            ])
            ->addColumn('codUsuarioCreador', 'integer', [
                'null' => true,
                'default' => null,
                'limit' => MysqlAdapter::INT_REGULAR,
                'after' => 'codArchivoFoto',
            ])
            ->create();
        $this->table('etiqueta', [
                'id' => false,
                'primary_key' => ['codEtiqueta'],
                'engine' => 'InnoDB',
                'encoding' => 'utf8mb4',
                'collation' => 'utf8mb4_general_ci',
                'comment' => '',
                'row_format' => 'DYNAMIC',
            ])
            ->addColumn('codEtiqueta', 'integer', [
                'null' => false,
                'limit' => MysqlAdapter::INT_REGULAR,
                'identity' => true,
            ])
            ->addColumn('nombre', 'string', [
                'null' => false,
                'limit' => 100,
                'collation' => 'utf8mb4_general_ci',
                'encoding' => 'utf8mb4',
                'after' => 'codEtiqueta',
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
        $this->table('foto_carousel', [
                'id' => false,
                'primary_key' => ['codFoto'],
                'engine' => 'InnoDB',
                'encoding' => 'utf8mb4',
                'collation' => 'utf8mb4_general_ci',
                'comment' => '',
                'row_format' => 'DYNAMIC',
            ])
            ->addColumn('codFoto', 'integer', [
                'null' => false,
                'limit' => MysqlAdapter::INT_REGULAR,
                'identity' => true,
            ])
            ->addColumn('codCarousel', 'integer', [
                'null' => false,
                'default' => '0',
                'limit' => MysqlAdapter::INT_REGULAR,
                'after' => 'codFoto',
            ])
            ->addColumn('orden', 'integer', [
                'null' => false,
                'default' => '0',
                'limit' => MysqlAdapter::INT_REGULAR,
                'after' => 'codCarousel',
            ])
            ->addColumn('nombre', 'string', [
                'null' => false,
                'limit' => 100,
                'collation' => 'utf8mb4_general_ci',
                'encoding' => 'utf8mb4',
                'after' => 'orden',
            ])
            ->addColumn('url', 'string', [
                'null' => true,
                'default' => null,
                'limit' => 100,
                'collation' => 'utf8mb4_general_ci',
                'encoding' => 'utf8mb4',
                'after' => 'nombre',
            ])
            ->addColumn('activo', 'integer', [
                'null' => false,
                'limit' => MysqlAdapter::INT_TINY,
                'after' => 'url',
            ])
            ->addColumn('codArchivoDesktop', 'integer', [
                'null' => true,
                'default' => null,
                'limit' => MysqlAdapter::INT_REGULAR,
                'after' => 'activo',
            ])
            ->addIndex(['codCarousel'], [
                'name' => 'idx_fk_codCarousel',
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
        $this->table('relacion_etiqueta_entrada', [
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
            ->addColumn('codEntrada', 'integer', [
                'null' => false,
                'limit' => MysqlAdapter::INT_REGULAR,
                'after' => 'codRelacion',
            ])
            ->addColumn('codEtiqueta', 'integer', [
                'null' => false,
                'limit' => MysqlAdapter::INT_REGULAR,
                'after' => 'codEntrada',
            ])
            ->addIndex(['codEntrada', 'codEtiqueta'], [
                'name' => 'uq_entrada_etiqueta',
                'unique' => true,
            ])
            ->addIndex(['codEtiqueta'], [
                'name' => 'FK_etiqueta',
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
    }
}
