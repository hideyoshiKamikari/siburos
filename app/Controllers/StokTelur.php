<?php

namespace App\Controllers;

use App\Models\StokTelurModel;

class StokTelur extends BaseController
{
    protected $stokTelurModel;

    public function __construct()
    {
        $this->stokTelurModel = new StokTelurModel();
    }

    public function index()
    {
        $data['stok'] = $this->stokTelurModel->findAll();
        $data['stok_sisa'] = $this->stokTelurModel->getStokSisa();
        return view('stok_telur/index', $data);
    }


    public function create()
    {
        return view('stok_telur/create');
    }

    public function store()
    {
        $this->stokTelurModel->save([
            'tanggal'    => $this->request->getPost('tanggal'),
            'jenis'      => $this->request->getPost('jenis'),
            'jumlah'     => $this->request->getPost('jumlah'),
            'keterangan' => $this->request->getPost('keterangan'),
        ]);

        return redirect()->to('/stok_telur')->with('success', 'Data stok berhasil disimpan');
    }

    public function edit($id)
    {
        $data['stok'] = $this->stokTelurModel->find($id);

        if (!$data['stok']) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Data stok tidak ditemukan');
        }

        return view('stok_telur/edit', $data);
    }

    public function update($id)
    {
        $this->stokTelurModel->update($id, [
            'tanggal'    => $this->request->getPost('tanggal'),
            'jenis'      => $this->request->getPost('jenis'),
            'jumlah'     => $this->request->getPost('jumlah'),
            'keterangan' => $this->request->getPost('keterangan'),
        ]);

        return redirect()->to('/stok_telur')->with('success', 'Data stok berhasil diupdate');
    }

    public function delete($id)
    {
        $this->stokTelurModel->delete($id);
        return redirect()->to('/stok_telur')->with('success', 'Data stok berhasil dihapus');
    }
}