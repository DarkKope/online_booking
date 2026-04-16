<?php

namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    public function index()
    {
        // Redirect to login if someone visits /auth
        return redirect()->to('/login');
    }
    
    public function login()
    {
        if (session()->get('isLoggedIn')) {
            return redirect()->to('/dashboard');
        }
        
        $data['title'] = 'Login';
        return view('templates/header', $data)
             . view('auth/login')
             . view('templates/footer');
    }
    
    public function attemptLogin()
    {
        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');
        
        $model = new UserModel();
        $user = $model->where('email', $email)->first();
        
        if (!$user) {
            return redirect()->back()->with('error', 'Email not found');
        }
        
        if ($password == $user['password']) {
            session()->set([
                'id' => $user['id'],
                'name' => $user['name'],
                'email' => $user['email'],
                'role' => $user['role'],
                'isLoggedIn' => true
            ]);
            
            return redirect()->to('/dashboard')->with('message', 'Welcome ' . $user['name']);
        }
        
        return redirect()->back()->with('error', 'Invalid password');
    }
    
    public function register()
    {
        if (session()->get('isLoggedIn')) {
            return redirect()->to('/dashboard');
        }
        
        $data['title'] = 'Register';
        return view('templates/header', $data)
             . view('auth/register')
             . view('templates/footer');
    }
    
    public function attemptRegister()
    {
        $model = new UserModel();
        
        $existing = $model->where('email', $this->request->getPost('email'))->first();
        if ($existing) {
            return redirect()->back()->with('error', 'Email already registered');
        }
        
        $data = [
            'name' => $this->request->getPost('name'),
            'email' => $this->request->getPost('email'),
            'password' => $this->request->getPost('password'),
            'role' => 'customer'
        ];
        
        if ($model->save($data)) {
            return redirect()->to('/login')->with('message', 'Registration successful! Please login.');
        }
        
        return redirect()->back()->with('error', 'Registration failed');
    }
    
    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login')->with('message', 'Logged out successfully');
    }
}