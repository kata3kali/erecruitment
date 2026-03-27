<?php

namespace App\Controllers;
use App\Models\SubKriteriaModel;
use App\Models\KriteriaModel;

class SubKriteria extends BaseController
{
    public function index()
    {
        $sub = new SubKriteriaModel();
        $kriteria = new KriteriaModel();

        $data['sub'] = $sub->findAll();
        $data['kriteria'] = $kriteria->findAll();

        return view('sub/index', $data);
    }

    public function tambah()
    {
        $kriteria = new KriteriaModel();
        $data['kriteria'] = $kriteria->findAll();

        return view('sub/tambah', $data);
    }

    public function simpan()
    {
        $model = new SubKriteriaModel();

        $model->save([
            'id_kriteria' => $this->request->getPost('id_kriteria'),
            'nama_sub' => $this->request->getPost('nama'),
            'nilai' => $this->request->getPost('nilai'),
        ]);

        //return redirect()->to('/subkriteria');
        echo "Data Berhasil Disimpan";
    }
}