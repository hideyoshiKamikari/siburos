<?php

namespace App\Controllers;

use App\Models\PenjualanModel;
use App\Models\StokTelurModel;
use App\Models\PelangganModel;
use Dompdf\Dompdf;
use Dompdf\Options;


class Penjualan extends BaseController
{
    protected $penjualanModel;
    protected $stokTelurModel;
    protected $pelangganModel;

    public function __construct()
    {
        $this->penjualanModel = new PenjualanModel();
        $this->stokTelurModel = new StokTelurModel();
        $this->pelangganModel = new PelangganModel();
    }

    public function index()
    {
        $builder = $this->penjualanModel->builder();
        $builder->select('penjualan.id, penjualan.tanggal, pelanggan.nama as pelanggan, penjualan.jumlah_telur, penjualan.total_harga, penjualan.status, penjualan.keterangan');
        $builder->join('pelanggan', 'pelanggan.id = penjualan.pelanggan_id');
        $data['penjualan'] = $builder->get()->getResultArray();

        return view('penjualan/index', $data);
    }

    public function create()
    {
        $data['pelanggan'] = $this->pelangganModel->findAll();
        $data['stok_sisa'] = $this->stokTelurModel->getStokSisa();
        return view('penjualan/create', $data);
    }

    public function store()
    {
        $jumlahTelur = (int) $this->request->getPost('jumlah_telur');
        $idPelanggan = $this->request->getPost('id_pelanggan');
        $totalHarga = $this->request->getPost('total');
        $statusBayar = $this->request->getPost('status_bayar') ?? 'pending';
        $keterangan = $this->request->getPost('keterangan');

        if ($jumlahTelur <= 0) {
            return redirect()->back()->withInput()->with('error', 'Jumlah telur harus lebih dari 0');
        }

        $stokSisa = $this->stokTelurModel->getStokSisa();
        if ($jumlahTelur > $stokSisa) {
            return redirect()->back()->withInput()->with('error', "Stok telur tidak cukup. Stok tersisa: $stokSisa");
        }

        $pelanggan = $this->pelangganModel->find($idPelanggan);
        if (!$pelanggan) {
            return redirect()->back()->withInput()->with('error', 'Pelanggan tidak ditemukan');
        }

        $hargaPerButir = 4000;
        if ($pelanggan['tipe'] === 'partai') {
            $hargaPerButir = 3250;
        } elseif ($pelanggan['tipe'] === 'reseller' || $jumlahTelur >= 10) {
            $hargaPerButir = 3500;
        }

        $totalServer = $hargaPerButir * $jumlahTelur;
        if ((float)$totalHarga != (float)$totalServer) {
            return redirect()->back()->withInput()->with('error', 'Total harga tidak valid.');
        }

        $this->penjualanModel->save([
            'tanggal'       => date('Y-m-d'),
            'pelanggan_id'  => $idPelanggan,
            'jumlah_telur'  => $jumlahTelur,
            'total_harga'   => $totalHarga,
            'status'        => $statusBayar,
            'keterangan'    => $keterangan,
        ]);

        // Catat pengurangan stok
        $this->stokTelurModel->save([
            'tanggal'    => date('Y-m-d'),
            'jenis'      => 'keluar',
            'jumlah'     => $jumlahTelur,
            'keterangan' => "{$pelanggan['nama']} beli $jumlahTelur butir",
        ]);

        return redirect()->to('/penjualan')->with('success', 'Penjualan berhasil dan stok terupdate');
    }

    public function edit($id)
    {
        $penjualan = $this->penjualanModel->find($id);
        if (!$penjualan) {
            return redirect()->to('/penjualan')->with('error', 'Data penjualan tidak ditemukan');
        }

        $data['penjualan'] = $penjualan;
        $data['pelanggan'] = $this->pelangganModel->findAll();
        $data['stok_sisa'] = $this->stokTelurModel->getStokSisa() + $penjualan['jumlah_telur'];

        return view('penjualan/edit', $data);
    }

    public function update($id)
    {
        $penjualan = $this->penjualanModel->find($id);
        if (!$penjualan) {
            return redirect()->to('/penjualan')->with('error', 'Data penjualan tidak ditemukan');
        }

        $jumlahTelur = (int) $this->request->getPost('jumlah_telur');
        $idPelanggan = $this->request->getPost('id_pelanggan');
        $totalHarga = $this->request->getPost('total');
        $statusBayar = $this->request->getPost('status_bayar') ?? 'pending';
        $keterangan = $this->request->getPost('keterangan');

        if ($jumlahTelur <= 0) {
            return redirect()->back()->withInput()->with('error', 'Jumlah telur harus lebih dari 0');
        }

        $stokSisa = $this->stokTelurModel->getStokSisa() + $penjualan['jumlah_telur'];
        if ($jumlahTelur > $stokSisa) {
            return redirect()->back()->withInput()->with('error', "Stok telur tidak cukup. Stok tersisa: $stokSisa");
        }

        $pelanggan = $this->pelangganModel->find($idPelanggan);
        if (!$pelanggan) {
            return redirect()->back()->withInput()->with('error', 'Pelanggan tidak ditemukan');
        }

        $hargaPerButir = 4000;
        if ($pelanggan['tipe'] === 'partai') {
            $hargaPerButir = 3250;
        } elseif ($pelanggan['tipe'] === 'reseller' || $jumlahTelur >= 10) {
            $hargaPerButir = 3500;
        }

        $totalServer = $hargaPerButir * $jumlahTelur;
        if ((float)$totalHarga != (float)$totalServer) {
            return redirect()->back()->withInput()->with('error', 'Total harga tidak valid.');
        }

        $this->penjualanModel->update($id, [
            'pelanggan_id'  => $idPelanggan,
            'jumlah_telur'  => $jumlahTelur,
            'total_harga'   => $totalHarga,
            'status'        => $statusBayar,
            'keterangan'    => $keterangan,
        ]);

        // Hapus stok keluar sebelumnya
        $this->stokTelurModel->where('keterangan', "{$pelanggan['nama']} beli {$penjualan['jumlah_telur']} butir")->delete();

        // Simpan stok keluar baru
        $this->stokTelurModel->save([
            'tanggal'    => date('Y-m-d'),
            'jenis'      => 'keluar',
            'jumlah'     => $jumlahTelur,
            'keterangan' => "{$pelanggan['nama']} beli $jumlahTelur butir",
        ]);

        return redirect()->to('/penjualan')->with('success', 'Penjualan berhasil diperbarui dan stok terupdate');
    }

    public function invoicePdf($id)
    {
        $penjualan = $this->penjualanModel
            ->select('penjualan.*, pelanggan.nama as nama_pelanggan, pelanggan.alamat')
            ->join('pelanggan', 'pelanggan.id = penjualan.pelanggan_id')
            ->where('penjualan.id', $id)
            ->first();

        if (!$penjualan) {
            return redirect()->to('/penjualan')->with('error', 'Data penjualan tidak ditemukan');
        }

        // Render view jadi HTML
        $html = view('penjualan/invoice_pdf', ['penjualan' => $penjualan]);

        // Inisialisasi Dompdf
        $options = new Options();
        $options->set('isRemoteEnabled', true);

        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        // Outputkan ke browser
        $dompdf->stream("Invoice-{$penjualan['id']}.pdf", ['Attachment' => false]);
    }

    public function delete($id)
    {
        $penjualan = $this->penjualanModel->find($id);
        if (!$penjualan) {
            return redirect()->to('/penjualan')->with('error', 'Data penjualan tidak ditemukan');
        }

        $pelanggan = $this->pelangganModel->find($penjualan['pelanggan_id']);

        $this->stokTelurModel
            ->where('keterangan', "{$pelanggan['nama']} beli {$penjualan['jumlah_telur']} butir")
            ->delete();

        $this->penjualanModel->delete($id);

        return redirect()->to('/penjualan')->with('success', 'Penjualan berhasil dihapus dan stok dikembalikan');
    }
}