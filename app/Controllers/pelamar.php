<?php

namespace App\Controllers;
use App\Models\PelamarModel;
use App\Models\LowonganModel;
use App\Models\LamaranModel;

class Pelamar extends BaseController
 {
    protected $pelamar;
    protected $lowongan;
    protected $lamaran;

    public function __construct()
    {
        $this->pelamar = new PelamarModel();
        $this->lowongan = new LowonganModel();
        $this->lamaran = new LamaranModel();
    }

    public function dashboard()
    {
        if (session()->get('role') != 'pelamar') {

            return redirect()->to('/login');

        }

        $db = \Config\Database::connect();

        // =========================
        // TOTAL LOWONGAN
        // =========================

        $totalLowongan = $db
            ->table('lowongan')
            ->countAllResults();

        // =========================
        // TOTAL LAMARAN USER
        // =========================

        $pelamar = $db
            ->table('pelamar')
            ->where(
                'id_user',
                session()->get('id_user')
            )
            ->get()
            ->getRowArray();

        $totalLamaran = 0;
        $pending = 0;
        $diterima = 0;

        if ($pelamar) {

            $totalLamaran = $db
                ->table('lamaran')
                ->where(
                    'id_pelamar',
                    $pelamar['id_pelamar']
                )
                ->countAllResults();

            $pending = $db
                ->table('lamaran')
                ->where(
                    'id_pelamar',
                    $pelamar['id_pelamar']
                )
                ->where(
                    'status',
                    'pending'
                )
                ->countAllResults();

            $diterima = $db
                ->table('lamaran')
                ->where(
                    'id_pelamar',
                    $pelamar['id_pelamar']
                )
                ->where(
                    'status',
                    'diterima'
                )
                ->countAllResults();

        }

        // =========================
        // DATA LOWONGAN
        // =========================

        $lowongan = $db
            ->table('lowongan')
            ->orderBy('id', 'DESC')
            ->get()
            ->getResultArray();

        return view('pelamar/dashboard', [

            'lowongan' => $lowongan,

            'totalLowongan' => $totalLowongan,

            'totalLamaran' => $totalLamaran,

            'pending' => $pending,

            'diterima' => $diterima

        ]);
    }

    public function admin()
    {
        return view('pelamar/admin');
    }

    // tampil data pelamar

    public function index()
    {
        $db = \Config\Database::connect();

        $builder = $db->table('lamaran');

        $builder->select('
            lamaran.*,
            pelamar.nama_pelamar,
            pelamar.email,
            pelamar.pendidikan,
            lowongan.nama_pekerjaan
        ');

        $builder->join(
            'pelamar',
            'pelamar.id_pelamar = lamaran.id_pelamar'
        );

        $builder->join(
            'lowongan',
            'lowongan.id = lamaran.id_lowongan'
        );

        // =========================
        // FILTER STATUS
        // =========================

        if ($this->request->getGet('status')) {

            $builder->where(
                'lamaran.status_terakhir',
                $this->request->getGet('status')
            );

        }

        // =========================
        // SEARCH NAMA
        // =========================

        if ($this->request->getGet('keyword')) {

            $builder->like(
                'pelamar.nama_pelamar',
                $this->request->getGet('keyword')
            );

        }

        // =========================
        // FILTER LOWONGAN
        // =========================

        if ($this->request->getGet('lowongan')) {

            $builder->where(
                'lamaran.id_lowongan',
                $this->request->getGet('lowongan')
            );

        }

        $builder->orderBy(
            'lamaran.id_lamaran',
            'DESC'
        );

        $lamaran = $builder
            ->get()
            ->getResultArray();

        return view('pelamar/index', [

            'menu' => 'pelamar',

            'pelamar' => $lamaran,

            'lowongan' => $this->lowongan->findAll()

        ]);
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