<?php

namespace App\Models;

use CodeIgniter\Model;

class StokTelurModel extends Model
{
    protected $table = 'stok_telur';
    protected $primaryKey = 'id';
    protected $allowedFields = ['tanggal', 'jenis', 'jumlah', 'keterangan'];

    // Fungsi hitung stok sisa
    public function getStokSisa()
    {
        $builder = $this->builder();

        $builder->selectSum("CASE WHEN jenis = 'masuk' THEN jumlah ELSE 0 END", 'total_masuk');
        $builder->selectSum("CASE WHEN jenis = 'keluar' THEN jumlah ELSE 0 END", 'total_keluar');

        $result = $builder->get()->getRowArray();

        $totalMasuk = $result['total_masuk'] ?? 0;
        $totalKeluar = $result['total_keluar'] ?? 0;

        return $totalMasuk - $totalKeluar;
    }
}