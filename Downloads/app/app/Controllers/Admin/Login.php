<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\UserModel;

class Login extends BaseController
{
    public function login()
    {
        return view('admin/login');
    }
    
    public function forgotPasswordPage()
    {
        return view('admin/forgot_password');
    }

    public function verifyOtpPage()
    {
        return view('admin/verify_otp');
    }

    public function resetPasswordPage()
    {
        return view('admin/reset_password');
    }

    public function checkLogin()
    {
        $email       = trim(strtolower($this->request->getPost('email')));
        $password    = $this->request->getPost('password');
        $redirectUrl = $this->request->getPost('redirect_url');
    
        // Validate redirect URL
        $redirectUrl = filter_var($redirectUrl, FILTER_VALIDATE_URL) && strpos($redirectUrl, base_url()) === 0 ? $redirectUrl : base_url('/');
    
        $userModel = new UserModel();
        
        try {
            $user = $userModel->where('email', $email)->first();
            if (!$user) {
                return redirect()->to(base_url('login'))->with('error', 'Email not found');
            }
    
            if (!password_verify($password, $user['password'])) {
                // Optionally track failed attempts
                return redirect()->to(base_url('login'))->with('error', 'Incorrect password');
            }
    
            // Regenerate session ID
            session()->regenerate();
    
            session()->set([
                'user_id'   => $user['id'],
                'name'      => $user['name'],
                'email'     => $user['email'],
                'role'      => $user['role'],
                'logged_in' => true
            ]);
    
            if (in_array($user['role'], ['admin', 'coach'])) {
                return redirect()->to(base_url('dashboard'))->with('success', 'Welcome back, ' . $user['name'] . '!');
            }
    
            return redirect()->to($redirectUrl);
        } catch (\Exception $e) {
            return redirect()->to(base_url('login'))->with('error', 'An error occurred. Please try again later.');
        }
    }

    public function coaching_enquiry()
    {
        $session = session();
        $user_id = $session->get('user_id');
        $role = $session->get('role');
    
        if (!$user_id) {
            return redirect()->to('/login')->with('error', 'Please login first.');
        }
    
        $enquiryModel = new EnquiryModel();
    
        $builder = $enquiryModel
            ->select('
                enquiries.*,
                coaches.name as coach_name,
                sports.sport_name,
                users.name as user_name,
                users.email as user_email,
                users.phone as user_contact
            ')
            ->join('coaches', 'coaches.id = enquiries.coach_id')
            ->join('sports', 'sports.id = coaches.sport_id')
            ->join('users', 'users.id = enquiries.user_id');
    
        if ($role === 'admin') {
            // See all
        } elseif ($role === 'coach') {
            $coach_id = $session->get('coach_id');
            $builder->where('enquiries.coach_id', $coach_id);
        } else {
            $builder->where('enquiries.user_id', $user_id);
        }
    
        $enquiries = $builder->orderBy('enquiries.created_at', 'DESC')->findAll();
    
        return view('Coach/admin/coaching_enquiry', [
            'enquiries' => $enquiries
        ]);
    }

    public function logout()
    {
        $role = session()->get('role'); 
    
        session()->destroy();  
    
        if ($role === 'admin') {
            return redirect()->to(base_url('login'));
        } else {
            return redirect()->to(base_url('/'));
        }
    }
    
    public function googleLoginProcess()
    {
        $input = $this->request->getJSON(true);

        if (empty($input['idToken'])) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Google ID Token missing'
            ]);
        }

        $idToken = $input['idToken'];
        $url = "https://oauth2.googleapis.com/tokeninfo?id_token=" . $idToken;

        // Using CURL instead of file_get_contents
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);
        $response = curl_exec($ch);
        $error = curl_error($ch);
        curl_close($ch);

        if (!$response) {
            return $this->response->setJSON([
                'status' => false,
                'message' => "Google verification failed: $error"
            ]);
        }

        $google = json_decode($response, true);

        if (!isset($google['email'])) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Invalid Google ID Token'
            ]);
        }

        // Audience check
        $WEB_CLIENT_ID = "69937713669-t3v8j3mlgt197meogeubie66aekekpi3.apps.googleusercontent.com";

        if ($google['aud'] !== $WEB_CLIENT_ID) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Google Client ID mismatch'
            ]);
        }

        // Extract data
        $email = $google['email'];
        $name  = $google['name'] ?? '';
        $photo = $google['picture'] ?? '';

        $userModel = new UserModel();
        $existing = $userModel->where('email', $email)->first();

        // If user exists → login
        if ($existing) {
            session()->set([
                'user_id'   => $existing['id'],
                'name'      => $existing['name'],
                'email'     => $existing['email'],
                'role'      => $existing['role'],
                'logged_in' => true
            ]);

            return $this->response->setJSON([
                'status' => true,
                'message' => 'Login successful',
                'redirect' => base_url('/')
            ]);
        }

        // Register new user ---------------------

        // Generate ID card
        $lastUser = $userModel->select('id_card')->orderBy('id', 'DESC')->first();
        $next = $lastUser ? ((int) str_replace('STD', '', $lastUser['id_card']) + 1) : 1;
        $idCard = 'STD' . str_pad($next, 4, '0', STR_PAD_LEFT);

        $data = [
            'name'         => $name,
            'email'        => $email,
            'id_card'      => $idCard,
            'student_photo'=> null,
            'google_photo' => $photo,
            'password'     => password_hash(uniqid(), PASSWORD_DEFAULT),
            'role'         => 'user'
        ];

        $userModel->insert($data);
        $userID = $userModel->getInsertID();

        session()->set([
            'user_id'   => $userID,
            'name'      => $name,
            'email'     => $email,
            'role'      => 'user',
            'logged_in' => true
        ]);

        return $this->response->setJSON([
            'status' => true,
            'message' => 'Signup successful',
            'redirect' => base_url('/')
        ]);
    }
}