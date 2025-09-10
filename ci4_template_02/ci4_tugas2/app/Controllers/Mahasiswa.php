<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\MahasiswaModel;

class Mahasiswa extends BaseController
{
    protected $mahasiswaModel;

    public function __construct()
    {
        // Membuat instance dari MahasiswaModel
        $this->mahasiswaModel = new MahasiswaModel();
    }

    // Method untuk halaman home
    public function index()
    {
        $data = [
            'title' => 'Home',
            'content_view' => 'home' // Nama view konten yang akan dimuat
        ];
        return view('layout/template_02', $data);
    }

    // Method untuk menampilkan semua data mahasiswa
    public function daftar()
    {
        $data = [
            'title' => 'Data Mahasiswa',
            'mahasiswa' => $this->mahasiswaModel->orderBy('NIM', 'ASC')->findAll(),
            'content_view' => 'mhsw' // Nama view konten yang akan dimuat
        ];
        return view('layout/template_02', $data);
    }

    // Method untuk menampilkan detail satu mahasiswa
    public function detail($nim)
    {
        $data = [
            'title' => 'Detail Mahasiswa',
            'mahasiswa' => $this->mahasiswaModel->find($nim),
            'content_view' => 'mhsw_detail' // Nama view konten yang akan dimuat
        ];

        // Jika data mahasiswa tidak ditemukan
        if (empty($data['mahasiswa'])) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Data mahasiswa dengan NIM ' . $nim . ' tidak ditemukan.');
        }
        
        return view('layout/template_02', $data);
    }
}