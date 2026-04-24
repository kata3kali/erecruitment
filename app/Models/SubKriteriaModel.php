<?php

namespace App\Models;

use CodeIgniter\Model;

class SubKriteriaModel extends Model
 {
    protected $table = 'sub_kriteria';

    protected $primaryKey = 'id_sub';

    protected $allowedFields = [
        'nama_sub',
        'nilai',
        'id_kriteria'
    ];
}