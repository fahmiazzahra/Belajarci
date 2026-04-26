<?php

namespace App\Controllers;

use App\Controllers\BaseController;

class AuthController extends BaseController
{
    public function __construct()
    {
        helper('form');
    }

    public function login()
    {
        if ($this->request->getPost()) {

            $username = $this->request->getVar('username');
            $password = $this->request->getVar('password');

            // DATA USER
            $dataUser = [
                'username' => 'FahmiFA',
                'password' => md5('123'),
                'role'     => 'admin',
                'email'    => '111202415831@mhs.dinus.ac.id'
            ];

            if ($username == $dataUser['username'] && md5($password) == $dataUser['password']) {

                session()->set([
                    'username'   => $dataUser['username'],
                    'role'       => $dataUser['role'],
                    'email'      => $dataUser['email'],
                    'login_time' => date('Y-m-d H:i:s'),
                    'isLoggedIn' => true
                ]);

                return redirect()->to('/');
            } else {
                session()->setFlashdata('failed', 'Username atau Password salah');
                return redirect()->back();
            }
        }

        return view('v_login');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login');
    }
}