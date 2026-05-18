<?php

namespace App\Controllers;

use App\Models\LowonganModel;
use App\Models\KriteriaModel;
use App\Models\SubKriteriaModel;


class Lowongan extends BaseController
{
    protected $lowonganModel;
    protected $kriteriaModel;
    protected $subKriteriaModel;

    public function __construct()
    {
        $this->lowonganModel = new LowonganModel();
        $this->kriteriaModel = new KriteriaModel();
        $this->subKriteriaModel = new SubKriteriaModel();
    }

    public function index()
    {
        $lowongan = $this->lowonganModel
            ->orderBy('id', 'DESC')
            ->findAll();

        return view('lowongan/index', [
            'title'     => 'Manage Jobs',
            'menu'      => 'lowongan',
            'lowongan'  => $lowongan
        ]);
    }

    public function list()
    {
        $db = \Config\Database::connect();

        $lowongan = $this->lowonganModel->findAll();

        foreach ($lowongan as &$l) {

            // =================
            // Ambil kriteria
            // =================

            $kriteria = $db->table('kriteria')
                ->where('id_lowongan', $l['id'])
                ->get()
                ->getResultArray();

            foreach ($kriteria as &$k) {

                // =================
                // Ambil subkriteria
                // =================

                $sub = $db->table('sub_kriteria')
                    ->where('id_kriteria', $k['id_kriteria'])
                    ->get()
                    ->getResultArray();

                $k['sub'] = $sub;
            }

            $l['kriteria'] = $kriteria;
        }

        return view(
            'lowongan/list',
            [
                'lowongan' => $lowongan
            ]
        );
    }

    public function tambah()
    {
        return view('lowongan/tambah');
    }

    public function simpan()
    {
        // =========================
        // VALIDASI TOTAL BOBOT
        // =========================

        $bobot = $this->request->getPost('bobot');

        $totalBobot = array_sum($bobot);

        if ($totalBobot != 100) {

            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Total bobot harus 100%');

        }

        // =========================
        // SIMPAN LOWONGAN
        // =========================

        $this->lowonganModel->save([

            'nama_pekerjaan' =>
                $this->request->getPost('nama_pekerjaan'),

            'deskripsi' =>
                $this->request->getPost('deskripsi')

        ]);

        // ambil id lowongan terakhir

        $id_lowongan =
            $this->lowonganModel->getInsertID();

        // =========================
        // SIMPAN KRITERIA
        // =========================

        $namaKriteria =
            $this->request->getPost('nama_kriteria');

        $atribut =
            $this->request->getPost('atribut');

        $subNama =
            $this->request->getPost('sub_nama');

        $subNilai =
            $this->request->getPost('sub_nilai');

        foreach ($namaKriteria as $i => $kriteria) {

            // simpan kriteria

            $this->kriteriaModel->save([

                'id_lowongan' => $id_lowongan,

                'nama_kriteria' => $kriteria,

                'bobot' => $bobot[$i],

                'atribut' => $atribut[$i]

            ]);

            // ambil id kriteria

            $id_kriteria =
                $this->kriteriaModel->getInsertID();

            // =========================
            // SIMPAN SUB KRITERIA
            // =========================

            if (isset($subNama[$i])) {

                foreach ($subNama[$i] as $x => $sub) {

                    $this->subKriteriaModel->save([

                        'id_kriteria' => $id_kriteria,

                        'nama_sub' => $sub,

                        'nilai' => $subNilai[$i][$x]

                    ]);

                }

            }

        }

        return redirect()
            ->to('/admin/lowongan')
            ->with('success', 'Lowongan berhasil ditambahkan');
    }

    public function edit($id)
    {
        $db = \Config\Database::connect();

        // Ambil data lowongan
        $lowongan = $this->lowonganModel->find($id);

        // Ambil kriteria
        $kriteria = $db->table('kriteria')
            ->where('id_lowongan', $id)
            ->get()
            ->getResultArray();

        foreach ($kriteria as &$k) {

            // Ambil subkriteria
            $sub = $db->table('sub_kriteria')
                ->where('id_kriteria', $k['id_kriteria'])
                ->get()
                ->getResultArray();

            $k['sub'] = $sub;
        }

        $lowongan['kriteria'] = $kriteria;

        return view(
            'lowongan/edit',
            [
                'lowongan' => $lowongan
            ]
        );
    }

    public function update($id)
    {
        $db = \Config\Database::connect();

        $db->transStart();

        // =========================
        // UPDATE LOWONGAN
        // =========================

        $this->lowonganModel->update($id, [
            'nama_pekerjaan' => $this->request->getPost('nama_pekerjaan'),
            'deskripsi'      => $this->request->getPost('deskripsi')
        ]);

        // =========================
        // HAPUS KRITERIA LAMA
        // =========================

        $kriteria_lama = $db->table('kriteria')
            ->where('id_lowongan', $id)
            ->get()
            ->getResultArray();

        foreach ($kriteria_lama as $k) {

            $db->table('sub_kriteria')
                ->where('id_kriteria', $k['id_kriteria'])
                ->delete();
        }

        $db->table('kriteria')
            ->where('id_lowongan', $id)
            ->delete();

        // =========================
        // INSERT KRITERIA BARU
        // =========================

        $nama_kriteria = $this->request->getPost('nama_kriteria');
        $bobot          = $this->request->getPost('bobot');
        $atribut        = $this->request->getPost('atribut');

        $nama_sub  = $this->request->getPost('nama_sub');
        $nilai_sub = $this->request->getPost('nilai_sub');

        foreach ($nama_kriteria as $i => $nk) {

            $db->table('kriteria')
                ->insert([
                    'nama_kriteria' => $nk,
                    'bobot'         => $bobot[$i],
                    'atribut'       => $atribut[$i],
                    'id_lowongan'   => $id
                ]);

            $id_kriteria = $db->insertID();

            if (isset($nama_sub[$i])) {

                foreach ($nama_sub[$i] as $j => $ns) {

                    $db->table('sub_kriteria')
                        ->insert([
                            'id_kriteria' => $id_kriteria,
                            'nama_sub'    => $ns,
                            'nilai'       => $nilai_sub[$i][$j]
                        ]);
                }
            }
        }

        $db->transComplete();

        return redirect()->to('/admin/lowongan');
    }

    public function hapus($id)
    {
        $this->lowonganModel->delete($id);

        return redirect()->to('/admin/lowongan');
    }

    public function pelamar()
    {
        $lowongan = $this->LowonganModel->findAll();

        return view('pelamar/lowongan', [
            'lowongan' => $lowongan
        ]);
    }
}