<?php

use Phinx\Db\Adapter\MysqlAdapter;

class DeleteTablasObsoletas extends Phinx\Migration\AbstractMigration
{
    public function change()
    {
        $this->table('archivo_limbo')->drop()->save();
        $this->table('categoria')->drop()->save();
        $this->table('correo_encolado')->drop()->save();
        $this->table('relacion_etiqueta_entrada')->drop()->save();
        $this->table('etiqueta')->drop()->save();
    }
}
