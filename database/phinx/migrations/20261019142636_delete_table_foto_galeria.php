<?php

use Phinx\Db\Adapter\MysqlAdapter;

class DeleteTableFotoGaleria extends Phinx\Migration\AbstractMigration
{
    public function change()
    {
        $this->table('foto_galeria')->drop()->save();
    }
}
