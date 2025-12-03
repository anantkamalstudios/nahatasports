<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\SportModel;
use App\Models\BatchModel;
use App\Models\CoachModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Sports extends BaseController
{
    public function sport()
    {
        $model = new SportModel();
        $data['sports'] = $model->findAll();

        return view('admin/sport', $data);
    }

    // public function add_sport()
    // {
    //     return view('admin/add_sport');
    // }
    public function add_sport()
    {
        $coachModel = new CoachModel();
        $data['coaches'] = $coachModel->findAll();
    
        return view('admin/add_sport', $data);
    }


    

// public function save_sport()
// {
//     $sportModel = new SportModel();
//     $batchModel = new BatchModel();

//     $imageFile = $this->request->getFile('image');
//     $imageName = null;

//     if ($imageFile && $imageFile->isValid() && !$imageFile->hasMoved()) {
//         $imageName = $imageFile->getRandomName();

//         $uploadPath = ROOTPATH . 'public/uploads/sports';
//         if (!is_dir($uploadPath)) {
//             mkdir($uploadPath, 0777, true);
//         }

//         $imageFile->move($uploadPath, $imageName);
//     }

//     // Begin transaction
//     $db = \Config\Database::connect();
//     $db->transStart();

//     // Save main sport data
//     $sportData = [
//         'sport_name' => $this->request->getPost('sport_name'),
//         'ground'     => $this->request->getPost('ground'),
//         'image'      => $imageName,
//         'achivements'     => $this->request->getPost('achivements'),
//         'complex_info'     => $this->request->getPost('complex_info'),
//     ];

//     if (!$sportModel->insert($sportData)) {
//         $db->transRollback();
//         return redirect()->back()->with('error', 'Failed to save sport.');
//     }

//     $sportId = $sportModel->getInsertID();

//     // Save batch data
//     $batches = $this->request->getPost('batches') ?? [];

//     foreach ($batches as $batch) {
//         if (
//             empty($batch['name']) ||
//             empty($batch['month']) ||
//             empty($batch['age_group']) ||
//             empty($batch['duration']) ||
//             empty($batch['price']) ||
//             empty($batch['coach_id'])
//         ) {
//             continue;
//         }

//         $days = isset($batch['days']) && is_array($batch['days']) ? implode(',', $batch['days']) : '';

//         $batchData = [
//             'sport_id'   => $sportId,
//             'name'       => $batch['name'],
//             'month'       => $batch['month'],
//             'age_group'  => $batch['age_group'],
//             'duration'   => $batch['duration'],
//             'days'       => $days,
//             'start_time' => $batch['start_time'] ?? null,
//             'end_time'   => $batch['end_time'] ?? null,
//             'price'      => $batch['price'],
//             'coach_id'   => $batch['coach_id'],
//         ];

//         $batchModel->insert($batchData);
//     }

//     $db->transComplete();

//     if ($db->transStatus() === false) {
//         return redirect()->back()->with('error', 'Failed to save sport details. Please try again.');
//     }

//     return redirect()->back()->with('success', 'Sport saved successfully!');
// }

// public function save_sport()
// {
//     $sportModel = new SportModel();
//     $batchModel = new BatchModel();
//     $db = \Config\Database::connect();

//     $imageFile = $this->request->getFile('image');
//     $imageName = null;

//     if ($imageFile && $imageFile->isValid() && !$imageFile->hasMoved()) {
//         $imageName = $imageFile->getRandomName();
//         $uploadPath = ROOTPATH . 'public/uploads/sports';
//         if (!is_dir($uploadPath)) {
//             mkdir($uploadPath, 0777, true);
//         }
//         $imageFile->move($uploadPath, $imageName);
//     }

//     $db->transStart(); // Start transaction

//     // Save main sport data
//     $sportData = [
//         'sport_name'   => $this->request->getPost('sport_name'),
//         'ground'       => $this->request->getPost('ground'),
//         'image'        => $imageName,
//         'achivements'  => $this->request->getPost('achivements'),
//         'complex_info' => $this->request->getPost('complex_info'),
//     ];

//     if (!$sportModel->insert($sportData)) {
//         $db->transRollback();
//         return redirect()->back()->with('error', 'Failed to save sport.');
//     }

//     $sportId = $sportModel->getInsertID();

//     // Save multiple batches
//     $batches = $this->request->getPost('batches') ?? [];

//     foreach ($batches as $batch) {
//         // Minimal validation: require name & coach_id only
//         if (empty($batch['name']) || empty($batch['coach_id'])) {
//             continue;
//         }

//         $days = isset($batch['days']) && is_array($batch['days']) ? implode(',', $batch['days']) : '';

//         $batchData = [
//             'sport_id'   => $sportId,
//             'name'       => $batch['name'],
//             'month'      => $batch['month'] ?? null,
//             'age_group'  => $batch['age_group'] ?? null,
//             'duration'   => $batch['duration'] ?? null,
//             'days'       => $days,
//             'start_time' => $batch['start_time'] ?? null,
//             'end_time'   => $batch['end_time'] ?? null,
//             'price'      => $batch['price'] ?? 0,
//             'coach_id'   => $batch['coach_id'],
//         ];

//         $insertedId = $batchModel->insert($batchData);

//         if (!$insertedId) {
//             log_message('error', 'Batch insert failed: ' . json_encode($batchData));
//         }
//     }

//     $db->transComplete(); // Commit transaction

//     if ($db->transStatus() === false) {
//         return redirect()->back()->with('error', 'Failed to save sport details. Please try again.');
//     }

//     return redirect()->back()->with('success', 'Sport saved successfully!');
// }

public function save_sport()
{
    $sportModel = new SportModel();
    $batchModel = new BatchModel();
    $db         = \Config\Database::connect();

    // Handle image upload (optional)
    $imageName = null;
    $imageFile = $this->request->getFile('image');
    if ($imageFile && $imageFile->isValid() && !$imageFile->hasMoved()) {
        $uploadPath = ROOTPATH . 'public/uploads/sports';
        if (!is_dir($uploadPath)) {
            mkdir($uploadPath, 0777, true);
        }
        $imageName = $imageFile->getRandomName();
        $imageFile->move($uploadPath, $imageName);
    }

    $db->transStart(); // Start transaction

    // Prepare main sport data (all nullable)
    $sportData = [
        'sport_name'   => trim($this->request->getPost('sport_name')) ?: null,
        'ground'       => trim($this->request->getPost('ground')) ?: null,
        'allowed_member'       => trim($this->request->getPost('allowed_member')) ?: null,
        'image'        => $imageName ?: null,
        'achivements'  => trim($this->request->getPost('achivements')) ?: null,
        'complex_info' => trim($this->request->getPost('complex_info')) ?: null,
    ];

    if (!$sportModel->insert($sportData)) {
        $db->transRollback();
        return redirect()->back()->with('error', 'Failed to save sport.');
    }

    $sportId = $sportModel->getInsertID();

    // Handle batches (optional)
    $batches   = $this->request->getPost('batches') ?? [];
    $batchMsgs = [];
    foreach ($batches as $batch) {
        // If no coach_id or name => skip and log message
        if (empty($batch['name']) || empty($batch['coach_id'])) {
            $batchMsgs[] = "Batch skipped (missing name or coach_id)";
            continue;
        }

        $batchData = [
            'sport_id'   => $sportId,
            'name'       => trim($batch['name']) ?: null,
            'month'      => isset($batch['month']) ? trim($batch['month']) : null,
            'age_group'  => isset($batch['age_group']) ? trim($batch['age_group']) : null,
            'duration'   => isset($batch['duration']) ? trim($batch['duration']) : null,
            'days'       => (isset($batch['days']) && is_array($batch['days'])) ? implode(',', $batch['days']) : null,
            'start_time' => isset($batch['start_time']) ? trim($batch['start_time']) : null,
            'end_time'   => isset($batch['end_time']) ? trim($batch['end_time']) : null,
            'price'      => isset($batch['price']) && $batch['price'] !== '' ? $batch['price'] : null,
            'coach_id'   => $batch['coach_id'] ?? null,
        ];

        if (!$batchModel->insert($batchData)) {
            $batchMsgs[] = "Failed to insert batch: " . ($batch['name'] ?? 'Unnamed');
        } else {
            $batchMsgs[] = "Batch '{$batch['name']}' saved successfully.";
        }
    }

    $db->transComplete(); // Commit

    if ($db->transStatus() === false) {
        return redirect()->back()->with('error', 'Failed to save sport details.');
    }

    // Prepare flash messages
    $successMsg = "Sport saved successfully!";
    if (!empty($batchMsgs)) {
        $successMsg .= ' ' . implode(' ', $batchMsgs);
    }

    return redirect()->back()->with('success', $successMsg);
}


// public function edit_sport($id)
// {
//     $sportModel = new SportModel();
//     $batchModel = new BatchModel();  
//     $coachModel = new CoachModel();

//     $data['sport'] = $sportModel->find($id);
//     $data['coaches'] = $coachModel->findAll();

//     if (!$data['sport']) {
//         throw PageNotFoundException::forPageNotFound("Sport with ID $id not found");
//     }

//     $data['batches'] = $batchModel->where('sport_id', $id)->findAll();

//     return view('admin/edit_sport', $data);
// }


// public function update_sport($id)
// {
//     echo "<pre>";
//     print_r($_POST);die;
//     $sportModel = new SportModel();
//     $batchModel = new BatchModel();

//     $imageFile = $this->request->getFile('image');
//     $sport = $sportModel->find($id);
//     $imageName = $sport['image'] ?? null;

//     if ($imageFile && $imageFile->isValid() && !$imageFile->hasMoved()) {
//         $imageName = $imageFile->getRandomName();
//         $uploadPath = ROOTPATH . 'public/uploads/sports';
//         if (!is_dir($uploadPath)) {
//             mkdir($uploadPath, 0777, true);
//         }
//         $imageFile->move($uploadPath, $imageName);
//     }

//     $sportData = [
//         'sport_name' => $this->request->getPost('sport_name'),
//         'ground'     => $this->request->getPost('ground'),
//         'image'      => $imageName,
//         'achivements'     => $this->request->getPost('achivements'),
//         'complex_info'     => $this->request->getPost('complex_info'),
//     ];

//     $db = \Config\Database::connect();
//     $db->transStart();

//     $sportModel->update($id, $sportData);

//     // Remove old batches
//     $batchModel->where('sport_id', $id)->delete();

//     // Add updated batches
//     $batches = $this->request->getPost('batches') ?? [];

//     foreach ($batches as $batch) {
//         if (
//             empty($batch['name']) ||
//             empty($batch['month']) ||
//             empty($batch['age_group']) ||
//             empty($batch['duration']) ||
//             empty($batch['price']) ||
//             empty($batch['coach_id'])
//         ) {
//             continue;
//         }

//         $days = isset($batch['days']) && is_array($batch['days']) ? implode(',', $batch['days']) : '';

//         $batchData = [
//             'sport_id'   => $id,
//             'name'       => $batch['name'],
//             'month'       => $batch['month'],
//             'age_group'  => $batch['age_group'],
//             'duration'   => $batch['duration'],
//             'days'       => $days,
//             'start_time' => $batch['start_time'] ?? null,
//             'end_time'   => $batch['end_time'] ?? null,
//             'price'      => $batch['price'],
//             'coach_id'   => $batch['coach_id'],
//         ];

//         $batchModel->insert($batchData);
//     }

//     $db->transComplete();

//     if ($db->transStatus() === false) {
//         return redirect()->back()->with('error', 'Failed to update sport.');
//     }

//     return redirect()->back()->with('success', 'Sport updated successfully!');
// }


public function edit_sport($id)
{
    $sportModel = new SportModel();
    $batchModel = new BatchModel();
    $coachModel = new CoachModel();

    $sport = $sportModel->find($id);
    if (!$sport) {
        throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound("Sport with ID $id not found");
    }

    $data = [
        'sport'   => $sport,
        'coaches' => $coachModel->findAll(),
        'batches' => $batchModel->where('sport_id', $id)->orderBy('id','ASC')->findAll(),
    ];

    return view('admin/edit_sport', $data);
}


public function update_sport($id)
{
    $sportModel = new SportModel();
    $batchModel = new BatchModel();
    $db = \Config\Database::connect();

    $db->transStart(); // Start transaction

    $sport = $sportModel->find($id);
    if (!$sport) {
        return redirect()->back()->with('error', 'Sport not found');
    }

    $imageName = $sport['image'] ?? null;

    // Handle new image upload
    $imageFile = $this->request->getFile('image');
    if ($imageFile && $imageFile->isValid() && !$imageFile->hasMoved()) {
        $imageName = $imageFile->getRandomName();
        $uploadPath = ROOTPATH . 'public/uploads/sports';
        if (!is_dir($uploadPath)) mkdir($uploadPath, 0777, true);
        $imageFile->move($uploadPath, $imageName);
    }

    // Update sport
    $sportModel->update($id, [
        'sport_name'   => $this->request->getPost('sport_name'),
        'ground'       => $this->request->getPost('ground'),
        'allowed_member'       => $this->request->getPost('allowed_member'),
        'image'        => $imageName,
        'achivements'  => $this->request->getPost('achivements'),
        'complex_info' => $this->request->getPost('complex_info'),
    ]);

    // Remove old batches
    $batchModel->where('sport_id', $id)->delete();

    // Insert updated batches
    $batches = $this->request->getPost('batches') ?? [];
    foreach ($batches as $batch) {
        // Require name & coach_id
        if (empty($batch['name']) || empty($batch['coach_id'])) continue;

        $days = isset($batch['days']) && is_array($batch['days']) ? implode(',', $batch['days']) : '';

        $batchData = [
            'sport_id'   => $id,
            'name'       => $batch['name'],
            'month'      => $batch['month'] ?? null,
            'age_group'  => $batch['age_group'] ?? null,
            'duration'   => $batch['duration'] ?? null,
            'days'       => $days,
            'start_time' => $batch['start_time'] ?? null,
            'end_time'   => $batch['end_time'] ?? null,
            'price'      => $batch['price'] ?? 0,
            'coach_id'   => $batch['coach_id'],
        ];

        if (!$batchModel->insert($batchData)) {
            log_message('error', 'Batch insert failed: ' . json_encode($batchData) . ' Errors: ' . json_encode($batchModel->errors()));
        }
    }

    $db->transComplete();

    if ($db->transStatus() === false) {
        return redirect()->back()->with('error', 'Failed to update sport. Please try again.');
    }

    return redirect()->back()->with('success', 'Sport updated successfully!');
}

public function delete_sport($id)
{
    $sportModel = new SportModel();
    $batchModel = new BatchModel();

    $sport = $sportModel->find($id);
    
    if (!$sport) {
        return redirect()->back()->with('error', 'Sport not found.');
    }

    // Delete batches associated with this sport
    $batchModel->where('sport_id', $id)->delete();

    // Delete sport image if exists
    $imagePath = ROOTPATH . 'public/uploads/sports/' . $sport['image'];
    if (!empty($sport['image']) && file_exists($imagePath)) {
        unlink($imagePath);
    }

    // Delete the sport
    $sportModel->delete($id);

    return redirect()->to('/sport')->with('success', 'Sport and its batches deleted successfully!');
}



    // public function delete_sport($id)
    // {
    //     $model = new SportModel();
    //     $sport = $model->find($id);

    //     if (!$sport) {
    //         return redirect()->back()->with('error', 'Sport not found.');
    //     }

    //     // Delete image if exists
    //     $imagePath = ROOTPATH . 'public/uploads/sports/' . $sport['image'];
    //     if (!empty($sport['image']) && file_exists($imagePath)) {
    //         unlink($imagePath);
    //     }

    //     $model->delete($id);

    //     return redirect()->to('/sport')->with('success', 'Sport deleted successfully!');
    // }
}