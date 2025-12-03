<?php

namespace App\Filters;

use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Filters\FilterInterface;

use App\Models\UserModel;
use CodeIgniter\Controller;

class Auth implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        if (!session()->get('logged_in')) {
            return redirect()->to(base_url('login'))->with('error', 'Invalid email or password');
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // no after logic
    }


     public function save_registration()
    {
        helper(['form']);

        $userModel = new UserModel();

        $name     = $this->request->getPost('name');
        $phone    = $this->request->getPost('phone');
        $email    = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $data = [
            'name'     => $name,
            'phone'    => $phone,
            'email'    => $email,
            'password' => $hashedPassword,
        ];

        $userModel->insert($data);

        return redirect()->back()->with('success', 'Registration saved!');
    }
}
