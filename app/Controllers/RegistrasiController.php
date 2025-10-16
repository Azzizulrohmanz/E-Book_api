<?php

namespace App\Controllers;

use App\Models\MRegistrasi;
use App\Controllers\RestfulController;


class RegistrasiController extends RestfulController
{
    protected $format = 'json';
    public function registrasi()
    {
        $data = [
            'nama' => $this->request->getVar('nama'),
            'email' => $this->request->getVar('email'),
            'password' => password_hash(
                $this->request->getVar('password'),
                PASSWORD_DEFAULT
            )
        ];
        $model = new MRegistrasi();
        $model->save($data);
        return $this->respond(['code' => 200, 'status' => true, 'data' => 'registrasi berhasil']);
    }
}
