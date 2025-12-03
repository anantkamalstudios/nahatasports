<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\UserModel;

class User extends BaseController
{
    public function save_registration()
    {
        helper(['form']);

        $model = new UserModel();
            
        $name = trim($this->request->getPost('name'));
        $phone = trim($this->request->getPost('phone'));
        $email = trim($this->request->getPost('email'));
        $password = $this->request->getPost('password');
        $confirmPassword = $this->request->getPost('confirmPassword');

        if (empty($name) || empty($phone) || empty($email) || empty($password) || empty($confirmPassword)) {
            return redirect()->back()->with('error', 'All fields are required!')->withInput();
        }

        if ($password !== $confirmPassword) {
            return redirect()->back()->with('error', 'Passwords do not match!')->withInput();
        }

        $existingUser = $model->where('email', $email)->orWhere('phone', $phone)->first();

        if ($existingUser) {
            return redirect()->back()->with('error', 'Email or phone already registered!')->withInput();
        }

        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $model->insert([
            'name'  => $name,
            'phone' => $phone,
            'email' => $email,
            'password' => $hashedPassword,
            'role' => 'user' // or 'student'
        ]);

        return redirect()->back()->with('success', 'Registration successful! Please login.');
    }
}