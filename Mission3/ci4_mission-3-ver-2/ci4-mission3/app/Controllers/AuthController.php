<?php

namespace App\Controllers;

use App\Controllers\BaseController;

class AuthController extends BaseController
{
    public function __construct()
    {
        $this->session = \Config\Services::session();
        $this->db = \Config\Database::connect();
    }

    public function index()
    {
        return view('landing_page');
    }

    public function login($role)
    {
        if ($role !== 'admin' && $role !== 'mahasiswa') {
            return redirect()->to('/');
        }
        return view('login_form', ['role' => $role]);
    }

    public function processLogin()
    {
        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');
        $role = $this->request->getPost('role');

        $user = $this->db->table('users')
            ->where('username', $username)
            ->where('role', $role)
            ->get()->getRow();

        if ($user && password_verify($password, $user->password)) {
            $session_data = [
                'user_id'      => $user->user_id,
                'username'     => $user->username,
                'full_name'    => $user->full_name,
                'role'         => $user->role,
                'is_logged_in' => true
            ];

            // Jika yang login mahasiswa, ambil juga NIM (student_id) dari tabel students
            if ($user->role === 'mahasiswa') {
                $student = $this->db->table('students')->where('user_id', $user->user_id)->get()->getRow();
                if ($student) {
                    $session_data['student_id'] = $student->student_id; // Simpan NIM ke session
                }
            }

            $this->session->set($session_data);

            // Arahkan ke dashboard sesuai role
            if ($role === 'admin') {
                return redirect()->to('/admin/dashboard');
            } else {
                return redirect()->to('/mahasiswa/dashboard');
            }
        } else {
            $this->session->setFlashdata('error', 'Username atau Password salah!');
            return redirect()->to('/login/' . $role);
        }
    }

    // Menampilkan form registrasi
    public function register($role)
    {
        if ($role !== 'admin' && $role !== 'mahasiswa') {
            return redirect()->to('/');
        }
        return view('register_form', ['role' => $role]);
    }

    public function processRegister()
    {
        $role = $this->request->getPost('role');

        $userData = [
            'full_name' => $this->request->getPost('full_name'),
            'username'  => $this->request->getPost('username'),
            'password'  => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
            'role'      => $role,
        ];

        $this->db->table('users')->insert($userData);
        $newUserId = $this->db->insertID();

        if ($role === 'mahasiswa') {
            $studentData = [
                'student_id'  => $this->request->getPost('student_id'),
                'user_id'     => $newUserId,
                'entry_year'  => $this->request->getPost('entry_year'),
            ];
            $this->db->table('students')->insert($studentData);
        }

        $this->session->setFlashdata('success', 'Registrasi berhasil! Silakan login.');
        return redirect()->to('/login/' . $role);
    }

    // Proses Logout
    public function logout()
    {
        $this->session->destroy();
        return redirect()->to('/');
    }
}
