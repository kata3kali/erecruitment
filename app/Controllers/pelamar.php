<?php

namespace App\Controllers;
use App\Models\PelamarModel;
use App\Models\LowonganModel;
use App\Models\LamaranModel;
use App\Models\TahapanRekrutmenModel;

class Pelamar extends BaseController
 {
    protected $pelamar;
    protected $lowongan;
    protected $lamaran;
    protected $tahapan;

    public function __construct()
    {
        $this->pelamar = new PelamarModel();
        $this->lowongan = new LowonganModel();
        $this->lamaran = new LamaranModel();
        $this->tahapan = new TahapanRekrutmenModel();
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

    public function updateTahap()
    {
        $dokumen = $this->request->getFile('dokumen');

        $namaDokumen = null;

        // =========================
        // UPLOAD FILE
        // =========================

        if ($dokumen && $dokumen->isValid()) {

            $namaDokumen =
                $dokumen->getRandomName();

            $dokumen->move(
                'uploads/tahapan',
                $namaDokumen
            );

        }

        // =========================
        // SIMPAN TAHAPAN
        // =========================

        $this->tahapan->save([

            'id_lamaran' =>
                $this->request->getPost('id_lamaran'),

            'nama_tahap' =>
                $this->request->getPost('nama_tahap'),

            'status' =>
                $this->request->getPost('status'),

            'catatan' =>
                $this->request->getPost('catatan'),

            'dokumen' =>
                $namaDokumen

        ]);

        // =========================
        // UPDATE STATUS LAMARAN
        // =========================

        $db = \Config\Database::connect();

        $db->table('lamaran')
            ->where(
                'id_lamaran',
                $this->request->getPost('id_lamaran')
            )
            ->update([
                'status' =>
                    $this->request->getPost('nama_tahap')
            ]);

        return redirect()
            ->back()
            ->with(
                'success',
                'Tahapan berhasil diperbarui'
            );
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
            pelamar.tanggal_lamar,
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

        $builder->orderBy(
            'lamaran.id_lamaran',
            'DESC'
        );

        $data['pelamar'] =
            $builder->get()->getResultArray();

        $data['lowongan'] =
            $this->lowongan->findAll();

        return view(
            'pelamar/index',
            $data
        );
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