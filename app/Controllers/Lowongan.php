<?php

namespace App\Controllers;

use App\Models\LowonganModel;

class Lowongan extends BaseController
 {
    protected $LowonganModel;

    public function __construct()
 {
        $this->LowonganModel = new LowonganModel();
    }

    public function list()
 {
        $lowongan = $this->LowonganModel->findAll();

        return view( 'lowongan/list', [
            'lowongan' => $lowongan
        ] );
    }

    public function tambah()
 {
        return view( 'lowongan/tambah' );
    }

    public function simpan()
 {
        $this->LowonganModel->save( [
            'nama_pekerjaan' => $this->request->getPost( 'nama_pekerjaan' ),
            'deskripsi' => $this->request->getPost( 'deskripsi' )
        ] );

        return redirect()->to( '/lowongan/list' );
    }

    public function edit( $id )
 {
        $lowongan = $this->LowonganModel->find( $id );

        return view( 'lowongan/edit', [
            'lowongan' => $lowongan
        ] );
    }

    public function update( $id )
 {
        $this->LowonganModel->update( $id, [
            'nama_pekerjaan' => $this->request->getPost( 'nama_pekerjaan' ),
            'deskripsi' => $this->request->getPost( 'deskripsi' )
        ] );

        return redirect()->to( '/lowongan/list' );
    }

    public function hapus( $id )
 {
        $this->LowonganModel->delete( $id );

        return redirect()->to( '/lowongan/list' );
    }

    public function pelamar()
 {
        $lowongan = $this->LowonganModel->findAll();

        return view( 'pelamar/lowongan', [
            'lowongan' => $lowongan
        ] );
    }
}