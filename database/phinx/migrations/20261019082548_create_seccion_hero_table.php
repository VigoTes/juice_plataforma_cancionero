<?php

use Phinx\Db\Adapter\MysqlAdapter;

class CreateSeccionHeroTable extends Phinx\Migration\AbstractMigration
{
    public function change()
    {
        $this->table('seccion_hero', [
                'id' => false,
                'primary_key' => ['codSeccionHero'],
                'engine' => 'InnoDB',
                'encoding' => 'utf8mb4',
                'collation' => 'utf8mb4_general_ci',
                'comment' => '',
                'row_format' => 'DYNAMIC',
            ])
            ->addColumn('codSeccionHero', 'integer', [
                'null' => false,
                'limit' => MysqlAdapter::INT_REGULAR,
                'identity' => true,
            ])
            ->addColumn('codigo_unico', 'string', [
                'null' => false,
                'limit' => 50,
                'collation' => 'utf8mb4_general_ci',
                'encoding' => 'utf8mb4',
                'after' => 'codSeccionHero',
            ])
            ->addColumn('nombre', 'string', [
                'null' => false,
                'limit' => 100,
                'collation' => 'utf8mb4_general_ci',
                'encoding' => 'utf8mb4',
                'after' => 'codigo_unico',
            ])
            ->addColumn('descripcion', 'text', [
                'null' => true,
                'default' => null,
                'limit' => 65535,
                'collation' => 'utf8mb4_general_ci',
                'encoding' => 'utf8mb4',
                'after' => 'nombre',
            ])
            ->addColumn('datos_json', 'text', [
                'null' => true,
                'default' => null,
                'limit' => MysqlAdapter::TEXT_LONG,
                'collation' => 'utf8mb4_general_ci',
                'encoding' => 'utf8mb4',
                'after' => 'descripcion',
            ])
            ->addColumn('codArchivoDesktop', 'integer', [
                'null' => true,
                'default' => null,
                'limit' => MysqlAdapter::INT_REGULAR,
                'after' => 'datos_json',
            ])
            ->addColumn('codArchivoMobile', 'integer', [
                'null' => true,
                'default' => null,
                'limit' => MysqlAdapter::INT_REGULAR,
                'after' => 'codArchivoDesktop',
            ])
            ->addColumn('activo', 'integer', [
                'null' => false,
                'default' => '1',
                'limit' => MysqlAdapter::INT_TINY,
                'after' => 'codArchivoMobile',
            ])
            ->addIndex(['codigo_unico'], [
                'name' => 'idx_seccion_hero_codigo_unico',
                'unique' => true,
            ])
            ->create();
    }
}
