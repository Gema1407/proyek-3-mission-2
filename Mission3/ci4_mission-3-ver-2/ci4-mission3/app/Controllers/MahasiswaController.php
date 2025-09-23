<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\CourseModel;

class MahasiswaController extends BaseController
{
    public function index()
    {
        $courseModel = new CourseModel();

        // Ambil semua data mata kuliah
        $data['courses'] = $courseModel->findAll();
        
        // Kirim data ke view
        return view('mahasiswa/dashboard', $data);
    }
}