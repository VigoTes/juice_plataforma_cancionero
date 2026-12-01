<?php

use Phinx\Db\Adapter\MysqlAdapter;

class AddOrdenToEntrada extends Phinx\Migration\AbstractMigration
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
            ->addColumn('orden', 'integer', [
                'null' => true,
                'default' => '0',
                'limit' => MysqlAdapter::INT_REGULAR,
                'after' => 'anio',
            ])
            ->changeColumn('fh_creacion', 'date', [
                'null' => true,
                'default' => null,
                'after' => 'orden',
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
            ->changeColumn('datos_json', 'text', [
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
        $this->table('foto_entrada', [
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
                'limit' => MysqlAdapter::INT_REGULAR,
                'after' => 'codFoto',
            ])
            ->addColumn('nombre', 'string', [
                'null' => false,
                'limit' => 300,
                'collation' => 'utf8mb4_general_ci',
                'encoding' => 'utf8mb4',
                'after' => 'codEntrada',
            ])
            ->addColumn('orden', 'integer', [
                'null' => false,
                'default' => '1',
                'limit' => MysqlAdapter::INT_REGULAR,
                'after' => 'nombre',
            ])
            ->addColumn('activo', 'integer', [
                'null' => false,
                'default' => '1',
                'limit' => MysqlAdapter::INT_TINY,
                'after' => 'orden',
            ])
            ->addColumn('codArchivo', 'integer', [
                'null' => true,
                'default' => null,
                'limit' => MysqlAdapter::INT_REGULAR,
                'after' => 'activo',
            ])
            ->addIndex(['codEntrada'], [
                'name' => 'fk_foto_entrada_entrada',
                'unique' => false,
            ])
            ->addIndex(['codArchivo'], [
                'name' => 'fk_foto_entrada_archivo',
                'unique' => false,
            ])
            ->create();
    }
}
