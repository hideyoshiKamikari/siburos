<?php

namespace App\Controllers;

use App\Models\PenjualanModel;
use App\Models\StokTelurModel;

class Dashboard extends BaseController
{
    public function index()
    {
        $penjualanModel = new PenjualanModel();
        $stokModel = new StokTelurModel();

        $data = [
            'stok_sisa'         => $stokModel->getStokSisa(),
            'penghasilan_bulan' => $penjualanModel->getPenghasilanBulanIni(),
            'penjualan_harian'  => $penjualanModel->getDataPenjualanHarian(),
        ];

        return view('dashboard', $data);
    }
}