<?php

use Phinx\Db\Adapter\MysqlAdapter;

class X extends Phinx\Migration\AbstractMigration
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
                'comment' => 'hbkjbkjbkj',
                'after' => 'anio',
            ])
            ->save();
    }
}
