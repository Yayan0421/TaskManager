<?php

namespace App\Controllers;

use App\Models\UserModel;

class AuthController extends BaseController
{
    public function register()
    {
        return view('auth/register', ['title' => 'Register']);
    }

    public function attemptRegister()
    {
        $rules = [
            'name'     => 'required|min_length[2]',
            'email'    => 'required|valid_email|is_unique[users.email]',
            'password' => 'required|min_length[6]',
            'confirm'  => 'required|matches[password]',
        ];
        $messages = [
            'name'     => ['required' => 'Please enter your name.', 'min_length' => 'Name must be at least 2 characters.'],
            'email'    => ['required' => 'Please enter your email.', 'valid_email' => 'Please enter a valid email address.', 'is_unique' => 'An account with this email already exists.'],
            'password' => ['required' => 'Please create a password.', 'min_length' => 'Password must be at least 6 characters.'],
            'confirm'  => ['required' => 'Please confirm your password.', 'matches' => 'Passwords do not match.'],
        ];
        if (! $this->validate($rules, $messages)) {
            return redirect()->back()->withInput()
                ->with('errors', $this->validator->getErrors());
        }
        (new UserModel())->save([
            'name'     => $this->request->getPost('name'),
            'email'    => $this->request->getPost('email'),
            'password' => $this->request->getPost('password'),
        ]);
        return redirect()->to('/login')->with('message', 'Account created! You can now log in with your email and password.');
    }

    public function login()
    {
        return view('auth/login', ['title' => 'Login']);
    }

    public function attemptLogin()
    {
        $user = (new UserModel())->where('email', $this->request->getPost('email'))->first();
        if (! $user || ! password_verify($this->request->getPost('password'), $user['password'])) {
            return redirect()->back()->withInput()->with('errors', ['Invalid email or password.']);
        }
        session()->regenerate();
        session()->set([
            'user_id'   => $user['id'],
            'user_name' => $user['name'],
            'user_avatar' => $user['avatar'] ?? null,
            'logged_in' => true,
        ]);
        return redirect()->to('/dashboard')->with('message', 'Welcome back, ' . $user['name'] . '!');
    }

    public function logout()
    {
        // Clear the login and issue a new session id (destroy() would also wipe the flash message)
        session()->remove(['user_id', 'user_name', 'user_avatar', 'logged_in']);
        session()->regenerate(true);
        return redirect()->to('/login')->with('message', 'Logged out.');
    }
}
