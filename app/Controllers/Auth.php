<?php
namespace App\Controllers;

use CodeIgniter\Controller;
use App\Models\UserModel;

class Auth extends Controller
{
    public function login()
    {
        return view('auth/login', ['err' => session()->getFlashdata('err')]);
    }

    public function attempt()
    {
        $username = trim($this->request->getPost('username'));
        $password = (string)$this->request->getPost('password');

        $user = (new UserModel())->where(['username' => $username, 'is_active' => 1])->first();
        if (! $user || ! password_verify($password, $user['password_hash'])) {
            return redirect()->back()->with('err', 'Username / password salah.');
        }

        // set session + outlet
        session()->set([
            'logged_in' => true,
            'user_id'   => $user['id'],
            'username'  => $user['username'],
            'nama'      => $user['nama_lengkap'],
            'kd_store'  => $user['kd_store'], // ← OUTLET dari user
        ]);

        return redirect()->to('/pos');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login');
    }
}
