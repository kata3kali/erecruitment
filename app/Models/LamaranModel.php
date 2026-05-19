<?php

namespace App\Models;

use CodeIgniter\Model;

class LamaranModel extends Model
{
    protected $table = 'lamaran';

    protected $primaryKey = 'id_lamaran';

    protected $allowedFields = [

        'id_pelamar',
        'id_lowongan',
        'tanggal',
        'status',
        'status_lamaran',
        'status_terakhir'

    ];
}