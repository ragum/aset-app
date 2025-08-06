<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateAsetTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'kode_aset' => [
                'type'       => 'VARCHAR',
                'constraint' => 50,
            ],
            'nama_aset'  => ['type' => 'VARCHAR', 'constraint' => 100],
            'kategori'   => ['type' => 'VARCHAR', 'constraint' => 50],
            'lokasi'     => ['type' => 'VARCHAR', 'constraint' => 100],
            'kondisi'    => ['type' => 'VARCHAR', 'constraint' => 50],
            'foto'       => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('kode_aset', true); // primary key
        $this->forge->createTable('aset');
    }

    public function down()
    {
        //
    }
}
