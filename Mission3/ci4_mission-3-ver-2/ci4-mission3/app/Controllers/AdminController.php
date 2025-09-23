<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\CourseModel;

class AdminController extends BaseController
{
    public function index()
    {
        $courseModel = new CourseModel();
        
        // Ambil semua data mata kuliah dari database
        $data['courses'] = $courseModel->findAll();
        
        // Kirim data ke view
        return view('admin/dashboard', $data);
    }

    public function createCourse()
    {
        $courseModel = new CourseModel();

        // Ambil data dari form
        $data = [
            'course_id'   => $this->request->getPost('course_id'),
            'course_name' => $this->request->getPost('course_name'),
            'credits'     => $this->request->getPost('credits'),
        ];

        // Simpan data ke database menggunakan model
        if ($courseModel->insert($data)) {
            // Jika berhasil
            session()->setFlashdata('success', 'Mata kuliah berhasil ditambahkan.');
        } else {
            // Jika gagal
            session()->setFlashdata('error', 'Gagal menambahkan mata kuliah. Pastikan Kode MK unik.');
        }

        return redirect()->to('/admin/dashboard');
    }
}