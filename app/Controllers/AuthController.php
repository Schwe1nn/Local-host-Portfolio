<?php

namespace App\Controllers;
use App\Models\UserModel;

class AuthController extends BaseController
{
    public function login()
    {
        return view('auth/login');
    }

    public function loginPost()
    {
        $model    = new UserModel();
        $email    = $this->request->getPost('email');
        $password = $this->request->getPost('password');
        $user     = $model->findByEmail($email);

        if ($user && password_verify($password, $user['password'])) {
            session()->set([
                'user_id'   => $user['id'],
                'username'  => $user['username'],
                'logged_in' => true,
            ]);
            return redirect()->to('/portfolio');
        }

        return view('auth/login', [
            'error' => 'Wrong email or password. Try again.'
        ]);
    }

    public function register()
    {
        return view('auth/register');
    }

    public function registerPost()
    {
        $model = new UserModel();
        $rules = [
            'username' => 'required|min_length[3]|max_length[100]',
            'email'    => 'required|valid_email|is_unique[users.email]',
            'password' => 'required|min_length[6]',
        ];

        if (!$this->validate($rules)) {
            return view('auth/register', [
                'errors' => $this->validator->getErrors()
            ]);
        }

        $model->save([
            'username' => $this->request->getPost('username'),
            'email'    => $this->request->getPost('email'),
            'password' => password_hash(
                            $this->request->getPost('password'),
                            PASSWORD_DEFAULT
                          ),
        ]);

        return redirect()->to('/login')
               ->with('success', 'Account created! You can now log in.');
    }

    public function portfolio()
    {
        if (!session()->get('logged_in')) {
            return redirect()->to('/login');
        }
        return view('portfolio');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login');
    }
}