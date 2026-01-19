<?php

namespace App\Models;

use CodeIgniter\Model;

class PenjualanModel extends Model
{
    protected $table      = 'penjualan';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'tanggal',
        'pelanggan_id',
        'jumlah_telur',
        'total_harga',
        'status',
        'keterangan',
    ];

    protected $useTimestamps = false;
    
        // Ambil total penghasilan bulan ini
    public function getPenghasilanBulanIni()
    {
        return $this->selectSum('total_harga')
            ->where('MONTH(tanggal)', date('m'))
            ->where('YEAR(tanggal)', date('Y'))
            ->get()
            ->getRow()
            ->total_harga ?? 0;
    }

    // Data penjualan harian (untuk grafik)
    public function getDataPenjualanHarian()
    {
        return $this->select("tanggal, SUM(jumlah_telur) as total_terjual")
            ->groupBy('tanggal')
            ->orderBy('tanggal', 'ASC')
            ->findAll();
    }

}