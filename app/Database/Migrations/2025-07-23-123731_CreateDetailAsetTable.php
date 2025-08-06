<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateDetailAsetTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'kode_aset' => [
                'type'       => 'VARCHAR',
                'constraint' => 50,
            ],
            'nilai' => ['type' => 'INT'],
            'tanggal_beli' => ['type' => 'DATE'],
            'masa_manfaat'   => ['type' => 'INT', 'default' => 1],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('kode_aset', 'aset', 'kode_aset', 'CASCADE', 'CASCADE');
        $this->forge->createTable('detail_aset');
    }


    public function down()
    {
        //
    }
}
