<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\UserModel;

class ProfileController extends BaseController
{
    public function index()
    {
        $userId = session('user_id'); 

        if (!$userId) {
            return redirect()->to(base_url('login'))->with('error', 'Please log in first.');
        }

        $userModel = new UserModel();
        $user = $userModel->find($userId);

        if (!$user) {
            return redirect()->to(base_url('login'))->with('error', 'User not found.');
        }

        return view('profile/update', [
            'title' => 'Update Profile',
            'user'  => $user
        ]);
    }

    // public function update()
    // {
    //     helper(['form', 'url']);

    //     $userId = session('user_id'); // ✅ consistent key
    //     $userModel = new UserModel();
    //     $user = $userModel->find($userId);

    //     if (!$user) {
    //         return redirect()->to(base_url('login'))->with('error', 'User not found.');
    //     }

    //     // ----------------------------
    //     // VALIDATION RULES
    //     // ----------------------------
    //     $rules = [
    //         'name'  => 'required|min_length[3]',
    //         'phone' => 'required|numeric|min_length[10]',
    //     ];

    //     // ✅ Only check unique email if it's changed
    //     $newEmail = trim($this->request->getPost('email'));
    //     if ($newEmail !== $user['email']) {
    //         $rules['email'] = 'required|valid_email|is_unique[users.email]';
    //     } else {
    //         $rules['email'] = 'required|valid_email';
    //     }

    //     // ✅ Add password rules only if changing password
    //     if (
    //         $this->request->getPost('current_password') ||
    //         $this->request->getPost('new_password') ||
    //         $this->request->getPost('confirm_password')
    //     ) {
    //         $rules['current_password'] = 'required';
    //         $rules['new_password']     = 'required|min_length[6]';
    //         $rules['confirm_password'] = 'matches[new_password]';
    //     }

    //     if (! $this->validate($rules)) {
    //         return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
    //     }

    //     // ----------------------------
    //     // VERIFY CURRENT PASSWORD (if provided)
    //     // ----------------------------
    //     if ($this->request->getPost('current_password')) {
    //         if (! password_verify($this->request->getPost('current_password'), $user['password'])) {
    //             return redirect()->back()->with('error', 'Current password is incorrect.');
    //         }
    //     }

    //     // ----------------------------
    //     // PREPARE UPDATED DATA
    //     // ----------------------------
    //     $data = [];

    //     // ✅ Update only if changed
    //     $fields = ['name', 'email', 'phone'];
    //     foreach ($fields as $field) {
    //         $newValue = trim($this->request->getPost($field));
    //         if ($newValue !== $user[$field]) {
    //             $data[$field] = $newValue;
    //         }
    //     }

    //     // ✅ Update password only if new one provided
    //     if ($this->request->getPost('new_password')) {
    //         $data['password'] = password_hash($this->request->getPost('new_password'), PASSWORD_DEFAULT);
    //     }

    //     // ✅ Handle profile image upload
    //     $file = $this->request->getFile('student_photo');
    //     if ($file && $file->isValid() && !$file->hasMoved()) {
    //         $newName = $file->getRandomName();
    //         $uploadPath = FCPATH . 'public/uploads/students';
    //         $file->move($uploadPath, $newName);

    //         // Delete old image if exists
    //         if (!empty($user['student_photo']) && file_exists($uploadPath . '/' . $user['student_photo'])) {
    //             unlink($uploadPath . '/' . $user['student_photo']);
    //         }

    //         $data['student_photo'] = $newName;
    //     }

    //     // ----------------------------
    //     // SKIP UPDATE IF NO CHANGES
    //     // ----------------------------
    //     if (empty($data)) {
    //         session()->setFlashdata('success', 'No changes detected.');
    //         return redirect()->to(base_url('profile'));
    //     }

    //     // ----------------------------
    //     // UPDATE DATABASE
    //     // ----------------------------
    //     $userModel->update($userId, $data);

    //     // ----------------------------
    //     // UPDATE SESSION DATA
    //     // ----------------------------
    //     if (isset($data['name'])) {
    //         session()->set('name', $data['name']);
    //     }
    //     if (isset($data['email'])) {
    //         session()->set('email', $data['email']);
    //     }

    //     // ----------------------------
    //     // FLASH MESSAGE + REDIRECT
    //     // ----------------------------
    //     $msg = isset($data['password'])
    //         ? 'Profile and password updated successfully!'
    //         : 'Profile updated successfully!';

    //     session()->setFlashdata('success', $msg);

    //     return redirect()->to(base_url('profile'));
    // }
    
    public function update()
    {
        helper(['form', 'url']);
        $userId = session('user_id'); 
        $userModel = new UserModel();
        $user = $userModel->find($userId);
    
        if (!$user) {
            return redirect()->to('login')->with('error', 'User not found.');
        }
    
        // VALIDATION
        $rules = [
            'name'           => 'required|min_length[3]',
            'phone'          => 'required|numeric|min_length[10]',
            'parent_contact' => 'permit_empty|numeric|min_length[10]',
            'dob'            => 'permit_empty',
            'gender'         => 'permit_empty',
            'blood_group'    => 'permit_empty',
            'google_photo'   => 'permit_empty',
        ];
    
        $email = trim($this->request->getPost('email'));
        $rules['email'] = ($email !== $user['email'])
            ? 'required|valid_email|is_unique[users.email]'
            : 'required|valid_email';
    
        // PASSWORD VALIDATION
        if ($this->request->getPost('current_password')) {
            $rules['current_password'] = 'required';
            $rules['new_password'] = 'required|min_length[6]';
            $rules['confirm_password'] = 'matches[new_password]';
        }
    
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
    
        // VERIFY PASSWORD
        if ($this->request->getPost('current_password')) {
            if (! password_verify($this->request->getPost('current_password'), $user['password'])) {
                return redirect()->back()->with('error', 'Current password is incorrect.');
            }
        }
    
        // UPDATE FIELDS
        $updateData = [
            'name'           => $this->request->getPost('name'),
            'email'          => $this->request->getPost('email'),
            'phone'          => $this->request->getPost('phone'),
            'parent_contact' => $this->request->getPost('parent_contact'),
            'dob'            => $this->request->getPost('dob'),
            'gender'         => $this->request->getPost('gender'),
            'blood_group'    => $this->request->getPost('blood_group'),
            'google_photo'   => $this->request->getPost('google_photo'),
        ];
    
        // PASSWORD
        if ($this->request->getPost('new_password')) {
            $updateData['password'] = password_hash($this->request->getPost('new_password'), PASSWORD_DEFAULT);
        }
    
        // PROFILE PHOTO
        $file = $this->request->getFile('student_photo');
        if ($file->isValid() && !$file->hasMoved()) {
            $newName = $file->getRandomName();
            $file->move(FCPATH . 'public/uploads/students', $newName);
    
            if ($user['student_photo'] && file_exists(FCPATH . 'public/uploads/students/' . $user['student_photo'])) {
                unlink(FCPATH . 'public/uploads/students/' . $user['student_photo']);
            }
    
            $updateData['student_photo'] = $newName;
        }
    
        // ID CARD
        $idcard = $this->request->getFile('id_card');
        if ($idcard->isValid() && !$idcard->hasMoved()) {
            $newID = $idcard->getRandomName();
            $idcard->move(FCPATH . 'public/uploads/idcards', $newID);
    
            if ($user['id_card'] && file_exists(FCPATH . 'public/uploads/idcards/' . $user['id_card'])) {
                unlink(FCPATH . 'public/uploads/idcards/' . $user['id_card']);
            }
    
            $updateData['id_card'] = $newID;
        }
    
        // UPDATE DB
        $userModel->update($userId, $updateData);
    
        session()->setFlashdata('success', 'Profile updated successfully!');
        return redirect()->to('profile');
    }

}
