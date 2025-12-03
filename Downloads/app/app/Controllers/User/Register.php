<?php
namespace App\Controllers\User;

use App\Controllers\BaseController;
use App\Models\UserModel;

class Register extends BaseController
{
    
    // public function save_registration()
    // {
    //     helper(['form', 'url']);
    
    //     $userModel = new UserModel();
    
    //     $validation = \Config\Services::validation();
    
    //     $validation->setRules([
    //         'name'           => 'required|min_length[3]',
    //         'phone'          => 'required|numeric|min_length[10]',
    //         'email'          => 'required|valid_email|is_unique[users.email]',
    //         'password'       => 'required|min_length[6]',
    //         'confirmPassword'=> 'matches[password]',
    //         'student_photo'  => 'uploaded[student_photo]|max_size[student_photo,2048]|is_image[student_photo]',
    //         'passcode'  => 'permit_empty'
    //     ]);
    
    //     if (!$this->validate($validation->getRules())) {
    //         return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
    //     }
    
    //     // Handle photo upload
    //     $file = $this->request->getFile('student_photo');
    //     $photoName = $file->getRandomName();
    //     $file->move('public/uploads/students', $photoName);
    
    //     // Generate sequential student ID card (STD + zero-padded serial number)
    //     $lastUser = $userModel->select('id_card')->orderBy('id', 'DESC')->first();
    
    //     if ($lastUser && isset($lastUser['id_card'])) {
    //         // Extract last number
    //         $lastNumber = (int) str_replace('STD', '', $lastUser['id_card']);
    //         $newNumber  = $lastNumber + 1;
    //     } else {
    //         $newNumber = 1;
    //     }
    
    //     $idCard = 'STD' . str_pad($newNumber, 4, '0', STR_PAD_LEFT); 
    //     $coachId = $this->request->getPost('coach_id') ?: session()->get('coach_id');
    
    //     $data = [
    //         'name'           => $this->request->getPost('name'),
    //         'phone'          => $this->request->getPost('phone'),
    //         'parent_contact' => $this->request->getPost('parent_contact'),
    //         'email'          => $this->request->getPost('email'),
    //         'dob'            => $this->request->getPost('dob'),
    //         'id_card'        => $idCard,
    //         'blood_group'    => $this->request->getPost('blood_group'),
    //         'gender'         => $this->request->getPost('gender'),
    //         'passcode'         => $this->request->getPost('passcode'),
    //         'student_photo'  => $photoName,
    //         'password'       => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
    //         'role'           => 'user',
    //         'coach_id'       => $coachId ?? null,
    //     ];
    //     // print_r($data);die;
    
    //     $userModel->insert($data);
    
    //     return redirect()->back()->with('success', "Registration completed successfully! Your ID Card: $idCard");
    // }



    public function save_registration()
    {
        helper(['form', 'url']);
    
        $userModel = new UserModel();
    
        $validation = \Config\Services::validation();
    
        $validation->setRules([
            'name'            => 'required|min_length[3]',
            'phone'           => 'required|numeric|min_length[10]',
            'email'           => 'required|valid_email|is_unique[users.email]',
            'password'        => 'required|min_length[6]',
            'confirmPassword' => 'matches[password]',
            'student_photo'   => 'uploaded[student_photo]|max_size[student_photo,2048]|is_image[student_photo]',
            'passcode'        => 'permit_empty'
        ]);
    
        if (!$this->validate($validation->getRules())) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
    
        // Handle photo upload
        $file = $this->request->getFile('student_photo');
        $photoName = $file->getRandomName();
        $file->move('public/uploads/students', $photoName);
    
        // Generate sequential student ID card (STD + zero-padded serial number)
        $lastUser = $userModel->select('id_card')->orderBy('id', 'DESC')->first();
    
        if ($lastUser && isset($lastUser['id_card'])) {
            $lastNumber = (int) str_replace('STD', '', $lastUser['id_card']);
            $newNumber = $lastNumber + 1;
        } else {
            $newNumber = 1;
        }
    
        $idCard = 'STD' . str_pad($newNumber, 4, '0', STR_PAD_LEFT);
        $coachId = $this->request->getPost('coach_id') ?: session()->get('coach_id');
    
        $password = $this->request->getPost('password');
    
        $data = [
            'name'           => $this->request->getPost('name'),
            'phone'          => $this->request->getPost('phone'),
            'parent_contact' => $this->request->getPost('parent_contact'),
            'email'          => $this->request->getPost('email'),
            'dob'            => $this->request->getPost('dob'),
            'id_card'        => $idCard,
            'blood_group'    => $this->request->getPost('blood_group'),
            'gender'         => $this->request->getPost('gender'),
            'passcode'       => $this->request->getPost('passcode'),
            'student_photo'  => $photoName,
            'password'       => password_hash($password, PASSWORD_DEFAULT),
            'role'           => 'user',
            'coach_id'       => $coachId ?? null,
        ];
    
        $userModel->insert($data);
    
        // --- Send Email to Student ---
        $email = $this->request->getPost('email');
        $name = $this->request->getPost('name');
    
        if (!empty($email)) {
            $emailService = \Config\Services::email();
            $emailService->setFrom('support@nahatasports.com', 'Nahata Sports');
            $emailService->setTo($email);
            $emailService->setSubject('Your Student Account Credentials');
            $emailService->setMessage("
                Dear $name,<br><br>
                Your student account has been created successfully.<br><br>
                <b>ID Card:</b> $idCard <br>
                <b>Email:</b> $email <br>
                <b>Password:</b> $password <br><br>
                Please change your password after login.<br><br>
                Regards,<br>
                Nahata Sports Team
            ");
    
            if (!$emailService->send()) {
                log_message('error', 'Email sending failed: ' . print_r($emailService->printDebugger(['headers','body']), true));
            }
        }
    
        return redirect()->back()->with('success', "Registration completed successfully! Your ID Card: $idCard");
    }

}
