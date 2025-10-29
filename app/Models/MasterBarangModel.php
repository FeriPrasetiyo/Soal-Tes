<?php

namespace App\Models;

use CodeIgniter\Model;

class MasterBarangModel extends Model
{
    protected $table = 'masterbarang';
    protected $primaryKey = 'PCode';
    protected $allowedFields = [
        'PCode', 'NamaLengkap', 'NamaStruk', 'Harga1c', 'Harga1b', 'Barcode1'
    ];
}
