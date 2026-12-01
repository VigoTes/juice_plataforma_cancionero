<?php

use Phinx\Db\Adapter\MysqlAdapter;

class ModidyColumnNombreFromFotoEntrada extends Phinx\Migration\AbstractMigration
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
            ->changeColumn('orden', 'integer', [
                'null' => true,
                'default' => '0',
                'limit' => MysqlAdapter::INT_REGULAR,
                'after' => 'anio',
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
            ->changeColumn('nombre', 'string', [
                'null' => true,
                'default' => null,
                'limit' => 300,
                'collation' => 'utf8mb4_general_ci',
                'encoding' => 'utf8mb4',
                'after' => 'codEntrada',
            ])
            ->save();
    }
}
