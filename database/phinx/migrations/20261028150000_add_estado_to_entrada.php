<?php

use Phinx\Db\Adapter\MysqlAdapter;

/*
  Reemplaza entrada.activo por entrada.estado (publicado, solo_en_borrador, ocultar_en_borrador, inhabilitado)
  y agrega codEntradaOriginal para enlazar un borrador con la entrada que reemplazará.
*/
class AddEstadoToEntrada extends Phinx\Migration\AbstractMigration
{
    public function up()
    {
        $this->table('entrada')
            ->addColumn('estado', 'string', [
                'null' => false,
                'default' => 'publicado',
                'limit' => 30,
                'collation' => 'utf8mb4_general_ci',
                'encoding' => 'utf8mb4',
                'after' => 'tipo',
            ])
            ->addColumn('codEntradaOriginal', 'integer', [
                'null' => true,
                'default' => null,
                'limit' => MysqlAdapter::INT_REGULAR,
                'after' => 'codUsuarioCreador',
            ])
            ->save();

        $this->execute("UPDATE entrada SET estado = 'inhabilitado' WHERE activo IS NULL OR activo <> 1");

        $this->table('entrada')
            ->removeColumn('activo')
            ->save();
    }

    public function down()
    {
        $this->table('entrada')
            ->addColumn('activo', 'integer', [
                'null' => true,
                'default' => null,
                'limit' => MysqlAdapter::INT_TINY,
                'after' => 'tipo',
            ])
            ->save();

        $this->execute("UPDATE entrada SET activo = IF(estado IN ('publicado', 'ocultar_en_borrador'), 1, 0)");

        $this->table('entrada')
            ->removeColumn('estado')
            ->removeColumn('codEntradaOriginal')
            ->save();
    }
}
