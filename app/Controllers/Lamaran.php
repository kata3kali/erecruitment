<?php

namespace App\Controllers;

use App\Models\KriteriaModel;
use App\Models\SubKriteriaModel;
use App\Models\LamaranModel;
use App\Models\PenilaianModel;
use App\Models\PelamarModel;

class Lamaran extends BaseController
{
    protected $kriteriaModel;
    protected $subModel;
    protected $lamaranModel;
    protected $penilaianModel;
    protected $pelamarModel;

    public function __construct()
    {
        $this->kriteriaModel = new KriteriaModel();
        $this->subModel = new SubKriteriaModel();
        $this->lamaranModel = new LamaranModel();
        $this->penilaianModel = new PenilaianModel();
        $this->pelamarModel = new PelamarModel();
    }

    // =============================
    // 🔥 FORM DINAMIS
    // =============================

    public function form($id_lowongan)
    {
        $kriteria = $this->kriteriaModel
            ->where('id_lowongan', $id_lowongan)
            ->findAll();

        $sub = [];

        foreach ($kriteria as $k) {

            $sub[$k['id_kriteria']] =
                $this->subModel
                    ->where(
                        'id_kriteria',
                        $k['id_kriteria']
                    )
                    ->findAll();
        }

        return view('lamaran/form', [
            'kriteria' => $kriteria,
            'sub' => $sub,
            'id_lowongan' => $id_lowongan
        ]);
    }

    // =============================
    // 🔥 SIMPAN LAMARAN + PENILAIAN (FINAL)
    // =============================

    public function simpan()
    {
        $id_lowongan =
            $this->request->getPost('id_lowongan');

        // 🔥 ambil user login
        $id_user =
            session()->get('id_user');

        // 🔥 cari pelamar berdasarkan user
        $pelamar =
            $this->pelamarModel
                ->where('id_user', $id_user)
                ->first();

        if (!$pelamar) {

            echo "Pelamar tidak ditemukan";
            die();

        }

        $id_pelamar =
            $pelamar['id_pelamar'];

        // 🔥 simpan lamaran
        $this->lamaranModel->insert([

            'id_pelamar' => $id_pelamar,

            'id_lowongan' => $id_lowongan,

            'tanggal' => date('Y-m-d'),

            'status' => 'Diproses'

        ]);

        // 🔥 ambil ID lamaran baru
        $id_lamaran =
            $this->lamaranModel->insertID();

        if (!$id_lamaran) {

            echo "ID Lamaran gagal dibuat";
            die();

        }

        // 🔥 ambil kriteria sesuai lowongan
        $kriteria =
            $this->kriteriaModel
                ->where(
                    'id_lowongan',
                    $id_lowongan
                )
                ->findAll();

        foreach ($kriteria as $k) {

            $id_sub =
                $this->request->getPost(
                    'kriteria_' .
                    $k['id_kriteria']
                );

            if ($id_sub) {

                $sub =
                    $this->subModel
                        ->find($id_sub);

                if ($sub) {

                    // 🔥 simpan penilaian
                    $this->penilaianModel->insert([

                        'id_lamaran' => $id_lamaran,

                        'id_kriteria' =>
                            $k['id_kriteria'],

                        'nilai' =>
                            $sub['nilai']

                    ]);
                }
            }
        }

        return redirect()->to(
            '/lamaran/status'
        );
    }

    // =============================
    // 🔥 STATUS LAMARAN PELAMAR
    // =============================

    public function status()
    {
        // ambil user login
        $id_user = session()->get('id_user');

        // cari pelamar
        $pelamar = $this->pelamarModel
            ->where('id_user', $id_user)
            ->first();

        if (!$pelamar) {

            echo "Pelamar tidak ditemukan";
            die();

        }

        $id_pelamar =
            $pelamar['id_pelamar'];

        // ambil semua lamaran pelamar
        $lamaran = $this->lamaranModel
            ->where('id_pelamar', $id_pelamar)
            ->findAll();

        return view('lamaran/status', [
            'lamaran' => $lamaran
        ]);
    }

    // =============================
    // 🔥 HASIL SAW + RANKING
    // =============================

    public function hasil($id_lowongan)
    {
        // 🔥 hanya admin boleh akses
        if(session()->get('role') != 'admin'){
            return redirect()->to('/login');
        }

        $db = \Config\Database::connect();

        // ambil semua data
        $data = $db->query("

            SELECT 
                l.id as id_lamaran,
                p.nama_pelamar as nama,
                k.id_kriteria,
                k.bobot,
                k.atribut,
                pen.nilai

            FROM lamaran l

            JOIN pelamar p 
                ON p.id_pelamar = l.id_pelamar

            JOIN penilaian pen 
                ON pen.id_lamaran = l.id

            JOIN kriteria k 
                ON k.id_kriteria = pen.id_kriteria

            WHERE l.id_lowongan = $id_lowongan

        ")->getResultArray();


        // =============================
        // MATRIX
        // =============================

        $matrix = [];

        foreach ($data as $d) {

            $matrix
                [$d['id_lamaran']]
                ['nama']
                = $d['nama'];

            $matrix
                [$d['id_lamaran']]
                ['nilai']
                [$d['id_kriteria']]
                = $d['nilai'];
        }


        // =============================
        // NORMALISASI + SAW
        // =============================

        $hasil = [];

        foreach ($matrix as $id_lamaran => $m) {

            $total = 0;

            foreach (
                $m['nilai']
                as $id_kriteria => $nilai
            ) {

                $all = [];

                foreach ($matrix as $x) {

                    $all[] =
                        $x['nilai']
                        [$id_kriteria] ?? 0;
                }

                $max = max($all);
                $min = min($all);

                foreach ($data as $d) {

                    if (
                        $d['id_kriteria']
                        == $id_kriteria
                    ) {

                        $atribut =
                            $d['atribut'];

                        $bobot =
                            $d['bobot'];

                        break;
                    }
                }

                // normalisasi
                if ($atribut == 'benefit') {

                    if ($max != 0)
                        $r = $nilai / $max;
                    else
                        $r = 0;

                } else {

                    if ($nilai != 0)
                        $r = $min / $nilai;
                    else
                        $r = 0;

                }

                // hitung nilai akhir
                $total += $bobot * $r;
            }

            $hasil[] = [

                'nama' => $m['nama'],

                'nilai' => $total

            ];
        }


        // =============================
        // SORT RANKING
        // =============================

        usort($hasil, function ($a, $b) {

            return
                $b['nilai']
                <=>
                $a['nilai'];

        });


        return view(
            'lamaran/hasil',
            ['hasil' => $hasil]
        );
    }


    // =============================
    // 🔥 UPDATE STATUS ADMIN
    // =============================

    public function updateStatus()
    {
        $id_lamaran =
            $this->request->getPost('id_lamaran');

        $status =
            $this->request->getPost('status');

        $this->lamaranModel->update(

            $id_lamaran,

            [
                'status' => $status
            ]

        );

        return redirect()->back();
    }

    public function seleksi($id_lamaran)
    {
        $data = $this->lamaranModel
            ->where('id', $id_lamaran)
            ->first();

        return view(
            'lamaran/seleksi',
            ['lamaran' => $data]
        );
    }

    public function updateSeleksi()
    {
        $id_lamaran =
            $this->request->getPost('id_lamaran');

        // upload psikotes
        $filePsikotes =
            $this->request->getFile('file_psikotes');

        $namaPsikotes = null;

        if($filePsikotes->isValid()){

            $namaPsikotes =
                $filePsikotes->getRandomName();

            $filePsikotes->move(
                'uploads',
                $namaPsikotes
            );

        }

        // upload wawancara
        $fileWawancara =
            $this->request->getFile('file_wawancara');

        $namaWawancara = null;

        if($fileWawancara->isValid()){

            $namaWawancara =
                $fileWawancara->getRandomName();

            $fileWawancara->move(
                'uploads',
                $namaWawancara
            );

        }

        $this->lamaranModel->update(

            $id_lamaran,

            [

                'status' =>
                    $this->request
                    ->getPost('status'),

                'psikotes_status' =>
                    $this->request
                    ->getPost('psikotes_status'),

                'wawancara_status' =>
                    $this->request
                    ->getPost('wawancara_status'),

                'file_psikotes' =>
                    $namaPsikotes,

                'file_wawancara' =>
                    $namaWawancara

            ]

        );

        return redirect()->back();
    }
}