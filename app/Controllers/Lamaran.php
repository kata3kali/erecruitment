<?php

namespace App\Controllers;

class Lamaran extends BaseController
{
    public function form($id)
    {
        $db = \Config\Database::connect();

        $lowongan = $db->table('lowongan')->where('id', $id)->get()->getRowArray();

        if (!$lowongan) {
            return redirect()->to('/pelamar/dashboard');
        }

        $kriteria = $db->table('kriteria')
            ->where('id_lowongan', $id)
            ->get()->getResultArray();

        $sub = [];
        foreach ($kriteria as $k) {
            $sub[$k['id_kriteria']] = $db->table('sub_kriteria')
                ->where('id_kriteria', $k['id_kriteria'])
                ->get()->getResultArray();
        }

        return view('lamaran/form', [
            'lowongan'    => $lowongan,
            'id_lowongan' => $id,
            'kriteria'    => $kriteria,
            'sub'         => $sub,
        ]);
    }

    public function simpan()
    {
        if (session()->get('role') != 'pelamar') {
            return redirect()->to('/login');
        }

        $db = \Config\Database::connect();

        $pelamar = $db->table('pelamar')
            ->where('id_user', session()->get('id_user'))
            ->get()->getRowArray();

        if (!$pelamar) {
            return redirect()->to('/login');
        }

        $id_lowongan = $this->request->getPost('id_lowongan');

        // cek sudah pernah melamar
        $existing = $db->table('lamaran')
            ->where('id_pelamar', $pelamar['id_pelamar'])
            ->where('id_lowongan', $id_lowongan)
            ->get()->getRowArray();

        if ($existing) {
            return redirect()->back()->with('error', 'Anda sudah pernah melamar posisi ini');
        }

        // simpan lamaran
        $db->table('lamaran')->insert([
            'id_pelamar'    => $pelamar['id_pelamar'],
            'id_lowongan'   => $id_lowongan,
            'tanggal'       => date('Y-m-d'),
            'status'        => 'pending',
            'status_lamaran' => 'pending',
        ]);

        $id_lamaran = $db->insertID();

        // simpan penilaian — POST key: kriteria_{id_kriteria} = nilai sub
        foreach ($this->request->getPost() as $key => $value) {
            if (strpos($key, 'kriteria_') === 0) {
                $id_kriteria = str_replace('kriteria_', '', $key);

                // ambil nilai dari sub_kriteria yang dipilih
                $sub = $db->table('sub_kriteria')
                    ->where('id_sub', $value)
                    ->get()->getRowArray();

                $nilai = $sub ? $sub['nilai'] : 0;

                $db->table('penilaian')->insert([
                    'id_lamaran'  => $id_lamaran,
                    'id_kriteria' => $id_kriteria,
                    'nilai'       => $nilai,
                ]);
            }
        }

        return redirect()->to('/pelamar/dashboard')
            ->with('success', 'Lamaran berhasil dikirim!');
    }

    public function status()
    {
        if (session()->get('role') != 'pelamar') {
            return redirect()->to('/login');
        }

        $db = \Config\Database::connect();

        $pelamar = $db->table('pelamar')
            ->where('id_user', session()->get('id_user'))
            ->get()->getRowArray();

        $lamaran = [];
        if ($pelamar) {
            $lamaran = $db->table('lamaran l')
                ->select('l.*, low.nama_pekerjaan, low.deskripsi')
                ->join('lowongan low', 'low.id = l.id_lowongan')
                ->where('l.id_pelamar', $pelamar['id_pelamar'])
                ->orderBy('l.id_lamaran', 'DESC')
                ->get()->getResultArray();
        }

        return view('lamaran/status', ['lamaran' => $lamaran]);
    }

    public function updateStatus()
    {
        if (session()->get('role') != 'admin') {
            return redirect()->to('/login');
        }

        $db         = \Config\Database::connect();
        $id_lamaran = $this->request->getPost('id_lamaran');
        $status     = $this->request->getPost('status');

        $db->table('lamaran')
            ->where('id_lamaran', $id_lamaran)
            ->update([
                'status'         => $status,
                'status_lamaran' => $status,
            ]);

        return redirect()->back()->with('success', 'Status berhasil diperbarui');
    }

    public function seleksi($id)
    {
        if (session()->get('role') != 'admin') {
            return redirect()->to('/login');
        }

        $db = \Config\Database::connect();

        $lamaran = $db->table('lamaran l')
            ->select('l.*, p.nama_pelamar, p.email, p.pendidikan, low.nama_pekerjaan')
            ->join('pelamar p', 'p.id_pelamar = l.id_pelamar')
            ->join('lowongan low', 'low.id = l.id_lowongan')
            ->where('l.id_lamaran', $id)
            ->get()->getRowArray();

        return view('lamaran/seleksi', [
            'menu'    => 'pelamar',
            'title'   => 'Seleksi Kandidat',
            'lamaran' => $lamaran,
        ]);
    }

    public function updateSeleksi()
    {
        if (session()->get('role') != 'admin') {
            return redirect()->to('/login');
        }

        $db         = \Config\Database::connect();
        $id_lamaran = $this->request->getPost('id_lamaran');
        $status     = $this->request->getPost('status');
        $catatan    = $this->request->getPost('catatan');

        $db->table('lamaran')
            ->where('id_lamaran', $id_lamaran)
            ->update([
                'status'         => $status,
                'status_lamaran' => $status,
            ]);

        $db->table('tahapan_rekrutmen')->insert([
            'id_lamaran' => $id_lamaran,
            'tahapan'    => $status,
            'catatan'    => $catatan,
            'created_at' => date('Y-m-d H:i:s'),
        ]);

        return redirect()->to('/lamaran/proses/' . $id_lamaran)
            ->with('success', 'Status seleksi berhasil diperbarui');
    }

    public function hasil($id)
    {
        return redirect()->to('/perhitungan/hasil/' . $id);
    }

    public function proses($id)
    {
        $db = \Config\Database::connect();

        $lamaran = $db->table('lamaran l')
            ->select('l.*, p.nama_pelamar, p.email, p.pendidikan, low.nama_pekerjaan')
            ->join('pelamar p', 'p.id_pelamar = l.id_pelamar')
            ->join('lowongan low', 'low.id = l.id_lowongan')
            ->where('l.id_lamaran', $id)
            ->get()->getRowArray();

        $riwayat = $db->table('tahapan_rekrutmen')
            ->where('id_lamaran', $id)
            ->orderBy('id_tahapan', 'DESC')
            ->get()->getResultArray();

        return view('lamaran/proses', [
            'menu'    => 'pelamar',
            'lamaran' => $lamaran,
            'riwayat' => $riwayat,
        ]);
    }

    public function updateTahap($id)
    {
        $db = \Config\Database::connect();

        $status  = $this->request->getPost('status');
        $catatan = $this->request->getPost('catatan');

        $file      = $this->request->getFile('dokumen');
        $namaFile  = null;

        if ($file && $file->isValid()) {
            $namaFile = $file->getRandomName();
            $file->move('uploads/tahapan', $namaFile);
        }

        $db->table('lamaran')
            ->where('id_lamaran', $id)
            ->update(['status_lamaran' => $status]);

        $db->table('tahapan_rekrutmen')->insert([
            'id_lamaran' => $id,
            'tahapan'    => $status,
            'catatan'    => $catatan,
            'dokumen'    => $namaFile,
            'created_at' => date('Y-m-d H:i:s'),
        ]);

        return redirect()->to('/lamaran/proses/' . $id)
            ->with('success', 'Tahapan berhasil diperbarui');
    }
}
