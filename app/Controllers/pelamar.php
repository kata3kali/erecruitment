<?php

namespace App\Controllers;
use App\Models\PelamarModel;

class Pelamar extends BaseController
{
    public function index()
    {
        $model = new PelamarModel();
        $data['pelamar'] = $model->findAll();

        return view('pelamar/index', $data);
    }

    public function tambah()
    {
        return view('pelamar/tambah');
    }

    public function simpan()
    {
        $model = new PelamarModel();

        $model->save([
            'nama_pelamar' => $this->request->getPost('nama'),
            'email' => $this->request->getPost('email'),
            'pendidikan' => $this->request->getPost('pendidikan'),
            'pengalaman' => $this->request->getPost('pengalaman'),
            'tanggal_lamar' => date('Y-m-d')
        ]);

        return redirect()->to('/pelamar');
    }

    public function edit($id)
    {
        $model = new PelamarModel();
        $data['pelamar'] = $model->find($id);

        return view('pelamar/edit', $data);
    }

    public function update($id)
    {
        $model = new PelamarModel();

        $model->update($id, [
            'nama_pelamar' => $this->request->getPost('nama'),
            'email' => $this->request->getPost('email'),
            'pendidikan' => $this->request->getPost('pendidikan'),
            'pengalaman' => $this->request->getPost('pengalaman'),
        ]);

        return redirect()->to('/pelamar');
    }

    public function hapus($id)
    {
        $model = new PelamarModel();
        $model->delete($id);

        return redirect()->to('/pelamar');
    }
}