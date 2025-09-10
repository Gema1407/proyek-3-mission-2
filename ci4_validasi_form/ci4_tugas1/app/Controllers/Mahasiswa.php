<?php

namespace App\Controllers;

use App\Models\MahasiswaModel; // Panggil model yang sudah dibuat

class Mahasiswa extends BaseController
{
    protected $mahasiswaModel;

    public function __construct()
    {
        // Buat instance dari model di constructor
        $this->mahasiswaModel = new MahasiswaModel();
    }

    // Fungsi untuk menampilkan semua data (pengganti display_mahasiswa.php)
    public function index()
    {
        $keyword = $this->request->getVar('search'); // Ambil keyword pencarian
        if ($keyword) {
            $mahasiswa = $this->mahasiswaModel->search($keyword)->findAll();
        } else {
            $mahasiswa = $this->mahasiswaModel->findAll();
        }

        $data = [
            'title' => 'Daftar Mahasiswa',
            'mahasiswa' => $mahasiswa
        ];

        return view('mahasiswa/index', $data);
    }

    // Fungsi untuk menampilkan detail (pengganti detail_mahasiswa.php)
    public function detail($nim)
    {
        $data = [
            'title' => 'Detail Mahasiswa',
            'mahasiswa' => $this->mahasiswaModel->find($nim)
        ];

        // Jika data tidak ditemukan
        if (empty($data['mahasiswa'])) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Data mahasiswa dengan NIM ' . $nim . ' tidak ditemukan.');
        }
        
        return view('mahasiswa/detail', $data);
    }

    // Fungsi untuk menampilkan form tambah data (pengganti input_mahasiswa.php)
    public function create()
    {
        $data = [
            'title' => 'Form Tambah Data Mahasiswa'
        ];
        return view('mahasiswa/create', $data);
    }
    
    // Fungsi untuk menyimpan data baru
    public function save()
    {
        // Ambil data dari form
        $data = [
            'NIM' => $this->request->getVar('nim'),
            'Nama' => $this->request->getVar('nama'),
            'Umur' => $this->request->getVar('umur')
        ];
        
        // Simpan data menggunakan model
        $this->mahasiswaModel->insert($data);
        
        // Redirect kembali ke halaman utama
        return redirect()->to('/mahasiswa');
    }
    
    // Fungsi untuk menghapus data
    public function delete($nim)
    {
        $this->mahasiswaModel->delete($nim);
        return redirect()->to('/mahasiswa');
    }

    // Fungsi untuk menampilkan form edit (pengganti update_mahasiswa.php)
    public function edit($nim)
    {
         $data = [
            'title' => 'Form Ubah Data Mahasiswa',
            'mahasiswa' => $this->mahasiswaModel->find($nim)
        ];
        return view('mahasiswa/edit', $data);
    }

    // Fungsi untuk memproses update data
    public function update($nim)
    {
        $this->mahasiswaModel->update($nim, [
            'Nama' => $this->request->getVar('nama'),
            'Umur' => $this->request->getVar('umur')
        ]);
        
        return redirect()->to('/mahasiswa');
    }
}