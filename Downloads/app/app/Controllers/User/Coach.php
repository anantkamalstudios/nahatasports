<?php

namespace App\Controllers\User;

use App\Controllers\BaseController;

use App\Models\CoachModel;
use App\Models\SportModel;
use App\Models\BatchModel;

class Coach extends BaseController
{

    public function coach()
    {
        $sportModel = new \App\Models\SportModel();
        $coachModel = new \App\Models\CoachModel();
        $batchModel = new \App\Models\BatchModel();

        $sports = $sportModel->findAll();
        $coaches = $coachModel->findAll();
        $batches = $batchModel->findAll();

        $data = [
            'sports' => $sports,
            'coaches' => $coaches,
            'batches' => $batches,
        ];

        return view('user/coach', $data);
    }




    public function coach_list($sport_id)
    {
        $coachModel = new \App\Models\CoachModel();
        $sportModel = new \App\Models\SportModel();

        $sport = $sportModel->find($sport_id);

        $coaches = $coachModel->where('sport_id', $sport_id)->findAll();

        $data = [
            'sport' => $sport,
            'coaches' => $coaches,
        ];

        return view('user/coach_list', $data);
    }

    public function coach_list_($sport_id)
    {
        $coachModel = new \App\Models\CoachModel();
        $sportModel = new \App\Models\SportModel();

        $sport = $sportModel->find($sport_id);

        $coaches = $coachModel->where('sport_id', $sport_id)->findAll();

        $data = [
            'sport' => $sport,
            'coaches' => $coaches,
            'status' => $coaches,
        ];

        return view('user/admin/coach_list_', $data);
    }

    public function admin_coach()
    {
        $model = new \App\Models\CoachModel();

        $data['coaches'] = $model->findAll();

        return view('Coach/admin/admin_coach', $data);
    }

    public function add_coach()
    {
        $sportModel = new \App\Models\SportModel();


        $data['sports'] = $sportModel->findAll();

        return view('Coach/admin/add_coach', $data);
    }

    public function save_coach()
    {
        $coachModel = new \App\Models\CoachModel();
        $sportModel = new \App\Models\SportModel();
        $userModel  = new \App\Models\UserModel(); // ✅ Load UserModel

        $sport_id = $this->request->getPost('sport_id');

        // Look up sport name
        $sportData = $sportModel->find($sport_id);
        $sportName = $sportData ? $sportData['sport_name'] : null;

        // Handle availability
        $availability = $this->request->getPost('availability');
        if (is_array($availability)) {
            $availability = implode(',', $availability);
        }

        // Handle coach image
        $imageFile = $this->request->getFile('image');
        $imageName = null;
        if ($imageFile && $imageFile->isValid()) {
            $imageName = $imageFile->getRandomName();
            $imageFile->move(ROOTPATH . 'public/uploads/coaches/', $imageName);
        }

        // Handle certification file
        $certFile = $this->request->getFile('certification_file');
        $certName = null;
        if ($certFile && $certFile->isValid()) {
            $certName = $certFile->getRandomName();
            $certFile->move(ROOTPATH . 'public/uploads/certifications/', $certName);
        }

        // ✅ Get Coach name, phone, email
        $name  = $this->request->getPost('name');
        $phone = $this->request->getPost('phone');
        $email = $this->request->getPost('email');

        $hashedPassword = password_hash($email, PASSWORD_DEFAULT);

        // ✅ Save to users table too
        $userData = [
            'name'     => $name,
            'phone'    => $phone,
            'email'    => $email,
            'password' => $hashedPassword,
            'role'     => 'coach',
        ];
        $userModel->insert($userData);

        // ✅ Save to coaches table
        $coachData = [
            'name'               => $name,
            // 'phone'              => $phone, // also store phone in coach table if needed
            // 'email'              => $email, // also store email in coach table if needed
            'sport_id'           => $sport_id,
            'sport'              => $sportName,
            'price'              => $this->request->getPost('price'),
            'availability'       => $availability,
            'certification_text' => $this->request->getPost('certification_text'),
            'certification_file' => $certName,
            'awards'             => $this->request->getPost('awards'),
            'ground'             => $this->request->getPost('ground'),
            'image'              => $imageName,
        ];

        $coachModel->insert($coachData);

        return redirect()->to('/add_coach')->with('success', 'Coach added successfully!');
    }

    public function edit_coach($id)
    {
        $coachModel = new \App\Models\CoachModel();
        $sportModel = new \App\Models\SportModel();

        $data['coach'] = $coachModel->find($id);
        if (!$data['coach']) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound("Coach not found");
        }

        $data['sports'] = $sportModel->findAll();
        return view('Coach/admin/edit_coach', $data);
    }

    public function update_coach($id)
    {
        $model = new \App\Models\CoachModel();
        $sportModel = new \App\Models\SportModel();

        $coach = $model->find($id);
        if (!$coach) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound("Coach with ID $id not found");
        }

        // Get sport_id from form input
        $sport_id = $this->request->getPost('sport_id');

        // Fetch sport name by id
        $sportData = $sportModel->find($sport_id);
        $sportName = $sportData ? $sportData['sport_name'] : null;

        $availability = $this->request->getPost('availability');
        if (is_array($availability)) {
            $availability = implode(',', $availability);
        }

        // Handle image upload if new image provided
        $imageFile = $this->request->getFile('image');
        $imageName = $coach['image'];  // default to old image
        if ($imageFile && $imageFile->isValid() && !$imageFile->hasMoved()) {
            $imageName = $imageFile->getRandomName();
            $imageFile->move(ROOTPATH . 'public/uploads/coaches/', $imageName);
            // Optionally delete old image file here
        }

        // Handle certification file upload (optional)
        $certFile = $this->request->getFile('certification_file');
        $certName = $coach['certification_file'];  // default to old file
        if ($certFile && $certFile->isValid() && !$certFile->hasMoved()) {
            $certName = $certFile->getRandomName();
            $certFile->move(ROOTPATH . 'public/uploads/certifications/', $certName);
            // Optionally delete old certification file here
        }

        $data = [
            'name'              => $this->request->getPost('name'),
            'sport_id'          => $sport_id,     // update sport_id
            'sport'             => $sportName,    // update sport name
            'price'             => $this->request->getPost('price'),
            'availability'      => $availability,
            'certification_text' => $this->request->getPost('certification_text'),
            'certification_file' => $certName,
            'awards'            => $this->request->getPost('awards'),
            'ground'            => $this->request->getPost('ground'),
            'image'             => $imageName,
        ];

        $model->update($id, $data);

        return redirect()->to('/admin_coach')->with('success', 'Coach updated successfully!');
    }

    public function delete_coach($id)
    {
        $model = new \App\Models\CoachModel();

        $coach = $model->find($id);

        if (!$coach) {
            return redirect()->back()->with('error', 'Coach not found.');
        }

        if (!empty($coach['image']) && file_exists(ROOTPATH . 'public/uploads/coaches/' . $coach['image'])) {
            unlink(ROOTPATH . 'public/uploads/coaches/' . $coach['image']);
        }
        if (!empty($coach['certification_file']) && file_exists(ROOTPATH . 'public/uploads/certifications/' . $coach['certification_file'])) {
            unlink(ROOTPATH . 'public/uploads/certifications/' . $coach['certification_file']);
        }

        $model->delete($id);

        return redirect()->to('/admin_coach')->with('success', 'Coach deleted successfully!');
    }
    
    
    public function apiCoach()
    {
    $sportModel = new \App\Models\SportModel();
    $coachModel = new \App\Models\CoachModel();
    $batchModel = new \App\Models\BatchModel();

    // Optional filters from query params
    $sportId = $this->request->getGet('sport_id');
    $coachId = $this->request->getGet('coach_id');
    $batchId = $this->request->getGet('batch_id');

    $sports = $sportModel->findAll();
    $coaches = $coachModel->findAll();
    $batches = $batchModel->findAll();

    // Filter if parameters provided
    if ($sportId) {
        $sports = $sportModel->where('id', $sportId)->findAll();
    }
    if ($coachId) {
        $coaches = $coachModel->where('id', $coachId)->findAll();
    }
    if ($batchId) {
        $batches = $batchModel->where('id', $batchId)->findAll();
    }

    return $this->response->setJSON([
        'success' => true,
        'sports'  => $sports,
        'coaches' => $coaches,
        'batches' => $batches,
    ]);
}

}
