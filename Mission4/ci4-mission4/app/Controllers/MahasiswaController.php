<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\CourseModel;
use App\Models\TakesModel;

class MahasiswaController extends BaseController
{
    public function index()
{
    $courseModel = new CourseModel();
    $studentId = session()->get('student_id');
    $data['courses'] = $courseModel->getAvailableCoursesForStudent($studentId);
    
    return view('mahasiswa/dashboard', $data);
}

    public function enroll()
    {
        $takesModel = new TakesModel();
        $studentId = session()->get('student_id');
        $courseId = $this->request->getPost('course_id');

        // Cek dulu apakah sudah pernah enroll
        if ($takesModel->hasEnrolled($studentId, $courseId)) {
            session()->setFlashdata('error', 'Anda sudah mengambil mata kuliah ini.');
            return redirect()->to('/mahasiswa/dashboard');
        }

        $data = [
            'student_id'  => $studentId,
            'course_id'   => $courseId,
            'enroll_date' => date('Y-m-d') // Tanggal hari ini
        ];

        try {
            // Coba untuk memasukkan data
            $takesModel->insert($data);

            // Jika tidak ada error, berarti berhasil
            session()->setFlashdata('success', 'Berhasil mengambil mata kuliah.');
        } catch (\Exception $e) {
            // Jika ada error dari database (misalnya duplicate entry), tangkap di sini
            session()->setFlashdata('error', 'Gagal mengambil mata kuliah. Error: ' . $e->getMessage());
        }

        return redirect()->to('/mahasiswa/dashboard');
    }

    public function myCourses()
    {
        $takesModel = new TakesModel();
        $studentId = session()->get('student_id');
        $data['enrolled_courses'] = $takesModel->getEnrolledCourses($studentId);
        return view('mahasiswa/my_courses', $data);
    }

    public function cancelEnrollment($courseId)
{
    // Pastikan ini adalah AJAX request untuk keamanan
    if (!$this->request->isAJAX()) {
        return $this->response->setStatusCode(403, 'Forbidden');
    }

    $takesModel = new TakesModel();
    $studentId = session()->get('student_id');

    $deleted = $takesModel->where('student_id', $studentId)
                          ->where('course_id', $courseId)
                          ->delete();

    if ($deleted) {
        // Kirim respons sukses dalam format JSON
        return $this->response->setJSON(['status' => 'success', 'message' => 'Mata kuliah berhasil dibatalkan.']);
    } else {
        // Kirim respons error dalam format JSON
        return $this->response->setJSON(['status' => 'error', 'message' => 'Gagal membatalkan mata kuliah.']);
    }
}
    public function batchEnroll()
{
    if (!$this->request->isAJAX()) {
        return $this->response->setStatusCode(403, 'Forbidden');
    }

    $takesModel = new TakesModel();
    $courseModel = new CourseModel(); // Kita butuh ini untuk mengambil nama MK
    $studentId = session()->get('student_id');
    
    $jsonData = $this->request->getJSON();
    $selectedCourses = $jsonData->courses;

    if (empty($selectedCourses)) {
        return $this->response->setJSON(['status' => 'error', 'message' => 'Tidak ada mata kuliah yang dipilih.']);
    }

    // Siapkan variabel untuk melacak duplikat dan pendaftaran baru
    $duplicates = [];
    $enrolledCount = 0;

    $db = \Config\Database::connect();
    $db->transStart();

    foreach ($selectedCourses as $courseId) {
        // Cek dulu apakah sudah pernah enroll
        if ($takesModel->hasEnrolled($studentId, $courseId)) {
            // Jika sudah, kumpulkan namanya untuk pesan error
            $course = $courseModel->find($courseId);
            if ($course) {
                $duplicates[] = $course->course_name;
            }
        } else {
            // Jika belum, lakukan insert
            $takesModel->insert([
                'student_id'  => $studentId,
                'course_id'   => $courseId,
                'enroll_date' => date('Y-m-d')
            ]);
            $enrolledCount++;
        }
    }

    $db->transComplete();

    if ($db->transStatus() === false) {
        return $this->response->setJSON(['status' => 'error', 'message' => 'Terjadi kesalahan pada database.']);
    }

    if (!empty($duplicates)) {
        // Jika ada duplikat, laporkan sebagai error
        $message = "Gagal: Anda sudah terdaftar di mata kuliah berikut: " . implode(', ', $duplicates);
        return $this->response->setJSON(['status' => 'error', 'message' => $message]);
    }

    if ($enrolledCount > 0) {
        // Jika tidak ada duplikat dan ada pendaftaran baru, laporkan sukses
        return $this->response->setJSON(['status' => 'success', 'message' => 'Mata kuliah pilihan berhasil di-enroll!']);
    }
    
    // Kasus jika tidak ada yang baru dan tidak ada error (seharusnya tidak terjadi jika form divalidasi)
    return $this->response->setJSON(['status' => 'error', 'message' => 'Tidak ada mata kuliah baru untuk di-enroll.']);
}
}
