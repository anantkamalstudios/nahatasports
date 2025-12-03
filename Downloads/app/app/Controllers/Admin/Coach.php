<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\CoachModel;
use App\Models\SportModel;
use App\Models\UserModel;

class Coach extends BaseController
{
    public function admin_coach()
    {
        $coachModel = new CoachModel();
        $data['coaches'] = $coachModel->findAll();
        return view('admin/admin_coach', $data);
    }

    public function add_coach()
    {
        $sportModel = new SportModel();
        $data['sports'] = $sportModel->findAll();
        return view('admin/add_coach', $data);
    }

    public function save_coach()
    {
        $coachModel = new CoachModel();
        $sportModel = new SportModel();
        $userModel  = new UserModel();
        $db = \Config\Database::connect();

        try {
            $db->transStart();

            $name = $this->request->getPost('name');
            $phone = $this->request->getPost('phone');
            $email = trim($this->request->getPost('email'));
            $sport_id = $this->request->getPost('sport_id');
            $price = $this->request->getPost('price');
            $ground = $this->request->getPost('ground');
            $availability = $this->request->getPost('availability');
            if (is_array($availability)) $availability = implode(',', $availability);
            $certification_text = $this->request->getPost('certification_text');
            $awards = $this->request->getPost('awards');
            $coachbio = $this->request->getPost('coachbio');

            $sportData = $sportModel->find($sport_id);
            $sportName = $sportData ? $sportData['sport_name'] : null;

            // --- Image ---
            $imageFile = $this->request->getFile('image');
            $imageName = null;
            if ($imageFile && $imageFile->isValid() && !$imageFile->hasMoved()) {
                $imageName = $imageFile->getRandomName();
                $imageFile->move(ROOTPATH . 'public/uploads/coaches/', $imageName);
            }

            // --- Certification File ---
            $certFile = $this->request->getFile('certification_file');
            $certName = null;
            if ($certFile && $certFile->isValid() && !$certFile->hasMoved()) {
                $certName = $certFile->getRandomName();
                $certFile->move(ROOTPATH . 'public/uploads/certifications/', $certName);
            }

            // --- Random Password ---
            $plainPassword = bin2hex(random_bytes(4));

            // --- Insert User ---
            $userData = [
                'name' => $name,
                'phone' => $phone,
                'email' => $email,
                'password' => password_hash($plainPassword, PASSWORD_DEFAULT),
                'role' => 'coach',
            ];
            if (!$userModel->insert($userData)) throw new \Exception(json_encode($userModel->errors()));
            $user_id = $userModel->getInsertID();

            // --- Insert Coach ---
            $coachData = [
                'user_id' => $user_id,
                'name' => $name,
                'sport_id' => $sport_id,
                'sport' => $sportName,
                'price' => $price,
                'availability' => $availability,
                'certification_text' => $certification_text,
                'certification_file' => $certName,
                'awards' => $awards,
                'ground' => $ground,
                'coachbio' => $coachbio,
                'image' => $imageName,
            ];
            if (!$coachModel->insert($coachData)) throw new \Exception(json_encode($coachModel->errors()));

            $db->transComplete();

            // --- Send Email ---
            if (!empty($email)) {
                $emailService = \Config\Services::email();
                $emailService->setFrom('support@nahatasports.com', 'Nahata Sports');
                $emailService->setTo($email);
                $emailService->setSubject('Your Coach Account Credentials');
                $emailService->setMessage("
                    Dear $name,<br><br>
                    Your coach account has been created successfully.<br><br>
                    <b>Login Email:</b> $email <br>
                    <b>Password:</b> $plainPassword <br><br>
                    Please change your password after login.<br><br>
                    Regards,<br>
                    Nahata Sports Team
                ");
                if (!$emailService->send()) {
                    log_message('error', 'Email sending failed: ' . print_r($emailService->printDebugger(['headers','body']), true));
                }
            }

            return redirect()->to('/add_coach')->with('success', 'Coach added successfully and credentials sent!');

        } catch (\Exception $e) {
            $db->transRollback();
            return redirect()->back()->with('error', 'Error saving coach: ' . $e->getMessage());
        }
    }

    public function edit_coach($id)
    {
        $coachModel = new CoachModel();
        $sportModel = new SportModel();
        $userModel  = new UserModel();

        $coach = $coachModel->find($id);
        if (!$coach) throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound("Coach not found");

        $user = $userModel->find($coach['user_id']);
        if (!$user) throw new \Exception("Linked user not found");

        $data['coach'] = $coach;
        $data['user'] = $user;
        $data['sports'] = $sportModel->findAll();

        return view('admin/edit_coach', $data);
    }

    public function update_coach($id)
    {
        $coachModel = new CoachModel();
        $sportModel = new SportModel();
        $userModel  = new UserModel();
        $db = \Config\Database::connect();

        $coach = $coachModel->find($id);
        if (!$coach) return redirect()->back()->with('error', 'Coach not found');

        $user = $userModel->find($coach['user_id']);
        if (!$user) return redirect()->back()->with('error', 'Linked user not found');

        try {
            $db->transStart();

            $name = $this->request->getPost('name');
            $phone = $this->request->getPost('phone');
            $email = trim($this->request->getPost('email'));
            $sport_id = $this->request->getPost('sport_id');
            $price = $this->request->getPost('price');
            $ground = $this->request->getPost('ground');
            $availability = $this->request->getPost('availability');
            if (is_array($availability)) $availability = implode(',', $availability);
            $certification_text = $this->request->getPost('certification_text');
            $awards = $this->request->getPost('awards');
            $coachbio = $this->request->getPost('coachbio');

            $sportData = $sportModel->find($sport_id);
            $sportName = $sportData ? $sportData['sport_name'] : null;

            // --- Image ---
            $imageFile = $this->request->getFile('image');
            $imageName = $coach['image'];
            if ($imageFile && $imageFile->isValid() && !$imageFile->hasMoved()) {
                if (!empty($imageName) && file_exists(ROOTPATH . 'public/uploads/coaches/' . $imageName)) unlink(ROOTPATH . 'public/uploads/coaches/' . $imageName);
                $imageName = $imageFile->getRandomName();
                $imageFile->move(ROOTPATH . 'public/uploads/coaches/', $imageName);
            }

            // --- Certification ---
            $certFile = $this->request->getFile('certification_file');
            $certName = $coach['certification_file'];
            if ($certFile && $certFile->isValid() && !$certFile->hasMoved()) {
                if (!empty($certName) && file_exists(ROOTPATH . 'public/uploads/certifications/' . $certName)) unlink(ROOTPATH . 'public/uploads/certifications/' . $certName);
                $certName = $certFile->getRandomName();
                $certFile->move(ROOTPATH . 'public/uploads/certifications/', $certName);
            }

            // --- Update User ---
            $sendEmail = false;
            $plainPassword = null;

            if ($email !== $user['email']) {
                $plainPassword = bin2hex(random_bytes(4));
                $sendEmail = true;
            }

            $userData = [
                'name' => $name,
                'phone' => $phone,
                'email' => $email
            ];
            if ($sendEmail) $userData['password'] = password_hash($plainPassword, PASSWORD_DEFAULT);

            if (!$userModel->update($user['id'], $userData)) throw new \Exception(json_encode($userModel->errors()));

            // --- Update Coach ---
            $coachData = [
                'name' => $name,
                'sport_id' => $sport_id,
                'sport' => $sportName,
                'price' => $price,
                'availability' => $availability,
                'certification_text' => $certification_text,
                'certification_file' => $certName,
                'awards' => $awards,
                'ground' => $ground,
                'coachbio' => $coachbio,
                'image' => $imageName,
            ];
            if (!$coachModel->update($id, $coachData)) throw new \Exception(json_encode($coachModel->errors()));

            $db->transComplete();

            // --- Send Email if email changed ---
            if ($sendEmail && !empty($email)) {
                $emailService = \Config\Services::email();
                $emailService->setFrom('support@nahatasports.com', 'Nahata Sports');
                $emailService->setTo($email);
                $emailService->setSubject('Coach Account Updated');
                $emailService->setMessage("
                    Dear $name,<br><br>
                    Your coach account email has been updated.<br><br>
                    <b>Login Email:</b> $email <br>
                    <b>Password:</b> $plainPassword <br><br>
                    Please change your password after login.<br><br>
                    Regards,<br>
                    Nahata Sports Team
                ");
                if (!$emailService->send()) log_message('error', 'Email sending failed: ' . print_r($emailService->printDebugger(['headers','body']), true));
            }

            return redirect()->to('/admin_coach')->with('success', 'Coach updated successfully!');

        } catch (\Exception $e) {
            $db->transRollback();
            return redirect()->back()->with('error', 'Error updating coach: ' . $e->getMessage());
        }
    }

    public function delete_coach($id)
    {
        $coachModel = new CoachModel();
        $userModel  = new UserModel();

        $coach = $coachModel->find($id);
        if (!$coach) return redirect()->back()->with('error', 'Coach not found');

        // Delete files
        if (!empty($coach['image']) && file_exists(ROOTPATH . 'public/uploads/coaches/' . $coach['image'])) unlink(ROOTPATH . 'public/uploads/coaches/' . $coach['image']);
        if (!empty($coach['certification_file']) && file_exists(ROOTPATH . 'public/uploads/certifications/' . $coach['certification_file'])) unlink(ROOTPATH . 'public/uploads/certifications/' . $coach['certification_file']);

        // Delete from Coach and User table
        $coachModel->delete($id);
        $userModel->delete($coach['user_id']);

        return redirect()->to('/admin_coach')->with('success', 'Coach deleted successfully!');
    }
}




// namespace App\Controllers\Admin;

// use App\Controllers\BaseController;
// use App\Models\CoachModel;
// use App\Models\SportModel;
// use App\Models\UserModel;

// class Coach extends BaseController
// {
//     public function admin_coach()
//     {
//         $model = new CoachModel();
//         $data['coaches'] = $model->findAll();

//         return view('admin/admin_coach', $data);
//     }

//     public function add_coach()
//     {
//         $sportModel = new SportModel();
//         $data['sports'] = $sportModel->findAll();

//         return view('admin/add_coach', $data);
//     }

    
//     public function save_coach()
//     {
//         $coachModel = new CoachModel();
//         $sportModel = new SportModel();
//         $userModel  = new UserModel();
    
//         $db = \Config\Database::connect();
    
//         try {
//             $db->transStart(); 
    
//             // --- Sport Data ---
//             $sport_id = $this->request->getPost('sport_id');
//             $sportData = $sport_id ? $sportModel->find($sport_id) : null;
//             $sportName = $sportData ? $sportData['sport_name'] : null;
    
//             // --- Availability ---
//             $availability = $this->request->getPost('availability');
//             if (is_array($availability)) $availability = implode(',', $availability);
    
//             // --- Image Upload ---
//             $imageFile = $this->request->getFile('image');
//             $imageName = null;
//             if ($imageFile && $imageFile->isValid() && !$imageFile->hasMoved()) {
//                 $imageName = $imageFile->getRandomName();
//                 $imageFile->move(ROOTPATH . 'public/uploads/coaches/', $imageName);
//             }
    
//             // --- Certification File Upload ---
//             $certFile = $this->request->getFile('certification_file');
//             $certName = null;
//             if ($certFile && $certFile->isValid() && !$certFile->hasMoved()) {
//                 $certName = $certFile->getRandomName();
//                 $certFile->move(ROOTPATH . 'public/uploads/certifications/', $certName);
//             }
    
//             // --- Basic Info ---
//             $name  = $this->request->getPost('name') ?? null;
//             $phone = $this->request->getPost('phone') ?? null;
//             $email = trim($this->request->getPost('email') ?? '');
    
//             // --- Generate Random Password ---
//             $plainPassword = bin2hex(random_bytes(4)); // 8 chars random password
    
//             // --- Insert User ---
//             $userData = [
//                 'name'     => $name,
//                 'phone'    => $phone,
//                 'email'    => $email !== '' ? $email : null,
//                 'password' => password_hash($plainPassword, PASSWORD_DEFAULT),
//                 'role'     => 'coach',
//             ];
    
//             if (!$userModel->insert($userData)) {
//                 $errors = $userModel->errors();
//                 throw new \Exception('User insert failed: ' . json_encode($errors));
//             }
    
//             // --- Insert Coach ---
//             $coachData = [
//                 'name' => $name,
//                 'sport_id' => $sport_id,
//                 'sport' => $sportName,
//                 'price' => $this->request->getPost('price') ?? null,
//                 'availability' => $availability,
//                 'certification_text' => $this->request->getPost('certification_text') ?? null,
//                 'certification_file' => $certName ?? null,
//                 'awards' => $this->request->getPost('awards') ?? null,
//                 'ground' => $this->request->getPost('ground') ?? null,
//                 'coachbio' => $this->request->getPost('coachbio') ?? null,
//                 'image' => $imageName ?? null,
//             ];
    
//             if (!$coachModel->insert($coachData)) {
//                 $errors = $coachModel->errors();
//                 throw new \Exception('Coach insert failed: ' . json_encode($errors));
//             }
    
//             $db->transComplete();
    
//             // --- Send Login Email if Email Provided ---
//             if (!empty($email)) {
//                 $emailService = \Config\Services::email();
    
//                 $emailService->setTo($email);
//                 $emailService->setSubject('Your Coach Account Credentials');
    
//                 $message = "
//                     Dear $name,<br><br>
//                     Your coach account has been created successfully.<br><br>
//                     <b>Login Email:</b> $email <br>
//                     <b>Password:</b> $plainPassword <br><br>
//                     Please change your password after login.<br><br>
//                     Regards,<br>
//                     Nahata Sports Team
//                 ";
    
//                 $emailService->setMessage($message);
    
//                 if (!$emailService->send()) {
//                     log_message('error', 'Email sending failed: ' . print_r($emailService->printDebugger(['headers']), true));
//                 }
//             }
    
//             return redirect()->to('/add_coach')->with('success', 'Coach added successfully and credentials sent to email!');
    
//         } catch (\Exception $e) {
//             $db->transRollback();
//             return redirect()->back()->with('error', 'Error saving coach: ' . $e->getMessage());
//         }
//     }

 

//     public function edit_coach($id)
//     {
//         $coachModel = new CoachModel();
//         $sportModel = new SportModel();

//         $data['coach'] = $coachModel->find($id);
//         if (!$data['coach']) {
//             throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound("Coach not found");
//         }

//         $data['sports'] = $sportModel->findAll();
//         return view('admin/edit_coach', $data);
//     }

//     public function update_coach($id)
//     {
//         $model = new CoachModel();
//         $sportModel = new SportModel();

//         $coach = $model->find($id);
//         if (!$coach) {
//             throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound("Coach with ID $id not found");
//         }

//         $sport_id = $this->request->getPost('sport_id');
//         $sportData = $sportModel->find($sport_id);
//         $sportName = $sportData ? $sportData['sport_name'] : null;

//         $availability = $this->request->getPost('availability');
//         if (is_array($availability)) {
//             $availability = implode(',', $availability);
//         }

//         $imageFile = $this->request->getFile('image');
//         $imageName = $coach['image'];
//         if ($imageFile && $imageFile->isValid() && !$imageFile->hasMoved()) {
//             $imageName = $imageFile->getRandomName();
//             $imageFile->move(ROOTPATH . 'public/uploads/coaches/', $imageName);
//         }

//         $certFile = $this->request->getFile('certification_file');
//         $certName = $coach['certification_file'];
//         if ($certFile && $certFile->isValid() && !$certFile->hasMoved()) {
//             $certName = $certFile->getRandomName();
//             $certFile->move(ROOTPATH . 'public/uploads/certifications/', $certName);
//         }

//         $data = [
//             'name'               => $this->request->getPost('name'),
//             'sport_id'           => $sport_id,
//             'sport'              => $sportName,
//             'price'              => $this->request->getPost('price'),
//             'availability'       => $availability,
//             'certification_text' => $this->request->getPost('certification_text'),
//             'certification_file' => $certName,
//             'awards'             => $this->request->getPost('awards'),
//             'ground'             => $this->request->getPost('ground'),
//             'coachbio'           => $this->request->getPost('coachbio'),
//             'image'              => $imageName,
//         ];

//         $model->update($id, $data);

//         return redirect()->to('/admin_coach')->with('success', 'Coach updated successfully!');
//     }

//     public function delete_coach($id)
//     {
//         $model = new CoachModel();
//         $coach = $model->find($id);

//         if (!$coach) {
//             return redirect()->back()->with('error', 'Coach not found.');
//         }

//         if (!empty($coach['image']) && file_exists(ROOTPATH . 'public/uploads/coaches/' . $coach['image'])) {
//             unlink(ROOTPATH . 'public/uploads/coaches/' . $coach['image']);
//         }
//         if (!empty($coach['certification_file']) && file_exists(ROOTPATH . 'public/uploads/certifications/' . $coach['certification_file'])) {
//             unlink(ROOTPATH . 'public/uploads/certifications/' . $coach['certification_file']);
//         }

//         $model->delete($id);

//         return redirect()->to('/admin_coach')->with('success', 'Coach deleted successfully!');
//     }

//     public function coach_list($sport_id)
//     {
//         $coachModel = new \App\Models\CoachModel();
//         $sportModel = new \App\Models\SportModel();

//         $sport = $sportModel->find($sport_id);

//         $coaches = $coachModel->where('sport_id', $sport_id)->findAll();

//         $data = [
//             'sport' => $sport,
//             'coaches' => $coaches,
//             'status' => $coaches,
//         ];

//         return view('admin/coach_list', $data);
        
//     }

// }