<?php

namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    protected $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    public function login()
    {
        return view('auth/login');
    }

    public function prosesLogin()
    {
        $email = $this->request->getPost('email');
        $password = md5(
            $this->request->getPost('password')
        );

        $user = $this->userModel
            ->where('email', $email)
            ->where('password', $password)
            ->first();

        if ($user) {

            session()->set([

                'id_user' => $user['id_user'],

                'nama' => $user['nama'],

                'role' => $user['role'],

                'logged_in' => true

            ]);

            if($user['role'] == 'admin'){

                return redirect()->to('/dashboard');

            }
            else{

                return redirect()->to('/pelamar/dashboard');

            }

        } else {

            return redirect()
                ->back()
                ->with('error',
                    'Email atau Password salah'
                );

        }
    }

    public function register()
{
    return view('auth/register');
}

public function prosesRegister()
    {
        $userModel = new \App\Models\UserModel();
        $pelamarModel = new \App\Models\PelamarModel();

        $nama = $this->request->getPost('nama');
        $email = $this->request->getPost('email');
        $password = md5(
            $this->request->getPost('password')
        );

        // simpan ke users
        $userModel->insert([

            'nama' => $nama,

            'email' => $email,

            'password' => $password,

            'role' => 'pelamar'

        ]);

        $id_user = $userModel->insertID();

        // simpan ke pelamar
        $pelamarModel->insert([

            'nama_pelamar' => $nama,

            'email' => $email,

            'pendidikan' => '',

            'pengalaman' => '',

            'tanggal_lamar' => date('Y-m-d'),

            'status' => 'baru',

            'id_user' => $id_user

        ]);

        return redirect()->to('/login');
    }

    public function logout()
    {
        session()->destroy();

        return redirect()->to('/login');
    }
}