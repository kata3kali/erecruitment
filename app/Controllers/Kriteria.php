<?php

namespace App\Controllers;
use App\Models\KriteriaModel;

class Kriteria extends BaseController
{
    public function index()
    {
        $model = new KriteriaModel();
        $data['kriteria'] = $model->findAll();

        return view('kriteria/index', $data);
    }

    public function tambah()
    {
        return view('kriteria/tambah');
    }

    public function simpan()
    {
        $model = new KriteriaModel();

        $model->save([
            'nama_kriteria' => $this->request->getPost('nama'),
            'bobot' => $this->request->getPost('bobot'),
            'atribut' => $this->request->getPost('atribut'),
        ]);

        return redirect()->to('/kriteria');
    }
}