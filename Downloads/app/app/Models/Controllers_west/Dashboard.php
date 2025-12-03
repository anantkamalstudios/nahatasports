<?php

namespace App\Controllers;

use App\Models\UserModel;

class Dashboard extends BaseController
{
    // 1️⃣ Show login page (GET)
    public function login()
    {
        return view('login_view');
    }

    // public function login_post()
    // {
    //     $model = new UserModel();

    //     $email = $this->request->getPost('email');
    //     $password = $this->request->getPost('password');

    //     $user = $model->where('email', $email)->first();

    //     if (!$user) {
    //         return redirect()->back()->with('error', 'Email not found.')->withInput();
    //     }

    //     if (!password_verify($password, $user['password'])) {
    //         return redirect()->back()->with('error', 'Incorrect password.')->withInput();
    //     }

    //     session()->regenerate();  

    //     session()->set([
    //         'user_id' => $user['id'],
    //         'name'    => $user['name'],
    //         'email'   => $user['email'],
    //         'role'    => $user['role'],
    //     ]);

    //     return redirect()->to('/dashboard')->with('success', 'Login successful!');
    // }


    // Example login_post()
public function login_post()
{
    $model = new UserModel();

    $email = $this->request->getPost('email');
    $password = $this->request->getPost('password');

    $user = $model->where('email', $email)->first();

    if (!$user) {
        return redirect()->back()->with('swal_error', 'Email not found!')->withInput();
    }

    if (!password_verify($password, $user['password'])) {
        return redirect()->back()->with('swal_error', 'Wrong password!')->withInput();
    }

    // ✅ SET USER SESSION DATA
    $session = session();
    $session->set([
        'user_id' => $user['id'],
        'name'    => $user['name'],
        'email'   => $user['email'],
        'role'    => $user['role'], // <-- Important!
        'isLoggedIn' => true
    ]);

    return redirect()->to('/dashboard');
}

    // 3️⃣ Dashboard page (protected)
    public function dashboard()
    {

        return view('dashboard/dashboard_view');
    }

    // 4️⃣ Logout
    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login')->with('success', 'Logged out successfully.');
    }
}