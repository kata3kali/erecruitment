<?php

namespace App\Models;

use CodeIgniter\Model;

class TahapanRekrutmenModel extends Model
{
    protected $table = 'tahapan_rekrutmen';

    protected $primaryKey = 'id_tahapan';

    protected $allowedFields = [
        'id_lamaran',
        'nama_tahap',
        'status',
        'catatan',
        'dokumen'
    ];
}