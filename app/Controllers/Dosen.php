<?php

namespace App\Controllers;

use App\Models\DosenModel;

class Dosen extends BaseController
{
    public function index()
    {
        // Instansiasi model dosen
        $dosenModel = new DosenModel();

        // Mengambil semua data dari tabel dosen di database
        $data['dosen'] = $dosenModel->findAll();

        // Judul halaman
        $data['title'] = 'Data Dosen';

        // Mengirim data ke view dosen/index
        return view('pages/dosen', $data);
    }
}
