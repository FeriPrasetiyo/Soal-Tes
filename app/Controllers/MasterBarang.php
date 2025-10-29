<?php

namespace App\Controllers;

use App\Models\MasterBarangModel;

class MasterBarang extends BaseController
{
    public function index()
    {
        $model = new MasterBarangModel();
        $data['barang'] = $model->findAll();

        return view('masterbarang/index', $data);
    }
}
