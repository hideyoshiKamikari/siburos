<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class ModifyTipePelangganColumn extends Migration
{
    public function up()
    {
        $fields = [
            'tipe' => [
                'name' => 'tipe',
                'type' => 'ENUM',
                'constraint' => ['biasa', 'reseller', 'partai'],
                'null' => false,
                'default' => 'biasa',
            ],
        ];
        $this->forge->modifyColumn('pelanggan', $fields);
    }

    public function down()
    {
        $fields = [
            'tipe' => [
                'name' => 'tipe',
                'type' => 'VARCHAR',
                'constraint' => 255,
                'null' => false,
                'default' => 'biasa',
            ],
        ];
        $this->forge->modifyColumn('pelanggan', $fields);
    }
}