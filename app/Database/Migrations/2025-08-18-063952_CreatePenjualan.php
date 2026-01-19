<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreatePenjualan extends Migration
{
public function up()
{
    $this->forge->addField([
        'id' => [
            'type'           => 'INT',
            'unsigned'       => true,
            'auto_increment' => true,
        ],
        'pelanggan_id' => [
            'type' => 'INT',
            'null' => false,
        ],
        'tanggal' => [
            'type' => 'DATE',
            'null' => false,
        ],
        'jumlah_telur' => [
            'type' => 'INT',
            'null' => false,
        ],
        'total_harga' => [
            'type'       => 'DECIMAL',
            'constraint' => '10,2',
            'null'       => false,
        ],
        'status' => [
            'type'       => 'ENUM',
            'constraint' => ['lunas', 'pending'],
            'default'    => 'pending',
        ],
        'keterangan' => [
            'type' => 'TEXT',
            'null' => true,
        ],
    ]);
    $this->forge->addKey('id', true);
    $this->forge->createTable('penjualan');
}

public function down()
{
    $this->forge->dropTable('penjualan');

}
}