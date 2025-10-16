<?php

namespace App\Models;

use CodeIgniter\Model;

class MBuku extends Model
{
    protected $table = 'buku';
    protected $primaryKey = 'id';
    protected $allowedFields = ['kode_buku', 'nama_buku', 'tahun_terbit', 'deskripsi_buku', 'penerbit_buku', 'halaman_buku'];
}
