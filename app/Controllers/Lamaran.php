<?php

namespace App\Controllers;

class Lamaran extends BaseController
{
    public function proses($id)
    {
        $db = \Config\Database::connect();

        $lamaran = $db->table('lamaran l')

            ->select('
                l.*,
                p.nama_pelamar,
                p.email,
                p.pendidikan,
                low.nama_pekerjaan
            ')

            ->join(
                'pelamar p',
                'p.id_pelamar = l.id_pelamar'
            )

            ->join(
                'lowongan low',
                'low.id = l.id_lowongan'
            )

            ->where('l.id_lamaran', $id)

            ->get()

            ->getRowArray();

        $riwayat = $db->table('tahapan_rekrutmen')

            ->where('id_lamaran', $id)

            ->orderBy('id_tahapan', 'DESC')

            ->get()

            ->getResultArray();

        return view('lamaran/proses', [

            'menu' => 'pelamar',

            'lamaran' => $lamaran,

            'riwayat' => $riwayat

        ]);
    }

    public function updateTahap($id)
    {
        $db = \Config\Database::connect();

        $status =
        $this->request->getPost('status');

        $catatan =
        $this->request->getPost('catatan');

        // =========================
        // UPLOAD DOKUMEN
        // =========================

        $file =
        $this->request->getFile('dokumen');

        $namaFile = null;

        if ($file && $file->isValid()) {

            $namaFile =
            $file->getRandomName();

            $file->move(
                'uploads/tahapan',
                $namaFile
            );

        }

        // =========================
        // UPDATE STATUS LAMARAN
        // =========================

        $db->table('lamaran')

            ->where('id_lamaran', $id)

            ->update([
                'status_lamaran' => $status
            ]);

        // =========================
        // INSERT RIWAYAT TAHAPAN
        // =========================

        $db->table('tahapan_rekrutmen')

            ->insert([

                'id_lamaran' => $id,

                'tahapan' => $status,

                'catatan' => $catatan,

                'dokumen' => $namaFile,

                'created_at' => date('Y-m-d H:i:s')

            ]);

        return redirect()

            ->to('/lamaran/proses/'.$id)

            ->with(
                'success',
                'Tahapan berhasil diperbarui'
            );
    }
}