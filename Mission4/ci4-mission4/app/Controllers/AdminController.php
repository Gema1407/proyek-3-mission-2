<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\CourseModel;
use App\Models\StudentModel;
use App\Models\UserModel;

class AdminController extends BaseController
{
    public function index()
    {
        $studentModel = new StudentModel();
        $courseModel = new CourseModel();

        // Ambil semua data mata kuliah dari database
        $data['students'] = $studentModel->getAllStudentsWithDetails();
        $data['courses'] = $courseModel->findAll();

        // Kirim data ke view
        return view('admin/dashboard', $data);
    }

    public function createCourse()
    {
        // Cek jika ini adalah AJAX request
        if ($this->request->isAJAX()) {
            $courseModel = new CourseModel();
            $data = [
                'course_id'   => $this->request->getPost('course_id'),
                'course_name' => $this->request->getPost('course_name'),
                'credits'     => $this->request->getPost('credits'),
            ];

            if ($courseModel->insert($data)) {
                // Kirim data yang baru dibuat beserta pesan sukses
                return $this->response->setJSON(['status' => 'success', 'message' => 'Mata kuliah berhasil ditambahkan.', 'new_course' => $data]);
            } else {
                return $this->response->setJSON(['status' => 'error', 'message' => 'Gagal menambahkan mata kuliah. Pastikan Kode MK unik.']);
            }
        }
        // Logika redirect lama tetap ada jika diakses tanpa AJAX
        return redirect()->to('/admin/dashboard');
    }

    public function editCourse($id)
    {
        // Edit course/matkul
        $courseModel = new CourseModel();
        $data['course'] = $courseModel->find($id);
        return view('admin/edit_course', $data);
    }

    // Update course/matkul
    public function updateCourse($old_course_id)
{
    $courseModel = new CourseModel();
    
    $data = [
        'course_id'   => $this->request->getPost('course_id'),
        'course_name' => $this->request->getPost('course_name'),
        'credits'     => $this->request->getPost('credits'),
    ];

    if ($courseModel->update($old_course_id, $data)) {
        session()->setFlashdata('success', 'Data mata kuliah berhasil diperbarui.');
    } else {
        session()->setFlashdata('error', 'Gagal memperbarui data. Pastikan Kode MK baru unik.');
    }
    return redirect()->to('/admin/dashboard');
}

    // Untuk menghapus course/matkul
    public function deleteCourse($id)
{
    if ($this->request->isAJAX()) {
        $courseModel = new CourseModel();
        if ($courseModel->delete($id)) {
            return $this->response->setJSON(['status' => 'success', 'message' => 'Mata kuliah berhasil dihapus.']);
        } else {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Gagal menghapus mata kuliah.']);
        }
    }
    return redirect()->to('/admin/dashboard');
}

    public function manageStudents()
    {
        $studentModel = new StudentModel();
        $courseModel = new CourseModel();
        $data['students'] = $studentModel->getAllStudentsWithDetails();
        $data['courses'] = $courseModel->findAll();
        return view('admin/manage_students', $data);
    }

    public function createStudent()
    {
        $db = \Config\Database::connect();
        $db->transStart();

        $userData = [
            'full_name' => $this->request->getPost('full_name'),
            'username'  => $this->request->getPost('username'),
            'password'  => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
            'role'      => 'mahasiswa',
        ];
        $db->table('users')->insert($userData);

        $newUserId = $db->insertID();

        $studentData = [
            'student_id'  => $this->request->getPost('student_id'),
            'user_id'     => $newUserId,
            'entry_year'  => $this->request->getPost('entry_year'),
        ];
        $db->table('students')->insert($studentData);

        $db->transComplete();

        if ($db->transStatus() === false) {
            session()->setFlashdata('error', 'Gagal menambahkan mahasiswa. Periksa apakah NIM atau Username sudah ada.');
        } else {
            session()->setFlashdata('success', 'Mahasiswa baru berhasil ditambahkan.');
        }

        return redirect()->to('/admin/students');
    }

    public function editStudent($student_id)
    {
        $studentModel = new StudentModel();
        // Kita butuh JOIN untuk dapat semua data
        $data['student'] = $studentModel->select('students.*, users.full_name, users.username')
            ->join('users', 'users.user_id = students.user_id')
            ->find($student_id);
        return view('admin/edit_student', $data);
    }

public function updateStudent($old_student_id)
{
    $userModel = new UserModel();
    $studentModel = new StudentModel();
    $user_id = $this->request->getPost('user_id');

    $userData = [
        'full_name' => $this->request->getPost('full_name'),
        'username'  => $this->request->getPost('username'),
    ];

    $newPassword = $this->request->getPost('password');
    if (!empty($newPassword)) {
        $userData['password'] = password_hash($newPassword, PASSWORD_DEFAULT);
    }
    
    $userModel->update($user_id, $userData);

    $studentData = [
        'student_id' => $this->request->getPost('student_id'),
        'entry_year' => $this->request->getPost('entry_year'),
    ];

    $studentModel->update($old_student_id, $studentData);

    session()->setFlashdata('success', 'Data mahasiswa berhasil diperbarui.');
    return redirect()->to('/admin/students');
}

    public function deleteStudent($user_id)
    {
        $userModel = new UserModel();
        $userModel->delete($user_id);

        session()->setFlashdata('success', 'Mahasiswa berhasil dihapus.');
        return redirect()->to('/admin/students');
    }
}
