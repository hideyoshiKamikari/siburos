<?php

namespace App\Controllers;

use App\Models\PelangganModel;

class Pelanggan extends BaseController
{
    protected $pelangganModel;

    public function __construct()
    {
        $this->pelangganModel = new PelangganModel();
    }

    // Tampil semua data pelanggan
    public function index()
    {
        $data['pelanggan'] = $this->pelangganModel->findAll();
        return view('pelanggan/index', $data);
    }

    // Form tambah pelanggan
    public function create()
    {
        return view('pelanggan/create');
    }


    public function store()
    {
        $tipe = $this->request->getPost('tipe');
        $validTipe = ['biasa', 'reseller', 'partai'];

        if (!in_array($tipe, $validTipe)) {
            $tipe = 'biasa'; // default jika input tidak valid
        }

        $this->pelangganModel->save([
            'nama'           => $this->request->getPost('nama'),
            'alamat'         => $this->request->getPost('alamat'),
            'kontak'         => $this->request->getPost('kontak'),
            'tanggal_daftar' => $this->request->getPost('tanggal_daftar'),
            'tipe'           => $tipe,
        ]);
        return redirect()->to('/pelanggan')->with('success', 'Data berhasil ditambah');
    }

    // Form edit pelanggan
    public function edit($id)
    {
        $data['pelanggan'] = $this->pelangganModel->find($id);
        if (!$data['pelanggan']) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Data tidak ditemukan');
        }
        return view('pelanggan/edit', $data);
    }

    // Update data pelanggan
    public function update($id)
    {
        $tipe = $this->request->getPost('tipe');
        $validTipe = ['biasa', 'reseller', 'partai'];

        if (!in_array($tipe, $validTipe)) {
            $tipe = 'biasa';
        }

        $this->pelangganModel->update($id, [
            'nama'           => $this->request->getPost('nama'),
            'alamat'         => $this->request->getPost('alamat'),
            'kontak'         => $this->request->getPost('kontak'),
            'tanggal_daftar' => $this->request->getPost('tanggal_daftar'),
            'tipe'           => $tipe,
        ]);
        return redirect()->to('/pelanggan')->with('success', 'Data berhasil diupdate');
    }

    // Hapus data pelanggan
    public function delete($id)
    {
        $this->pelangganModel->delete($id);
        return redirect()->to('/pelanggan')->with('success', 'Data berhasil dihapus');
    }
}