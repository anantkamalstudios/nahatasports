<?php

namespace App\Controllers\Admin;

use App\Models\PrivacyPolicyModel;
use CodeIgniter\Controller;

class Privacy extends Controller
{
    // Your functions here...
    // public function privacy_policy()
    // {
    //     $model = new PrivacyPolicyModel();
    //     $data['privacy_policies'] = $model->findAll();

    //     return view('admin/privacy_policy', $data);
    // }

    public function privacy_policy()
{
    $model = new \App\Models\PrivacyPolicyModel();
    $data['privacy_policies'] = $model->findAll();

    return view('admin/privacy_policy', $data);
}


    public function add_privacy_policy()
    {
        return view('admin/add_privacy_policy');
    }
    public function save_privacy_policy()
    {
        $model = new PrivacyPolicyModel();

        // Validate input
        $validation = \Config\Services::validation();
        $validation->setRules([
            'title' => 'required',
            'content' => 'required',
        ]);

        if (!$validation->withRequest($this->request)->run()) {
            return redirect()->back()->withInput()->with('errors', $validation->getErrors());
        }

        // Insert into DB
        $model->insert([
            'title' => $this->request->getPost('title'),
            'content' => $this->request->getPost('content'),
        ]);

        return redirect()->to('/privacy_policy')->with('success', 'Privacy Policy added successfully.');
    }

    public function edit_privacy_policy($id)
{
    $model = new \App\Models\PrivacyPolicyModel();
    $data['policy'] = $model->find($id);

    if (!$data['policy']) {
        return redirect()->to('/privacy_policy')->with('error', 'Privacy Policy not found.');
    }

    return view('admin/edit_privacy_policy', $data);
}

public function update_privacy_policy($id)
{
    $model = new \App\Models\PrivacyPolicyModel();

    $data = [
        'title'   => $this->request->getPost('title'),
        'content' => $this->request->getPost('content'),
    ];

    // Optional: Add validation here

    if ($model->update($id, $data)) {
        return redirect()->to('/privacy_policy')->with('success', 'Privacy Policy updated successfully.');
    } else {
        return redirect()->back()->with('error', 'Failed to update policy.');
    }
}


public function delete_privacy_policy($id)
{
    $model = new \App\Models\PrivacyPolicyModel();

    if ($model->delete($id)) {
        return redirect()->to('/privacy_policy')->with('success', 'Privacy Policy deleted successfully.');
    } else {
        return redirect()->to('/privacy_policy')->with('error', 'Failed to delete Privacy Policy.');
    }
}


}