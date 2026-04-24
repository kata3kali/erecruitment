<?php

namespace App\Controllers;
use App\Models\PelamarModel;
use App\Models\LowonganModel;

class Pelamar extends BaseController
 {
    protected $pelamar;
    protected $lowongan;

    public function __construct()
 {
        $this->pelamar = new PelamarModel();
        $this->lowongan = new LowonganModel();
    }

    public function dashboard()
 {
        if ( session()->get( 'role' ) != 'pelamar' ) {
            return redirect()->to( '/login' );
        }

        return view( 'pelamar/dashboard' );
    }

    // tampil data pelamar

    public function index()
 {
        $data[ 'pelamar' ] = $this->pelamar->findAll();
        return view( 'pelamar/index', $data );
    }

    // form tambah

    public function tambah()
 {
        $data[ 'lowongan' ] = $this->lowongan->findAll();
        return view( 'pelamar/tambah', $data );
    }

    // simpan data

    public function simpan()
 {
        $this->pelamar->save( [
            'nama' => $this->request->getPost( 'nama' ),
            'id_lowongan' => $this->request->getPost( 'id_lowongan' ),
            'pendidikan' => $this->request->getPost( 'pendidikan' ),
            'pengalaman' => $this->request->getPost( 'pengalaman' ),
        ] );

        return redirect()->to( '/pelamar' );
    }
}