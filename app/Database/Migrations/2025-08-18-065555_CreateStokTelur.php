<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateStokTelur extends Migration
{
public function up()
{
    $this->forge->addField([
        'id' => [
            'type'           => 'INT',
            'unsigned'       => true,
            'auto_increment' => true,
        ],
        'tanggal' => [
            'type' => 'DATE',
            'null' => false,
        ],
        'jenis' => [
            'type'       => 'ENUM',
            'constraint' => ['masuk', 'keluar'],
            'default'    => 'masuk',
        ],
        'jumlah' => [
            'type' => 'INT',
            'null' => false,
        ],
        'keterangan' => [
            'type' => 'TEXT',
            'null' => true,
        ],
    ]);
    $this->forge->addKey('id', true);
    $this->forge->createTable('stok_telur');
}

public function down()
{
    $this->forge->dropTable('stok_telur');

}}