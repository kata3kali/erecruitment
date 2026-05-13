<?php

namespace App\Controllers;

use App\Models\LowonganModel;
use App\Models\LamaranModel;

class Dashboard extends BaseController
{
    protected $lowonganModel;
    protected $lamaranModel;

    public function __construct()
    {
        $this->lowonganModel = new LowonganModel();
        $this->lamaranModel  = new LamaranModel();
    }

    public function index()
    {
        if (session()->get('role') != 'admin') {

            return redirect()->to('/login');

        }

        // TOTAL LOWONGAN
        $total_lowongan =
            $this->lowonganModel->countAll();

        // TOTAL PELAMAR
        $total_pelamar =
            $this->lamaranModel->countAll();

        // TOTAL HIRED
        $total_hired =
            $this->lamaranModel
                ->where('status', 'hired')
                ->countAllResults();

        // RECENT LAMARAN
        $recent =
            $this->lamaranModel
                ->orderBy('tanggal', 'DESC')
                ->findAll(5);

        return view('dashboard/index', [

            'total_lowongan' => $total_lowongan,
            'total_pelamar'  => $total_pelamar,
            'total_hired'    => $total_hired,
            'recent'         => $recent

        ]);
    }
}