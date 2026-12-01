<?php

use Phinx\Db\Adapter\MysqlAdapter;

class AddAnioAndJsonToEntrada extends Phinx\Migration\AbstractMigration
{
    public function change()
    {
        $this->table('entrada', [
                'id' => false,
                'primary_key' => ['codEntrada'],
                'engine' => 'InnoDB',
                'encoding' => 'utf8mb4',
                'collation' => 'utf8mb4_general_ci',
                'comment' => '',
                'row_format' => 'DYNAMIC',
            ])
            ->addColumn('anio', 'integer', [
                'null' => true,
                'default' => null,
                'limit' => MysqlAdapter::INT_REGULAR,
                'after' => 'titulo',
            ])
            ->changeColumn('fh_creacion', 'date', [
                'null' => true,
                'default' => null,
                'after' => 'anio',
            ])
            ->changeColumn('slug', 'string', [
                'null' => false,
                'limit' => 150,
                'collation' => 'utf8mb4_general_ci',
                'encoding' => 'utf8mb4',
                'after' => 'fh_creacion',
            ])
            ->changeColumn('tipo', 'string', [
                'null' => true,
                'default' => null,
                'limit' => 30,
                'collation' => 'utf8mb4_general_ci',
                'encoding' => 'utf8mb4',
                'after' => 'slug',
            ])
            ->changeColumn('activo', 'integer', [
                'null' => true,
                'default' => null,
                'limit' => MysqlAdapter::INT_TINY,
                'after' => 'tipo',
            ])
            ->changeColumn('descripcion', 'text', [
                'null' => true,
                'default' => null,
                'limit' => 65535,
                'collation' => 'utf8mb4_general_ci',
                'encoding' => 'utf8mb4',
                'after' => 'activo',
            ])
            ->addColumn('datos_json', 'text', [
                'null' => true,
                'default' => null,
                'limit' => MysqlAdapter::TEXT_LONG,
                'collation' => 'utf8mb4_bin',
                'encoding' => 'utf8mb4',
                'after' => 'descripcion',
            ])
            ->changeColumn('codArchivoFoto', 'integer', [
                'null' => true,
                'default' => null,
                'limit' => MysqlAdapter::INT_REGULAR,
                'after' => 'datos_json',
            ])
            ->changeColumn('codUsuarioCreador', 'integer', [
                'null' => true,
                'default' => null,
                'limit' => MysqlAdapter::INT_REGULAR,
                'after' => 'codArchivoFoto',
            ])
            ->save();
        $this->table('foto_galeria', [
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
            ->addColumn('codEntrada', 'integer', [
                'null' => false,
                'default' => '0',
                'limit' => MysqlAdapter::INT_REGULAR,
                'after' => 'codFoto',
            ])
            ->addColumn('orden', 'integer', [
                'null' => false,
                'default' => '0',
                'limit' => MysqlAdapter::INT_REGULAR,
                'after' => 'codEntrada',
            ])
            ->addColumn('nombre', 'string', [
                'null' => false,
                'limit' => 100,
                'collation' => 'utf8mb4_general_ci',
                'encoding' => 'utf8mb4',
                'after' => 'orden',
            ])
            ->addColumn('activo', 'integer', [
                'null' => false,
                'limit' => MysqlAdapter::INT_TINY,
                'after' => 'nombre',
            ])
            ->addColumn('codArchivo', 'integer', [
                'null' => true,
                'default' => null,
                'limit' => MysqlAdapter::INT_REGULAR,
                'after' => 'activo',
            ])
            ->addIndex(['codEntrada'], [
                'name' => 'idx_fk_codEntrada',
                'unique' => false,
            ])
            ->create();
    }
}
