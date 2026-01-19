<?php

namespace App\Controllers;

use App\Models\PenjualanModel;
use Dompdf\Dompdf;
use Dompdf\Options;
use App\Models\PelangganModel;


class Laporan extends BaseController
{
    protected $penjualanModel;

    public function __construct()
    {
        $this->penjualanModel = new PenjualanModel();
    }

    public function index()
    {
        return view('laporan/index', [
            'penjualan' => [],
            'filter'    => false
        ]);
    }

    public function filter()
    {
        $start = $this->request->getPost('start_date');
        $end   = $this->request->getPost('end_date');

        $penjualan = $this->penjualanModel
            ->where('tanggal >=', $start)
            ->where('tanggal <=', $end)
            ->orderBy('tanggal', 'ASC')
            ->findAll();

        return view('laporan/index', [
            'penjualan' => $penjualan,
            'filter'    => true,
            'start'     => $start,
            'end'       => $end
        ]);
    }

    public function exportPdf()
{
    $start = $this->request->getPost('start_date');
    $end   = $this->request->getPost('end_date');

    $penjualan = $this->penjualanModel
        ->where('tanggal >=', $start)
        ->where('tanggal <=', $end)
        ->orderBy('tanggal', 'ASC')
        ->findAll();

    $pelangganModel = new PelangganModel();

    // Gabungkan data pelanggan ke hasil penjualan
    foreach ($penjualan as &$p) {
        $pelanggan = $pelangganModel->find($p['pelanggan_id']);
        $p['nama_pelanggan'] = $pelanggan ? $pelanggan['nama'] : 'Tidak diketahui';
    }

    $html = view('laporan/pdf', [
        'penjualan' => $penjualan,
        'start'     => $start,
        'end'       => $end,
    ]);

    $options = new Options();
    $options->set('isRemoteEnabled', true);

    $dompdf = new Dompdf($options);
    $dompdf->loadHtml($html);
    $dompdf->setPaper('A4', 'landscape');
    $dompdf->render();
    $dompdf->stream("Laporan_Penjualan_{$start}_to_{$end}.pdf", ['Attachment' => false]);
}

}