<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\AdminModel;

class Auth extends BaseController
{
    public function index()
    {
        return view('login');
    }
    public function login()
    {
        $session = session();
        $model = new AdminModel();

        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        $admin = $model->where('username', $username)->first();

        if ($admin) {
            $pass = $admin['password'];
            if ($password == $pass) {
                $sess_data = [
                    'admin_username' => $admin['username'],
                    'isLoggedIn'     => TRUE
                ];
                $session->set($sess_data);
                return redirect()->to('/mahasiswa/daftar');
            } else {
                $session->setFlashdata('msg', 'Username atau Password Salah');
                return redirect()->to('/login');
            }
        } else {
            $session->setFlashdata('msg', 'Username atau Password Salah');
            return redirect()->to('/login');
        }
    }
    public function logout()
    {
        $session = session();
        $session->destroy();
        return redirect()->to('/login');
    }
}
