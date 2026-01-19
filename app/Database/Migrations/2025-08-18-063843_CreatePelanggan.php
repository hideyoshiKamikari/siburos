<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreatePelanggan extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'             => ['type' => 'INT', 'auto_increment' => true],
            'nama'           => ['type' => 'VARCHAR', 'constraint' => 100],
            'alamat'         => ['type' => 'TEXT', 'null' => true],
            'kontak'         => ['type' => 'VARCHAR', 'constraint' => 20],
            'tanggal_daftar' => ['type' => 'DATE'],
            'tipe'           => [
                'type'       => 'ENUM',
                'constraint' => ['biasa', 'reseller'],
                'default'    => 'biasa',
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('pelanggan');
    }

    public function down()
    {
        $this->forge->dropTable('pelanggan');
    }
}