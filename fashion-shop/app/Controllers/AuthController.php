<?php

namespace App\Controllers;

use App\Models\UserModel;

class AuthController extends BaseController
{
    public function register()
    {
        if (! $this->request->is('post')) {
            return view('auth/register');
        }

        $rules = [
            'username'        => 'required|alpha_numeric|min_length[4]|max_length[100]|is_unique[users.username]',
            'fullName'        => 'required|max_length[255]',
            'phone'           => 'required|regex_match[/^0\d{9}$/]',
            'password'        => 'required|min_length[6]|max_length[72]',
            'confirmPassword' => 'required|matches[password]',
        ];

        $messages = [
            'username' => ['is_unique' => 'Tên đăng nhập đã được sử dụng'],
            'confirmPassword' => ['matches' => 'Mật khẩu nhập lại không khớp'],
        ];

        if (! $this->validate($rules, $messages)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $userModel = new UserModel();

        $ok = $userModel->insert([
            'username' => $this->request->getPost('username'),
            'fullName' => $this->request->getPost('fullName'),
            'phone'    => $this->request->getPost('phone'),
            'password' => $this->request->getPost('password'),  // tự được băm trong UserModel
            'role'     => 'user',
            'status'   => 'active',
        ]);

        if ($ok === false) {
            return redirect()->back()->withInput()->with('errors', $userModel->errors());
        }

        return redirect()->to('/login')->with('success', 'Đăng ký thành công, hãy đăng nhập');
    }

    public function login()
    {
        if (! $this->request->is('post')) {
            return view('auth/login');
        }

        $rules = ['username' => 'required', 'password' => 'required'];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', 'Vui lòng nhập đủ thông tin');
        }

        $user = (new UserModel())->findByUsername($this->request->getPost('username'));

        if (
            ! $user
            || $user['status'] !== 'active'
            || ! password_verify($this->request->getPost('password'), $user['password'])
        ) {
            return redirect()->back()->withInput()->with('error', 'Sai tài khoản hoặc mật khẩu');
        }

        session()->regenerate();   // chống session fixation
        session()->set([
            'isLoggedIn' => true,
            'userId'     => $user['id'],
            'fullName'   => $user['fullName'],
            'role'       => $user['role'],
        ]);

        return redirect()->to($user['role'] === 'admin' ? '/admin' : '/');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login');
    }
}