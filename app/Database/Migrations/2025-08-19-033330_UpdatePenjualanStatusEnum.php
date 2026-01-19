<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class UpdatePenjualanStatusEnum extends Migration
{
public function up()
{
    $this->db->query("ALTER TABLE penjualan MODIFY status ENUM('lunas', 'belum lunas') DEFAULT 'belum lunas'");
}


    public function down()
    {
        //
    }
}