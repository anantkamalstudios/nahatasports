<?php

namespace App\Controllers;

use App\Models\UserModel;

class User extends BaseController
{
    public function save_registration()
    {
        helper(['form']);

        $model = new UserModel();

        $name = $this->request->getPost('name');
        $phone = $this->request->getPost('phone');
        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');
        $confirmPassword = $this->request->getPost('confirmPassword');

        if ($password !== $confirmPassword) {
            return redirect()->back()->with('error', 'Passwords do not match!')->withInput();
        }

        $existingUser = $model->where('email', $email)
                              ->orWhere('phone', $phone)
                              ->first();

        if ($existingUser) {
            return redirect()->back()->with('error', 'Email or phone already registered!')->withInput();
        }

        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $data = [
            'name'     => $name,
            'phone'    => $phone,
            'email'    => $email,
            'password' => $hashedPassword,
            'role'     => 'student' 
            
        ];

        if ($model->save($data)) {
        return redirect()->back()->with('swal_success', 'Registration successful! Please log in.');
    } else {
        $errors = $model->errors();
        $errorMsg = !empty($errors) ? implode(', ', $errors) : 'Failed to save user!';
        return redirect()->back()->with('swal_error', $errorMsg)->withInput();
    }
    }


public function login()
{
    $model = new UserModel();

    $email = $this->request->getPost('email');
    $password = $this->request->getPost('password');

    $user = $model->where('email', $email)->first();

    if (!$user) {
        if ($this->request->isAJAX()) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Email not found.']);
        }
        return redirect()->back()->with('error', 'Email not found.')->withInput();
    }

    if (!password_verify($password, $user['password'])) {
        if ($this->request->isAJAX()) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Incorrect password.']);
        }
        return redirect()->back()->with('error', 'Incorrect password.')->withInput();
    }

    $this->setUserSession($user);

    if ($this->request->isAJAX()) {
        return $this->response->setJSON(['status' => 'success', 'message' => 'Login successful!']);
    }

    return redirect()->to('/dashboard')->with('success', 'Login successful!');
}


   private function setUserSession($user)
{
    $session = session();

    $sessionData = [
        'id'    => $user['id'],
        'name'  => $user['name'],
        'email' => $user['email'],
        'role'  => $user['role'],
    ];

    if ($user['role'] === 'coach') {
        $sessionData['coach_id'] = $user['id'];
    }

    $session->set($sessionData);
    return true;
}


    public function logout()
    {
        session()->destroy();
        return redirect()->to('/')->with('success', 'You are logged out.');
    }



    public function admin_login()
{
    return view('login_view');
}

}