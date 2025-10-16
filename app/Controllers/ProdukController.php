<?php

namespace App\Controllers;

use App\Models\Mbuku;
use CodeIgniter\RESTful\ResourceController;

class ProdukController extends ResourceController
{
    protected $format = 'json';

    public function index()
    {
        $model = new MBuku();
        $buku = $model->findAll();
        return $this->respond($buku);
    }

    public function create()
    {
        $data = [
            'kode_buku' => $this->request->getVar('kode_buku'),
            'nama_buku' => $this->request->getVar('nama_buku'),
            'tahun_terbit' => $this->request->getVar('tahun_terbit'),
            'penerbit_buku' => $this->request->getVar('penerbit_buku'),
            'halaman_buku' => $this->request->getVar('halaman_buku'),
            'deskripsi_buku' => $this->request->getVar('deskripsi_buku'),
        ];
        $model = new MBuku();
        $model->insert($data);
        $data = $model->find($model->getInsertID());
        return $this->respondCreated($data);
    }

    public function list()
    {
        $model = new MBuku();
        $buku = $model->findAll();
        return $this->respond($buku);
    }

    public function detail($id)
    {
        $model = new MBuku();
        $buku = $model->find($id);
        if (!$buku != null) {
            return $this->respond($buku);
        } else {
            return $this->fail('Data tidak ditemukan');
        }
    }


    public function ubah($id)
    {
        $json = $this->request->getJSON(true); // ambil JSON sebagai array asosiatif

        $data = [
            'kode_buku' => $json['kode_buku'] ?? '',
            'nama_buku' => $json['nama_buku'] ?? '',
            'tahun_terbit' => $json['tahun_terbit'] ?? '',
            'penerbit_buku' => $json['penerbit_buku'] ?? '',
            'halaman_buku' => $json['halaman_buku'] ?? '',
            'deskripsi_buku' => $json['deskripsi_buku'] ?? ''
        ];

        $model = new MBuku();
        $buku = $model->find($id);

        if (!$buku) {
            return $this->failNotFound('Data tidak ditemukan');
        }

        $model->update($id, $data);
        $updatedBuku = $model->find($id);

        return $this->respond([
            'status' => true,
            'message' => 'Data berhasil diupdate',
            'data' => $updatedBuku
        ]);
    }




    public function hapus($id)
    {
        $model = new MBuku();
        $buku = $model->delete($id);
        return $this->respond(['code' => 200, 'status' => true, 'buku' => $buku]);
    }
}
