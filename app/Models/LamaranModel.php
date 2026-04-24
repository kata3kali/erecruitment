<?php

namespace App\Models;

use CodeIgniter\Model;

class LamaranModel extends Model
 {
    protected $table = 'lamaran';

    // 🔥 WAJIB: primary key = id
    protected $primaryKey = 'id';

    protected $allowedFields = [

        'id_pelamar',
        'id_lowongan',
        'tanggal',
        'status'

    ];

}
